<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeTrackerConstructionCash extends Model
{
    protected $table = 'b0239_cash';

    protected $fillable = ['payer_name', 'net_amount', 'tax_amount', 'reference_code', 'currency_code', 'approved_flag'];

    protected $casts = ['net_amount' => 'decimal:2', 'tax_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
