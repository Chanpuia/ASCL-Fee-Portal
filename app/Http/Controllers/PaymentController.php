<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\FeePlan;
use App\Models\PaymentSubmission;
use App\Models\Service;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    // ── Home ──────────────────────────────────────────────────────────────────

    public function home()
    {
        return view('home');
    }

    // ── About ─────────────────────────────────────────────────────────────────

    public function about()
    {
        return view('about');
    }

    // ── Contact page ──────────────────────────────────────────────────────────

    public function contact()
    {
        return view('contact');
    }

    // ── OFC info page ─────────────────────────────────────────────────────────

    public function ofc()
    {
        return view('ofc');
    }

    // ── CCTV surveillance info page ───────────────────────────────────────────

    public function cctv()
    {
        return view('cctv');
    }

    // ── Services list ─────────────────────────────────────────────────────────

    public function servicesList()
    {
        $services = Service::where('is_active', true)->orderBy('name')->get();
        return view('services.index', compact('services'));
    }

    // ── Departments list ──────────────────────────────────────────────────────

    public function departmentsList()
    {
        $departments = Department::where('is_active', true)->orderBy('name')->get();
        return view('departments.index', compact('departments'));
    }

    // ── Fee plans for a department ────────────────────────────────────────────

    public function departmentPlans(Department $department)
    {
        $plans  = $department->feePlans()->where('is_active', true)->get();
        $entity = $department;
        return view('payment.plans', compact('plans', 'entity'));
    }


    // ── Payment page ──────────────────────────────────────────────────────────

    public function pay(FeePlan $plan)
    {
        $upiId  = config('payment.upi_id');
        $qrPath = config('payment.qr_image');
        return view('payment.pay', compact('plan', 'upiId', 'qrPath'));
    }

    // ── Submit payment ────────────────────────────────────────────────────────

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

    // ── Confirmation ──────────────────────────────────────────────────────────

    public function confirmation()
    {
        return view('payment.confirmation');
    }
}