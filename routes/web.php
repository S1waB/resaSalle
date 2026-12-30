<?php

use App\Http\Controllers\PrototypeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PrototypeController::class, 'index'])->name('rooms.index');
Route::get('/reserve', [PrototypeController::class, 'showReserve'])->name('reserve.show');
Route::post('/reserve', [PrototypeController::class, 'storeReservation'])->name('reserve.store');
Route::get('/reservations', [PrototypeController::class, 'reservations'])->name('reservations.index');
Route::post('/reservations/{id}/confirm', [PrototypeController::class, 'confirmArrival'])->name('reservations.confirm');
Route::post('/demo/time', [PrototypeController::class, 'setTimePhase'])->name('demo.time');
Route::post('/demo/no-rooms', [PrototypeController::class, 'toggleNoRooms'])->name('demo.no-rooms');
Route::post('/demo/reset', [PrototypeController::class, 'resetDemo'])->name('demo.reset');
