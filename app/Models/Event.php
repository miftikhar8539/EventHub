<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Event extends Model
{
    use HasFactory;

    /** user_id is left out on purpose: the owner never comes from a form. */
    protected $fillable = [
        'title', 'description', 'start_date', 'end_date', 'location',
        'category', 'capacity', 'price', 'status', 'image',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'price' => 'decimal:2',
        'capacity' => 'integer',
    ];

    /** Address like /events/12-lahore-tech-meetup. The number finds the event, the title is for people. */
    public function getRouteKey(): string
    {
        return rtrim($this->id.'-'.Str::slug($this->title), '-');
    }

    public function resolveRouteBinding($value, $field = null): ?Model
    {
        return $this->newQuery()->find((int) $value);
    }

    public function organiser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function scopeConfirmed(Builder $query): void
    {
        $query->where('status', 'Confirmed');
    }

    public function scopeUpcoming(Builder $query): void
    {
        $query->where('start_date', '>', now());
    }

    /** Loads the number of tickets sold with the list, one query for all rows. */
    public function scopeWithSold(Builder $query): void
    {
        $query->withSum(['bookings as sold' => fn ($q) => $q->where('status', 'Confirmed')], 'quantity');
    }

    public function isConfirmed(): bool
    {
        return $this->status === 'Confirmed';
    }

    public function hasStarted(): bool
    {
        return $this->start_date->isPast();
    }

    /** Tickets sold, not bookings: one booking can hold several tickets. */
    public function ticketsSold(): int
    {
        if (array_key_exists('sold', $this->attributes)) {
            return (int) $this->attributes['sold'];
        }

        return (int) $this->bookings()->where('status', 'Confirmed')->sum('quantity');
    }

    public function availableSpots(): int
    {
        return max(0, $this->capacity - $this->ticketsSold());
    }

    public function isFull(): bool
    {
        return $this->availableSpots() === 0;
    }

    public function isFree(): bool
    {
        return (float) $this->price === 0.0;
    }

    public function priceLabel(): string
    {
        return $this->isFree() ? 'Free' : config('eventhub.currency').' '.number_format((float) $this->price);
    }

    /** Why this event cannot be booked, or null when it can. */
    public function bookingProblem(): ?string
    {
        return match (true) {
            $this->status === 'Cancelled' => 'The organiser cancelled this event.',
            ! $this->isConfirmed() => 'This event is not open for booking yet.',
            $this->hasStarted() => 'This event has already started.',
            $this->isFull() => 'All tickets are sold.',
            default => null,
        };
    }
}
