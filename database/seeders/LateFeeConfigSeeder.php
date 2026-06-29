<?php

namespace Database\Seeders;

use App\Models\LateFeeConfig;
use App\Models\Service;
use Illuminate\Database\Seeder;

class LateFeeConfigSeeder extends Seeder
{
    /**
     * ┌─────────────────────────────────────────────────────────┐
     * │              EDIT LATE FEE VALUES HERE                  │
     * │  Keys must match the service name in your services table │
     * └─────────────────────────────────────────────────────────┘
     *
     *  grace_period_days  — days after due date before penalty starts
     *  flat_penalty       — one-time charge on day 1 of overdue (₹)
     *  daily_rate         — per-day charge from day 2 onwards (₹)
     *  max_late_fee       — hard cap on total late fee; 0 = no cap (₹)
     */
    private array $config = [
        'Optic Fibre Cable' => [
            'grace_period_days' => 10,
            'flat_penalty'      => 100.00,
            'daily_rate'        => 10.00,
            'max_late_fee'      => 0,
        ],
        'Variable Message Display' => [
            'grace_period_days' => 10,
            'flat_penalty'      => 500.00,
            'daily_rate'        => 50.00,
            'max_late_fee'      => 0,
        ],
        'ICCC Server' => [
            'grace_period_days' => 15,
            'flat_penalty'      => 2000.00,
            'daily_rate'        => 200.00,
            'max_late_fee'      => 10000.00,
        ],
    ];

    public function run(): void
    {
        foreach ($this->config as $serviceName => $values) {
            $service = Service::where('name', $serviceName)->first();

            if (! $service) {
                $this->command->warn("Service not found: {$serviceName} — skipped.");
                continue;
            }

            LateFeeConfig::updateOrCreate(
                ['service_id' => $service->id],
                array_merge($values, ['is_active' => true])
            );

            $this->command->info("Config saved for: {$serviceName}");
        }
    }
}