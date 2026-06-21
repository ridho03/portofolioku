<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Publik
|--------------------------------------------------------------------------
*/

Route::view('/', 'welcome')->name('home');

/*
|--------------------------------------------------------------------------
| Pengalihan Dashboard Setelah Login
|--------------------------------------------------------------------------
|
| Starter kit mengarahkan pengguna ke route bernama "dashboard".
| Route ini kemudian mengarahkan administrator ke dashboard admin.
|
*/

Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})
    ->middleware('auth')
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| Halaman Administrator
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::view('/dashboard', 'admin.dashboard')
            ->name('dashboard');
    });

/*
|--------------------------------------------------------------------------
| Pengaturan Akun Bawaan Starter Kit
|--------------------------------------------------------------------------
*/

require __DIR__.'/settings.php';