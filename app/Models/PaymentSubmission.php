<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentSubmission extends Model
{
    protected $fillable = [
        'fee_plan_id',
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