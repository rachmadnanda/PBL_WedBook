<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Event;
use Carbon\Carbon;

class ArchivePastEvents extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'events:archive-past';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Archive events that have already passed';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $now = Carbon::now();

        $events = Event::where('status', 'approved')
            ->where('date', '<', $now)
            ->update(['status' => 'archived']);

        $this->info("Archived $events events that have already passed.");
    }
}