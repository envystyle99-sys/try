<?php require_once 'inc/header.php'; $q=trim($_GET['q']??''); $res=[]; if($q){ $stmt=db()->prepare('SELECT id,title,description,event_date FROM events WHERE title LIKE ? OR description LIKE ? LIMIT 50'); $like='%'.$q.'%'; $stmt->execute([$like,$like]); $res=$stmt->fetchAll(); } ?>
<h2>Search events</h2>
<form method="get" class="form-inline">
  <label>Query<input name="q" value="<?= e($q) ?>"></label>
  <button class="btn">Search</button>
</form>
<?php if($q): ?>
  <h3>Results for "<?= e($q) ?>"</h3>
  <?php if($res): ?>
    <ul>
      <?php foreach($res as $r): ?>
        <li><strong><?= e($r['title']) ?></strong> — <?= e($r['event_date']) ?><p><?= e(substr($r['description'],0,180)) ?>...</p></li>
      <?php endforeach; ?>
    </ul>
  <?php else: ?>
    <p>No results.</p>
  <?php endif; ?>
<?php endif; ?>
<?php require_once 'inc/footer.php'; ?>