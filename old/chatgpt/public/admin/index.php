<?php
// public/admin/index.php
// Basic admin dashboard (requires admin role).
require_once __DIR__ . '/../../src/db.php';
require_once __DIR__ . '/../../src/auth.php';
session_start();
require_admin();

// simple stats
$stmt = $pdo->query('SELECT COUNT(*) AS total_users FROM users');
$totalUsers = $stmt->fetchColumn();
$stmt = $pdo->query('SELECT COUNT(*) AS total_docs FROM documents');
$totalDocs = $stmt->fetchColumn();
?>
<!doctype html><html><head><meta charset="utf-8"><title>Admin Dashboard</title></head><body>
<h2>Admin Dashboard</h2>
<p><a href="/logout.php">Logout</a></p>
<ul>
  <li>Total registered users: <?php echo intval($totalUsers); ?></li>
  <li>Total uploaded documents: <?php echo intval($totalDocs); ?></li>
</ul>
<p><a href="/admin/applicants.php">Manage Applicants</a> | <a href="/admin/events.php">Manage Events</a> | <a href="/admin/broadcast.php">Broadcast Email</a></p>
</body></html>
