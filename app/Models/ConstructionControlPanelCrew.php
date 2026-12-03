<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConstructionControlPanelCrew extends Model
{
    protected $table = 'b0265_crew';

    protected $fillable = ['role_title', 'active_crew', 'station_name', 'skill_name', 'review_on', 'crew_note'];

    protected $casts = ['active_crew' => 'boolean', 'review_on' => 'date'];
}
