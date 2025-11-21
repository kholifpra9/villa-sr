<?php

namespace App\Http\Controllers\Tamu;

use App\Http\Controllers\Controller;
use App\Models\Reservasi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class RiwayatTamuController extends Controller
{
    public function index(Request $request)
    {
        $tamu   = Auth::user();

        // ambil filter dari query string
        $status = $request->get('status'); // pending/confirmed/checkin/selesai/dibatalkan
        $bayar  = $request->get('bayar');  // 'belum_lunas' / 'lunas' / null

        $items = Reservasi::with(['properti', 'pembayaran'])
            ->where('user_id', $tamu->id)
            ->when($status, function ($q) use ($status) {
                $q->where('status', $status);
            })
            ->when($bayar, function ($q) use ($bayar) {
                // filter berdasarkan status_lunas di tabel pembayaran
                if (in_array($bayar, ['belum_lunas', 'lunas'])) {
                    $q->whereHas('pembayaran', function ($sub) use ($bayar) {
                        $sub->where('status_lunas', $bayar);
                    });
                }
            })
            ->orderByDesc('created_at')
            ->paginate(9)
            ->withQueryString();

        return view('tamu.riwayat.index', compact('items', 'tamu', 'status', 'bayar'));
    }

    public function show(Reservasi $reservasi)
    {
        $tamu = Auth::user();

        abort_unless($reservasi->user_id === $tamu->id, 403);

        $reservasi->load(['properti', 'layananDipesan.layananTambahan', 'pembayaran']);

        return view('tamu.riwayat.show', compact('reservasi', 'tamu'));
    }

    // tamu upload bukti pembayaran
    public function uploadBukti(Request $request, Reservasi $reservasi)
    {
        $tamu = Auth::user();
        abort_unless($reservasi->user_id === $tamu->id, 403);

        $reservasi->load('pembayaran');
        $pembayaran = $reservasi->pembayaran;

        if (! $pembayaran) {
            return back()->withErrors(['bukti_pembayaran' => 'Data pembayaran belum tersedia.']);
        }

        // hanya untuk metode transfer, dan status belum_bayar / ditolak
        if (in_array($pembayaran->metode, ['bayar_lunas_ditempat', 'bayar_dp_ditempat'])) {
            return back()->withErrors(['bukti_pembayaran' => 'Metode bayar di tempat tidak memerlukan bukti transfer.']);
        }

        if (! in_array($pembayaran->status_bayar, ['belum_bayar', 'ditolak'])) {
            return back()->withErrors(['bukti_pembayaran' => 'Bukti pembayaran sudah pernah diunggah dan sedang/ sudah diverifikasi.']);
        }

        $validated = $request->validate([
            'bukti_pembayaran' => ['required','image','max:2048'], // max 2MB
        ]);

        if ($pembayaran->bukti_pembayaran) {
            Storage::delete($pembayaran->bukti_pembayaran);
        }

        $path = $request->file('bukti_pembayaran')->store('bukti-pembayaran', 'public');

        $pembayaran->update([
            'bukti_pembayaran' => $path,
            'status_bayar'     => 'menunggu', // menunggu verifikasi staf
        ]);

        return redirect()
            ->route('tamu.riwayat.show', $reservasi)
            ->with('success', 'Bukti pembayaran berhasil diunggah. Silakan menunggu verifikasi dari staf.');
    }

    public function downloadInvoice(Reservasi $reservasi)
    {
        $tamu = Auth::user();

        //abort_unless($reservasi->user_id === $tamu->id, 403);

        $reservasi->load([
            'properti',
            'layananDipesan.layananTambahan',
            'pembayaran',
            'pembayaran.pelunasan',
        ]);

        $pdf = Pdf::loadView('tamu.riwayat.invoice', [
            'reservasi' => $reservasi,
            'tamu'      => $tamu,
        ])->setPaper('a4', 'portrait');

        $filename = 'invoice-reservasi-' . $reservasi->id . '.pdf';

        return $pdf->download($filename);
    }

    public function cancel(Reservasi $reservasi)
    {
        $tamu = Auth::user();

        abort_unless($reservasi->user_id === $tamu->id, 403);

        // Cek rule canCancel() (pending & belum_bayar / status_bayar ditolak)
        if (! $reservasi->canCancel()) {
            throw ValidationException::withMessages([
                'status' => 'Reservasi tidak bisa dibatalkan. Hanya bisa jika status masih pending dan pembayaran belum_bayar, atau pembayaran sudah ditolak.',
            ]);
        }

        DB::transaction(function () use ($reservasi) {
            $reservasi->update([
                'status' => 'dibatalkan',
            ]);

            if ($reservasi->pembayaran) {
                $reservasi->pembayaran->update([
                    'status_bayar' => 'ditolak',
                ]);
            }
        });

        return back()->with('success', 'Reservasi berhasil dibatalkan.');
    }
}
