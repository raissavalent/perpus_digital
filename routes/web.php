<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PeminjamController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Ini route utama aplikasi perpustakaan.
|
*/

// Halaman awal diarahkan ke daftar buku
Route::get('/', function () {
    return redirect()->route('buku.index');
});

// Resource route untuk CRUD Buku
Route::resource('buku', BukuController::class);

// Resource route untuk CRUD Peminjam
Route::resource('peminjam', PeminjamController::class);