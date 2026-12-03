<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConstructionControlPanelSupply extends Model
{
    protected $table = 'b0265_supply';

    protected $fillable = ['sku_code', 'pack_qty', 'last_cost', 'lead_days', 'next_delivery', 'tax_number'];

    protected $casts = ['last_cost' => 'decimal:2', 'next_delivery' => 'date'];
}
