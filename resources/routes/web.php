<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/contact', [ContactController::class, 'create'])->name('contact.create');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::get('/repair', [TicketController::class, 'create'])->name('tickets.create');
Route::post('/repair', [TicketController::class, 'store'])->name('tickets.store');
Route::get('/track', [TicketController::class, 'lookup'])->name('tickets.track');
Route::get('/tickets/{reference}', [TicketController::class, 'show'])->name('tickets.show');
