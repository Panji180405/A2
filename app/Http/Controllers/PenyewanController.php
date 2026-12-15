<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penyewan;
use App\Models\Mobil;
use App\Models\Pelanggan;
use Carbon\Carbon;

class PenyewanController extends Controller
{
    public function index()
    {
        $penyewans = Penyewan::with(['mobil', 'pelanggan'])->get();
        return view('penyewan.index', compact('penyewans'));
    }

    public function create()
    {
        $mobils = Mobil::where('status', 'tersedia')->get();
        $pelanggans = Pelanggan::all();
        return view('penyewan.create', compact('mobils', 'pelanggans'));
    }

    public function store(Request $request) 
    { 
        $mobil = Mobil::find($request->id_mobil); 
        
        $tglSewa = Carbon::parse($request->tanggal_sewa); 
        $tglKembali = Carbon::parse($request->tanggal_back); 
        $durasi = $tglSewa->diffInDays($tglKembali); 
        
        if ($durasi <= 0) { 
            $durasi = 1; 
        } 
        
        $totalHarga = $durasi * $mobil->harga_sewa; 

        Penyewan::create([ 
            'id_pelanggan' => $request->id_pelanggan, 
            'id_mobil' => $request->id_mobil, 
            'tanggal_sewa' => $request->tanggal_sewa, 
            'tanggal_kembali' => $request->tanggal_back, 
            'total_harga' => $totalHarga, 
            'status_transaksi' => 'proses' 
        ]); 

        $mobil->update(['status' => 'disewa']); 
        
        return redirect('/penyewan'); 
    }

    public function selesai(string $id)
    {
        $penyewan = Penyewan::find($id);
        
        if ($penyewan) {
            $penyewan->update(['status_transaksi' => 'selesai']);

            $mobil = Mobil::find($penyewan->id_mobil);
            if ($mobil) {
                $mobil->update(['status' => 'tersedia']);
            }
        }

        return redirect('/penyewan');
    }

    public function destroy(string $id)
    {
        $penyewan = Penyewan::find($id);
        if ($penyewan) {
            if ($penyewan->status_transaksi == 'proses') {
                $mobil = Mobil::find($penyewan->id_mobil);
                if ($mobil) { 
                    $mobil->update(['status' => 'tersedia']); 
                }
            }
            $penyewan->delete();
        }
        return redirect('/penyewan');
    }
}   