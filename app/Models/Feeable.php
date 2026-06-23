<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Feeable is a polymorphic parent for Department and Service.
 * Both share the same fee_plans table via feeable_type / feeable_id.
 */
abstract class Feeable extends Model
{
    public function feePlans()
    {
        return $this->morphMany(FeePlan::class, 'feeable');
    }
}