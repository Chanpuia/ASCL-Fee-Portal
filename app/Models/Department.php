<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $fillable = ['name', 'is_active'];

    /** All fee plans belonging to this department */
    public function feePlans()
    {
        return $this->hasMany(FeePlan::class);
    }

    /** Distinct services this department has plans for */
    public function subscribedServices()
    {
        return Service::whereIn('id',
            $this->feePlans()->where('is_active', true)->pluck('service_id')->unique()
        )->where('is_active', true)->orderBy('name')->get();
    }
}