<?php

namespace App\Http\Controllers;

use App\Models\Properti;
use Illuminate\Http\Request;

class WelcomeController extends Controller
{
    public function index()
    {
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
        ->get();

        return view('welcome', compact('featuredPropertis'));
    }

}
