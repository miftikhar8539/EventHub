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

// Every address goes through Laravel. Without this an address that is also a file name in the
// project, such as /composer.json, shows the home page instead of "not found".
$_SERVER['SCRIPT_NAME'] = $_SERVER['PHP_SELF'] = '/index.php';
$_SERVER['SCRIPT_FILENAME'] = dirname(__DIR__).'/public/index.php';
unset($_SERVER['PATH_INFO']);

require __DIR__.'/../public/index.php';
