<?php

namespace App\Support;

use App\Models\Booking;
use App\Models\Event;
use App\Models\User;
use Illuminate\Support\Str;

/**
 * Sample accounts and events. The seeder fills them in once, and the demo site
 * puts them back every day, so changes made by visitors never stay.
 */
class DemoData
{
    public const DOMAIN = '@eventhub.test';

    public static function reset(string $password): void
    {
        $organiser = self::account('Sana Events', 'organiser', 'organiser', $password);
        $guest = self::account('Bilal Demo', 'guest', 'attendee', $password);
        // Holds the tickets that are already sold. Nobody knows its password.
        $crowd = self::account('Sample guests', 'crowd', 'attendee', Str::password(32));

        $keep = [];
        foreach (self::samples() as [$days, $hour, $hours, $title, $place, $category, $seats, $price, $sold, $mine, $text]) {
            $event = Event::firstOrNew(['user_id' => $organiser->id, 'title' => $title]);
            $start = now()->addDays($days)->setTime($hour, 0);
            $event->fill([
                'title' => $title, 'description' => $text, 'location' => $place, 'category' => $category,
                'start_date' => $start, 'end_date' => $start->copy()->addHours($hours),
                'capacity' => $seats, 'price' => $price, 'status' => $sold ? 'Confirmed' : 'Draft', 'image' => null,
            ]);
            $event->user_id = $organiser->id;
            $event->save();
            $keep[] = $event->id;

            $event->bookings()->whereIn('user_id', [$guest->id, $crowd->id])->delete();
            self::book($event, $crowd, $sold);
            self::book($event, $guest, $mine);
        }

        $organiser->events()->whereNotIn('id', $keep)->delete();
    }

    private static function account(string $name, string $user, string $role, string $password): User
    {
        $account = User::firstOrNew(['email' => $user.self::DOMAIN], ['name' => $name]);
        $account->password = $password;
        $account->role = $role;
        $account->is_approved = true;
        $account->save();

        return $account;
    }

    private static function book(Event $event, User $user, int $quantity): void
    {
        if (! $quantity) {
            return;
        }

        $booking = new Booking;
        $booking->user_id = $user->id;
        $booking->event_id = $event->id;
        $booking->reference = 'BK-'.Str::upper(Str::random(10));
        $booking->status = 'Confirmed';
        $booking->quantity = $quantity;
        $booking->paid = ! $event->isFree();
        $booking->amount = $event->price * $quantity;
        $booking->save();
    }

    /** Days ahead, hour, length, title, place, category, seats, price, sold, held by the demo guest, text. */
    private static function samples(): array
    {
        return [
            [6, 18, 3, 'Laravel evening: from idea to live site', 'Arfa Tower, Lahore', 'Technology', 40, 0, 22, 0, "Three short talks about building with Laravel, followed by open questions.\n\nBring a laptop if you want to follow along. Beginners are welcome."],
            [9, 19, 4, 'Qawwali under the stars', 'Alhamra Arts Council, Lahore', 'Music', 300, 1500, 184, 2, "An open air night of qawwali with two groups and a tea break in between.\n\nSeating is on the floor in front and on chairs at the back. Please arrive half an hour early."],
            [13, 10, 6, 'Block printing for a day', 'Walled City, Lahore', 'Arts', 16, 3500, 13, 0, "Learn to carve a simple block, mix the colours and print your own ajrak style scarf.\n\nAll materials and lunch are included. You take the scarf home."],
            [18, 17, 5, 'Street food walk', 'Gawalmandi, Lahore', 'Food', 24, 1200, 24, 0, "Seven stops in one evening, with a local guide who knows every cook by name.\n\nWear comfortable shoes and come hungry."],
            [24, 9, 8, 'Small business clinic', 'Expo Centre, Lahore', 'Business', 120, 800, 47, 1, "Bring one problem from your shop or company and leave with a plan.\n\nSessions on pricing, delivery and selling online, plus one to one tables in the afternoon."],
            [31, 6, 4, 'Ten kilometres around the canal', 'Canal Road, Lahore', 'Sports', 500, 500, 268, 0, "A flat morning run with water every two kilometres.\n\nCollect your number the day before. Walking is fine too."],
            [40, 15, 2, 'Poetry reading', 'Lawrence Gardens, Lahore', 'Arts', 60, 0, 0, 0, 'Still looking for a second reader. This one is a draft, so visitors cannot see it.'],
        ];
    }
}
