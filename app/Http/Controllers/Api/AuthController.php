<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Jika pakai Auth bawaan Laravel

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // 2. Proses pengecekan ke database (Contoh jika pakai manual Session seperti dashboard kamu)
        // Sesuaikan dengan logika cek database yang kamu punya sekarang
        if ($request->username == 'admin' && $request->password == 'admin123') {
            
            // Jika berhasil, simpan session
            session(['user' => $request->username]);
            return redirect('/dashboard');
            
        }

        // 3. JIKA GAGAL: Ini bagian paling penting agar pesan error muncul di Blade!
        return redirect()->back()->withErrors([
            'login_gagal' => 'Username atau Password yang Anda masukkan salah. Silakan coba lagi!'
        ])->withInput();
    }
}