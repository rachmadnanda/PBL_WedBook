<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Event extends Model
{
    protected $fillable = [
        'user_id', 'title', 'groom_name', 'bride_name', 'slug', 'event_date', 'event_time',
        'venue_name', 'venue_address', 'google_maps_link', 'cover_image', 'status',
        // 'approval_status', 'approved_by', 'approved_at'
    ];

    protected $casts = [
        'event_date' => 'date',
        'event_time' => 'datetime',
        // 'approved_at' => 'datetime',
    ];

    protected $appends = ['approval_status'];

    public function getApprovalStatusAttribute()
    {
        return 'approved';
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($event) {
            $event->slug = Str::slug($event->title . '-' . Str::random(5));
        });

        static::deleting(function (Event $event) {
            // Delete scanner users assigned only to this event
            $event->eventScanners()->with('user')->get()->each(function ($es) {
                if ($es->user) {
                    $es->user->delete();
                }
            });
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function guests(): HasMany
    {
        return $this->hasMany(Guest::class);
    }

    public function eventScanners(): HasMany
    {
        return $this->hasMany(EventScanner::class);
    }

    public function scanners()
    {
        return $this->hasManyThrough(User::class, EventScanner::class, 'event_id', 'id', 'id', 'user_id');
    }

    public function invitationTemplates(): HasMany
    {
        return $this->hasMany(InvitationTemplate::class);
    }

    public function activeTemplate()
    {
        try {
            return $this->invitationTemplates()->latest()->first();
        } catch (\Exception $e) {
            return null;
        }
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
