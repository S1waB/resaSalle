<?php

use App\Http\Controllers\PrototypeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PrototypeController::class, 'index'])->name('rooms.index');
Route::get('/reserve', [PrototypeController::class, 'showReserve'])->name('reserve.show');
Route::post('/reserve', [PrototypeController::class, 'storeReservation'])->name('reserve.store');
Route::post('/demo/no-rooms', [PrototypeController::class, 'toggleNoRooms'])->name('demo.no-rooms');
Route::post('/demo/reset', [PrototypeController::class, 'resetDemo'])->name('demo.reset');
