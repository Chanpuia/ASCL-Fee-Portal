<?php

namespace App\Models;

class Service extends Feeable
{
    protected $fillable = ['name', 'base_amount', 'billing_cycle', 'is_active'];
}