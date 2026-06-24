<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeePlan extends Model
{
    protected $fillable = [
        'department_id', 'service_id',
        'name', 'amount', 'description', 'is_active',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function submissions()
    {
        return $this->hasMany(PaymentSubmission::class);
    }
}