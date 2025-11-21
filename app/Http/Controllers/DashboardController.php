<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Properti;
use App\Models\Reservasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // DATA UNTUK TAMU (LANDING / KATALOG MINI)
        $featuredPropertis = Properti::with(['reservasis' => function ($q) {
                $q->whereIn('status', ['pending','confirmed','checkin','selesai']);
            }])
            ->orderByRaw("
                CASE 
                    WHEN status = 'tersedia' THEN 0
                    ELSE 1
                END
            ")
            ->orderBy('nama_properti')
            ->limit(3)
            ->get();

        // DATA UNTUK (SUPERVISOR / STAF RESEPSIONIS)
        $internalStats = [];
        $todayCheckins = collect();
        $todayCheckouts = collect();
        $pendingPayments = collect();

        if ($user && $user->hasAnyRole(['supervisor', 'stafresepsionis'])) {
            $today = now()->toDateString();

            // Statistik singkat
            $internalStats = [
                'totalReservasiHariIni' => Reservasi::whereDate('tgl_checkin', $today)->count(),
                'checkinHariIni'        => Reservasi::whereDate('tgl_checkin', $today)
                                                ->where('status', 'checkin')
                                                ->count(),
                'checkoutHariIni'       => Reservasi::whereDate('tgl_checkout', $today)
                                                ->where('status', 'selesai')
                                                ->count(),
                'pendingPayment'        => Pembayaran::where('status_bayar', 'menunggu')->count(),
                'propertiTersedia'      => Properti::where('status', 'tersedia')->count(),
                'propertiTidakTersedia' => Properti::where('status', 'tidak_tersedia')->count(),
                'revenueBulanIni'       => Pembayaran::where('status_lunas', 'lunas')
                                                ->whereMonth('tgl_bayar', now()->month)
                                                ->whereYear('tgl_bayar', now()->year)
                                                ->sum('total_bayar'),
            ];

            // Daftar check-in & check-out hari ini
            $todayCheckins = Reservasi::with(['properti','user'])
                ->whereDate('tgl_checkin', $today)
                ->orderBy('tgl_checkin')
                ->limit(8)
                ->get();

            $todayCheckouts = Reservasi::with(['properti','user'])
                ->whereDate('tgl_checkout', $today)
                ->orderBy('tgl_checkout')
                ->limit(8)
                ->get();

            // Pembayaran menunggu verifikasi
            $pendingPayments = Pembayaran::with(['reservasi.properti','reservasi.user'])
                ->where('status_bayar', 'menunggu')
                ->orderBy('created_at', 'desc')
                ->limit(8)
                ->get();
        }

        return view('dashboard', compact(
            'featuredPropertis',
            'internalStats',
            'todayCheckins',
            'todayCheckouts',
            'pendingPayments',
        ));
    }
}
