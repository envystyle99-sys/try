<?php
// src/db.php
// Simple PDO database connection. This file returns a $pdo variable for inclusion.
// Requires src/config.php to be configured with correct DB credentials.

$config = require __DIR__ . '/config.php';
try {
    $pdo = new PDO($config['db']['dsn'], $config['db']['user'], $config['db']['pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    // In production, write to a log instead of echoing.
    die("DB connection error: " . $e->getMessage());
}
