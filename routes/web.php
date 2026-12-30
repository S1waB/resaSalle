<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PrototypeController;
use Illuminate\Support\Facades\Route;

// Page d'accueil & Authentification
Route::get('/', [AuthController::class, 'home'])->name('home.index');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Gestion des utilisateurs & Journal des actions (Responsable uniquement)
Route::get('/admin/users', [AuthController::class, 'usersIndex'])->name('admin.users');
Route::post('/admin/users/{id}/role', [AuthController::class, 'updateUserRole'])->name('admin.users.role');
Route::get('/admin/logs', [AuthController::class, 'logsIndex'])->name('admin.logs');

// Prototype Sprint 1 : Salles, Réservations, Confirmation
Route::get('/rooms', [PrototypeController::class, 'index'])->name('rooms.index');
Route::get('/reserve', [PrototypeController::class, 'showReserve'])->name('reserve.show');
Route::post('/reserve', [PrototypeController::class, 'storeReservation'])->name('reserve.store');
Route::get('/reservations', [PrototypeController::class, 'reservations'])->name('reservations.index');
Route::post('/reservations/{id}/confirm', [PrototypeController::class, 'confirmArrival'])->name('reservations.confirm');
Route::post('/demo/time', [PrototypeController::class, 'setTimePhase'])->name('demo.time');
Route::post('/demo/no-rooms', [PrototypeController::class, 'toggleNoRooms'])->name('demo.no-rooms');
Route::post('/demo/reset', [PrototypeController::class, 'resetDemo'])->name('demo.reset');
