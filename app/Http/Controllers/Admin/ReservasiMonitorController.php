<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Reservasi;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ReservasiMonitorController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status');
        $from   = $request->get('from');
        $to     = $request->get('to');
        $q      = trim($request->get('q', ''));

        $counts = Reservasi::selectRaw("status, COUNT(*) as jml")
            ->groupBy('status')->pluck('jml','status');

        $items = Reservasi::with(['user','properti','pembayaran']) 
            ->status($status)
            ->dateBetween($from, $to)
            ->when($q, function ($query) use ($q) {
                $query->whereHas('user', fn($u) => $u->where('name','like',"%{$q}%"))
                      ->orWhereHas('properti', fn($p) => $p->where('nama_properti','like',"%{$q}%"));
            })
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        return view('admin.reservasis.index', compact('items','status','from','to','q','counts'));
    }

    public function show(Reservasi $reservasi)
    {
        $reservasi->load([
            'user',
            'properti',
            'pembayaran',
            'layananDipesan.layananTambahan',
        ]);
        return view('admin.reservasis.show', compact('reservasi'));
    }

    public function confirm(Reservasi $reservasi)
    {
        if (!$reservasi->canConfirm()) {
            throw ValidationException::withMessages(['status' => 'Reservasi tidak bisa dikonfirmasi (butuh status pending & pembayaran terverifikasi).']);
        }
        $reservasi->update(['status' => 'confirmed']);
        return back()->with('success', 'Reservasi dikonfirmasi.');
    }

    public function cancel(Reservasi $reservasi)
    {
        if (!$reservasi->canCancel()) {
            throw ValidationException::withMessages(['status' => 'Reservasi tidak bisa dibatalkan (hanya pending & pembayaran belum_bayar).']);
        }
        $reservasi->update(['status' => 'dibatalkan']);
        Pembayaran::updated(['status_bayar' => 'ditolak']);
        return back()->with('success', 'Reservasi dibatalkan.');
    }

    public function checkin(Reservasi $reservasi)
    {
        if (!$reservasi->canCheckin()) {
            throw ValidationException::withMessages(['status' => 'Reservasi tidak bisa check-in dari status sekarang.']);
        }
        $reservasi->update(['status' => 'checkin']);
        return back()->with('success', 'Tamu berhasil check-in.');
    }

    public function selesai(Reservasi $reservasi)
    {
        if (!$reservasi->canSelesai()) {
            throw ValidationException::withMessages(['status' => 'Reservasi tidak bisa diselesaikan dari status sekarang.']);
        }
        $reservasi->update(['status' => 'selesai']);
        return back()->with('success', 'Reservasi selesai / check-out tercatat.');
    }
}
