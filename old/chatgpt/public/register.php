<?php
// public/register.php
// Minimal registration form and handler.
// Comments included so you can extend fields (e.g., academic info) easily.

require_once __DIR__ . '/../src/db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $category = $_POST['category'] ?? 'al';

    // Basic validation
    if (!$fullname || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
        $error = "Provide name, valid email and password (min 6 chars).";
    } else {
        // Check if email exists
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = "Email already registered. Try to login.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO users (full_name, email, phone, password_hash, role) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([$fullname, $email, $phone, $hash, 'student']);
            $userId = $pdo->lastInsertId();

            // create academic row (minimal) - can be extended
            $stmt = $pdo->prepare('INSERT INTO academic_info (user_id, category) VALUES (?, ?)');
            $stmt->execute([$userId, $category]);

            // create uploads folder
            $uploaddir = __DIR__ . '/uploads/' . $userId;
            if (!is_dir($uploaddir)) mkdir($uploaddir, 0755, true);

            $_SESSION['user_id'] = $userId;
            $_SESSION['full_name'] = $fullname;
            $_SESSION['role'] = 'student';
            header('Location: /dashboard.php');
            exit;
        }
    }
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Register</title></head><body>
<h2>Register</h2>
<?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
<form method="post" action="/register.php">
  <label>Full name<br><input name="fullname" required></label><br><br>
  <label>Email<br><input name="email" type="email" required></label><br><br>
  <label>Phone<br><input name="phone"></label><br><br>
  <label>Password<br><input name="password" type="password" required></label><br><br>
  <label>Category<br>
    <select name="category">
      <option value="ol">GCE O/L</option>
      <option value="al" selected>GCE A/L</option>
      <option value="degree">Degree Holder</option>
    </select>
  </label><br><br>
  <button type="submit">Register</button>
</form>
<p><a href="/login.php">Already have an account? Login</a></p>
</body></html>
