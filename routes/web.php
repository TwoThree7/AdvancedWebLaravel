<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FilmController;
use App\Http\Controllers\DartsController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;


use App\Http\Controllers\CertificateController;

// Route::get('/', [FilmController::class, 'index']);
Route::get('/', [DartsController::class, 'index']);

Route::get('/game', [DartsController::class, 'game'])->middleware('auth');
Route::post('/game/data', [GameController::class, 'store'])->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::patch('/profile', [ProfileController::class, 'update']);
    Route::delete('/profile', [ProfileController::class, 'destroy']);
});

// Route::get('/login', [DartsController::class, 'login']);
Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

Route::get('/register', [DartsController::class, 'register']);
Route::post('/register', [AuthController::class, 'register']);


Route::get('/about', function () {
    return "About the amazing app";
});
