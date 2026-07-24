<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'start_date',
        'end_date',
        'location',
        'category',
        'capacity',
        'price',
        'status',
        'image',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'price' => 'decimal:2',
    ];

    // Relationships
    // Relationships
    public function organiser()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    // Helper Methods
    public function isConfirmed()
    {
        return $this->status === 'Confirmed';
    }

    public function isFull()
    {
        return $this->bookings()->where('status', 'Confirmed')->count() >= $this->capacity;
    }

    public function availableSpots()
    {
        $booked = $this->bookings()->where('status', 'Confirmed')->count();
        return $this->capacity - $booked;
    }
}
