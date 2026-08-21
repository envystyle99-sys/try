<?php
// src/auth.php
// Authentication helpers. Use require_login() and require_admin() to protect pages.
// session_start() should be called in pages before using these functions.

function is_logged_in() {
    return !empty($_SESSION['user_id']);
}

function require_login() {
    if (!is_logged_in()) {
        header('Location: /login.php');
        exit;
    }
}

function is_admin() {
    return !empty($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function require_admin() {
    if (!is_admin()) {
        http_response_code(403);
        echo "Forbidden - admin only.";
        exit;
    }
}
