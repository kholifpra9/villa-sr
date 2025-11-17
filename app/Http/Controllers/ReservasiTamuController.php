<?php

namespace App\Http\Controllers;

use App\Models\Properti;
use App\Models\Reservasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservasiTamuController extends Controller
{
    public function katalog(Request $request)
    {
        $q = trim($request->get('q', ''));

        $propertis = Properti::query()
            ->when($q, function ($query) use ($q) {
                $query->where('nama_properti', 'like', "%{$q}%")
                      ->orWhere('kode_properti', 'like', "%{$q}%");
            })
            ->orderBy('nama_properti')
            ->get();

        return view('tamu.reservasitamu', compact('propertis', 'q'));
    }

    // Form buat 1 properti
    public function create(Properti $properti)
    {
        return view('tamu.reservasi-create', compact('properti'));
    }

    // Simpan reservasi tamu
    public function store(Request $request)
    {
        $data = $request->validate([
            'properti_id'  => 'required|exists:propertis,id',
            'tgl_checkin'  => 'required|date|after_or_equal:today',
            'tgl_checkout' => 'required|date|after:tgl_checkin',
            'jumlah_tamu'  => 'required|integer|min:1',
            'catatan'      => 'nullable|string|max:1000',
        ]);

        $data['user_id'] = Auth::id();
        $data['status']  = 'pending';

        Reservasi::create($data);

        return redirect()
            ->route('reservasi.tamu.riwayat')
            ->with('success', 'Reservasi berhasil dibuat, status saat ini: pending.');
    }

    // Riwayat reservasi si tamu login
    public function riwayat()
    {
        $reservasis = Reservasi::with('properti')
            ->where('user_id', Auth::id())
            ->orderByDesc('created_at')
            ->get();

        return view('tamu.riwayattamu', compact('reservasis'));
    }
}
