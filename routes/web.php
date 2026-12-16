<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\eventController;
use App\Http\Controllers\StatisticsController;
use App\Http\Controllers\AttendanceController;

// Admin Login/Log-out routes and Authentaication.
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate'])->name('authenticate');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin middleware, controlling auth and navigation.
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('events', eventController::class);
    Route::get('attendance/tag/{ticket}', [AttendanceController::class, 'tag'])->name('attendance.tag');
    Route::resource('attendance', AttendanceController::class);
    Route::post('attendance/check', [ AttendanceController::class, 'check'])->name('attendance.check');
    Route::get('/statistics', [StatisticsController::class, 'show'])->name('statistics');
});


//Naviagetion routes.
Route::get('/', [eventController::class, 'publicIndex'])->name('home');

Route::get('/committee', function () {
    return view('committe');
})->name('committee');

Route::get('/thematic', function () {
    return view('thematic');
})->name('thematic');

Route::get('/program', function () {
    return view('program');
})->name('program');

Route::get('/sponsors', function () {
    return view('collaboration');
})->name('sponsors');

Route::get('/visa', function () {
    return view('visa');
})->name('visa');

Route::get('/hotels', function () {
    return view('hostels');
})->name('hotels');

Route::get('/wall', function () {
    return view('wall');
})->name('wall');

Route::get('/conference2026', function () {
    return view('welcome');
})->name('conference2026');

Route::get('/speech', function () {
    return view('speech');
})->name('speech');

Route::get('/gallery', function () {
    return view('gallery');
})->name('gallery');


//Critical Ticket and Payment routes:
Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
Route::get('/ticket/create', [TicketController::class, 'create'])->name('tickets.create');
Route::post('/ticket/store', [TicketController::class, 'store'])->name('tickets.store');
Route::get('/ticket/payment-status/{checkoutRequestId}', [TicketController::class, 'paymentStatus']);
Route::post('/ticket/payment/callback', [TicketController::class, 'callback'])->name('tickets.callback');
Route::get('/ticket/{ticket}', [TicketController::class, 'show'])->name('tickets.show');

