<?php

namespace App\Services;

use App\Models\FeePlan;
use App\Models\LateFeeConfig;
use App\Models\Subscription;
use Carbon\Carbon;

class LateFeeService
{
    /**
     * Given a fee plan, look up its active subscription and calculate
     * any late fee based on next_due_date vs today.
     *
     * Returns an array with everything the view needs.
     * If no subscription or no late fee config exists, late fee is zero
     * and the view just shows the base amount as normal.
     */
    public function calculate(FeePlan $plan): array
    {
        $base = (float) $plan->amount;

        // Look up active subscription for this dept+service combo
        $subscription = Subscription::where('department_id', $plan->department_id)
                                    ->where('service_id', $plan->service_id)
                                    ->where('is_active', true)
                                    ->first();

        // No subscription yet — first payment, no late fee
        if (! $subscription) {
            return $this->noLateFee($base, null, null);
        }

        $dueDate = $subscription->next_due_date;
        $config  = LateFeeConfig::where('service_id', $plan->service_id)
                                ->where('is_active', true)
                                ->first();

        // Subscription exists but no late fee config for this service
        if (! $config) {
            return $this->noLateFee($base, $dueDate, $subscription);
        }

        $today           = Carbon::today();
        $gracePeriodDays = (int)   $config->grace_period_days;
        $flatPenalty     = (float) $config->flat_penalty;
        $dailyRate       = (float) $config->daily_rate;
        $maxLateFee      = (float) $config->max_late_fee;

        // Days past due date (0 if not yet due)
        $daysLate = max(0, $dueDate->diffInDays($today, false));

        // Days that attract a penalty (after grace window)
        $chargeableDays = max(0, $daysLate - $gracePeriodDays);
        $isOverdue      = $chargeableDays > 0;

        if (! $isOverdue) {
            return $this->noLateFee($base, $dueDate, $subscription, $daysLate, $gracePeriodDays);
        }

        // Day 1 of chargeable period → flat penalty only
        // Day 2+ → flat + daily rate for each additional day
        $flat        = $flatPenalty;
        $dailyCharge = $chargeableDays > 1
                        ? $dailyRate * ($chargeableDays - 1)
                        : 0.0;

        $lateFee = $flat + $dailyCharge;

        // Apply cap if configured
        if ($maxLateFee > 0) {
            $lateFee = min($lateFee, $maxLateFee);
            $capped  = ($flat + $dailyCharge) > $maxLateFee;
        } else {
            $capped = false;
        }

        $total = $base + $lateFee;

        return [
            'has_subscription' => true,
            'is_overdue'       => true,
            'due_date'         => $dueDate,
            'days_late'        => $daysLate,
            'days_overdue'     => $chargeableDays,
            'base_amount'      => $base,
            'flat_penalty'     => $flat,
            'daily_charge'     => $dailyCharge,
            'late_fee'         => $lateFee,
            'total'            => $total,
            'capped'           => $capped,
            'max_late_fee'     => $maxLateFee,
            'config'           => $config,
            'subscription'     => $subscription,
            'breakdown'        => $this->breakdown(
                $base, $flat, $dailyRate, $dailyCharge,
                $chargeableDays, $lateFee, $capped, $maxLateFee, $config
            ),
        ];
    }

