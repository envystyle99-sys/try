<?php require_once 'inc/header.php'; if($_SERVER['REQUEST_METHOD']==='POST'){ csrf_check(); $email=trim($_POST['email']??''); if($email){ $stmt=db()->prepare('SELECT id FROM users WHERE email=? LIMIT 1'); $stmt->execute([$email]); $u=$stmt->fetch(); if($u){ $token=bin2hex(random_bytes(16)); $stmt=db()->prepare('INSERT INTO password_resets (user_id,token,created_at) VALUES (?,?,NOW())'); $stmt->execute([$u['id'],$token]); flash_set('Reset token generated in DB (in production email would be sent)'); } else { flash_set('If that email exists, reset will be sent'); } } } ?>
<h2>Reset Password</h2>
<form method="post" class="form-card">
  <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
  <label>Email<input name="email" type="email" required></label>
  <button class="btn">Request reset</button>
</form>
<?php require_once 'inc/footer.php'; ?>