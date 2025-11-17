<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LayananTambahan;
use Illuminate\Http\Request;

class LayananTambahanController extends Controller
{
    public function index(Request $request)
    {
        $q = trim($request->get('q', ''));
        $items = LayananTambahan::when($q, function ($query) use ($q) {
                $query->where('nama_layanan', 'like', "%{$q}%")
                      ->orWhere('deskripsi', 'like', "%{$q}%");
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.layanan-tambahans.index', compact('items', 'q'));
    }

    public function create()
    {
        return view('admin.layanan-tambahans.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_layanan'  => ['required','string','max:60'],
            'tarif_layanan' => ['required','numeric','min:0'],
            'deskripsi'     => ['nullable','string','max:255'],
        ]);

        LayananTambahan::create($validated);

        return redirect()->route('layanan-tambahans.index')
            ->with('success', 'Layanan tambahan berhasil ditambahkan.');
    }

    public function show(LayananTambahan $layanan_tambahan)
    {
        return view('admin.layanan-tambahans.show', ['item' => $layanan_tambahan]);
    }

    public function edit(LayananTambahan $layanan_tambahan)
    {
        return view('admin.layanan-tambahans.edit', ['item' => $layanan_tambahan]);
    }

    public function update(Request $request, LayananTambahan $layanan_tambahan)
    {
        $validated = $request->validate([
            'nama_layanan'  => ['required','string','max:60'],
            'tarif_layanan' => ['required','numeric','min:0'],
            'deskripsi'     => ['nullable','string','max:255'],
        ]);

        $layanan_tambahan->update($validated);

        return redirect()->route('layanan-tambahans.index')
            ->with('success', 'Layanan tambahan berhasil diperbarui.');
    }

    public function destroy(LayananTambahan $layanan_tambahan)
    {
        $layanan_tambahan->delete();

        return redirect()->route('layanan-tambahans.index')
            ->with('success', 'Layanan tambahan berhasil dihapus.');
    }
}
