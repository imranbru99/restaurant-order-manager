<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantOrderManagerSupply extends Model
{
    protected $table = 'b0081_supply';

    protected $fillable = ['supplier_name', 'pack_qty', 'lead_days', 'next_delivery', 'preferred', 'quality_ok'];

    protected $casts = ['next_delivery' => 'date', 'preferred' => 'boolean', 'quality_ok' => 'boolean'];
}
