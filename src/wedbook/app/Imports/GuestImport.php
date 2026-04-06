<?php

namespace App\Imports;

use App\Models\Event;
use App\Models\Guest;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;

class GuestImport implements ToModel, WithHeadingRow, SkipsEmptyRows
{
    private $event;
    public $successfullyImported = 0;
    public $errors = [];

    public function __construct(Event $event)
    {
        $this->event = $event;
    }

    public function model(array $row)
    {
        try {
            // Map Excel columns to Guest fields
            // Expected columns: name (required), phone (required), email, category, notes
            
            if (empty($row['name'] ?? null) || empty($row['phone'] ?? null)) {
                $this->errors[] = "Row baris " . (count($this->errors) + 1) . ": Name dan Phone tidak boleh kosong";
                return null;
            }

            $guest = new Guest([
                'event_id' => $this->event->id,
                'name' => $row['name'] ?? '',
                'phone' => $row['phone'] ?? '',
                'email' => $row['email'] ?? null,
                'category' => $row['category'] ?? null,
                'notes' => $row['notes'] ?? null,
                'qr_code' => Str::random(32),
                'invitation_sent' => false,
                'check_in_status' => false,
                'souvenir_taken' => false,
            ]);

            $this->successfullyImported++;
            return $guest;
        } catch (\Exception $e) {
            $this->errors[] = "Error: " . $e->getMessage();
            return null;
        }
    }
}
