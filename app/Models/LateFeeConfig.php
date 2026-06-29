<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LateFeeConfig extends Model
{
    protected $fillable = [
        'service_id',
        'grace_period_days',
        'flat_penalty',
        'daily_rate',
        'max_late_fee',
        'is_active',
    ];

    protected $casts = [
        'flat_penalty'  => 'decimal:2',
        'daily_rate'    => 'decimal:2',
        'max_late_fee'  => 'decimal:2',
        'is_active'     => 'boolean',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}