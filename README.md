# EventHub

An event booking platform built with Laravel 12. Organisers publish events, guests book tickets, admins approve organisers and keep an eye on sales.

**Live demo:** https://eventhub-laravel.vercel.app (the login page has buttons for the demo accounts)

![EventHub](public/assets/og.jpg)

## What it does

| Role | Can do |
| --- | --- |
| Visitor | Browse upcoming events, search by name, category, date and place |
| Attendee | Book up to 10 tickets per event, print the ticket, cancel until 24 hours before the start |
| Organiser | After approval: create, edit, publish and cancel events, see sales |
| Admin | Approve or decline organisers, change roles, see all bookings and revenue |

Payment is simulated. The app never asks for a card.

## How it is built

- **Laravel 12, PHP 8.2 or newer**, Blade, no front end build step
- **MySQL, PostgreSQL or SQLite**
- Form Requests for validation, Policies for access, one middleware for security headers
- Plain CSS and 100 lines of JavaScript. Every page also works without JavaScript

### Details worth a look

- **No overselling.** A booking runs in a transaction that locks the event row, and tickets are counted, not bookings. See [`BookingController`](app/Http/Controllers/BookingController.php).
- **Access rules in one place.** [`EventPolicy`](app/Policies/EventPolicy.php) hides drafts and blocks organisers who are not approved yet.
- **Login protection.** Five wrong tries lead to a wait, the session id changes at login, and the reset form never tells who has an account.
- **Shared demo accounts.** On the demo site public events are locked and [`DemoData`](app/Support/DemoData.php) puts the samples back every day.
- **Posters without photos.** Events without an image get a poster drawn as SVG from the event id.

## Run it on your computer

```bash
git clone https://github.com/miftikhar8539/EventHub.git
cd EventHub
composer setup
php artisan serve
```

`composer setup` creates an SQLite database with sample events and prints the password of the demo accounts. To get an admin, set `EVENTHUB_ADMIN_EMAIL` and `EVENTHUB_ADMIN_PASSWORD` in `.env` and run `php artisan db:seed`.

## Put it online

The live demo runs on Vercel with a free Neon PostgreSQL database in the same region. `vercel.json` holds the public settings. The `vercel` script in `composer.json` runs `php artisan eventhub:prepare` on every build: it updates the tables and fills an empty database once. Secrets (`APP_KEY`, `DATABASE_URL`, the admin login) live only in the project settings on Vercel.

## Tests

```bash
php artisan test
```

27 tests cover booking limits, access rules, login protection and the demo reset.

## Fonts

Anton and Archivo, both under the SIL Open Font License. The license texts are in `public/assets/fonts`.
