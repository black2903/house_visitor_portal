<?php
require 'config.php'; visitor_only();
if (empty($_SESSION['v']['name'])) go('index.php');
// Recognise returning visitors by NAME: load every earlier visitor with this name (newest first)
$s = $db->prepare('SELECT * FROM visitors WHERE name=? ORDER BY last_visit DESC, id DESC'); $s->execute([$_SESSION['v']['name']]);
$matches = $s->fetchAll(); $known = $matches[0] ?? null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  check_csrf();
  $phone = preg_replace('/[\s-]/', '', trim($_POST['phone'] ?? '')); $type = ($_POST['type'] ?? '') === 'family' ? 'family' : 'guest';
  $email = trim($_POST['email'] ?? ''); $name = $_SESSION['v']['name'];
  if (!preg_match('/^[0-9]{10}$/', $phone)) { $_SESSION['err'] = 'Please enter a 10-digit mobile number (digits only).'; go('phone.php'); }
  if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) { $_SESSION['err'] = 'That email doesn’t look right.'; go('phone.php'); }
  $s = $db->prepare('SELECT * FROM visitors WHERE phone=? AND name=?'); $s->execute([$phone, $name]); $row = $s->fetch();
  if ($row) {
    $db->prepare('UPDATE visitors SET email=?, visitor_type=?, last_visit=NOW() WHERE id=?')->execute([$email ?: null, $type, $row['id']]);
    $vid = (int)$row['id']; $returning = true; $trusted = hash_equals($row['token'], $_COOKIE['vtoken'] ?? '');
  } else {
    $tok = bin2hex(random_bytes(16));
    $db->prepare('INSERT INTO visitors (token,name,phone,email,visitor_type) VALUES (?,?,?,?,?)')->execute([$tok, $name, $phone, $email ?: null, $type]);
    $vid = (int)$db->lastInsertId(); $returning = false; $trusted = true;
    setcookie('vtoken', $tok, ['expires' => time() + 31536000, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax']);
  }
  $_SESSION['v'] += ['id' => $vid, 'returning' => $returning, 'trusted' => $trusted, 'type' => $type];
  go('photo.php');
}
v_head('Contact', 1); ?>
<h1>📱 Hi, <?= h($_SESSION['v']['name']) ?>!</h1>
<?php if ($known): ?><p class="notice">✨ Welcome back! We found your details from your last visit — change anything that’s different.</p><?php else: ?><p class="sub">Just a few details so your host can reach you.</p><?php endif; ?>
<?php if (count($matches) > 1): ?><p class="sub">More than one visitor is called “<?= h($_SESSION['v']['name']) ?>” — tap your number:</p><div><?php foreach (array_slice($matches, 0, 4) as $m): ?><button type="button" class="btn ghost" style="width:auto;display:inline-block;padding:8px 14px;font-size:14px;margin:4px" onclick="document.querySelector('[name=phone]').value='<?= h($m['phone']) ?>'"><?= h($m['phone']) ?></button><?php endforeach; ?></div><?php endif; ?>
<form method="post" class="card"><?= csrf_field() ?>
<label>Phone number</label><input type="tel" name="phone" value="<?= h($known['phone'] ?? '') ?>" placeholder="10-digit mobile number" required inputmode="numeric" maxlength="10" pattern="[0-9]{10}" title="Enter a 10-digit mobile number" oninput="this.value=this.value.replace(/\D/g,'').slice(0,10)">
<label>Email <small>(optional)</small></label><input type="text" name="email" value="<?= h($known['email'] ?? '') ?>" placeholder="you@example.com">
<label>I am visiting as</label>
<div class="seg"><label><input type="radio" name="type" value="guest" <?= ($known['visitor_type'] ?? 'guest') === 'guest' ? 'checked' : '' ?>><span>🙋 Guest</span></label>
<label><input type="radio" name="type" value="family" <?= ($known['visitor_type'] ?? '') === 'family' ? 'checked' : '' ?>><span>👨‍👩‍👧 Family</span></label></div>
<button class="btn">Next →</button><a class="btn ghost" href="index.php">← Back</a></form>
<?php v_foot('phone');
