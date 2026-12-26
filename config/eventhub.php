<?php

return [
    // Shown before every price.
    'currency' => env('EVENTHUB_CURRENCY', 'Rs'),

    // One booking can hold up to this many tickets.
    'max_tickets' => (int) env('EVENTHUB_MAX_TICKETS', 10),

    // Bookings can be cancelled until this many hours before the start.
    'cancel_hours' => (int) env('EVENTHUB_CANCEL_HOURS', 24),

    // Turn off on hosts without a permanent disk.
    'image_uploads' => (bool) env('EVENTHUB_IMAGE_UPLOADS', true),

    // Shows the "demo site" note and the demo accounts on the login page.
    'demo' => (bool) env('EVENTHUB_DEMO', false),
    'demo_password' => env('EVENTHUB_DEMO_PASSWORD'),

    // Read by the seeder only.
    'admin_email' => env('EVENTHUB_ADMIN_EMAIL'),
    'admin_password' => env('EVENTHUB_ADMIN_PASSWORD'),

    'categories' => ['Technology', 'Business', 'Music', 'Arts', 'Food', 'Sports', 'Education'],
];
