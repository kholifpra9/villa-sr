<?php

namespace App\Http\Controllers;

use App\Models\LayananTambahan;
use App\Models\Pembayaran;
use App\Models\Properti;
use App\Models\Reservasi;
use Illuminate\Http\Request;

class StaffDashboardController extends Controller
{
    public function index()
    {
        $today       = now()->toDateString();
        $startMonth  = now()->startOfMonth()->toDateString();
        $endMonth    = now()->endOfMonth()->toDateString();

        // Ringkasan angka besar
        $totalReservasi          = Reservasi::count();
        $totalReservasiHariIni   = Reservasi::whereDate('tgl_checkin', $today)->count();
        $totalPending            = Reservasi::where('status', 'pending')->count();
        $totalCheckinSaatIni     = Reservasi::where('status', 'checkin')->count();
        $totalPropertiTersedia   = Properti::where('status', 'tersedia')->count();

        // Pendapatan bulan ini (hanya yang terverifikasi & lunas)
        $totalPendapatanBulanIni = Pembayaran::where('status_bayar', 'terverifikasi')
            ->where('status_lunas', 'lunas')
            ->whereBetween('tgl_bayar', [$startMonth, $endMonth])
            ->sum('total_bayar');

        // Total sisa DP yang belum dilunasi (outstanding)
        $dpOutstandingCollection = Pembayaran::where('status_bayar', 'terverifikasi')
            ->where('status_lunas', 'belum_lunas')
            ->whereIn('metode', ['bayar_dp_ditempat', 'transfer_dp'])
            ->get();

        $totalDpOutstanding = $dpOutstandingCollection->sum->nominal_pelunasan;

        // Reservasi akan check-in (5 terdekat)
        $reservasiAkanCheckin = Reservasi::with(['properti', 'user'])
            ->whereDate('tgl_checkin', '>=', $today)
            ->orderBy('tgl_checkin')
            ->limit(5)
            ->get();

        // Pembayaran yang menunggu verifikasi (5 terbaru)
        $pembayaranMenunggu = Pembayaran::with(['reservasi.properti'])
            ->where('status_bayar', 'menunggu')
            ->orderByDesc('tgl_bayar')
            ->limit(5)
            ->get();

        // Layanan tambahan terlaris
        $layananTerlaris = LayananTambahan::withSum('layananDipesan as total_terjual', 'jumlah')
            ->withSum('layananDipesan as total_revenue', 'total_harga')
            ->orderByDesc('total_terjual')
            ->limit(5)
            ->get();

        return view('dashboard.staff', [
            'totalReservasi'          => $totalReservasi,
            'totalReservasiHariIni'   => $totalReservasiHariIni,
            'totalPending'            => $totalPending,
            'totalCheckinSaatIni'     => $totalCheckinSaatIni,
            'totalPropertiTersedia'   => $totalPropertiTersedia,
            'totalPendapatanBulanIni' => $totalPendapatanBulanIni,
            'totalDpOutstanding'      => $totalDpOutstanding,
            'reservasiAkanCheckin'    => $reservasiAkanCheckin,
            'pembayaranMenunggu'      => $pembayaranMenunggu,
            'layananTerlaris'         => $layananTerlaris,
        ]);
    }
}
