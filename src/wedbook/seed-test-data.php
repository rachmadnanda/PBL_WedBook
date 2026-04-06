<?php
require_once __DIR__ . '/bootstrap/app.php';

use App\Models\Event;
use App\Models\Guest;
use App\Models\User;
use Illuminate\Support\Carbon;

$app = app();
$app['db'];

try {
    // Get admin user
    $admin = User::where('email', 'kelompok1@gmail.com')->first();
    
    if (!$admin) {
        echo "❌ Admin user not found!\n";
        exit(1);
    }

    // Check if event already exists
    $existingEvent = Event::where('title', 'Wedding Celebration - Rina & Budi')->first();
    
    if ($existingEvent) {
        echo "✅ Event already exists (ID: {$existingEvent->id})\n";
        echo "Event URL: http://127.0.0.1:8000/events/{$existingEvent->id}\n";
        exit(0);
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

    echo "✅ Event created: {$event->title} (ID: {$event->id})\n";

    // Guest data
    $guestNames = [
        ['name' => 'Siti Nurhaliza', 'phone' => '081234567890', 'email' => 'siti@email.com', 'category' => 'Family'],
        ['name' => 'Ahmad Wijaya', 'phone' => '081245678901', 'email' => 'ahmad@email.com', 'category' => 'Friends'],
        ['name' => 'Dewi Lestari', 'phone' => '081256789012', 'email' => 'dewi@email.com', 'category' => 'Family'],
        ['name' => 'Budi Santoso', 'phone' => '081267890123', 'email' => 'budi@email.com', 'category' => 'Colleagues'],
        ['name' => 'Rini Handayani', 'phone' => '081278901234', 'email' => 'rini@email.com', 'category' => 'Friends'],
        ['name' => 'Hendra Gunawan', 'phone' => '081289012345', 'email' => 'hendra@email.com', 'category' => 'Family'],
        ['name' => 'Maya Kusuma', 'phone' => '081290123456', 'email' => 'maya@email.com', 'category' => 'Friends'],
        ['name' => 'Edi Suryanto', 'phone' => '081201234567', 'email' => 'edi@email.com', 'category' => 'Colleagues'],
    ];

    foreach ($guestNames as $guestData) {
        Guest::create([
            'event_id' => $event->id,
            'name' => $guestData['name'],
            'phone' => $guestData['phone'],
            'email' => $guestData['email'],
            'category' => $guestData['category'],
            'notes' => 'Welcome to our special day!',
        ]);
    }

    echo "✅ Created 8 guests\n";
    echo "📍 Event URL: http://127.0.0.1:8000/events/{$event->id}\n";
    echo "👥 Guests URL: http://127.0.0.1:8000/guests\n";
    echo "🎨 Templates URL: http://127.0.0.1:8000/events/{$event->id}/templates\n";

} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}
