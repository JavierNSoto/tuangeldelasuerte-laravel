<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Event;
use App\Models\Order;

class Ticket extends Model
{
    protected $fillable = [
        'event_id',
        'order_id',
        'code',
        'status',
        'is_winner',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
