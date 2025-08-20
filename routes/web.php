<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AssetController; // Tambahkan ini

Route::get('/', function () {
    return view('welcome');
});

// Grup route yang memerlukan login
Route::middleware(['auth', 'verified'])->group(function () {
    // Arahkan dashboard default ke AssetController
    Route::get('/dashboard', [AssetController::class, 'index'])->name('dashboard');

    // Route untuk halaman spesifik
    Route::get('/vehicles', [AssetController::class, 'vehiclesDashboard'])->name('vehicles.dashboard');
    Route::get('/splicers', [AssetController::class, 'splicersDashboard'])->name('splicers.dashboard');

    // Resourceful route untuk CRUD Aset
    Route::resource('assets', AssetController::class);

    // Route untuk profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
