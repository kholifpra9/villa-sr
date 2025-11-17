<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pelunasan;
use App\Models\Pembayaran;
use App\Models\Reservasi;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ReservasiPembayaranController extends Controller
{
    public function store(Request $request, Reservasi $reservasi)
    {
        $grandTotal = $reservasi->total_tagihan; // total tagihan penuh

        $data = $request->validate([
            'metode'            => 'required|in:bayar_lunas_ditempat,bayar_dp_ditempat,transfer_dp,transfer_lunas',
            'bukti_pembayaran'  => 'nullable|image|max:2048',
        ]);

        $isTransferMethod = in_array($data['metode'], ['transfer_dp', 'transfer_lunas']);
        $isDpMethod       = in_array($data['metode'], ['bayar_dp_ditempat', 'transfer_dp']);

        if ($isTransferMethod && ! $request->hasFile('bukti_pembayaran')) {
            throw ValidationException::withMessages([
                'bukti_pembayaran' => 'Bukti pembayaran wajib diunggah untuk metode transfer.',
            ]);
        }

        $pembayaran = $reservasi->pembayaran ?? new Pembayaran(['reservasi_id' => $reservasi->id]);

        if ($pembayaran->exists && $pembayaran->bukti_pembayaran && Storage::disk('public')->exists($pembayaran->bukti_pembayaran)) {
            if ($request->hasFile('bukti_pembayaran')) {
                Storage::disk('public')->delete($pembayaran->bukti_pembayaran);
            }
        }

        $path = null;
        if ($request->hasFile('bukti_pembayaran')) {
            $path = $request->file('bukti_pembayaran')->store('pembayaran', 'public');
        }

        $statusLunas = in_array($data['metode'], ['bayar_lunas_ditempat','transfer_lunas'])
            ? 'lunas'
            : 'belum_lunas';

        $pembayaran->fill([
            'total_bayar'      => $grandTotal, // tetap simpan total penuh
            'tgl_bayar'        => $isTransferMethod ? now()->toDateString() : null,
            'bukti_pembayaran' => $path ?? $pembayaran->bukti_pembayaran,
            'metode'           => $data['metode'],
            'status_lunas'     => $statusLunas,
            'status_bayar'     => $isTransferMethod ? 'menunggu' : 'belum_bayar',
        ])->save();

        $message = 'Data pembayaran berhasil disimpan. ';

        if ($isDpMethod) {
            $message .= 'Metode pembayaran DP, nominal DP adalah 50% dari total tagihan.';
        } elseif ($isTransferMethod) {
            $message .= 'Bukti menunggu verifikasi.';
        } else {
            $message .= 'Pembayaran di tempat dapat diverifikasi saat tamu datang.';
        }

        return back()->with('success', $message);
    }

    public function verify(Reservasi $reservasi)
    {
        $pembayaran = $reservasi->pembayaran;

        if (!$pembayaran) {
            throw ValidationException::withMessages([
                'pembayaran' => 'Data pembayaran tidak ditemukan.',
            ]);
        }

        $metode = $pembayaran->metode;

        $isOnSiteMethod = in_array($metode, [
            'bayar_lunas_ditempat',
            'bayar_dp_ditempat',
        ]);

        $allowedStatus = ['menunggu'];
        if ($isOnSiteMethod) {
            $allowedStatus[] = 'belum_bayar';
        }

        if (! in_array($pembayaran->status_bayar, $allowedStatus)) {
            throw ValidationException::withMessages([
                'status_bayar' => 'Pembayaran tidak bisa diverifikasi pada status saat ini.',
            ]);
        }

        $isLunas = in_array($metode, [
            'bayar_lunas_ditempat',
            'transfer_lunas',
        ]);

        $pembayaran->update([
            'status_bayar' => 'terverifikasi',
            'status_lunas' => $isLunas ? 'lunas' : 'belum_lunas',
            'tgl_bayar'    => $pembayaran->tgl_bayar ?? Carbon::today(),
        ]);

        return back()->with('success', 'Pembayaran sudah diverifikasi.');
    }

    public function reject(Reservasi $reservasi)
    {
        $pembayaran = $reservasi->pembayaran;

        if (!$pembayaran || $pembayaran->status_bayar !== 'menunggu') {
            throw ValidationException::withMessages(['status_bayar' => 'Pembayaran tidak bisa ditolak.']);
        }

        $pembayaran->update([
            'status_bayar' => 'ditolak',
            'status_lunas' => 'belum_lunas',
        ]);

        return back()->with('success', 'Pembayaran ditolak.');
    }

    public function uploadBukti(Request $request, Reservasi $reservasi)
    {
        $pembayaran = $reservasi->pembayaran;

        if (!$pembayaran) {
            abort(404, 'Data pembayaran tidak ditemukan.');
        }

        $validated = $request->validate([
            'bukti_pembayaran' => ['required', 'image', 'max:2048'],
        ]);

        if ($pembayaran->bukti_pembayaran) {
            Storage::disk('public')->delete($pembayaran->bukti_pembayaran);
        }

        $path = $request->file('bukti_pembayaran')->store('bukti_pembayaran', 'public');

        $pembayaran->update([
            'bukti_pembayaran' => $path,
            'tgl_bayar'        => now()->toDateString(),
            'status_bayar'     => 'menunggu',
        ]);

        return back()->with('success', 'Bukti pembayaran berhasil diunggah, menunggu verifikasi.');
    }

    public function lunaskan(Request $request, Reservasi $reservasi)
    {
        $pembayaran = $reservasi->pembayaran;

        if (! $pembayaran) {
            throw ValidationException::withMessages([
                'pembayaran' => 'Data pembayaran tidak ditemukan.',
            ]);
        }

        // hanya boleh dilunaskan kalau:
        // - pembayaran sudah terverifikasi
        // - status_lunas masih belum_lunas
        // - metode awal adalah DP
        if (
            $pembayaran->status_bayar !== 'terverifikasi' ||
            $pembayaran->status_lunas !== 'belum_lunas' ||
            ! $pembayaran->isDpMethod()
        ) {
            throw ValidationException::withMessages([
                'status_lunas' => 'Pembayaran tidak bisa dilunaskan pada status saat ini.',
            ]);
        }

        // kalau sudah ada pelunasan sebelumnya, blok
        if ($pembayaran->pelunasan) {
            throw ValidationException::withMessages([
                'pelunasan' => 'Pelunasan sudah tercatat sebelumnya.',
            ]);
        }

        $data = $request->validate([
            'metode_pelunasan'   => 'required|in:bayar_sisa_ditempat,transfer_sisa',
            'bukti_pelunasan'    => 'nullable|image|max:2048',
        ]);

        $isTransferSisa = $data['metode_pelunasan'] === 'transfer_sisa';

        if ($isTransferSisa && ! $request->hasFile('bukti_pelunasan')) {
            throw ValidationException::withMessages([
                'bukti_pelunasan' => 'Bukti pelunasan wajib diunggah untuk metode transfer.',
            ]);
        }

        $pathBuktiSisa = null;
        if ($request->hasFile('bukti_pelunasan')) {
            $pathBuktiSisa = $request->file('bukti_pelunasan')->store('pelunasan', 'public');
        }

        $bayarSisa = $pembayaran->nominal_pelunasan; // 50% sisa dari total_bayar

        // buat record pelunasan
        $pelunasan = new Pelunasan([
            'bayar_sisa'     => $bayarSisa,
            'tgl_pelunasan'  => now()->toDateString(),
            'bukti_pelunasan'=> $pathBuktiSisa,
            'metode'         => $data['metode_pelunasan'],
        ]);

        $pembayaran->pelunasan()->save($pelunasan);

        // update status pembayaran → lunas
        $update = [
            'status_lunas' => 'lunas',
        ];

        // opsional: keep konsistensi metode pembayaran awal
        if ($pembayaran->metode === 'bayar_dp_ditempat') {
            $update['metode'] = 'bayar_lunas_ditempat';
        } elseif ($pembayaran->metode === 'transfer_dp') {
            $update['metode'] = 'transfer_lunas';
        }

        $pembayaran->update($update);

        return back()->with('success', 'Pelunasan berhasil dicatat dan pembayaran ditandai sudah lunas.');
    }

    public function selesai(Reservasi $reservasi)
    {
        $pembayaran = $reservasi->pembayaran;

        if (! $pembayaran || $pembayaran->status_bayar !== 'terverifikasi') {
            throw ValidationException::withMessages([
                'status_bayar' => 'Reservasi tidak dapat diselesaikan karena pembayaran belum terverifikasi.',
            ]);
        }

        // kalau metode awal DP, pastikan status_lunas sudah lunas
        if ($pembayaran->isDpMethod() && $pembayaran->status_lunas !== 'lunas') {
            throw ValidationException::withMessages([
                'status_lunas' => 'Reservasi tidak dapat diselesaikan karena pembayaran masih DP (belum lunas).',
            ]);
        }

        if (! $reservasi->canSelesai()) {
            throw ValidationException::withMessages([
                'status' => 'Reservasi tidak dapat diselesaikan pada status saat ini.',
            ]);
        }

        $reservasi->update([
            'status'      => 'selesai',
            'tgl_selesai' => now(),
        ]);

        return back()->with('success', 'Reservasi berhasil diselesaikan.');
    }

}
