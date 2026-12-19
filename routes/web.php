<?php

use App\Http\Controllers\CajaController;
use App\Http\Controllers\ImpersonationController;
use App\Http\Controllers\MediaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/negocio');
});

Route::get('/media/businesses/{business}/logo', [MediaController::class, 'businessLogo'])
    ->name('media.business-logo');

Route::post('/impersonation/stop', [ImpersonationController::class, 'stop'])
    ->middleware(['web', 'auth'])
    ->name('impersonation.stop');

// Collaborator PIN access (cashiers)
Route::middleware('guest')->group(function () {
    Route::get('/caja', [CajaController::class, 'index'])->name('caja.index');
    Route::post('/caja', [CajaController::class, 'find'])->name('caja.find');
    Route::get('/caja/{code}', [CajaController::class, 'show'])->name('caja.show');
    Route::post('/caja/{code}', [CajaController::class, 'login'])
        ->middleware('throttle:20,1')
        ->name('caja.login');
});
