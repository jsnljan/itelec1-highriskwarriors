<?php

use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\TicketController as AdminTicketController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ServiceApiController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

// Public pages
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/contact', [ContactController::class, 'create'])->name('contact.create');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Repair tickets (M4)
Route::get('/repair', [TicketController::class, 'create'])->name('tickets.create');
Route::post('/repair', [TicketController::class, 'store'])->name('tickets.store');
Route::get('/track', [TicketController::class, 'lookup'])->name('tickets.track');
Route::get('/tickets/{reference}', [TicketController::class, 'show'])->name('tickets.show');

// Web service (M5): JSON endpoint
Route::get('/api/services', [ServiceApiController::class, 'index'])->name('api.services');

// Management pages (M5)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/', '/admin/services');
    Route::resource('services', AdminServiceController::class)->except('show');
    Route::get('/tickets', [AdminTicketController::class, 'index'])->name('tickets.index');
    Route::patch('/tickets/{ticket}/status', [AdminTicketController::class, 'updateStatus'])->name('tickets.status');
});
