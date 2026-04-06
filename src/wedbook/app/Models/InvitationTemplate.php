<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InvitationTemplate extends Model
{
    protected $fillable = [
        'event_id', 'template_name', 'message', 'background_color',
        'text_color', 'accent_color', 'custom_fields', 'include_qr_code',
        'include_map_link'
    ];

    protected $casts = [
        'custom_fields' => 'array',
        'include_qr_code' => 'boolean',
        'include_map_link' => 'boolean',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }
}
