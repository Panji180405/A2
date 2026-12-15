<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function index()
    {
        return view('login');
    }

    public function authenticate(Request $request)
    {
        $user = User::where(
            'username',
            $request->username
        )->first();

        if (!$user) {
            return redirect('/login')
                ->with(
                    'error',
                    'Username tidak ditemukan'
                );
        }

        if (!Hash::check(
            $request->password,
            $user->password
        )) {
            return redirect('/login')
                ->with(
                    'error',
                    'Password salah'
                );
        }

        session([
            'login' => true,
            'user_id' => $user->id_user,
            'nama' => $user->nama
        ]);

        return redirect('/dashboard');
    }

    public function logout()
    {
        session()->flush();

        return redirect('/login');
    }
    // Menampilkan Form Registrasi Akun Sewa Mobil
    public function register()
    {
        return view('register');
    }

    // Memproses Simpan Akun Baru ke Database
    public function storeRegister(Request $request)
    {
        // Validasi inputan form
        $request->validate([
            'nama'     => 'required|string|max:100',
            'username' => 'required|string|unique:users,username|max:50',
            'email'    => 'required|email|unique:users,email|max:100',
            'password' => 'required|string|min:6',
        ]);

        // Simpan ke database menggunakan model User kamu
        // Password otomatis ter-hash berkat casts di model User.php kamu
        User::create([
            'nama'     => $request->nama,
            'username' => $request->username,
            'email'    => $request->email,
            'password' => $request->password, 
        ]);

        // Berhasil, arahkan ke login dengan pesan sukses
        return redirect('/login')->with('success', 'Akun berhasil dibuat! Silakan masuk.');
    }
}
