<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LayananDipesan;
use App\Models\LayananTambahan;
use App\Models\Pembayaran;
use App\Models\Properti;
use App\Models\Reservasi;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservasiStaffController extends Controller
{
    public function propertiList(Request $request)
    {
        $q = trim($request->get('q', ''));

        $propertis = Properti::with(['reservasis' => function ($qRes) {
                $qRes->whereIn('status', ['pending','confirmed','checkin','selesai']);
            }])
            ->when($q, function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('nama_properti', 'like', "%{$q}%")
                        ->orWhere('kode_properti', 'like', "%{$q}%");
                });
            })
            ->orderByRaw("
                CASE 
                    WHEN status = 'tersedia' THEN 0 
                    ELSE 1 
                END
            ")
            ->orderBy('nama_properti')
            ->get();

        return view('admin.reservasis.propertis', compact('propertis', 'q'));
    }

    public function create(Request $request)
    {
        $staff = Auth::user();

        $propertiId = $request->get('properti_id');
        abort_unless($propertiId, 404);

        $properti = Properti::findOrFail($propertiId);

        // Ambil semua reservasi aktif properti ini
        $reservations = $properti->reservasis()
            ->whereIn('status', ['pending','confirmed','checkin','selesai'])
            ->get();

        // Hitung tanggal-tanggal yang terisi (YYYY-MM-DD => true)
        $bookedDates = [];
        foreach ($reservations as $r) {
            if (! $r->tgl_checkin || ! $r->tgl_checkout) continue;

            $cursor = $r->tgl_checkin->copy();
            while ($cursor->lt($r->tgl_checkout)) {
                $bookedDates[$cursor->toDateString()] = true;
                $cursor->addDay();
            }
        }

        // daftar tamu terdaftar (role: tamu)
        $tamuOptions = User::role('tamu')
            ->orderBy('name')
            ->get(['id','name','email']);

        // 🔹 layanan tambahan (minimal field: id, nama_layanan, tarif_layanan)
        $layananTambahans = LayananTambahan::orderBy('nama_layanan')
            ->get(['id', 'nama_layanan', 'tarif_layanan']);

        return view('admin.reservasis.staff-create', [
            'properti'         => $properti,
            'bookedDates'      => $bookedDates,
            'tamuOptions'      => $tamuOptions,
            'staff'            => $staff,
            'layananTambahans' => $layananTambahans,
        ]);
    }


    public function store(Request $request)
    {
        $staff = Auth::user();

        $validated = $request->validate([
            'properti_id'   => ['required','exists:propertis,id'],
            'tgl_checkin'   => ['required','date','after_or_equal:today'],
            'tgl_checkout'  => ['required','date','after:tgl_checkin'],
            'jumlah_tamu'   => ['required','integer','min:1'],
            'tamu_mode'     => ['required','in:terdaftar,baru'],
            'tamu_user_id'  => ['required_if:tamu_mode,terdaftar','nullable','exists:users,id'],
            'nama_tamu'     => ['required_if:tamu_mode,baru','nullable','string','max:255'],
            'metode_pembayaran' => ['required','in:bayar_lunas_ditempat,bayar_dp_ditempat,transfer_dp,transfer_lunas'],
        ], [
            'tamu_mode.required'        => 'Pilih jenis tamu (terdaftar / baru).',
            'tamu_user_id.required_if'  => 'Pilih tamu terdaftar.',
            'nama_tamu.required_if'     => 'Isi nama tamu jika tamu baru.',
        ]);

        $properti = Properti::findOrFail($validated['properti_id']);

        // Cek kapasitas
        if ($validated['jumlah_tamu'] < 1) {
            return back()->withErrors(['jumlah_tamu' => 'Jumlah tamu minimal 1.'])->withInput();
        }

        $checkin  = Carbon::parse($validated['tgl_checkin']);
        $checkout = Carbon::parse($validated['tgl_checkout']);

        // Cek konflik tanggal (overlap dengan reservasi lain)
        $conflict = Reservasi::where('properti_id', $properti->id)
            ->whereIn('status', ['pending','confirmed','checkin','selesai'])
            ->whereDate('tgl_checkout', '>', $checkin->toDateString())
            ->whereDate('tgl_checkin', '<', $checkout->toDateString())
            ->exists();

        if ($conflict) {
            return back()
                ->withErrors(['tgl_checkin' => 'Tanggal yang dipilih bertabrakan dengan reservasi lain.'])
                ->withInput();
        }

        $malam = $checkin->diffInDays($checkout);
        if ($malam < 1) {
            return back()
                ->withErrors(['tgl_checkout' => 'Minimal menginap 1 malam.'])
                ->withInput();
        }

        // Hitung tarif dasar (weekday / weekend)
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

        // Hitung kelebihan kapasitas
        $jumlahTamu = (int) $validated['jumlah_tamu'];
        $extraGuestCount = max(0, $jumlahTamu - (int) $properti->kapasitas);
        $extraGuestFee   = $extraGuestCount * 10000;

        $grandTotal = $totalDasar + $extraGuestFee;

        // --- Hitung total layanan tambahan dari request ---
        $layananInput = $request->input('layanan', []);
        $totalLayanan = 0;

        foreach ($layananInput as $row) {
            $qty   = (int)($row['jumlah'] ?? 0);
            $tarif = (float)($row['tarif'] ?? 0);

            if ($qty <= 0 || $tarif <= 0) {
                continue;
            }

            $totalLayanan += $qty * $tarif;
        }

        // Total tagihan keseluruhan (kamar + kelebihan tamu + layanan)
        $totalTagihan = $grandTotal + $totalLayanan;

        // Tentukan user_id & nama_tamu sesuai pilihan staf
        if ($validated['tamu_mode'] === 'terdaftar') {
            $userId   = (int) $validated['tamu_user_id'];
            $namaTamu = null;
        } else {
            $userId   = $staff->id;
            $namaTamu = $validated['nama_tamu'];
        }

        $reservasi = Reservasi::create([
            'tgl_checkin'   => $checkin->toDateString(),
            'tgl_checkout'  => $checkout->toDateString(),
            'jumlah_malam'  => $malam,
            'jumlah_tamu'   => $jumlahTamu,
            'total_bayar'   => $grandTotal, // hanya kamar + extra guest
            'status'        => 'pending',
            'nama_tamu'     => $namaTamu,
            'user_id'       => $userId,
            'properti_id'   => $properti->id,
        ]);

        // Buat record pembayaran awal (belum bayar)
        Pembayaran::create([
            'total_bayar'      => $totalTagihan, // kamar + kelebihan tamu + layanan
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

            if ($qty <= 0 || $tarif <= 0) {
                continue;
            }

            LayananDipesan::create([
                'reservasi_id'        => $reservasi->id,
                'layanan_tambahan_id' => (int)$layananId,            
                'jumlah'              => $qty,
                'total_harga'               => $qty * $tarif,
            ]);
        }

        return redirect()
        ->route('reservasis.show', $reservasi)
        ->with([
            'success' => 'Reservasi berhasil dibuat oleh '.$staff->name.'.',
            'download_invoice' => true, 
        ]);
    }
}
