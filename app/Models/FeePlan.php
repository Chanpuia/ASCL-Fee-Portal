<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeePlan extends Model
{
    protected $fillable = [
        'feeable_type', 'feeable_id',
        'name', 'amount', 'description', 'is_active',
    ];

    /**
     * The department or service this plan belongs to.
     */
    public function feeable()
    {
        return $this->morphTo();
    }

    public function submissions()
    {
        return $this->hasMany(PaymentSubmission::class);
    }
}