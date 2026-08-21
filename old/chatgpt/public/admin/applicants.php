<?php
// public/admin/applicants.php
// View and filter applicants. Admin-only.
require_once __DIR__ . '/../../src/db.php';
require_once __DIR__ . '/../../src/auth.php';
session_start();
require_admin();

// simple list
$stmt = $pdo->query('SELECT u.id, u.full_name, u.email, a.category FROM users u LEFT JOIN academic_info a ON a.user_id = u.id ORDER BY u.created_at DESC LIMIT 200');
$rows = $stmt->fetchAll();
?>
<!doctype html><html><head><meta charset="utf-8"><title>Applicants</title></head><body>
<h2>Applicants</h2>
<p><a href="/admin/index.php">Back to admin</a></p>
<table border="1" cellpadding="6" cellspacing="0">
  <tr><th>ID</th><th>Name</th><th>Email</th><th>Category</th><th>Actions</th></tr>
  <?php foreach($rows as $r): ?>
    <tr>
      <td><?php echo intval($r['id']); ?></td>
      <td><?php echo htmlspecialchars($r['full_name']); ?></td>
      <td><?php echo htmlspecialchars($r['email']); ?></td>
      <td><?php echo htmlspecialchars($r['category']); ?></td>
      <td><a href="/admin/view_applicant.php?id=<?php echo intval($r['id']); ?>">View</a></td>
    </tr>
  <?php endforeach; ?>
</table>
</body></html>
