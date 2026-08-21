<?php
// public/upload_file.php
// Handles file uploads from students, validates size/type, stores locally, records DB entry.
// NOTE: This version stores files on the server. You can replace storage with Google Drive upload using Google API.

require_once __DIR__ . '/../src/db.php';
require_once __DIR__ . '/../src/auth.php';
session_start();
require_login();

$config = require __DIR__ . '/../src/config.php';
$user_id = $_SESSION['user_id'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
    // validate file
    $f = $_FILES['file'];
    if ($f['error'] !== UPLOAD_ERR_OK) { die("Upload error code: " . $f['error']); }
    if ($f['size'] > $config['max_upload_bytes']) { die("File too large. Max 2MB."); }

    $allowed = ['application/pdf','image/jpeg','image/png'];
    // basic mime check
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $f['tmp_name']);
    finfo_close($finfo);
    if (!in_array($mime, $allowed)) { die("Unsupported file type: " . htmlspecialchars($mime)); }

    // prepare destination
    $userdir = __DIR__ . '/uploads/' . $user_id;
    if (!is_dir($userdir)) mkdir($userdir, 0755, true);

    $safe = preg_replace('/[^A-Za-z0-9._-]/', '_', basename($f['name']));
    $timestamp = time();
    $destname = $user_id . '_' . $timestamp . '_' . $safe;
    $dest = $userdir . '/' . $destname;

    if (!move_uploaded_file($f['tmp_name'], $dest)) {
        die("Failed to move uploaded file.");
    }

    // save record in DB
    $file_type = $_POST['file_type'] ?? 'other';
    $stmt = $pdo->prepare('INSERT INTO documents (user_id, file_type, file_name, file_path, uploaded_at) VALUES (?, ?, ?, ?, NOW())');
    $public_path = '/uploads/' . $user_id . '/' . $destname; // accessible path relative to web root
    $stmt->execute([$user_id, $file_type, $destname, $public_path]);

    header('Location: /dashboard.php');
    exit;
} else {
    echo "No file uploaded.";
}
