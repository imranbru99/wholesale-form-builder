<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleFormBuilderCrew extends Model
{
    protected $table = 'b0805_crew';

    protected $fillable = ['station_name', 'overtime_ok', 'emergency_name', 'shift_name', 'hours_week', 'active_crew'];

    protected $casts = ['overtime_ok' => 'boolean', 'active_crew' => 'boolean'];
}
