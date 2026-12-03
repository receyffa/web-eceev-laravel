
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ProjectController;

Route::get('/', function () {
    return view('pages.home');
})->name('home');

Route::get('/about', [AboutController::class, 'index'])
    ->name('about');

// Halaman daftar project
Route::get('/projek', [ProjectController::class, 'index'])
    ->name('projek');

// Halaman detail project
Route::get('/projek/{id}', [ProjectController::class, 'show'])
    ->name('projek.detail');

// Halaman contact
Route::get('/kontak', [ContactController::class, 'index'])
    ->name('kontak');

// Mengirim pesan contact
Route::post('/kontak', [ContactController::class, 'store'])
    ->name('kontak.kirim');





