<?php
require 'config.php'; admin_only();
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  check_csrf();
  if (($_POST['act'] ?? '') === 'delete') {
    $s = $db->prepare('SELECT file FROM photos WHERE id=?'); $s->execute([(int)$_POST['id']]); $f = $s->fetchColumn();
    if ($f) { $db->prepare('DELETE FROM photos WHERE id=?')->execute([(int)$_POST['id']]); $c = $db->prepare('SELECT COUNT(*) FROM photos WHERE file=?'); $c->execute([$f]); if (!(int)$c->fetchColumn()) @unlink(UPLOAD_DIR . basename($f)); $msg = 'Photo deleted.'; }
  }
  if (($_POST['act'] ?? '') === 'tv') {
    foreach ([1, 2, 3] as $f) $db->prepare('UPDATE tv_settings SET enabled=?, seconds=? WHERE floor=?')->execute([isset($_POST["en$f"]) ? 1 : 0, max(3, min(60, (int)($_POST["sec$f"] ?? 6))), $f]);
    $msg = 'TV settings saved.';
  }
}
$st = $db->query("SELECT (SELECT COUNT(*) FROM visitors) v, (SELECT COUNT(*) FROM photos) p, (SELECT COUNT(*) FROM photos WHERE photo_type='family') f, (SELECT COUNT(*) FROM photos WHERE DATE(created_at)=CURDATE()) t")->fetch();
$recent = $db->query('SELECT p.*, v.name FROM photos p JOIN visitors v ON v.id=p.visitor_id ORDER BY p.id DESC LIMIT 12')->fetchAll();
$tvs = $db->query('SELECT * FROM tv_settings ORDER BY floor')->fetchAll();
$base = (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . rtrim(dirname($_SERVER['REQUEST_URI']), '/');
a_head('Dashboard'); ?>
<h1>Hello, <?= h($_SESSION['admin_name']) ?> 👋</h1><?php if ($msg) echo '<p class="ok">' . h($msg) . '</p>'; ?>
<div class="stats"><div><b><?= $st['v'] ?></b>Visitors</div><div><b><?= $st['p'] ?></b>Photos</div><div><b><?= $st['f'] ?></b>Family photos</div><div><b><?= $st['t'] ?></b>Today</div></div>
<h2>📺 Live slideshow</h2><div class="ss" id="ss"></div>
<h2 id="photos">Recent photos</h2><div class="grid">
<?php foreach ($recent as $p): ?><div><img src="uploads/<?= h($p['file']) ?>" alt=""><b><?= h($p['name']) ?></b><small><?= h($p['photo_type']) ?><?= $p['floor'] ? ' · Floor ' . (int)$p['floor'] : '' ?></small>
<form method="post" onsubmit="return confirm('Delete this photo?')"><?= csrf_field() ?><input type="hidden" name="act" value="delete"><input type="hidden" name="id" value="<?= $p['id'] ?>"><button class="sm danger">Delete</button></form></div>
<?php endforeach; if (!$recent) echo '<p>No photos yet.</p>'; ?></div>
<h2 id="tv">Floor TVs</h2><form method="post" class="tvs"><?= csrf_field() ?><input type="hidden" name="act" value="tv">
<?php foreach ($tvs as $t): ?><div class="tvcard"><h3>📺 Floor <?= $t['floor'] ?> TV</h3>
<label><input type="checkbox" name="en<?= $t['floor'] ?>" <?= $t['enabled'] ? 'checked' : '' ?>> Slideshow on</label>
<label>Seconds per photo <input type="number" name="sec<?= $t['floor'] ?>" min="3" max="60" value="<?= $t['seconds'] ?>"></label>
<code><?= h($base) ?>/tv.php?floor=<?= $t['floor'] ?></code></div><?php endforeach; ?>
<button class="btn lime">Save TV settings</button></form>
<script src="assets/slideshow.js"></script><script>startSlideshow(document.getElementById("ss"),"slides.php",5)</script>
<?php a_foot();
