<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeTrackerConstructionParty extends Model
{
    protected $table = 'b0239_party';

    protected $fillable = ['account_name', 'contact_name', 'city_name', 'handler_name', 'tax_amount', 'approved_flag'];

    protected $casts = ['tax_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
