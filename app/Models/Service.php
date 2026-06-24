<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = ['name', 'base_amount', 'billing_cycle', 'is_active'];

    public function feePlans()
    {
        return $this->hasMany(FeePlan::class);
    }
}