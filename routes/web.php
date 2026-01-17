<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;

Route::post('/registro', [AuthController::class, 'register'])->name('registro.usuario');

Route::get('/', function () {
    return view('home');
});

Route::get('/rutas-formacion', function () {
    return view('rutas');
});

Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// routes/web.php
Route::get('/dashboard', function () {
    return view('dashboard'); // Asegúrate de tener un archivo dashboard.blade.php
})->middleware(['auth']);