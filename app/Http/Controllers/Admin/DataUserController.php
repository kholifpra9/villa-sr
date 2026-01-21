<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class DataUserController extends Controller
{
    public function indextamu(Request $request)
    {
        $q = $request->get('q');
        
        $tamus = User::role('tamu')
            ->when($q, function ($query, $q) {
                $query->where(function ($query) use ($q) {
                    $query->where('name', 'like', "%{$q}%")
                          ->orWhere('email', 'like', "%{$q}%")
                          ->orWhere('no_telp', 'like', "%{$q}%")
                          ->orWhere('alamat', 'like', "%{$q}%");
                });
            })
            ->latest()
            ->paginate(15);

        return view('admin.data-user.data-tamu', compact('tamus', 'q'));
    }

    public function indexkaryawan(Request $request)
    {
        $q = $request->get('q');
        
        $karyawans = User::role('stafresepsionis')
            ->when($q, function ($query, $q) {
                $query->where(function ($query) use ($q) {
                    $query->where('name', 'like', "%{$q}%")
                          ->orWhere('email', 'like', "%{$q}%")
                          ->orWhere('no_telp', 'like', "%{$q}%")
                          ->orWhere('alamat', 'like', "%{$q}%");
                });
            })
            ->latest()
            ->paginate(15);

        return view('admin.data-user.data-karyawan', compact('karyawans', 'q'));
    }
}
