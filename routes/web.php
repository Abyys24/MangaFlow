<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MangaController; 
use App\Http\Controllers\BookmarkController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. BAGIAN PUBLIC (Bisa diakses siapa saja)

// Halaman Depan: Menampilkan list manga (bukan halaman welcome laravel lagi)
Route::get('/', [MangaController::class, 'index'])->name('home');

// Baca Manga & Detail
Route::get('/manga/{id}', [MangaController::class, 'show'])->name('manga.show');
Route::get('/read/{chapter}', [MangaController::class, 'read'])->name('manga.read');

// API Search (untuk fitur Live Search)
Route::get('/search/suggestions', [MangaController::class, 'suggestions'])->name('search.suggestions');


// 2. BAGIAN AUTH (Harus Login dulu)

Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard: Menggunakan BookmarkController agar variabel $bookmarks terkirim
    Route::get('/dashboard', [BookmarkController::class, 'index'])->name('dashboard');
    
    // Tombol Save/Unsave Bookmark
    Route::post('/bookmark/toggle', [BookmarkController::class, 'toggle'])->name('bookmark.toggle');
});

// Route Profile Bawaan Breeze
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// 3. LOAD AUTH ROUTE (Login, Register, Logout)
// Ini memanggil file auth.php yang Anda kirim tadi
require __DIR__.'/auth.php';