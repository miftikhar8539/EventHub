<?php

namespace App\Models;

use App\Support\DemoData;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * role and is_approved are left out on purpose: they decide what a person
     * may do, so they are only ever set by name in the code.
     */
    protected $fillable = ['name', 'email', 'password'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_approved' => 'boolean',
        ];
    }

    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isOrganiser(): bool
    {
        return $this->role === 'organiser';
    }

    public function isAttendee(): bool
    {
        return $this->role === 'attendee';
    }

    public function isApproved(): bool
    {
        return (bool) $this->is_approved;
    }

    public function isPendingOrganiser(): bool
    {
        return $this->isOrganiser() && ! $this->isApproved();
    }

    /** The shared accounts of the demo site. Anyone can log in with them. */
    public function isDemo(): bool
    {
        return config('eventhub.demo') && str_ends_with($this->email, DemoData::DOMAIN);
    }

    public function canManageEvents(): bool
    {
        return $this->isAdmin() || ($this->isOrganiser() && $this->isApproved());
    }
}
