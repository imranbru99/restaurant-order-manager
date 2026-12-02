<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantOrderManagerCash extends Model
{
    protected $table = 'b0081_cash';

    protected $fillable = ['money_title', 'issued_on', 'method_name', 'reference_code', 'currency_code', 'money_note'];

    protected $casts = ['issued_on' => 'date'];
}
