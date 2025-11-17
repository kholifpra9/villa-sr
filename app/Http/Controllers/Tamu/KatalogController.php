<?php

namespace App\Http\Controllers\Tamu;

use App\Http\Controllers\Controller;
use App\Models\Properti;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $q = trim($request->get('q', ''));

        $propertis = Properti::query()
            ->when($q, function ($query) use ($q) {
                $query->where('nama_properti', 'like', "%{$q}%")
                      ->orWhere('kode_properti', 'like', "%{$q}%");
            })
            ->orderBy('nama_properti')
            ->get();

        return view('tamu.katalog.index', compact('propertis', 'q'));
    }
}
