<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class Appointment extends Model
{
    protected $fillable = [
        'lawyer_id',
        'client_name',
        'client_email',
        'client_phone',
        'appointment_date',
        'appointment_time',
        'duration_minutes',
        'status',
        'notes',
        'meeting_link',
        'timezone',
        'lead_id',
    ];

    protected $casts = [
        'appointment_date' => 'date',
        'appointment_time' => 'datetime',
        'duration_minutes' => 'integer',
    ];

    public function lawyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'lawyer_id');
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'scheduled' => 'Scheduled',
            'confirmed' => 'Confirmed',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
            'no_show' => 'No Show',
            default => 'Unknown'
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'scheduled' => '#FFA500', // Orange
            'confirmed' => '#00FF00', // Green
            'completed' => '#0000FF', // Blue
            'cancelled' => '#FF0000', // Red
            'no_show' => '#808080', // Gray
            default => '#000000' // Black
        };
    }

    public function getFormattedDateTimeAttribute(): string
    {
        return $this->appointment_time->format('M d, Y \a\t g:i A');
    }
}
