<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleFormBuilderSupply extends Model
{
    protected $table = 'b0805_supply';

    protected $fillable = ['sku_code', 'preferred', 'contact_name', 'contract_until', 'quality_ok', 'currency_code'];

    protected $casts = ['preferred' => 'boolean', 'contract_until' => 'date', 'quality_ok' => 'boolean'];
}
