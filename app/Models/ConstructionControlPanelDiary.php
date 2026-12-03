<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConstructionControlPanelDiary extends Model
{
    protected $table = 'b0265_diary';

    protected $fillable = ['owner_name', 'location_name', 'witness_name', 'minutes_spent', 'diary_note', 'happened_at'];

    protected $casts = ['happened_at' => 'datetime'];
}
