<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'event_id',
        'reference',
        'status',
        'paid',
        'amount',
    ];

    protected $casts = [
        'paid' => 'boolean',
        'amount' => 'decimal:2',
    ];

    // ========== RELATIONSHIPS ==========
    
    /**
     * Get the user (attendee) who made this booking
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the attendee who made this booking (alias for user)
     */
    public function attendee()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the event for this booking
     */
    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    // ========== HELPER METHODS ==========

    public function isConfirmed()
    {
        return $this->status === 'Confirmed';
    }

    public function isPaid()
    {
        return $this->paid;
    }

    public function isCancelled()
    {
        return $this->status === 'Cancelled';
    }
}