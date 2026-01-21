<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Properti;
use App\Models\Reservasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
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
        $revenueByMonth = collect();
        $selectedYear = $request->input('year', now()->year);
        $selectedMonth = $request->input('month', now()->month);
        $availableYears = [];

        if ($user && $user->hasAnyRole(['supervisor', 'stafresepsionis'])) {
            $today = now()->toDateString();

            // Tahun-tahun yang tersedia berdasarkan data pembayaran
            $availableYears = Pembayaran::where('status_lunas', 'lunas')
                ->selectRaw('DISTINCT YEAR(tgl_bayar) as year')
                ->orderBy('year', 'desc')
                ->pluck('year')
                ->toArray();

            // Jika tidak ada data, gunakan tahun sekarang
            if (empty($availableYears)) {
                $availableYears = [now()->year];
            }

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
                
                // Revenue bulan yang dipilih
                'revenueBulanIni'       => Pembayaran::where('status_lunas', 'lunas')
                                                ->whereMonth('tgl_bayar', $selectedMonth)
                                                ->whereYear('tgl_bayar', $selectedYear)
                                                ->sum('total_bayar'),
                
                // Revenue total tahun yang dipilih
                'revenueTahunIni'       => Pembayaran::where('status_lunas', 'lunas')
                                                ->whereYear('tgl_bayar', $selectedYear)
                                                ->sum('total_bayar'),
            ];

            // Revenue per bulan untuk tahun yang dipilih (untuk chart/grafik)
            $revenueByMonth = Pembayaran::where('status_lunas', 'lunas')
                ->whereYear('tgl_bayar', $selectedYear)
                ->selectRaw('MONTH(tgl_bayar) as bulan, SUM(total_bayar) as total')
                ->groupBy('bulan')
                ->orderBy('bulan')
                ->get()
                ->mapWithKeys(function ($item) {
                    return [$item->bulan => $item->total];
                });

            // Isi bulan yang tidak ada data dengan 0
            $revenueByMonth = collect(range(1, 12))->mapWithKeys(function ($month) use ($revenueByMonth) {
                return [$month => $revenueByMonth->get($month, 0)];
            });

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
            'revenueByMonth',
            'selectedYear',
            'selectedMonth',
            'availableYears'
        ));
    }
}
