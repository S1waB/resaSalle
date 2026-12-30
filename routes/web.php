<?php

use App\Http\Controllers\PrototypeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PrototypeController::class, 'index'])->name('rooms.index');
Route::post('/demo/no-rooms', [PrototypeController::class, 'toggleNoRooms'])->name('demo.no-rooms');
Route::post('/demo/reset', [PrototypeController::class, 'resetDemo'])->name('demo.reset');
