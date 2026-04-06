<?php

namespace App\Livewire;

use App\Models\Event;
use App\Models\Guest;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class CheckInMonitor extends Component
{
    public $eventId;
    public $guests = [];
    public $totalCheckIn = 0;
    public $totalSouvenir = 0;
    public $attendanceRate = 0;

    public function mount($eventId)
    {
        $this->eventId = $eventId;
        $this->loadData();
    }

    public function loadData()
    {
        $event = Event::find($this->eventId);

        if (!$event || $event->user_id !== Auth::id()) {
            abort(403);
        }

        $guests = $event->guests()
            ->where('check_in_status', true)
            ->latest('check_in_at')
            ->get();

        $this->guests = $guests->map(function ($guest) {
            return [
                'id' => $guest->id,
                'name' => $guest->name,
                'phone' => $guest->phone,
                'check_in_at' => $guest->check_in_at?->format('H:i:s'),
                'souvenir_taken' => $guest->souvenir_taken
            ];
        })->toArray();

        $totalGuests = $event->guests()->count();
        $this->totalCheckIn = $event->guests()->where('check_in_status', true)->count();
        $this->totalSouvenir = $event->guests()->where('souvenir_taken', true)->count();
        $this->attendanceRate = $totalGuests > 0 ? round(($this->totalCheckIn / $totalGuests) * 100, 1) : 0;
    }

    public function refresh()
    {
        $this->loadData();
    }

    public function render()
    {
        return view('livewire.check-in-monitor');
    }
}
