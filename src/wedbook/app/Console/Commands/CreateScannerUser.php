<?php

namespace App\Console\Commands;

use App\Models\Event;
use App\Models\EventScanner;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateScannerUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'scanner:create {--name=} {--email=} {--password=} {--event=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new scanner user and assign to an event';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Get input or prompt
        $name = $this->option('name') ?? $this->ask('Scanner name?');
        $email = $this->option('email') ?? $this->ask('Scanner email?');
        $password = $this->option('password') ?? $this->secret('Scanner password?');
        
        // Check if email already exists
        if (User::where('email', $email)->exists()) {
            $this->error('Email already exists!');
            return 1;
        }

        // Create user with scanner role
        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'scanner',
        ]);

        $this->info("✓ Scanner user '{$name}' created successfully!");
        $this->line("  Email: {$email}");
        $this->line("  Role: scanner");

        // Ask to assign to event
        if ($this->confirm('Do you want to assign this scanner to an event?')) {
            $events = Event::all();
            
            if ($events->isEmpty()) {
                $this->warn('⚠ No events found. Please create an event first.');
                return 0;
            }

            $eventList = $events->map(function ($event) {
                return $event->id . ') ' . $event->title . ' (' . $event->event_date->format('d M Y') . ')';
            })->toArray();

            $selectedIndex = $this->choice('Select event to assign:', $eventList);
            preg_match('/^(\d+)\)/', $selectedIndex, $matches);
            $eventId = $matches[1] ?? null;

            if ($eventId && Event::find($eventId)) {
                // Check if already assigned
                if (EventScanner::where('event_id', $eventId)->where('user_id', $user->id)->exists()) {
                    $this->warn('⚠ This scanner is already assigned to this event.');
                    return 0;
                }

                EventScanner::create([
                    'event_id' => $eventId,
                    'user_id' => $user->id,
                ]);

                $event = Event::find($eventId);
                $this->info("✓ Scanner assigned to event: {$event->title}");
            }
        }

        $this->line('');
        $this->info('Scanner user setup complete!');
        
        return 0;
    }
}
