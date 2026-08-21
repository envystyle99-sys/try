<?php require_once 'inc/header.php'; if(empty($_SESSION['user_id'])){ header('Location: login.php'); exit; } $pdo=db(); if($_SERVER['REQUEST_METHOD']==='POST'){ csrf_check(); $phone=trim($_POST['phone']??''); $region=trim($_POST['region']??''); $school=trim($_POST['school']??''); $year=intval($_POST['graduation_year']??0); $stmt=$pdo->prepare('UPDATE users SET phone=?,region=?,school=?,graduation_year=? WHERE id=?'); $stmt->execute([$phone,$region,$school,$year,$_SESSION['user_id']]); flash_set('Profile updated'); header('Location: profile.php'); exit; } $stmt=$pdo->prepare('SELECT * FROM users WHERE id=? LIMIT 1'); $stmt->execute([$_SESSION['user_id']]); $user=$stmt->fetch(); ?>
<h2>Your Profile</h2>
<form method="post" class="form-card">
  <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
  <label>First name<input value="<?= e($user['first_name']) ?>" disabled></label>
  <label>Last name<input value="<?= e($user['last_name']) ?>" disabled></label>
  <label>Email<input value="<?= e($user['email']) ?>" disabled></label>
  <label>Phone<input name="phone" value="<?= e($user['phone']) ?>"></label>
  <label>Region<input name="region" value="<?= e($user['region']) ?>"></label>
  <label>School<input name="school" value="<?= e($user['school']) ?>"></label>
  <label>Graduation year<input name="graduation_year" value="<?= e($user['graduation_year']) ?>"></label>
  <button class="btn">Save profile</button>
</form>
<?php require_once 'inc/footer.php'; ?>