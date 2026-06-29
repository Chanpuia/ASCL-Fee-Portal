<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\FeePlan;
use App\Models\Service;
use App\Models\Subscription;
use App\Services\LateFeeService;

class PaymentController extends Controller
{
    public function __construct(private LateFeeService $lateFeeService) {}

    // ── Static pages ──────────────────────────────────────────────────────────
    public function home()    { return view('home'); }
    public function about()   { return view('about'); }
    public function contact() { return view('contact'); }
    public function ofc()     { return view('ofc'); }
    public function cctv()    { return view('cctv'); }

    // ── Services info hub ─────────────────────────────────────────────────────
    public function servicesList()
    {
        $services = Service::where('is_active', true)->orderBy('name')->get();
        return view('services.index', compact('services'));
    }

    // ── Step 1: Departments list ──────────────────────────────────────────────
    public function departmentsList()
    {
        $departments = Department::where('is_active', true)->orderBy('name')->get();
        return view('departments.index', compact('departments'));
    }

    // ── Department overview (all services) ────────────────────────────────────
    public function departmentStatus(Department $department)
    {
        $subscriptions = Subscription::with(['service.lateFeeConfig', 'feePlan'])
            ->where('department_id', $department->id)
            ->where('is_active', true)
            ->get();

        $subscriptions->each(function ($sub) {
            $sub->lateFeeData = $this->lateFeeService->calculateFromSubscription($sub);
        });

        return view('departments.status', compact('department', 'subscriptions'));
    }

    // ── Step 2: Services subscribed by this department ────────────────────────
    public function departmentServices(Department $department)
    {
        $services = $department->subscribedServices();
        return view('departments.services', compact('department', 'services'));
    }

    // ── Step 3: Fee plans for this department + service ───────────────────────
    public function departmentServicePlans(Department $department, Service $service)
    {
        $plans = FeePlan::where('department_id', $department->id)
                        ->where('service_id', $service->id)
                        ->where('is_active', true)
                        ->get();

        return view('payment.plans', compact('department', 'service', 'plans'));
    }

    // ── Step 4: Payment page (QR + amount, no form) ───────────────────────────
    public function pay(FeePlan $plan)
    {
        $plan->load('department', 'service.lateFeeConfig');

        $upiId   = config('payment.upi_id');
        $qrPath  = config('payment.qr_image');
        $lateFee = $this->lateFeeService->calculate($plan);

        return view('payment.pay', compact('plan', 'upiId', 'qrPath', 'lateFee'));
    }

    // ── Per-service status page (countdown) ───────────────────────────────────
    public function departmentServiceStatus(Department $department, Service $service)
    {
        $subscription = Subscription::with(['service.lateFeeConfig', 'feePlan'])
            ->where('department_id', $department->id)
            ->where('service_id', $service->id)
            ->where('is_active', true)
            ->first();

        $lateFeeData = $subscription
            ? $this->lateFeeService->calculateFromSubscription($subscription)
            : null;

        return view('departments.service-status', compact('department', 'service', 'subscription', 'lateFeeData'));
    }
}