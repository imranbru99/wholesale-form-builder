<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleFormBuilderDiary extends Model
{
    protected $table = 'b0805_diary';

    protected $fillable = ['owner_name', 'location_name', 'follow_up_on', 'closed_flag', 'attachment_ref', 'public_flag'];

    protected $casts = ['follow_up_on' => 'date', 'closed_flag' => 'boolean', 'public_flag' => 'boolean'];
}
