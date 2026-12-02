<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantOrderManagerCrew extends Model
{
    protected $table = 'b0081_crew';

    protected $fillable = ['crew_name', 'hourly_rate', 'phone_no', 'hired_on', 'overtime_ok', 'emergency_name'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'hired_on' => 'date', 'overtime_ok' => 'boolean'];
}
