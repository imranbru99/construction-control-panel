<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConstructionControlPanelCash extends Model
{
    protected $table = 'b0265_cash';

    protected $fillable = ['payer_name', 'tax_amount', 'receipt_sent', 'currency_code', 'approved_flag', 'money_note'];

    protected $casts = ['tax_amount' => 'decimal:2', 'receipt_sent' => 'boolean', 'approved_flag' => 'boolean'];
}
