<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\SekolahController;


//PUBLIC ROUTES (TANPA LOGIN)


Route::get('/', function () {
    return view('public.dashboard');
})->name('public.dashboard');

Route::get('/dashboard', function () {
    return view('public.dashboard');
})->name('public.dashboard');

Route::get('/sekolah', function () {
    return view('public.sekolah');
})->name('public.sekolah');

Route::get('/informasi', function () {
    return view('public.informasi');
})->name('public.informasi');

Route::get('/detail', function () {
    return view('public.detail');
})->name('public.detail');


//ADMIN ROUTES (BREEZE - WAJIB LOGIN)


Route::middleware(['auth'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/profile', [ProfileController::class, 'edit'])
            ->name('profile.edit');

        Route::patch('/profile', [ProfileController::class, 'update'])
            ->name('profile.update');

        Route::delete('/profile', [ProfileController::class, 'destroy'])
            ->name('profile.destroy');

        
        Route::resource('sekolahs', SekolahController::class);
});


//AUTH ROUTES (LOGIN, REGISTER, LOGOUT)

require __DIR__.'/auth.php';
