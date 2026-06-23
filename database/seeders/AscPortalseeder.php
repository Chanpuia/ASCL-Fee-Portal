<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\FeePlan;
use App\Models\Service;
use Illuminate\Database\Seeder;

class AscPortalSeeder extends Seeder
{
    public function run(): void
    {
        // ── Services (from services.html) ─────────────────────────────────────
        $servicesData = [
            [
                'name'          => 'Optic Fibre Cable',
                'base_amount'   => 500.00,
                'billing_cycle' => 'Month',
                'plans' => [
                    ['name' => 'Monthly Subscription', 'amount' => 500.00,    'description' => 'OFC monthly rental fee'],
                    ['name' => 'Annual Subscription',  'amount' => 5500.00,   'description' => 'OFC annual rental fee (save ₹500)'],
                ],
            ],
            [
                'name'          => 'Variable Message Display',
                'base_amount'   => 5000.00,
                'billing_cycle' => 'Month',
                'plans' => [
                    ['name' => 'Monthly Subscription', 'amount' => 5000.00,  'description' => 'VMD monthly usage fee'],
                    ['name' => 'Annual Subscription',  'amount' => 55000.00, 'description' => 'VMD annual usage fee (save ₹5000)'],
                ],
            ],
            [
                'name'          => 'ICCC Server',
                'base_amount'   => 100000.00,
                'billing_cycle' => 'Year',
                'plans' => [
                    ['name' => 'Annual Subscription', 'amount' => 100000.00, 'description' => 'ICCC server annual hosting fee'],
                ],
            ],
        ];

        foreach ($servicesData as $sData) {
            $service = Service::create([
                'name'          => $sData['name'],
                'base_amount'   => $sData['base_amount'],
                'billing_cycle' => $sData['billing_cycle'],
            ]);
            foreach ($sData['plans'] as $plan) {
                $service->feePlans()->create($plan);
            }
        }

        // ── Departments (from departments.html) ───────────────────────────────
        $departmentsData = [
            [
                'name'  => 'Higher & Technical Education',
                'plans' => [
                    ['name' => 'Annual Fee',       'amount' => 5000.00, 'description' => null],
                    ['name' => 'Registration Fee', 'amount' => 500.00,  'description' => null],
                ],
            ],
            [
                'name'  => 'District Education Office',
                'plans' => [
                    ['name' => 'Annual Fee',       'amount' => 5000.00, 'description' => null],
                    ['name' => 'Registration Fee', 'amount' => 500.00,  'description' => null],
                ],
            ],
            [
                'name'  => 'Central Library',
                'plans' => [
                    ['name' => 'Annual Membership', 'amount' => 1200.00, 'description' => null],
                    ['name' => 'Monthly Membership', 'amount' => 120.00, 'description' => null],
                ],
            ],
        ];

        foreach ($departmentsData as $dData) {
            $dept = Department::create(['name' => $dData['name']]);
            foreach ($dData['plans'] as $plan) {
                $dept->feePlans()->create($plan);
            }
        }
    }
}