    /**
 * Same logic as calculate() but takes a Subscription directly.
 * Used by the admin panel and public status page where there is
 * no FeePlan selection step.
 */
    public function calculateFromSubscription(Subscription $subscription): array
    {
        $base    = (float) $subscription->feePlan->amount;
        $dueDate = $subscription->next_due_date;

        $config = LateFeeConfig::where('service_id', $subscription->service_id)
                                ->where('is_active', true)
                                ->first();

        if (! $config) {
            return $this->noLateFee($base, $dueDate, $subscription);
        }

        $today           = Carbon::today();
        $gracePeriodDays = (int)   $config->grace_period_days;
        $flatPenalty     = (float) $config->flat_penalty;
        $dailyRate       = (float) $config->daily_rate;
        $maxLateFee      = (float) $config->max_late_fee;

        $daysLate       = max(0, $dueDate->diffInDays($today, false));
        $chargeableDays = max(0, $daysLate - $gracePeriodDays);
        $isOverdue      = $chargeableDays > 0;

        if (! $isOverdue) {
            return $this->noLateFee($base, $dueDate, $subscription, $daysLate, $gracePeriodDays);
        }

        $flat        = $flatPenalty;
        $dailyCharge = $chargeableDays > 1
                        ? $dailyRate * ($chargeableDays - 1)
                        : 0.0;

        $lateFee = $flat + $dailyCharge;

        if ($maxLateFee > 0) {
            $lateFee = min($lateFee, $maxLateFee);
            $capped  = ($flat + $dailyCharge) > $maxLateFee;
        } else {
            $capped = false;
        }

        $total = $base + $lateFee;

        return [
            'has_subscription' => true,
            'is_overdue'       => true,
            'due_date'         => $dueDate,
            'days_late'        => $daysLate,
            'days_overdue'     => $chargeableDays,
            'base_amount'      => $base,
            'flat_penalty'     => $flat,
            'daily_charge'     => $dailyCharge,
            'late_fee'         => $lateFee,
            'total'            => $total,
            'capped'           => $capped,
            'max_late_fee'     => $maxLateFee,
            'config'           => $config,
            'subscription'     => $subscription,
            'breakdown'        => $this->breakdown(
                $base, $flat, $dailyRate, $dailyCharge,
                $chargeableDays, $lateFee, $capped, $maxLateFee, $config
            ),
            'on_time_note'     => null,
        ];
    }

    // ── Private helpers ───────────────────────────────────────────────────────

    /**
     * Standard "no late fee" result — covers first payment,
     * no config, or within grace period.
     */
    private function noLateFee(
        float         $base,
        ?Carbon       $dueDate,
        ?Subscription $subscription,
        int           $daysLate = 0,
        int           $gracePeriodDays = 0,
    ): array {
        $note = match (true) {
            $subscription === null  => null, // first payment, show nothing
            $daysLate === 0         => 'Payment is on time.',
            default                 => "Within grace period ({$daysLate} day(s) late, {$gracePeriodDays}-day grace).",
        };

        return [
            'has_subscription' => $subscription !== null,
            'is_overdue'       => false,
            'due_date'         => $dueDate,
            'days_late'        => $daysLate,
            'days_overdue'     => 0,
            'base_amount'      => $base,
            'flat_penalty'     => 0.0,
            'daily_charge'     => 0.0,
            'late_fee'         => 0.0,
            'total'            => $base,
            'capped'           => false,
            'max_late_fee'     => 0.0,
            'config'           => null,
            'subscription'     => $subscription,
            'breakdown'        => [],
            'on_time_note'     => $note,
        ];
    }

    /**
     * Build human-readable breakdown lines for the view.
     */
    private function breakdown(
        float         $base,
        float         $flat,
        float         $dailyRate,
        float         $dailyCharge,
        int           $chargeableDays,
        float         $lateFee,
        bool          $capped,
        float         $maxLateFee,
        LateFeeConfig $config,
    ): array {
        $lines = [];

        $lines[] = [
            'label'  => 'Subscription Fee',
            'amount' => $base,
            'note'   => null,
            'type'   => 'base',
        ];

        $lines[] = [
            'label'  => 'Late Fee — Flat Penalty',
            'amount' => $flat,
            'note'   => "One-time charge after {$config->grace_period_days}-day grace period",
            'type'   => 'fee',
        ];

        if ($chargeableDays > 1) {
            $extraDays = $chargeableDays - 1;
            $lines[] = [
                'label'  => 'Late Fee — Daily Charge',
                'amount' => $dailyCharge,
                'note'   => "₹" . number_format($dailyRate, 2) . " × {$extraDays} day(s)",
                'type'   => 'fee',
            ];
        }

        if ($capped) {
            $lines[] = [
                'label'  => 'Cap Applied',
                'amount' => null,
                'note'   => "Late fee capped at ₹" . number_format($maxLateFee, 2),
                'type'   => 'cap',
            ];
        }

        return $lines;
    }
}