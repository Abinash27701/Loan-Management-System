<?php
return [
    'db' => [
        'host' => '127.0.0.1',
        'name' => 'lms_db',
        'user' => 'root',
        'pass' => '',
        'charset' => 'utf8mb4',
    ],
    'app' => [
        'base_url' => '/lms_project/public',
        'upload_dir' => dirname(__DIR__) . '/storage/uploads',
        'upload_url' => '/lms_project/storage/uploads',
        'max_upload_size' => 5 * 1024 * 1024,
        'allowed_upload_types' => ['image/jpeg', 'image/png', 'application/pdf'],
    ],
];
