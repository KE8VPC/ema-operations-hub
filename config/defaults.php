<?php
declare(strict_types=1);

return [
    'app' => [
        'name' => 'EMA Operations Hub',
        'environment' => 'production',
        'debug' => false,
        'installed' => false,
        'base_url' => '',
        'base_path' => '',
        'timezone' => 'America/New_York',
        'session_name' => 'county_ema_session',
        'key' => '',
        'theme' => 'default',
    ],
    'db' => ['host' => 'localhost', 'port' => 3306, 'name' => '', 'user' => '', 'password' => '', 'charset' => 'utf8mb4'],
    'security' => ['session_lifetime' => 7200, 'max_login_attempts' => 5, 'lockout_seconds' => 900],
    'uploads' => [
        'max_bytes' => 10485760,
        'document_max_bytes' => 10485760,
        'video_max_bytes' => 104857600,
        'allowed_extensions' => ['pdf','png','jpg','jpeg','doc','docx','xls','xlsx','csv','mp4'],
    ],
];
