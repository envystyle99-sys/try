<?php
// public/admin/events.php
// Create, edit, delete simple events. Admin-only.
require_once __DIR__ . '/../../src/db.php';
require_once __DIR__ . '/../../src/auth.php';
session_start();
require_admin();

$action = $_POST['action'] ?? '';
if ($action === 'create') {
    $title = trim($_POST['title'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $date = $_POST['event_date'] ?? '';
    $time = $_POST['event_time'] ?? '';
    $location = trim($_POST['location'] ?? '');
    if ($title && $date) {
        $stmt = $pdo->prepare('INSERT INTO events (title, description, event_date, event_time, location, created_at) VALUES (?, ?, ?, ?, ?, NOW())');
        $stmt->execute([$title, $desc, $date, $time, $location]);
        $msg = "Event created.";
    } else {
        $err = "Title and date required.";
    }
}

// fetch events
$stmt = $pdo->query('SELECT * FROM events ORDER BY event_date DESC LIMIT 200');
$events = $stmt->fetchAll();
?>
<!doctype html><html><head><meta charset="utf-8"><title>Manage Events</title></head><body>
<h2>Manage Events</h2>
<?php if (!empty($msg)) echo "<p style='color:green;'>$msg</p>"; ?>
<?php if (!empty($err)) echo "<p style='color:red;'>$err</p>"; ?>

<h3>Create Event</h3>
<form method="post" action="/admin/events.php">
  <input type="hidden" name="action" value="create">
  <label>Title<br><input name="title" required></label><br><br>
  <label>Description<br><textarea name="description"></textarea></label><br><br>
  <label>Date<br><input type="date" name="event_date" required></label><br><br>
  <label>Time<br><input type="time" name="event_time"></label><br><br>
  <label>Location<br><input name="location"></label><br><br>
  <button type="submit">Create</button>
</form>

<h3>Existing Events</h3>
<table border="1" cellpadding="6" cellspacing="0">
<tr><th>ID</th><th>Title</th><th>Date</th><th>Time</th><th>Location</th></tr>
<?php foreach($events as $e): ?>
  <tr>
    <td><?php echo intval($e['id']); ?></td>
    <td><?php echo htmlspecialchars($e['title']); ?></td>
    <td><?php echo htmlspecialchars($e['event_date']); ?></td>
    <td><?php echo htmlspecialchars($e['event_time']); ?></td>
    <td><?php echo htmlspecialchars($e['location']); ?></td>
  </tr>
<?php endforeach; ?>
</table>

<p><a href="/admin/index.php">Back to dashboard</a></p>
</body></html>
