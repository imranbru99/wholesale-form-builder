<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleFormBuilderParty extends Model
{
    protected $table = 'b0805_party';

    protected $fillable = ['account_name', 'contact_name', 'channel_name', 'handler_name', 'window_end', 'source_name'];

    protected $casts = ['window_end' => 'datetime'];
}
