<?php

namespace App\Http\Controllers\Tamu;

use App\Http\Controllers\Controller;
use App\Models\LayananDipesan;
use App\Models\LayananTambahan;
use App\Models\Pembayaran;
use App\Models\Properti;
use App\Models\Reservasi;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservasiTamuController extends Controller
{
    // public function create(Request $request)
    // {
    //     $tamu = Auth::user();

    //     $propertiId = $request->get('properti_id');
    //     abort_unless($propertiId, 404);

    //     $properti = Properti::findOrFail($propertiId);

    //     // Ambil semua reservasi aktif properti ini
    //     $reservations = $properti->reservasis()
    //         ->whereIn('status', ['pending','confirmed','checkin','selesai'])
    //         ->get();

    //     // Hitung tanggal-tanggal yang terisi (YYYY-MM-DD => true)
    //     $bookedDates = [];
    //     foreach ($reservations as $r) {
    //         if (! $r->tgl_checkin || ! $r->tgl_checkout) continue;

    //         $cursor = $r->tgl_checkin->copy();
    //         while ($cursor->lt($r->tgl_checkout)) {
    //             $bookedDates[$cursor->toDateString()] = true;
    //             $cursor->addDay();
    //         }
    //     }

    //     // layanan tambahan
    //     $layananTambahans = LayananTambahan::orderBy('nama_layanan')
    //         ->get(['id', 'nama_layanan', 'tarif_layanan']);

    //     return view('tamu.reservasi.create', [
    //         'properti'         => $properti,
    //         'bookedDates'      => $bookedDates,
    //         'layananTambahans' => $layananTambahans,
    //         'tamu'             => $tamu,
    //     ]);
    // }

    // Simpan reservasi tamu
    // public function store(Request $request)
    // {
    //     $tamu = Auth::user();

    //     $validated = $request->validate([
    //         'properti_id'       => ['required','exists:propertis,id'],
    //         'tgl_checkin'       => ['required','date','after_or_equal:today'],
    //         'tgl_checkout'      => ['required','date','after:tgl_checkin'],
    //         'jumlah_tamu'       => ['required','integer','min:1'],
    //         'metode_pembayaran' => ['required','in:bayar_lunas_ditempat,bayar_dp_ditempat,transfer_dp,transfer_lunas'],
    //         'nama_tamu'         => ['nullable','string','max:255'],
    //     ]);

    //     $properti = Properti::findOrFail($validated['properti_id']);

    //     if ($validated['jumlah_tamu'] < 1) {
    //         return back()->withErrors(['jumlah_tamu' => 'Jumlah tamu minimal 1.'])->withInput();
    //     }

    //     $checkin  = Carbon::parse($validated['tgl_checkin']);
    //     $checkout = Carbon::parse($validated['tgl_checkout']);

    //     // cek overlap tanggal
    //     $conflict = Reservasi::where('properti_id', $properti->id)
    //         ->whereIn('status', ['pending','confirmed','checkin','selesai'])
    //         ->whereDate('tgl_checkout', '>', $checkin->toDateString())
    //         ->whereDate('tgl_checkin', '<', $checkout->toDateString())
    //         ->exists();

    //     if ($conflict) {
    //         return back()
    //             ->withErrors(['tgl_checkin' => 'Tanggal yang dipilih bertabrakan dengan reservasi lain.'])
    //             ->withInput();
    //     }

    //     $malam = $checkin->diffInDays($checkout);
    //     if ($malam < 1) {
    //         return back()
    //             ->withErrors(['tgl_checkout' => 'Minimal menginap 1 malam.'])
    //             ->withInput();
    //     }

    //     // hitung tarif dasar per malam (weekday / weekend)
    //     $totalDasar = 0;
    //     $cursor     = $checkin->copy();
    //     while ($cursor->lt($checkout)) {
    //         if (in_array($cursor->dayOfWeekIso, [6,7])) {
    //             $totalDasar += (float) $properti->tarif_weekend;
    //         } else {
    //             $totalDasar += (float) $properti->tarif_weekday;
    //         }
    //         $cursor->addDay();
    //     }

    //     // kelebihan kapasitas
    //     $jumlahTamu      = (int) $validated['jumlah_tamu'];
    //     $extraGuestCount = max(0, $jumlahTamu - (int) $properti->kapasitas);
    //     $extraGuestFee   = $extraGuestCount * 10000;

    //     $grandTotal = $totalDasar + $extraGuestFee; // kamar + extra guest

    //     // layanan tambahan dari request
    //     $layananInput = $request->input('layanan', []);
    //     $totalLayanan = 0;

    //     foreach ($layananInput as $row) {
    //         $qty   = (int)($row['jumlah'] ?? 0);
    //         $tarif = (float)($row['tarif'] ?? 0);

    //         if ($qty <= 0 || $tarif <= 0) continue;

    //         $totalLayanan += $qty * $tarif;
    //     }

    //     $totalTagihan = $grandTotal + $totalLayanan;

    //     // user_id = tamu login
    //     $userId   = $tamu->id;

    //     $reservasi = Reservasi::create([
    //         'tgl_checkin'   => $checkin->toDateString(),
    //         'tgl_checkout'  => $checkout->toDateString(),
    //         'jumlah_malam'  => $malam,
    //         'jumlah_tamu'   => $jumlahTamu,
    //         'total_bayar'   => $grandTotal,
    //         'status'        => 'pending',
    //         'nama_tamu'     => null,
    //         'user_id'       => $userId,
    //         'properti_id'   => $properti->id,
    //     ]);

    //     // pembayaran awal
    //     Pembayaran::create([
    //         'total_bayar'      => $totalTagihan,
    //         'tgl_bayar'        => null,
    //         'bukti_pembayaran' => null,
    //         'metode'           => $validated['metode_pembayaran'],
    //         'status_lunas'     => 'belum_lunas',
    //         'status_bayar'     => 'belum_bayar',
    //         'reservasi_id'     => $reservasi->id,
    //     ]);

    //     // simpan layanan dipesan
    //     foreach ($layananInput as $layananId => $row) {
    //         $qty   = (int)($row['jumlah'] ?? 0);
    //         $tarif = (float)($row['tarif'] ?? 0);

    //         if ($qty <= 0 || $tarif <= 0) continue;

    //         LayananDipesan::create([
    //             'reservasi_id'        => $reservasi->id,
    //             'layanan_tambahan_id' => (int) $layananId,
    //             'jumlah'              => $qty,
    //             'total_harga'         => $qty * $tarif,
    //         ]);
    //     }

    //     return redirect()
    //         ->route('tamu.riwayat.show', $reservasi)
    //         ->with([
    //             'success' => 'Reservasi berhasil dibuat oleh '.$tamu->name.'.',
    //             'download_invoice' => true,
    //         ]);
    // }

    public function create(Request $request)
    {
        $tamu = Auth::user();

        $propertiId = $request->get('properti_id');
        abort_unless($propertiId, 404);

        $properti = Properti::findOrFail($propertiId);

        // Ambil semua reservasi aktif properti ini
        $reservations = $properti->reservasis()
            ->whereIn('status', ['pending','confirmed','checkin','selesai'])
            ->get();

        // ========== PERBAIKAN LOGIKA BOOKED DATES ==========
        // Tanggal yang benar-benar "terisi" adalah tanggal di ANTARA checkin dan checkout
        // TIDAK termasuk tanggal checkout (karena checkout = pagi/siang sudah kosong)
        
        $bookedDates = [];
        foreach ($reservations as $r) {
            if (! $r->tgl_checkin || ! $r->tgl_checkout) continue;

            $cursor = $r->tgl_checkin->copy();
            
            while ($cursor->lt($r->tgl_checkout)) {
                $bookedDates[$cursor->toDateString()] = true;
                $cursor->addDay();
            }
        }
        // dd($bookedDates, $reservations->toArray());

        // layanan tambahan
        $layananTambahans = LayananTambahan::orderBy('nama_layanan')
            ->get(['id', 'nama_layanan', 'tarif_layanan']);

        return view('tamu.reservasi.create', [
            'properti'         => $properti,
            'bookedDates'      => $bookedDates,
            'layananTambahans' => $layananTambahans,
            'tamu'             => $tamu,
        ]);
    }

    public function store(Request $request)
    {
        $tamu = Auth::user();

        $validated = $request->validate([
            'properti_id'       => ['required','exists:propertis,id'],
            'tgl_checkin'       => ['required','date','after_or_equal:today'],
            'tgl_checkout'      => ['required','date','after:tgl_checkin'],
            'jumlah_tamu'       => ['required','integer','min:1'],
            'metode_pembayaran' => ['required','in:bayar_lunas_ditempat,bayar_dp_ditempat,transfer_dp,transfer_lunas'],
            'nama_tamu'         => ['nullable','string','max:255'],
        ]);

        $properti = Properti::findOrFail($validated['properti_id']);

        if ($validated['jumlah_tamu'] < 1) {
            return back()->withErrors(['jumlah_tamu' => 'Jumlah tamu minimal 1.'])->withInput();
        }

        $checkin  = Carbon::parse($validated['tgl_checkin']);
        $checkout = Carbon::parse($validated['tgl_checkout']);

        $conflict = Reservasi::where('properti_id', $properti->id)
            ->whereIn('status', ['pending','confirmed','checkin','selesai'])
            ->where(function($query) use ($checkin, $checkout) {
                $query->where(function($q) use ($checkin, $checkout) {
                    // Reservasi lain check-in sebelum kita checkout
                    $q->whereDate('tgl_checkin', '<', $checkout->toDateString())
                    // DAN reservasi lain checkout setelah kita checkin
                    ->whereDate('tgl_checkout', '>', $checkin->toDateString());
                });
            })
            ->exists();

        if ($conflict) {
            return back()
                ->withErrors(['tgl_checkin' => 'Tanggal yang dipilih bertabrakan dengan reservasi lain. Checkout Anda tidak boleh melewati checkin tamu berikutnya.'])
                ->withInput();
        }

        $malam = $checkin->diffInDays($checkout);
        if ($malam < 1) {
            return back()
                ->withErrors(['tgl_checkout' => 'Minimal menginap 1 malam.'])
                ->withInput();
        }

        // hitung tarif dasar per malam (weekday / weekend)
        $totalDasar = 0;
        $cursor     = $checkin->copy();
        while ($cursor->lt($checkout)) {
            if (in_array($cursor->dayOfWeekIso, [6,7])) {
                $totalDasar += (float) $properti->tarif_weekend;
            } else {
                $totalDasar += (float) $properti->tarif_weekday;
            }
            $cursor->addDay();
        }

        // kelebihan kapasitas
        $jumlahTamu      = (int) $validated['jumlah_tamu'];
        $extraGuestCount = max(0, $jumlahTamu - (int) $properti->kapasitas);
        $extraGuestFee   = $extraGuestCount * 10000;

        $grandTotal = $totalDasar + $extraGuestFee;

        // layanan tambahan dari request
        $layananInput = $request->input('layanan', []);
        $totalLayanan = 0;

        foreach ($layananInput as $row) {
            $qty   = (int)($row['jumlah'] ?? 0);
            $tarif = (float)($row['tarif'] ?? 0);

            if ($qty <= 0 || $tarif <= 0) continue;

            $totalLayanan += $qty * $tarif;
        }

        $totalTagihan = $grandTotal + $totalLayanan;

        $userId = $tamu->id;

        $reservasi = Reservasi::create([
            'tgl_checkin'   => $checkin->toDateString(),
            'tgl_checkout'  => $checkout->toDateString(),
            'jumlah_malam'  => $malam,
            'jumlah_tamu'   => $jumlahTamu,
            'total_bayar'   => $grandTotal,
            'status'        => 'pending',
            'nama_tamu'     => null,
            'user_id'       => $userId,
            'properti_id'   => $properti->id,
        ]);

        Pembayaran::create([
            'total_bayar'      => $totalTagihan,
            'tgl_bayar'        => null,
            'bukti_pembayaran' => null,
            'metode'           => $validated['metode_pembayaran'],
            'status_lunas'     => 'belum_lunas',
            'status_bayar'     => 'belum_bayar',
            'reservasi_id'     => $reservasi->id,
        ]);

        foreach ($layananInput as $layananId => $row) {
            $qty   = (int)($row['jumlah'] ?? 0);
            $tarif = (float)($row['tarif'] ?? 0);

            if ($qty <= 0 || $tarif <= 0) continue;

            LayananDipesan::create([
                'reservasi_id'        => $reservasi->id,
                'layanan_tambahan_id' => (int) $layananId,
                'jumlah'              => $qty,
                'total_harga'         => $qty * $tarif,
            ]);
        }

        return redirect()
            ->route('tamu.riwayat.show', $reservasi)
            ->with([
                'success' => 'Reservasi berhasil dibuat oleh '.$tamu->name.'.',
                'download_invoice' => true,
            ]);
    }
}
