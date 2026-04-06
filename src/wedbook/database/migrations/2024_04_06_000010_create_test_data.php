<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Create table if not exists
        if (!Schema::hasTable('invitation_templates')) {
            Schema::create('invitation_templates', function (Blueprint $table) {
                $table->id();
                $table->foreignId('event_id')->constrained()->cascadeOnDelete();
                $table->string('template_name')->default('Default');
                $table->text('message')->default('You are cordially invited to our special celebration');
                $table->string('background_color')->default('#ffffff');
                $table->string('text_color')->default('#1a1a1a');
                $table->string('accent_color')->default('#d4b88c');
                $table->json('custom_fields')->nullable();
                $table->boolean('include_qr_code')->default(true);
                $table->boolean('include_map_link')->default(true);
                $table->timestamps();
            });
        }

        // Create test event
        $admin = DB::table('users')->where('email', 'kelompok1@gmail.com')->first();
        
        if ($admin && !DB::table('events')->where('title', 'Wedding Celebration - Rina & Budi')->exists()) {
            $eventId = DB::table('events')->insertGetId([
                'user_id' => $admin->id,
                'title' => 'Wedding Celebration - Rina & Budi',
                'slug' => 'wedding-celebration-rina-budi-' . mt_rand(10000, 99999),
                'event_date' => now()->addDays(30)->toDateString(),
                'event_time' => now()->addDays(30)->setTime(19, 0),
                'venue_name' => 'Ayana Resort & Spa, Bali',
                'venue_address' => 'Jl. Karang Mas Sejahtera, Bali 80363',
                'google_maps_link' => 'https://maps.google.com/?q=Ayana+Resort+Bali',
                'status' => 'published',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Create guests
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

            foreach ($guests as $guest) {
                DB::table('guests')->insertOrIgnore([
                    'event_id' => $eventId,
                    'name' => $guest['name'],
                    'phone' => $guest['phone'],
                    'email' => $guest['email'],
                    'category' => $guest['category'],
                    'qr_code' => \Illuminate\Support\Str::random(32),
                    'notes' => 'Welcome to our special day!',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('invitation_templates');
    }
};
