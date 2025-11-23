<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price_usd',
        'max_tickets',
        'is_active',
        'image_path', // 👈 importante
    ];
}
