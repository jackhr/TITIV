<?php

declare(strict_types=1);

// Loads core (autoloader, .env, config/config.php, error handling) and this site's data functions.
require dirname(__DIR__) . '/core/bootstrap.php';
require __DIR__ . '/data/villas.php';
