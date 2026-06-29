<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = ['name', 'base_amount', 'billing_cycle', 'is_active'];

    // EXISTING — unchanged
    public function feePlans()
    {
        return $this->hasMany(FeePlan::class);
    }

    // NEW — needed by LateFeeService
    public function lateFeeConfig()
    {
        return $this->hasOne(LateFeeConfig::class);
    }

    // NEW — needed by Subscription
    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }
}