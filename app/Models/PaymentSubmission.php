<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentSubmission extends Model
{
    protected $fillable = [
        'fee_plan_id',
        // New late fee columns
        'due_date',
        'base_amount',
        'late_fee_amount',
        'total_amount',
        'days_overdue',
        // Existing columns — unchanged
        'payer_name',
        'payer_email',
        'payer_phone',
        'upi_reference_number',
        'status',
        'remarks',
    ];

    public function feePlan()
    {
        return $this->belongsTo(FeePlan::class);
    }
}