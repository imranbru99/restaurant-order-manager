<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantOrderManagerParty extends Model
{
    protected $table = 'b0081_party';

    protected $fillable = ['guest_name', 'favourite_dish', 'cover_count', 'house_account', 'phone_no', 'handler_name'];

    protected $casts = ['house_account' => 'boolean'];
}
