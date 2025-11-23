<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Order;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function create(Event $event)
    {
        // página de checkout, igual idea que en React
        return view('orders.create', compact('event'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'event_id'    => 'required|exists:events,id',
            'buyer_name'  => 'required|string|max:255',
            'buyer_email' => 'required|email|max:255',
            'quantity'    => 'required|integer|min:1',
        ]);

        $event = Event::findOrFail($data['event_id']);
        $totalUsd = $event->price_usd * $data['quantity'];

        Order::create([
            'event_id'    => $event->id,
            'buyer_name'  => $data['buyer_name'],
            'buyer_email' => $data['buyer_email'],
            'quantity'    => $data['quantity'],
            'total_usd'   => $totalUsd,
            'status'      => 'pending',
        ]);

        return back()->with('success', 'Orden creada en estado pendiente.');
    }

    // ... (index y approve los de antes)
}
