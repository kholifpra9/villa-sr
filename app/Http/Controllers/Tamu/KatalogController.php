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

        return view('tamu.katalog.index', compact('propertis', 'q'));
    }
}
