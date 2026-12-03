<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeTrackerConstructionDiary extends Model
{
    protected $table = 'b0239_diary';

    protected $fillable = ['attachment_ref', 'minutes_spent', 'diary_note', 'happened_on', 'follow_up_on', 'severity'];

    protected $casts = ['happened_on' => 'date', 'follow_up_on' => 'date'];
}
