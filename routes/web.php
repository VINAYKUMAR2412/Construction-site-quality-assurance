<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FormController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\ConstructionUpdateController;

Route::get('/', function () { return view('editorial.index'); });
Route::view('/form', 'studentform');
Route::post('/submit', [FormController::class, 'submit']);
Route::get('/cinematic', function () { return view('cinematic.index'); });

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes
Route::middleware('auth')->group(function () {
    // Sites
    Route::get('/sites', [SiteController::class, 'index'])->name('sites.index');
    Route::get('/sites/create', [SiteController::class, 'create'])->name('sites.create');
    Route::post('/sites', [SiteController::class, 'store'])->name('sites.store');
    Route::get('/sites/{site}', [SiteController::class, 'show'])->name('sites.show');
    Route::delete('/sites/{site}', [SiteController::class, 'destroy'])->name('sites.destroy');

    // Construction Updates
    Route::get('/construction', [ConstructionUpdateController::class, 'index'])->name('construction.index');
    Route::get('/construction/create', [ConstructionUpdateController::class, 'create'])->name('construction.create');
    Route::post('/construction', [ConstructionUpdateController::class, 'store'])->name('construction.store');
    Route::get('/construction/{constructionUpdate}', [ConstructionUpdateController::class, 'show'])->name('construction.show');
    Route::get('/construction/{constructionUpdate}/edit', [ConstructionUpdateController::class, 'edit'])->name('construction.edit');
    Route::put('/construction/{constructionUpdate}', [ConstructionUpdateController::class, 'update'])->name('construction.update');
    Route::delete('/construction/{constructionUpdate}', [ConstructionUpdateController::class, 'destroy'])->name('construction.destroy');
});