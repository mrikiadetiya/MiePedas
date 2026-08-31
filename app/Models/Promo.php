<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Promo extends Model
{
    protected $fillable = ['title', 'description', 'discount_amount', 'start_date', 'end_date', 'is_active'];
}
