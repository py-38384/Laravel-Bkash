<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Payment\BkashController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiteController::class, 'home'])->name('home');

Route::get('/dashboard', [DashboardController::class, 'dashboard'])->middleware(['auth', 'verified'])->name('dashboard');

Route::prefix('bkash/')->name('bkash.')->middleware('auth')->group(function(){
    Route::get('make_payment',[BkashController::class, 'make_payment'])->name('make_payment');
    Route::get('callback',[BkashController::class, 'callback'])->name('callback');
    Route::get('setup',[BkashController::class, 'setup'])->name('setup');
    Route::post('save',[BkashController::class, 'setup_save'])->name('save');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
