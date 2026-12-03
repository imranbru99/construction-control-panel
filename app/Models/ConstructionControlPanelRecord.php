<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConstructionControlPanelRecord extends Model
{
    protected $table = 'b0265_record';

    protected $fillable = ['job_code', 'site_name', 'cost_to_date', 'report_on', 'quantity_count', 'sequence_no'];

    protected $casts = ['cost_to_date' => 'decimal:2', 'report_on' => 'date'];
}
