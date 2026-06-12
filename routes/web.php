<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController; // Ensure this is imported

// --- EXISTING PUBLIC ROUTES ---
Route::get('/', function () {
    return view('welcome');
});

Route::get('/shared-movie/{id}', [MovieController::class, 'showShared'])->name('movies.shared');

// --- NEW: ADMIN ROUTES ---
Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AdminController::class, 'login']);

    // Removed the inline closure middleware
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
});

// --- EXISTING AUTH PROTECTED ROUTES ---
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [MovieController::class, 'index'])->name('dashboard');
    Route::post('/movies/generate', [MovieController::class, 'generate'])->name('movies.generate');
    Route::post('/movies/{movie}/toggle-favorite', [MovieController::class, 'toggleFavorite'])->name('movies.toggleFavorite');
    Route::post('/movies/{movie}/toggle-watchlist', [MovieController::class, 'toggleWatchlist'])->name('movies.toggleWatchlist');
    Route::post('/movies/{movie}/increment-share', [MovieController::class, 'incrementShare'])->name('movies.incrementShare');
    Route::delete('/movies/{movie}', [MovieController::class, 'destroy'])->name('movies.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';