<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GameController;
use App\Http\Controllers\ReviewController;

Route::get('/', function () {
    return view('home');
});

// Routes pour les jeux vidéo
Route::prefix('games')->name('games.')->group(function () {
    Route::get('/', [GameController::class, 'index'])->name('index');
    Route::get('/featured', [GameController::class, 'featured'])->name('featured');
    Route::get('/{game}', [GameController::class, 'show'])->name('show');
    Route::get('/genre/{genre}', [GameController::class, 'byGenre'])->name('by-genre');
    Route::get('/platform/{platform}', [GameController::class, 'byPlatform'])->name('by-platform');
});

// Routes pour les avis (nécessite authentification)
Route::middleware('auth')->group(function () {
    Route::post('/games/{game}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
});
