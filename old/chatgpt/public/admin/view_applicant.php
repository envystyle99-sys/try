<?php
// public/admin/view_applicant.php
// View single applicant profile and files.
require_once __DIR__ . '/../../src/db.php';
require_once __DIR__ . '/../../src/auth.php';
session_start();
require_admin();

$id = intval($_GET['id'] ?? 0);
if (!$id) { echo "Invalid id"; exit; }

$stmt = $pdo->prepare('SELECT u.*, a.* FROM users u LEFT JOIN academic_info a ON a.user_id = u.id WHERE u.id = ?');
$stmt->execute([$id]);
$user = $stmt->fetch();
if (!$user) { echo "Not found"; exit; }

$stmt = $pdo->prepare('SELECT * FROM documents WHERE user_id = ?');
$stmt->execute([$id]);
$files = $stmt->fetchAll();
?>
<!doctype html><html><head><meta charset="utf-8"><title>Applicant</title></head><body>
<h2>Applicant: <?php echo htmlspecialchars($user['full_name']); ?></h2>
<p>Email: <?php echo htmlspecialchars($user['email']); ?></p>
<h3>Academic</h3>
<p>Category: <?php echo htmlspecialchars($user['category'] ?? ''); ?></p>
<p>Exam year: <?php echo htmlspecialchars($user['exam_year'] ?? ''); ?></p>

<h3>Files</h3>
<?php if ($files): ?>
  <ul>
  <?php foreach($files as $f): ?>
    <li><?php echo htmlspecialchars($f['file_type']); ?> — <a href="<?php echo htmlspecialchars($f['file_path']); ?>" target="_blank"><?php echo htmlspecialchars($f['file_name']); ?></a></li>
  <?php endforeach; ?>
  </ul>
<?php else: ?>
  <p>No files uploaded.</p>
<?php endif; ?>

<p><a href="/admin/applicants.php">Back</a></p>
</body></html>
