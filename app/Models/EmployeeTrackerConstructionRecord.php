<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeTrackerConstructionRecord extends Model
{
    protected $table = 'b0239_record';

    protected $fillable = ['job_code', 'site_name', 'percent_done', 'quantity_count', 'money_amount', 'renewal_on'];

    protected $casts = ['money_amount' => 'decimal:2', 'renewal_on' => 'date'];
}
