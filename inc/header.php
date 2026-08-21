<?php
// header include: loads config and helpers, finds current user if logged in
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__.'/../config.php';
require_once __DIR__.'/helpers.php';
$currentUser = null;
if (!empty($_SESSION['user_id'])){
    try{ $stmt = db()->prepare('SELECT id,first_name,last_name,email FROM users WHERE id=? LIMIT 1'); $stmt->execute([$_SESSION['user_id']]); $currentUser = $stmt->fetch(); }catch(Exception){}
}
?><!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Open Dreams</title>
  <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<header class="site-header">
  <div class="container header-inner">
    <a class="brand" href="/index.php">Open Dreams</a>
    <nav class="main-nav">
      <a href="/index.php">Home</a>
      <a href="/events.php">Events</a>
      <a href="/search.php">Search</a>
      <?php if($currentUser): ?>
        <a href="/dashboard.php">Dashboard</a>
        <a href="/profile.php">Profile</a>
        <a href="/logout.php">Logout</a>
      <?php else: ?>
        <a href="/register.php">Register</a>
        <a href="/login.php">Login</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<main class="container">
  <?php if($m = flash_get()): ?><div class="flash"><?= e($m) ?></div><?php endif; ?>
