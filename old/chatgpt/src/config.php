<?php
// src/config.php
// Configuration file. Edit these values after deployment.
// Keep this file secure and never commit credentials to public repos.

return [
    'db' => [
        'dsn' => 'mysql:host=127.0.0.1;dbname=open_dreams;charset=utf8mb4',
        'user' => 'root',
        'pass' => ''
    ],
    'base_url' => 'http://localhost', // change to your domain
    'uploads_tmp' => __DIR__ . '/../public/uploads',
    'max_upload_bytes' => 2 * 1024 * 1024, // 2MB
    // Google Drive (optional)
    'google' => [
        'credentials_json' => __DIR__ . '/credentials.json',
        'drive_folder_id' => ''
    ],
    // SMTP config (for PHPMailer)
    'smtp' => [
        'host' => 'smtp.example.com',
        'port' => 587,
        'user' => 'user@example.com',
        'pass' => 'password',
        'from_email' => 'noreply@opendreams.org',
        'from_name' => 'Open Dreams'
    ]
];
