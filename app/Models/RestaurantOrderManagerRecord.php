<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantOrderManagerRecord extends Model
{
    protected $table = 'b0081_record';

    protected $fillable = ['ticket_no', 'table_code', 'cover_count', 'owner_name', 'due_on', 'condition_note'];

    protected $casts = ['due_on' => 'date'];
}
