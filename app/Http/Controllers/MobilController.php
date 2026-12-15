<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mobil;

class MobilController extends Controller
{
    public function index()
    {
        $mobils = Mobil::all();
        return view('mobil.index', compact('mobils'));
    }

    public function create()
    {
        return view('mobil.create');
    }

    public function store(Request $request)
    {
        Mobil::create([
            'nama_mobil' => $request->nama_mobil,
            'merek' => $request->merek,
            'plat_nomor' => $request->plat_nomor,
            'harga_sewa' => $request->harga_sewa,
            'status' => 'tersedia',
        ]);

        return redirect('/mobil');
    }

    public function edit(string $id)
    {
        $mobil = Mobil::find($id);
        if (!$mobil) {
            return redirect('/mobil');
        }
        return view('mobil.edit', compact('mobil'));
    }

    public function update(Request $request, string $id)
    {
        $mobil = Mobil::find($id);
        if ($mobil) {
            $mobil->update([
                'nama_mobil' => $request->nama_mobil,
                'merek' => $request->merek,
                'plat_nomor' => $request->plat_nomor,
                'harga_sewa' => $request->harga_sewa,
                'status' => $request->status,
            ]);
        }
        return redirect('/mobil');
    }

    public function destroy(string $id)
    {
        $mobil = Mobil::find($id);
        if ($mobil) {
            $mobil->delete();
        }
        return redirect('/mobil');
    }
}