<?php

use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

// ── Home & static pages ───────────────────────────────────────────────────────
Route::get('/',        [PaymentController::class, 'home'])->name('home');
Route::get('/about',   [PaymentController::class, 'about'])->name('about');
Route::get('/contact', [PaymentController::class, 'contact'])->name('contact');
Route::get('/ofc',     [PaymentController::class, 'ofc'])->name('ofc');
Route::get('/cctv',    [PaymentController::class, 'cctv'])->name('cctv');

// ── Services (info hub) ───────────────────────────────────────────────────────
Route::get('/services', [PaymentController::class, 'servicesList'])->name('services.index');

// ── Departments ───────────────────────────────────────────────────────────────
Route::get('/departments',                                                        [PaymentController::class, 'departmentsList'])->name('departments.index');
Route::get('/departments/{department}',                                           [PaymentController::class, 'departmentStatus'])->name('departments.status');
Route::get('/departments/{department}/services',                                  [PaymentController::class, 'departmentServices'])->name('departments.services');
Route::get('/departments/{department}/services/{service}/plans',                  [PaymentController::class, 'departmentServicePlans'])->name('departments.service.plans');
Route::get('/departments/{department}/services/{service}/status',                 [PaymentController::class, 'departmentServiceStatus'])->name('departments.service.status');

// ── Payment ───────────────────────────────────────────────────────────────────
Route::get('/pay/{plan}', [PaymentController::class, 'pay'])->name('payment.pay');

// ── Admin panel ───────────────────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/',                        [AdminController::class, 'index'])->name('index');
    Route::post('/confirm/{subscription}', [AdminController::class, 'confirm'])->name('confirm');
});