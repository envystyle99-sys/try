<?php
// public/admin/broadcast.php
// Simple broadcast form. Note: This example sends via PHP mail() if configured on server.
// For production use, integrate with SMTP (PHPMailer + SMTP provider) for reliability.

require_once __DIR__ . '/../../src/db.php';
require_once __DIR__ . '/../../src/auth.php';
session_start();
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject = trim($_POST['subject'] ?? '');
    $body = trim($_POST['body'] ?? '');
    if ($subject && $body) {
        // fetch recipient emails
        $stmt = $pdo->query('SELECT email FROM mailing_list');
        $recipients = $stmt->fetchAll();
        $sent = 0;
        foreach($recipients as $r) {
            // using mail() for simplicity; replace with PHPMailer in production
            $to = $r['email'];
            $headers = 'From: noreply@opendreams.org' . "\r\n" .
                       'Reply-To: noreply@opendreams.org' . "\r\n" .
                       'X-Mailer: PHP/' . phpversion();
            if (mail($to, $subject, $body, $headers)) $sent++;
            // small pause to reduce server load
            usleep(100000);
        }
        $msg = "Sent to $sent recipients.";
    } else {
        $err = "Provide subject and body.";
    }
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Broadcast Email</title></head><body>
<h2>Broadcast Email</h2>
<?php if (!empty($msg)) echo "<p style='color:green;'>$msg</p>"; ?>
<?php if (!empty($err)) echo "<p style='color:red;'>$err</p>"; ?>
<form method="post">
  <label>Subject<br><input name="subject" required></label><br><br>
  <label>Body<br><textarea name="body" rows="10" required></textarea></label><br><br>
  <button type="submit">Send</button>
</form>
<p><a href="/admin/index.php">Back</a></p>
</body></html>
