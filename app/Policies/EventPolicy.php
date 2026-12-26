<?php

namespace App\Policies;

use App\Models\Event;
use App\Models\User;

class EventPolicy
{
    /** Drafts are only for their owner and admins. */
    public function view(?User $user, Event $event): bool
    {
        return $event->status !== 'Draft' || ($user !== null && $this->owns($user, $event));
    }

    public function create(User $user): bool
    {
        return $user->canManageEvents();
    }

    public function update(User $user, Event $event): bool
    {
        // Public events on the demo site stay as they are, or any visitor could rewrite them.
        if ($user->isDemo() && $event->status !== 'Draft') {
            return false;
        }

        return $user->canManageEvents() && $this->owns($user, $event);
    }

    public function delete(User $user, Event $event): bool
    {
        return $this->update($user, $event);
    }

    private function owns(User $user, Event $event): bool
    {
        return $user->isAdmin() || $event->user_id === $user->id;
    }
}
