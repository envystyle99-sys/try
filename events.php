<?php require_once 'inc/header.php'; $pdo=db(); if($_SERVER['REQUEST_METHOD']==='POST' && !empty($_POST['create_event'])){ csrf_check(); $t=trim($_POST['title']??''); $d=trim($_POST['description']??''); $dt=trim($_POST['event_date']??''); $loc=trim($_POST['location']??''); if($t && $dt){ $stmt=$pdo->prepare('INSERT INTO events (title,description,event_date,location,created_at) VALUES (?,?,?,?,NOW())'); $stmt->execute([$t,$d,$dt,$loc]); flash_set('Event created'); header('Location: events.php'); exit; } else { flash_set('Title & date required'); } } $stmt=$pdo->query('SELECT * FROM events ORDER BY event_date ASC LIMIT 100'); $events=$stmt->fetchAll(); ?>
<h2>Upcoming Events</h2>
<?php if(!empty($_SESSION['user_id'])): ?>
<section class="card">
  <h3>Create Event</h3>
  <form method="post" class="form-card">
    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
    <input type="hidden" name="create_event" value="1">
    <label>Title<input name="title" required></label>
    <label>Description<textarea name="description"></textarea></label>
    <label>Date<input name="event_date" type="datetime-local" required></label>
    <label>Location<input name="location"></label>
    <button class="btn">Create event</button>
  </form>
</section>
<?php endif; ?>
<section class="grid events-grid">
  <?php foreach($events as $e): ?>
    <article class="card event-card">
      <h3><?= e($e['title']) ?></h3>
      <p><?= nl2br(e($e['description'])) ?></p>
      <p class="muted"><?= e($e['location']) ?> — <?= e($e['event_date']) ?></p>
    </article>
  <?php endforeach; ?>
</section>
<?php require_once 'inc/footer.php'; ?>