<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RSVP extends Model
{
    protected $table = 'rsvps';

    protected $fillable = [
        'guest_id',
        'attendance_status',
        'total_person',
        'message',
    ];

    public function guest(): BelongsTo
    {
        return $this->belongsTo(Guest::class);
    }
}
