<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeTrackerConstructionSupply extends Model
{
    protected $table = 'b0239_supply';

    protected $fillable = ['item_name', 'lead_days', 'next_delivery', 'preferred', 'tax_number', 'currency_code'];

    protected $casts = ['next_delivery' => 'date', 'preferred' => 'boolean'];
}
