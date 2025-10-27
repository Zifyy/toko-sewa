<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\KendaraanController;
use App\Http\Controllers\Admin\HargaController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;

// 🔐 Route Autentikasi Manual
Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Semua route web aplikasi Laravel didefinisikan di sini.
| Kita pisahkan antara route untuk admin dan publik (customer).
|
*/

// 🏠 Halaman Beranda (Publik)
Route::get('/', [HomeController::class, 'index'])->name('home');

// 🚗 Rental (Publik)
Route::get('/rental', [RentalController::class, 'index'])->name('rental.index');
Route::get('/rental/create/{id_kendaraan}', [RentalController::class, 'create'])->name('rental.create');
Route::post('/rental/store', [RentalController::class, 'store'])->name('rental.store');
Route::post('/rental/status/{id}', [RentalController::class, 'updateStatus'])->name('rental.updateStatus');

// 🧑‍💼 Bagian Admin (prefix /admin)
Route::prefix('admin')->group(function () {
    Route::get('/', function () {
        return redirect()->route('kategori.index'); // redirect ke dashboard utama admin
    });

    Route::resource('kategori', KategoriController::class);
    Route::resource('kendaraan', KendaraanController::class);
    Route::resource('harga', HargaController::class);
});
