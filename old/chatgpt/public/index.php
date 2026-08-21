<?php
// public/index.php
// Simple homepage that lists upcoming events (from DB) and links to register/login.
// This is a minimal, readable example with comments for learning and modification.

require_once __DIR__ . '/../src/db.php';

// Fetch next 5 upcoming events
$stmt = $pdo->prepare('SELECT id, title, description, event_date, event_time, location FROM events WHERE event_date >= CURDATE() ORDER BY event_date ASC LIMIT 5');
$stmt->execute();
$events = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Open Dreams - Home</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    body { font-family: Arial, sans-serif; max-width:900px; margin:20px auto; padding:0 10px; }
    header { display:flex; justify-content:space-between; align-items:center; }
    nav a { margin-right:10px; }
    .event { border:1px solid #ddd; padding:10px; margin:10px 0; border-radius:6px; }
    .small { font-size:0.9em; color:#555; }
    footer { margin-top:30px; font-size:0.9em; color:#666; }
  </style>
</head>
<body>
<header>
  <h1>Open Dreams</h1>
  <nav>
    <a href="/register.php">Register</a>
    <a href="/login.php">Login</a>
  </nav>
</header>

<section>
  <h2>Upcoming Events</h2>
  <?php if (!$events): ?>
    <p>No upcoming events.</p>
  <?php else: ?>
    <?php foreach($events as $ev): ?>
      <div class="event">
        <strong><?php echo htmlspecialchars($ev['title']); ?></strong>
        <div class="small"><?php echo htmlspecialchars($ev['event_date']); ?> <?php echo htmlspecialchars($ev['event_time']); ?> — <?php echo htmlspecialchars($ev['location']); ?></div>
        <p><?php echo nl2br(htmlspecialchars($ev['description'])); ?></p>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</section>

<section>
  <h2>Join our WhatsApp</h2>
  <p><a href="https://chat.whatsapp.com/YOUR_GROUP_LINK" target="_blank">Click to join WhatsApp group</a></p>
</section>

<footer>
  <p>Built for the Open Dreams counselor team. Contact: admin@opendreams.org</p>
</footer>
</body>
</html>
