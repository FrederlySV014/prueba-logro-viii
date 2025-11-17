<?php

use App\Http\Controllers\DenunciaController;
use Illuminate\Support\Facades\Route;

// Home → Lista principal
Route::get('/', [DenunciaController::class, 'index'])->name('home');

// CRUD serán modales
Route::get('denuncias', [DenunciaController::class, 'index'])->name('denuncias.index');
Route::post('denuncias', [DenunciaController::class, 'store'])->name('denuncias.store');
Route::put('denuncias/{id}', [DenunciaController::class, 'update'])->name('denuncias.update');
Route::delete('denuncias/{id}', [DenunciaController::class, 'destroy'])->name('denuncias.destroy');
