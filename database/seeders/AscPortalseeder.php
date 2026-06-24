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
        // ── Services ──────────────────────────────────────────────────────────
        $ofc  = Service::create(['name' => 'Optic Fibre Cable',       'base_amount' => 500.00,    'billing_cycle' => 'Month']);
        $vmd  = Service::create(['name' => 'Variable Message Display', 'base_amount' => 5000.00,   'billing_cycle' => 'Month']);
        $iccc = Service::create(['name' => 'ICCC Server',              'base_amount' => 100000.00, 'billing_cycle' => 'Year']);

        // ── OFC plans template (reused per department) ────────────────────────
        $ofcPlans = [
            ['name' => 'Monthly',     'amount' => 500.00,  'description' => 'OFC monthly rental fee'],
            ['name' => 'Quarterly',   'amount' => 1500.00, 'description' => 'OFC quarterly rental fee'],
            ['name' => 'Half Yearly', 'amount' => 2750.00, 'description' => 'OFC half yearly rental fee'],
            ['name' => 'Annually',    'amount' => 5500.00, 'description' => 'OFC annual rental fee'],
        ];

        $vmdPlans = [
            ['name' => 'Monthly',  'amount' => 5000.00,  'description' => 'VMD monthly usage fee'],
            ['name' => 'Annually', 'amount' => 55000.00, 'description' => 'VMD annual usage fee'],
             ['name' => 'Quarterly',   'amount' => 1500.00, 'description' => 'VMD quarterly rental fee'],
            ['name' => 'Half Yearly', 'amount' => 2750.00, 'description' => 'VMD half yearly rental fee'],
        ];

        $icccPlans = [
            ['name' => 'Monthly',  'amount' => 5000.00,  'description' => 'VMD monthly usage fee'],
            ['name' => 'Annually', 'amount' => 100000.00, 'description' => 'ICCC server annual hosting fee'],
             ['name' => 'Quarterly',   'amount' => 1500.00, 'description' => 'ICCC quarterly rental fee'],
            ['name' => 'Half Yearly', 'amount' => 2750.00, 'description' => 'ICCC half yearly rental fee'],
        ];

        // ── Departments + subscribed services ─────────────────────────────────
        // Higher & Technical Education — subscribes to OFC and VMD
        $higher = Department::create(['name' => 'Higher & Technical Education']);
        foreach ($ofcPlans as $p)  FeePlan::create(array_merge($p, ['department_id' => $higher->id, 'service_id' => $ofc->id]));
        foreach ($vmdPlans as $p)  FeePlan::create(array_merge($p, ['department_id' => $higher->id, 'service_id' => $vmd->id]));

        // District Education Office — subscribes to OFC
        $deo = Department::create(['name' => 'District Education Office']);
        foreach ($ofcPlans as $p)  FeePlan::create(array_merge($p, ['department_id' => $deo->id, 'service_id' => $ofc->id]));

        // Central Library — subscribes to OFC and ICCC
        $library = Department::create(['name' => 'Central Library']);
        foreach ($ofcPlans  as $p) FeePlan::create(array_merge($p, ['department_id' => $library->id, 'service_id' => $ofc->id]));
        foreach ($icccPlans as $p) FeePlan::create(array_merge($p, ['department_id' => $library->id, 'service_id' => $iccc->id]));

        // DHI — subscribes to OFC
        $dhi = Department::create(['name' => 'DHI']);
        foreach ($ofcPlans as $p)  FeePlan::create(array_merge($p, ['department_id' => $dhi->id, 'service_id' => $ofc->id]));
    }
}