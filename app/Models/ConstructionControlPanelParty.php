<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConstructionControlPanelParty extends Model
{
    protected $table = 'b0265_party';

    protected $fillable = ['account_name', 'contact_name', 'open_balance', 'credit_ok', 'opened_on', 'window_start'];

    protected $casts = ['open_balance' => 'decimal:2', 'credit_ok' => 'boolean', 'opened_on' => 'date', 'window_start' => 'datetime'];
}
