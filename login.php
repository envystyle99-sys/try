<?php require_once 'inc/header.php'; if($_SERVER['REQUEST_METHOD']==='POST'){ csrf_check(); $email=$_POST['email']??''; $pass=$_POST['password']??''; $stmt=db()->prepare('SELECT id,password,first_name FROM users WHERE email=? LIMIT 1'); $stmt->execute([$email]); $u=$stmt->fetch(); if($u && password_verify($pass,$u['password'])){ $_SESSION['user_id']=$u['id']; flash_set('Welcome '.$u['first_name']); header('Location: dashboard.php'); exit; } else { flash_set('Invalid credentials'); } } ?>
<h2>Login</h2>
<form method="post" class="form-card">
  <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
  <label>Email<input name="email" type="email" required></label>
  <label>Password<input name="password" type="password" required></label>
  <button class="btn">Login</button>
  <p><a href="/reset_password.php">Forgot password?</a></p>
</form>
<?php require_once 'inc/footer.php'; ?>