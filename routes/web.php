<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MobilController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PenyewanController; // <--- 1. SEKARANG SUDAH DI-IMPORT DENGAN AMAN!

// ==========================================
// 1. RUTE UTAMA & PUBLIK (Bisa diakses tanpa login)
// ==========================================

Route::get('/', function () {
    return redirect('/login');
});

// Rute Autentikasi & Registrasi
Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'authenticate']);
Route::get('/register', [LoginController::class, 'register']);
Route::post('/register', [LoginController::class, 'storeRegister']);
Route::get('/logout', [LoginController::class, 'logout']);


// ==========================================
// 2. RUTE TERPROTEKSI (Wajib Lewat Session)
// ==========================================

Route::middleware([])->group(function () {
    
    // Halaman Dashboard Utama Admin Rental Mobil 
    Route::get('/dashboard', function () {
        if (!session('login')) {
            return redirect('/login')->with('error', 'Akses ditolak! Silakan masuk terlebih dahulu.');
        }
        return view('dashboard');
    })->name('home');

    // RUTE CRUD KELOLA MOBIL
    Route::get('/mobil', [MobilController::class, 'index']);
    Route::get('/mobil/tambah', [MobilController::class, 'create']);
    Route::post('/mobil/simpan', [MobilController::class, 'store']);
    Route::get('/mobil/edit/{id}', [MobilController::class, 'edit']);
    Route::post('/mobil/update/{id}', [MobilController::class, 'update']);
    Route::get('/mobil/hapus/{id}', [MobilController::class, 'destroy']);

    // RUTE CRUD KELOLA PELANGGAN
    Route::get('/pelanggan', [PelangganController::class, 'index']);
    Route::get('/pelanggan/tambah', [PelangganController::class, 'create']);
    Route::post('/pelanggan/simpan', [PelangganController::class, 'store']);
    Route::get('/pelanggan/edit/{id}', [PelangganController::class, 'edit']);
    Route::post('/pelanggan/update/{id}', [PelangganController::class, 'update']);
    Route::get('/pelanggan/hapus/{id}', [PelangganController::class, 'destroy']);

    // RUTE CRUD KELOLA PENYEWAAN / TRANSAKSI (BARU DAN SUDAH AKTIF)
    Route::get('/penyewan', [PenyewanController::class, 'index']);
    Route::get('/penyewan/tambah', [PenyewanController::class, 'create']);
    Route::post('/penyewan/simpan', [PenyewanController::class, 'store']);
    Route::get('/penyewan/selesai/{id}', [PenyewanController::class, 'selesai']);
    Route::get('/penyewan/hapus/{id}', [PenyewanController::class, 'destroy']);

});