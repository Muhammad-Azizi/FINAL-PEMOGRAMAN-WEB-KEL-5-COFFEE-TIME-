<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CoffeeController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Redirect halaman awal ke daftar coffee
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('coffee.index');
});

/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Protected Routes (Login Required)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    /*
    |----------------------------
    | CRUD Coffee Shop
    |----------------------------
    */
    Route::resource('coffee', CoffeeController::class);

    // Halaman lanjutan (tombol next)
    Route::get('/coffee/{id}/next', [CoffeeController::class, 'next'])
        ->name('coffee.next');

    /*
    |----------------------------
    | PROFILE
    |----------------------------
    */
    // Tampilkan profil
    Route::get('/profile', [ProfileController::class, 'show'])
        ->name('profile.show');

    // Edit profil
    Route::get('/profile/edit', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    // Update profil (PUT & PATCH biar aman)
    Route::match(['put', 'patch'], '/profile/update', [ProfileController::class, 'update'])
    ->name('profile.update');


    // Hapus akun (INI YANG DITAMBAHKAN)
    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Auth routes (Login, Register, Logout)
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';
