<?php

declare(strict_types=1);

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ExportarController;
use App\Http\Controllers\ResultadosController;
use App\Http\Controllers\SseController;
use App\Http\Controllers\TransportDiagnosticFormController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TransportDiagnosticFormController::class, 'create'])->name('diagnostic.create');
Route::post('/diagnostico', [TransportDiagnosticFormController::class, 'store'])->name('diagnostic.store');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/resultados', [ResultadosController::class, 'index'])->name('resultados.index');
    Route::get('/exportar/csv', [ExportarController::class, 'csv'])->name('exportar.csv');
    Route::get('/api/dashboard/poll', [SseController::class, 'poll'])->name('dashboard.poll');
});
