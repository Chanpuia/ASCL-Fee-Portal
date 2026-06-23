<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\FeePlan;

class FeeController extends Controller
{
    public function departmentPlans($id)
    {
        $plans = FeePlan::where('department_id', $id)->get();

        return view('fees.plans', compact('plans'));
    }

    public function servicePlans($id)
    {
        $plans = FeePlan::where('service_id', $id)->get();

        return view('fees.plans', compact('plans'));
    }
}