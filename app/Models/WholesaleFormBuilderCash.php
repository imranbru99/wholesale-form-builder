<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleFormBuilderCash extends Model
{
    protected $table = 'b0805_cash';

    protected $fillable = ['currency_code', 'late_fee', 'issued_on', 'tax_amount', 'method_name', 'money_state'];

    protected $casts = ['late_fee' => 'decimal:2', 'issued_on' => 'date', 'tax_amount' => 'decimal:2'];
}
