<?php

namespace App\Http\Controllers;

use App\Models\Event;

class EventController extends Controller
{
    // HOME: primer evento activo (el ticket principal)
    public function home()
    {
        $event = Event::where('is_active', true)->orderBy('id')->firstOrFail();
        return view('events.show', compact('event'));
    }

    public function index()
    {
        $events = Event::where('is_active', true)->orderBy('id', 'desc')->get();
        return view('events.index', compact('events'));
    }

    public function show(Event $event)
    {
        // solo muestra el ticket (igual que home)
        return view('events.show', compact('event'));
    }
}
