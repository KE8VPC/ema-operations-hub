<?php
declare(strict_types=1);

return [
    'app' => [
        'name' => 'OPSHUB',
        'environment' => 'production',
        'debug' => false,
        'installed' => false,
        'base_url' => '',
        'base_path' => '',
        'timezone' => 'America/New_York',
        'session_name' => 'opshub_session',
        'key' => '',
        'theme' => 'default',
    ],
    'updates' => ['mode'=>'local','feed_url'=>'','github_repository'=>'','github_channel'=>'stable','automatic_code_updates'=>false,'automatic_owner_id'=>0,'public_key'=>'hkPj+K24KWL/jR6RSlIrBRDONR7zdmuesVDXjNccB+c=','work_dir'=>'','public_root'=>''],
    'db' => ['host' => 'localhost', 'port' => 3306, 'name' => '', 'user' => '', 'password' => '', 'charset' => 'utf8mb4'],
    'security' => ['session_lifetime' => 7200, 'max_login_attempts' => 5, 'lockout_seconds' => 900],
    'uploads' => [
        'max_bytes' => 10485760,
        'document_max_bytes' => 10485760,
        'video_max_bytes' => 104857600,
        'allowed_extensions' => ['pdf','png','jpg','jpeg','doc','docx','xls','xlsx','csv','mp4'],
    ],
];
