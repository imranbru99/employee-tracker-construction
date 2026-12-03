<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeTrackerConstructionCrew extends Model
{
    protected $table = 'b0239_crew';

    protected $fillable = ['role_title', 'phone_no', 'active_crew', 'skill_name', 'review_on', 'badge_code'];

    protected $casts = ['active_crew' => 'boolean', 'review_on' => 'date'];
}
