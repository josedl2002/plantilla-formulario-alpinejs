<?php

declare(strict_types=1);

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\EmpresaPasajeController;
use App\Http\Controllers\ExportarController;
use App\Http\Controllers\ResultadosController;
use Illuminate\Support\Facades\Route;

Route::get('/', [EmpresaPasajeController::class, 'create'])->name('empresa-pasaje.create');
Route::post('/empresas-pasajes', [EmpresaPasajeController::class, 'store'])->name('empresa-pasaje.store');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/resultados', [ResultadosController::class, 'index'])->name('resultados.index');
    Route::get('/exportar/excel', [ExportarController::class, 'excel'])->name('exportar.excel');
});
