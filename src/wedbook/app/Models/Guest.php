<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Guest extends Model
{
    protected $fillable = [
        'event_id', 'name', 'email', 'phone', 'category', 'qr_code', 'invitation_sent',
        'sent_at', 'check_in_status', 'check_in_at', 'souvenir_taken',
        'souvenir_taken_at', 'is_attending', 'notes'
    ];

    protected $casts = [
        'invitation_sent' => 'boolean',
        'check_in_status' => 'boolean',
        'souvenir_taken' => 'boolean',
        'is_attending' => 'boolean',
        'sent_at' => 'datetime',
        'check_in_at' => 'datetime',
        'souvenir_taken_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($guest) {
            $guest->qr_code = Str::random(32);
        });
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function rsvp(): HasMany
    {
        return $this->hasMany(RSVP::class);
    }

    public function scanLogs(): HasMany
    {
        return $this->hasMany(ScanLog::class);
    }
}
