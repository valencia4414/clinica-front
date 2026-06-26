<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ServicioController;

Route::get('/', function () {
    return redirect()->route('servicios.index');
});

Route::resource('servicios', ServicioController::class);
Route::patch('servicios/{servicio}/toggle-estado', [ServicioController::class, 'toggleEstado'])->name('servicios.toggle-estado');
