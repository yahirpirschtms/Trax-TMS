<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BillingBlockController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

// Auth routes
Route::get('/login',  [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout',[LoginController::class, 'logout'])->name('logout');

// Protected routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Billing Block – Trax Plano
    Route::get('/billing-block',           [BillingBlockController::class, 'index'])->name('billing-block.index');
    Route::post('/billing-block/process',  [BillingBlockController::class, 'processApi'])->name('billing-block.process-api');
    Route::post('/billing-block/export',   [BillingBlockController::class, 'export'])->name('billing-block.export');
    Route::get('/billing-block/zip-search', [BillingBlockController::class, 'zipSearch'])->name('billing-block.zip-search');
    Route::get('/billing-block/zip-lookup', [BillingBlockController::class, 'zipLookup'])->name('billing-block.zip-lookup');
});
