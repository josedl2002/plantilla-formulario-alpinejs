<?php

declare(strict_types=1);

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\EmpresaPasajeController;
use App\Http\Controllers\ExportarController;
use App\Http\Controllers\ResultadosController;
use App\Http\Controllers\SseController;
use Illuminate\Support\Facades\Route;

Route::get('/', [EmpresaPasajeController::class, 'create'])->name('empresa-pasaje.create');
Route::post('/empresas-pasajes', [EmpresaPasajeController::class, 'store'])->name('empresa-pasaje.store');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/resultados', [ResultadosController::class, 'index'])->name('resultados.index');
    Route::get('/exportar/csv', [ExportarController::class, 'csv'])->name('exportar.csv');
    Route::get('/api/dashboard/sse', [SseController::class, 'sse'])->name('dashboard.sse');
});
