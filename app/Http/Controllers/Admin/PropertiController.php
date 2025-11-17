<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Properti;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PropertiController extends Controller
{

    public function index(Request $request)
    {
        $q = trim($request->get('q', ''));
        $propertis = Properti::when($q, function ($query) use ($q) {
                $query->where('kode_properti','like',"%{$q}%")
                      ->orWhere('nama_properti','like',"%{$q}%")
                      ->orWhere('tipe_properti','like',"%{$q}%");
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.propertis.index', compact('propertis','q'));
    }

    public function create()
    {
        $statusOptions = ['tersedia','tidak_tersedia'];
        $tipeOptions   = ['Villa','Kamar','Glamping','Lainnya'];
        return view('admin.propertis.create', compact('statusOptions','tipeOptions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_properti'     => ['required','string','max:10','unique:propertis,kode_properti'],
            'nama_properti'     => ['required','string','max:60'],
            'deskripsi_properti'=> ['nullable','string','max:255'],
            'gambar_properti'   => ['nullable','image','max:2048'], // 2MB
            'tipe_properti'     => ['required','string','max:60'],
            'tarif_weekend'     => ['required','numeric','min:0'],
            'tarif_weekday'     => ['required','numeric','min:0'],
            'jumlah_unit'       => ['required','integer','min:0'],
            'kapasitas'       => ['required','integer','min:0'],
            'status'            => ['required','in:tersedia,tidak_tersedia'],
        ]);

        if ($request->hasFile('gambar_properti')) {
            $validated['gambar_properti'] = $request->file('gambar_properti')
                ->store('propertis', 'public'); 
        }

        Properti::create($validated);

        return redirect()->route('propertis.index')
            ->with('success','Properti berhasil ditambahkan.');
    }

    public function show(Properti $properti)
    {
        return view('admin.propertis.show', compact('properti'));
    }

    public function edit(Properti $properti)
    {
        $statusOptions = ['tersedia','tidak_tersedia'];
        $tipeOptions   = ['Villa','Kamar','Glamping','Lainnya'];
        return view('admin.propertis.edit', compact('properti','statusOptions','tipeOptions'));
    }

    public function update(Request $request, Properti $properti)
    {
        $validated = $request->validate([
            'kode_properti'     => ['required','string','max:10','unique:propertis,kode_properti,'.$properti->id],
            'nama_properti'     => ['required','string','max:60'],
            'deskripsi_properti'=> ['nullable','string','max:255'],
            'gambar_properti'   => ['nullable','image','max:2048'],
            'tipe_properti'     => ['required','string','max:60'],
            'tarif_weekend'     => ['required','numeric','min:0'],
            'tarif_weekday'     => ['required','numeric','min:0'],
            'jumlah_unit'       => ['required','integer','min:0'],
            'kapasitas'       => ['required','integer','min:0'],
            'status'            => ['required','in:tersedia,tidak_tersedia'],
        ]);

        if ($request->hasFile('gambar_properti')) {
            // hapus yang lama jika ada
            if ($properti->gambar_properti && Storage::disk('public')->exists($properti->gambar_properti)) {
                Storage::disk('public')->delete($properti->gambar_properti);
            }
            $validated['gambar_properti'] = $request->file('gambar_properti')->store('propertis','public');
        }

        $properti->update($validated);

        return redirect()->route('propertis.index')
            ->with('success','Properti berhasil diperbarui.');
    }

    public function destroy(Properti $properti)
    {
        if ($properti->gambar_properti && Storage::disk('public')->exists($properti->gambar_properti)) {
            Storage::disk('public')->delete($properti->gambar_properti);
        }
        $properti->delete();

        return redirect()->route('propertis.index')
            ->with('success','Properti berhasil dihapus.');
    }
}
