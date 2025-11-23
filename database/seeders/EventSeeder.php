<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Event;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        Event::create([
            'name'        => 'Ticket navideño',
            'description' => 'Equipa tu hogar en navidad.',
            'price_usd'   => 3.00,
            'max_tickets' => 1000,
            'is_active'   => true,
            'image_path'  => 'tickets/navidad.jpg', // 👈 pon el afiche en public/tickets/navidad.jpg
        ]);
    }
}
