<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    protected $fillable = [
        'department_id',
        'service_id',
        'fee_plan_id',
        'billing_cycle',
        'start_date',
        'next_due_date',
        'is_active',
    ];

    protected $casts = [
        'start_date'    => 'date',
        'next_due_date' => 'date',
        'is_active'     => 'boolean',
    ];

    // ── Relationships ─────────────────────────────────────────────────────────

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function feePlan()
    {
        return $this->belongsTo(FeePlan::class);
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    /**
     * Advance next_due_date by one billing cycle.
     * Always advances from the current next_due_date, not from today,
     * so late payments don't shift the billing schedule.
     */
    public function advanceDueDate(): void
    {
        $this->next_due_date = $this->nextDateAfter($this->next_due_date);
        $this->save();
    }

    /**
     * Calculate the next due date after a given date based on billing_cycle.
     */
    public function nextDateAfter(Carbon $from): Carbon
    {
        return match ($this->billing_cycle) {
            'Monthly'     => $from->copy()->addMonth(),
            'Quarterly'   => $from->copy()->addMonths(3),
            'Half Yearly' => $from->copy()->addMonths(6),
            'Annually'    => $from->copy()->addYear(),
            default       => $from->copy()->addMonth(),
        };
    }

    /**
     * Create a brand-new subscription from a fee plan.
     * Called automatically on first payment submission.
     * start_date = today, next_due_date = one cycle from today.
     */
    public static function createFromPlan(FeePlan $plan): self
    {
        $today = Carbon::today();

        // Derive billing cycle from the plan name
        $cycle = self::cycleFromPlanName($plan->name);

        $sub = self::create([
            'department_id' => $plan->department_id,
            'service_id'    => $plan->service_id,
            'fee_plan_id'   => $plan->id,
            'billing_cycle' => $cycle,
            'start_date'    => $today,
            'next_due_date' => self::addCycle($today, $cycle),
            'is_active'     => true,
        ]);

        return $sub;
    }

    /**
     * Map plan names to billing cycle labels.
     */
    public static function cycleFromPlanName(string $planName): string
    {
        return match (true) {
            str_contains($planName, 'Quarter')    => 'Quarterly',
            str_contains($planName, 'Half')       => 'Half Yearly',
            str_contains($planName, 'Annual')
                || str_contains($planName, 'Year') => 'Annually',
            default                                => 'Monthly',
        };
    }

    /**
     * Add one billing cycle to a Carbon date.
     */
    public static function addCycle(Carbon $date, string $cycle): Carbon
    {
        return match ($cycle) {
            'Quarterly'   => $date->copy()->addMonths(3),
            'Half Yearly' => $date->copy()->addMonths(6),
            'Annually'    => $date->copy()->addYear(),
            default       => $date->copy()->addMonth(),
        };
    }
}