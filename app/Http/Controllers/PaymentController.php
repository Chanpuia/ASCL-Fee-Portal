<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\FeePlan;
use App\Models\PaymentSubmission;
use App\Models\Service;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function home()       { return view('home'); }
    public function about()      { return view('about'); }
    public function contact()    { return view('contact'); }
    public function ofc()        { return view('ofc'); }
    public function cctv()       { return view('cctv'); }

    // ── Services info hub ─────────────────────────────────────────────────────
    public function servicesList()
    {
        $services = Service::where('is_active', true)->orderBy('name')->get();
        return view('services.index', compact('services'));
    }

    // ── Step 1: Departments list ───────────────────────────────────────────────
    public function departmentsList()
    {
        $departments = Department::where('is_active', true)->orderBy('name')->get();
        return view('departments.index', compact('departments'));
    }

    // ── Step 2: Services subscribed by this department ─────────────────────────
    public function departmentServices(Department $department)
    {
        $services = $department->subscribedServices();
        return view('departments.services', compact('department', 'services'));
    }

    // ── Step 3: Fee plans for this department + service ────────────────────────
    public function departmentServicePlans(Department $department, Service $service)
    {
        $plans = FeePlan::where('department_id', $department->id)
                        ->where('service_id', $service->id)
                        ->where('is_active', true)
                        ->get();
        return view('payment.plans', compact('department', 'service', 'plans'));
    }

    // ── Step 4: Payment page ───────────────────────────────────────────────────
    public function pay(FeePlan $plan)
    {
        $upiId  = config('payment.upi_id');
        $qrPath = config('payment.qr_image');
        return view('payment.pay', compact('plan', 'upiId', 'qrPath'));
    }

    // ── Step 5: Submit ─────────────────────────────────────────────────────────
    public function submit(Request $request, FeePlan $plan)
    {
        $validated = $request->validate([
            'payer_name'           => 'required|string|max:100',
            'payer_email'          => 'nullable|email|max:150',
            'payer_phone'          => 'nullable|string|max:15',
            'upi_reference_number' => 'required|string|max:50',
        ]);

        PaymentSubmission::create([
            'fee_plan_id'          => $plan->id,
            'payer_name'           => $validated['payer_name'],
            'payer_email'          => $validated['payer_email'] ?? null,
            'payer_phone'          => $validated['payer_phone'] ?? null,
            'upi_reference_number' => $validated['upi_reference_number'],
            'status'               => 'pending',
        ]);

        return redirect()->route('payment.confirmation');
    }

    // ── Confirmation ───────────────────────────────────────────────────────────
    public function confirmation()
    {
        return view('payment.confirmation');
    }
}