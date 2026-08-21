<?php
// public/dashboard.php
// Student dashboard - shows profile, uploads, events, and document upload form.

require_once __DIR__ . '/../src/db.php';
require_once __DIR__ . '/../src/auth.php';
session_start();
require_login();

$user_id = $_SESSION['user_id'];

// fetch user info
$stmt = $pdo->prepare('SELECT id, full_name, email, phone FROM users WHERE id = ?');
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// fetch academic info
$stmt = $pdo->prepare('SELECT * FROM academic_info WHERE user_id = ?');
$stmt->execute([$user_id]);
$academic = $stmt->fetch();

// fetch files
$stmt = $pdo->prepare('SELECT * FROM documents WHERE user_id = ?');
$stmt->execute([$user_id]);
$files = $stmt->fetchAll();

// fetch upcoming 3 events
$stmt = $pdo->prepare('SELECT id, title, event_date, event_time FROM events WHERE event_date >= CURDATE() ORDER BY event_date ASC LIMIT 3');
$stmt->execute();
$events = $stmt->fetchAll();
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Dashboard</title></head><body>
<h2>Welcome, <?php echo htmlspecialchars($user['full_name']); ?></h2>
<p><a href="/logout.php">Logout</a></p>

<section>
  <h3>Profile</h3>
  <p>Email: <?php echo htmlspecialchars($user['email']); ?></p>
  <p>Phone: <?php echo htmlspecialchars($user['phone']); ?></p>
</section>

<section>
  <h3>Uploaded Documents (Max 2MB each)</h3>
  <?php if ($files): ?>
    <ul>
      <?php foreach($files as $f): ?>
        <li><?php echo htmlspecialchars($f['file_type']); ?> — <a href="<?php echo htmlspecialchars($f['file_path']); ?>" target="_blank"><?php echo htmlspecialchars($f['file_name']); ?></a> (<?php echo htmlspecialchars($f['uploaded_at']); ?>)</li>
      <?php endforeach; ?>
    </ul>
  <?php else: ?>
    <p>No documents uploaded yet.</p>
  <?php endif; ?>

  <h4>Upload a document</h4>
  <form method="post" action="/upload_file.php" enctype="multipart/form-data">
    <label>Document type<br>
      <select name="file_type">
        <option value="results">Results / Transcript</option>
        <option value="certificate">Certificate</option>
        <option value="other">Other</option>
      </select>
    </label><br><br>
    <label>Select file (PDF/JPG/PNG, max 2MB)<br><input type="file" name="file" required></label><br><br>
    <button type="submit">Upload</button>
  </form>
</section>

<section>
  <h3>Upcoming Events</h3>
  <?php if ($events): ?>
    <ul>
    <?php foreach($events as $ev): ?>
      <li><?php echo htmlspecialchars($ev['title']); ?> — <?php echo htmlspecialchars($ev['event_date']); ?> <?php echo htmlspecialchars($ev['event_time']); ?></li>
    <?php endforeach; ?>
    </ul>
  <?php else: ?>
    <p>No events scheduled.</p>
  <?php endif; ?>
</section>

<section>
  <h3>WhatsApp</h3>
  <p><a href="https://chat.whatsapp.com/YOUR_GROUP_LINK" target="_blank">Join the WhatsApp group</a></p>
</section>

</body></html>
