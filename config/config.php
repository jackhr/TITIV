<?php

declare(strict_types=1);

use Core\Env;

/*
 * Site settings. Values that differ per server (or are secret) come from .env; see .env.example.
 * This file is committed: never put a password or key here.
 */

$env = Env::get('APP_ENV', 'production');
if (!in_array($env, ['production', 'staging', 'local'], true)) {
    throw new RuntimeException('APP_ENV must be production, staging or local');
}

return [
    'app' => [
        'name' => 'Titi Vacation Homes',
        'env' => $env,
        'url' => rtrim((string) Env::get('APP_URL', 'https://titivacationhomes.com'), '/'),
        'timezone' => 'America/Antigua',
    ],

    'db' => [
        'host' => Env::get('DB_HOST', 'localhost'),
        'port' => (int) Env::get('DB_PORT', '3306'),
        'name' => Env::get('DB_NAME', ''),
        'user' => Env::get('DB_USER', ''),
        'password' => Env::get('DB_PASSWORD', ''),
    ],

    'session' => [
        'name' => 'titiv_admin',
        'idle_seconds' => 8 * 3600,
    ],

    // Villa photo uploads: public/uploads/villas/<slug>/<width>/<file>.jpg
    'photos' => [
        'widths' => [1500, 2000, 3000],
        'max_bytes' => 25 * 1024 * 1024,
    ],
];
