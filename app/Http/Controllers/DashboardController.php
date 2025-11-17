<?php

namespace App\Http\Controllers;

use App\Models\Properti;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $featuredPropertis = Properti::orderBy('nama_properti')
            ->limit(3)
            ->get();

        return view('dashboard', compact('featuredPropertis'));
    }
}
