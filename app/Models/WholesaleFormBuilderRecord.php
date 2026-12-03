<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleFormBuilderRecord extends Model
{
    protected $table = 'b0805_record';

    protected $fillable = ['order_no', 'account_name', 'channel_name', 'quantity_count', 'money_amount', 'approved_flag'];

    protected $casts = ['money_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
