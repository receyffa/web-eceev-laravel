
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\Admin\PortofolioController;

// Halaman Home
Route::get('/', function () {
    return view('pages.home');
})->name('home');

// Halaman About
Route::get('/about', [AboutController::class, 'index'])
    ->name('about');

// Halaman daftar project
Route::get('/projek', [ProjectController::class, 'index'])
    ->name('projek');

// Halaman detail project
Route::get('/projek/{id}', [ProjectController::class, 'show'])
    ->name('projek.detail');

// Halaman Contact
Route::get('/kontak', [ContactController::class, 'index'])
    ->name('kontak');

// Mengirim pesan contact
Route::post('/kontak', [ContactController::class, 'store'])
    ->name('kontak.kirim');

// Dashboard Breeze
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Route yang hanya bisa diakses setelah login
Route::middleware('auth')->group(function () {

    // Profile Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // CRUD Portofolio Admin
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('portofolio', PortofolioController::class)
            ->except(['show']);
    });

});

// Authentication Breeze
require __DIR__.'/auth.php';



