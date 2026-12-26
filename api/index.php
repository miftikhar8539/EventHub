<?php

// Entry point on Vercel. Only /tmp can be written there, so Laravel's
// compiled views and caches go to that folder.
foreach (['views', 'cache'] as $folder) {
    @mkdir("/tmp/{$folder}", 0700, true);
}

foreach ([
    'VIEW_COMPILED_PATH' => '/tmp/views',
    'APP_SERVICES_CACHE' => '/tmp/cache/services.php',
    'APP_PACKAGES_CACHE' => '/tmp/cache/packages.php',
    'APP_CONFIG_CACHE' => '/tmp/cache/config.php',
    'APP_ROUTES_CACHE' => '/tmp/cache/routes.php',
    'APP_EVENTS_CACHE' => '/tmp/cache/events.php',
] as $name => $value) {
    $_ENV[$name] = $_SERVER[$name] = $value;
    putenv("{$name}={$value}");
}

require __DIR__.'/../public/index.php';
