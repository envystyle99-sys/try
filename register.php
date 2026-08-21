<?php require_once 'inc/header.php'; if($_SERVER['REQUEST_METHOD']==='POST'){ csrf_check(); $first=trim($_POST['first']??''); $last=trim($_POST['last']??''); $email=trim($_POST['email']??''); $pass=$_POST['password']??''; if(!$first||!$last||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($pass)<6){ flash_set('Please complete fields and use 6+ char password'); } else { $hash=password_hash($pass,PASSWORD_DEFAULT); $stmt=db()->prepare('INSERT INTO users (first_name,last_name,email,password,created_at) VALUES (?,?,?,?,NOW())'); $stmt->execute([$first,$last,$email,$hash]); flash_set('Registered. Please log in.'); header('Location: login.php'); exit; } } ?>
<h2>Register</h2>
<form method="post" class="form-card">
  <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
  <label>First name<input name="first" required></label>
  <label>Last name<input name="last" required></label>
  <label>Email<input name="email" type="email" required></label>
  <label>Password<input name="password" type="password" required></label>
  <button class="btn">Register</button>
</form>
<?php require_once 'inc/footer.php'; ?>