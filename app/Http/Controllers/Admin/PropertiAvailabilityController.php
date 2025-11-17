<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Properti;
use Illuminate\Http\Request;

class PropertiAvailabilityController extends Controller
{
    public function index(Request $request)
    {
        $q      = $request->string('q')->toString();
        $status = $request->string('status')->toString();

        $items = Properti::query()
            ->when($q, function($w) use ($q){
                $w->where(function($s) use ($q){
                    $s->where('kode_properti','like',"%{$q}%")
                      ->orWhere('nama_properti','like',"%{$q}%")
                      ->orWhere('tipe_properti','like',"%{$q}%");
                });
            })
            ->when($status, fn($w)=>$w->where('status',$status))
            ->orderBy('status')
            ->orderBy('nama_properti')
            ->paginate(12)
            ->withQueryString();

        $counts = [
            'tersedia'       => Properti::where('status','tersedia')->count(),
            'tidak_tersedia' => Properti::where('status','tidak_tersedia')->count(),
            'all'            => Properti::count(),
        ];

        return view('admin.propertis.availability.index', compact('items','q','status','counts'));
    }

    public function updateUnits(Request $request, Properti $properti)
    {
        $data = $request->validate([
            'action'       => 'required|in:inc,dec,set',
            'jumlah_unit'  => 'nullable|integer|min:0|max:10000'
        ]);

        if ($data['action']==='inc') {
            $properti->increment('jumlah_unit');
        } elseif ($data['action']==='dec') {
            if ($properti->jumlah_unit > 0) {
                $properti->decrement('jumlah_unit');
            }
        } else {
            $properti->update(['jumlah_unit' => (int) $data['jumlah_unit']]);
        }

        if ($properti->jumlah_unit == 0 && $properti->status === 'tersedia') {
            $properti->update(['status'=>'tidak_tersedia']);
        }

        return back()->with('success', 'Jumlah unit diperbarui.');
    }

    public function toggle(Properti $properti)
    {
        $properti->update([
            'status' => $properti->status === 'tersedia' ? 'tidak_tersedia' : 'tersedia'
        ]);

        return back()->with('success', 'Status Diperbarui.');
    }
}
