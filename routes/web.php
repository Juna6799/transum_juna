<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PaymentController;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

//login
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'login'])->middleware('guest');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

//register
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register')->middleware('guest');
Route::post('/register', [RegisterController::class, 'register'])->middleware('guest');


Route::middleware('auth')->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/tickets', [TicketController::class, 'index'])->name('tickets');

    //profile
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::post('/profile/language', [ProfileController::class, 'updateLanguage'])->name('profile.language');

    //payment
    Route::get('/payment/{ticket}', [PaymentController::class, 'show'])->name('payment.show');
    Route::get('/payment/{ticket}/method', [PaymentController::class, 'selectMethod'])->name('payment.method');
    Route::post('/payment/{ticket}/process', [PaymentController::class, 'process'])->name('payment.process');
    Route::get('/payment/success/{payment}', [PaymentController::class, 'success'])->name('payment.success');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\AdminController::class, 'dashboard'])->name('dashboard');
    Route::resource('/tickets', App\Http\Controllers\Admin\TicketController::class)->except(['show']);
    Route::get('/orders', [App\Http\Controllers\Admin\OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{payment}/edit', [App\Http\Controllers\Admin\OrderController::class, 'edit'])->name('orders.edit');
    Route::put('/orders/{payment}', [App\Http\Controllers\Admin\OrderController::class, 'update'])->name('orders.update');
    Route::get('/sales', [App\Http\Controllers\Admin\OrderController::class, 'sales'])->name('sales.index');
});