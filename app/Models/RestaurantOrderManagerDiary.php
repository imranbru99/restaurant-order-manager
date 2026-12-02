<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantOrderManagerDiary extends Model
{
    protected $table = 'b0081_diary';

    protected $fillable = ['entry_title', 'owner_name', 'closed_flag', 'entry_body', 'attachment_ref', 'cost_impact'];

    protected $casts = ['closed_flag' => 'boolean', 'cost_impact' => 'decimal:2'];
}
