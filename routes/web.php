<?php

use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

// ── Home & static pages ───────────────────────────────────────────────────────
Route::get('/',       [PaymentController::class, 'home'])->name('home');
Route::get('/about',   [PaymentController::class, 'about'])->name('about');
Route::get('/contact', [PaymentController::class, 'contact'])->name('contact');
Route::get('/ofc',    [PaymentController::class, 'ofc'])->name('ofc');
Route::get('/cctv',   [PaymentController::class, 'cctv'])->name('cctv');

// ── Services ──────────────────────────────────────────────────────────────────
Route::get('/services', [PaymentController::class, 'servicesList'])->name('services.index');

// ── Departments ───────────────────────────────────────────────────────────────
Route::get('/departments',               [PaymentController::class, 'departmentsList'])->name('departments.index');
Route::get('/departments/{department}',  [PaymentController::class, 'departmentPlans'])->name('departments.plans');

// ── Payment (shared for both services and departments) ────────────────────────
Route::get( '/pay/{plan}',         [PaymentController::class, 'pay'])->name('payment.pay');
Route::post('/pay/{plan}/submit',  [PaymentController::class, 'submit'])->name('payment.submit');
Route::get( '/pay/confirmation',   [PaymentController::class, 'confirmation'])->name('payment.confirmation');

// NOTE: The route for payment.plans is called from both departments and services.
// The plans views use route('payment.pay', $plan) to go to the shared pay page.
// The back-link in plans.blade.php uses url()->previous() which handles both cases.