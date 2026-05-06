<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FolderController;
use App\Http\Controllers\CardController;
use App\Http\Controllers\StudyController;

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// App
Route::middleware('auth')->group(function () {
    Route::get('/', [StudyController::class, 'dashboard'])->name('dashboard');

    // Folders
    Route::resource('folders', FolderController::class);

    // Cards
    Route::prefix('folders/{folder}/cards')->name('folders.cards.')->group(function () {
        Route::get('create', [CardController::class, 'create'])->name('create');
        Route::post('/', [CardController::class, 'store'])->name('store');
        Route::post('/bulk', [CardController::class, 'bulkStore'])->name('bulk');
        Route::get('{card}/edit', [CardController::class, 'edit'])->name('edit');
        Route::put('{card}', [CardController::class, 'update'])->name('update');
        Route::delete('{card}', [CardController::class, 'destroy'])->name('destroy');
    });

    // Study
    Route::prefix('study/{folder}')->name('study.')->group(function () {
        Route::post('start', [StudyController::class, 'start'])->name('start');
        Route::get('card', [StudyController::class, 'card'])->name('card');
        Route::post('review/{card}', [StudyController::class, 'review'])->name('review');
    });
});
