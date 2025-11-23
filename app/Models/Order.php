<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Event;

class Order extends Model
{
    protected $fillable = [
        'event_id',
        'buyer_name',
        'buyer_email',
        'quantity',
        'total_usd',
        'status',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}
