<?php

use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

// ── Home & static pages ───────────────────────────────────────────────────────
Route::get('/',        [PaymentController::class, 'home'])->name('home');
Route::get('/about',   [PaymentController::class, 'about'])->name('about');
Route::get('/contact', [PaymentController::class, 'contact'])->name('contact');
Route::get('/ofc',     [PaymentController::class, 'ofc'])->name('ofc');
Route::get('/cctv',    [PaymentController::class, 'cctv'])->name('cctv');

// ── Services (info hub) ───────────────────────────────────────────────────────
Route::get('/services', [PaymentController::class, 'servicesList'])->name('services.index');

// ── Payment flow ──────────────────────────────────────────────────────────────
// Step 1: departments list
Route::get('/departments', [PaymentController::class, 'departmentsList'])->name('departments.index');

// Step 2: services subscribed by a department
Route::get('/departments/{department}/services', [PaymentController::class, 'departmentServices'])->name('departments.services');

// Step 3: fee plans for a department + service combo
Route::get('/departments/{department}/services/{service}/plans', [PaymentController::class, 'departmentServicePlans'])->name('departments.service.plans');

// Step 4 & 5: pay and submit
Route::get( '/pay/{plan}',        [PaymentController::class, 'pay'])->name('payment.pay');
Route::post('/pay/{plan}/submit', [PaymentController::class, 'submit'])->name('payment.submit');
Route::get( '/pay/confirmation',  [PaymentController::class, 'confirmation'])->name('payment.confirmation');