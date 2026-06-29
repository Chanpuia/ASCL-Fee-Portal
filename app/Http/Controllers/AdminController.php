<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Subscription;
use App\Services\LateFeeService;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function __construct(private LateFeeService $lateFeeService) {}

    public function index()
    {
       $subscriptions = Subscription::with(['department', 'service.lateFeeConfig', 'feePlan'])
         ->orderBy('department_id')
         ->get();
        $subscriptions->each(function ($sub) {
            if ($sub->is_active && $sub->feePlan) {
                $sub->lateFeeData = $this->lateFeeService->calculateFromSubscription($sub);
            } else {
                $sub->lateFeeData = null;
            }
        });

        return view('admin.index', compact('subscriptions'));
    }

    public function confirm(Request $request, Subscription $subscription)
    {
        $subscription->advanceDueDate();

        return redirect()->route('admin.index')
                         ->with('success',
                             $subscription->department->name . ' — ' .
                             $subscription->service->name .
                             ' marked as paid. Next due date advanced.');
    }
}