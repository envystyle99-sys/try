<?php require_once 'inc/header.php'; if(empty($_SESSION['user_id'])){ header('Location: login.php'); exit; } if($_SERVER['REQUEST_METHOD']==='POST' && isset($_FILES['doc'])){ csrf_check(); $allowed=['application/pdf','image/jpeg','image/png']; if($_FILES['doc']['size']>4*1024*1024){ flash_set('File too large'); header('Location: dashboard.php'); exit; } if(!in_array($_FILES['doc']['type'],$allowed)){ flash_set('Invalid file type'); header('Location: dashboard.php'); exit; } $doctype=preg_replace('/[^a-z0-9_\-]/','',$_POST['doctype']??'doc'); $ext=pathinfo($_FILES['doc']['name'],PATHINFO_EXTENSION); $name=$_SESSION['user_id'].'_'.$doctype.'_'.time().'.'.$ext; $dir=__DIR__.'/uploads'; if(!is_dir($dir)) mkdir($dir,0755,true); $path=$dir.'/'.$name; if(move_uploaded_file($_FILES['doc']['tmp_name'],$path)){ $stmt=db()->prepare('INSERT INTO documents (user_id,doctype,filename,uploaded_at) VALUES (?,?,?,NOW())'); $stmt->execute([$_SESSION['user_id'],$doctype,$name]); flash_set('Upload successful'); header('Location: dashboard.php'); exit; } else { flash_set('Upload failed'); } } $stmt=db()->prepare('SELECT * FROM documents WHERE user_id=? ORDER BY uploaded_at DESC'); $stmt->execute([$_SESSION['user_id']]); $docs=$stmt->fetchAll(); ?>
<h2>Dashboard</h2>
<section class="card">
  <h3>Upload Document</h3>
  <form method="post" enctype="multipart/form-data" class="form-inline">
    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
    <label>Choose file<input type="file" name="doc" required></label>
    <label>Type<select name="doctype"><option value="transcript">Transcript</option><option value="essay">Essay</option><option value="photo">Photo</option></select></label>
    <button class="btn">Upload</button>
  </form>
</section>
<section class="card">
  <h3>Your Documents</h3>
  <?php if($docs): ?><ul class="docs"><?php foreach($docs as $d): ?><li><?= e($d['doctype']) ?> — <a href="/uploads/<?= e($d['filename']) ?>" target="_blank"><?= e($d['filename']) ?></a> (<?= e($d['status']) ?>)</li><?php endforeach; ?></ul><?php else: ?><p>No documents yet.</p><?php endif; ?>
</section>
<?php require_once 'inc/footer.php'; ?>