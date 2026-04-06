<?php

namespace App\Console\Commands;

use App\Models\Event;
use App\Models\Guest;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\Command;

class CreateTestData extends Command
{
    protected $signature = 'create:test-data';
    protected $description = 'Create sample event and guest data for testing';

    public function handle()
    {
        $admin = User::where('email', 'kelompok1@gmail.com')->first();
        
        if (!$admin) {
            $this->error('Admin user not found!');
            return 1;
        }

        // Create event
        $event = Event::create([
            'user_id' => $admin->id,
            'title' => 'Wedding Celebration - Rina & Budi',
            'event_date' => Carbon::now()->addDays(30),
            'event_time' => Carbon::now()->addDays(30)->setTime(19, 0),
            'venue_name' => 'Ayana Resort & Spa, Bali',
            'venue_address' => 'Jl. Karang Mas Sejahtera, Bali 80363',
            'google_maps_link' => 'https://maps.google.com/?q=Ayana+Resort+Bali',
            'status' => 'published',
        ]);

        $guests = [
            ['name' => 'Siti Nurhaliza', 'phone' => '081234567890', 'email' => 'siti@email.com', 'category' => 'Family'],
            ['name' => 'Ahmad Wijaya', 'phone' => '081245678901', 'email' => 'ahmad@email.com', 'category' => 'Friends'],
            ['name' => 'Dewi Lestari', 'phone' => '081256789012', 'email' => 'dewi@email.com', 'category' => 'Family'],
            ['name' => 'Budi Santoso', 'phone' => '081267890123', 'email' => 'budi@email.com', 'category' => 'Colleagues'],
            ['name' => 'Rini Handayani', 'phone' => '081278901234', 'email' => 'rini@email.com', 'category' => 'Friends'],
            ['name' => 'Hendra Gunawan', 'phone' => '081289012345', 'email' => 'hendra@email.com', 'category' => 'Family'],
            ['name' => 'Maya Kusuma', 'phone' => '081290123456', 'email' => 'maya@email.com', 'category' => 'Friends'],
            ['name' => 'Edi Suryanto', 'phone' => '081201234567', 'email' => 'edi@email.com', 'category' => 'Colleagues'],
        ];

        foreach ($guests as $guestData) {
            Guest::create([
                'event_id' => $event->id,
                'name' => $guestData['name'],
                'phone' => $guestData['phone'],
                'email' => $guestData['email'],
                'category' => $guestData['category'],
                'notes' => 'Welcome to our special day!',
            ]);
        }

        $this->info('✅ Test event created: ' . $event->title);
        $this->info('✅ Created 8 sample guests');
        $this->info('Event ID: ' . $event->id);
        
        return 0;
    }
}
