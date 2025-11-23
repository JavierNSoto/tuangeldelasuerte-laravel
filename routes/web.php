<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;
use App\Http\Controllers\OrderController;

// HOME = evento principal
Route::get('/', [EventController::class, 'home'])->name('home');

// Listado de eventos (si tienes más de uno)
Route::get('/events', [EventController::class, 'index']);
Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');

// Checkout: formulario para ese evento
Route::get('/events/{event}/comprar', [OrderController::class, 'create'])->name('orders.create');
Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');

// Admin
Route::get('/admin/orders', [OrderController::class, 'index'])->name('orders.index');
Route::post('/orders/{order}/approve', [OrderController::class, 'approve'])->name('orders.approve');
