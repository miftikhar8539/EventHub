<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    use HasFactory;

    /** Bookings are built field by field in the controller, never from a form. */
    protected $guarded = ['*'];

    protected $casts = [
        'paid' => 'boolean',
        'amount' => 'decimal:2',
        'quantity' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function isConfirmed(): bool
    {
        return $this->status === 'Confirmed';
    }

    public function amountLabel(): string
    {
        return (float) $this->amount === 0.0 ? 'Free' : config('eventhub.currency').' '.number_format((float) $this->amount);
    }

    public function canStillCancel(): bool
    {
        return $this->isConfirmed()
            && now()->addHours(config('eventhub.cancel_hours'))->lessThanOrEqualTo($this->event->start_date);
    }
}
