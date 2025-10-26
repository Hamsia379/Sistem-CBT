<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return redirect()->route('login');
});

// Auth
Route::get('/register', [AuthController::class,'showRegister'])->name('register');
Route::post('/register', [AuthController::class,'register'])->name('register.store');

Route::get('/login', [AuthController::class,'showLogin'])->name('login');
Route::post('/login', [AuthController::class,'login'])->name('login.attempt');

Route::post('/logout', [AuthController::class,'logout'])->name('logout');

// Dashboards (protected)
Route::middleware(['auth','role:admin'])->group(function(){
    Route::get('/admin', function() {
        return view('dashboards.admin');
    })->name('admin.dashboard');
});

Route::middleware(['auth','role:guru'])->group(function(){
    Route::get('/guru', function() {
        return view('dashboards.guru');
    })->name('guru.dashboard');
});

Route::middleware(['auth','role:siswa'])->group(function(){
    Route::get('/siswa', function() {
        return view('dashboards.siswa');
    })->name('siswa.dashboard');
});
