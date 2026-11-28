<?php
require 'config.php'; visitor_only();
$prefill = $_SESSION['v']['name'] ?? '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  check_csrf(); $name = trim($_POST['name'] ?? '');
  if (!preg_match('/^\p{L}[\p{L}\p{M} .\'’-]{1,59}$/u', $name)) { $_SESSION['err'] = 'Please use letters only in your name — no numbers or symbols.'; go('index.php'); }
  $_SESSION['v'] = ['name' => $name]; go('phone.php');
}
v_head('Welcome', 0); ?>
<div class="hero"><?= house_svg() ?><h1>Welcome to <?= h(HOUSE_NAME) ?>!</h1><p class="sub">We’re so happy you’re here. Let’s sign you in.</p></div>
<form method="post" class="card"><?= csrf_field() ?><label>What’s your name?</label>
<input type="text" name="name" value="<?= h($prefill) ?>" placeholder="Your full name" maxlength="60" required autofocus autocomplete="name" oninput="this.value=this.value.replace(/[^\p{L}\p{M} .'’-]/gu,'')">
<button class="btn">Next →</button></form>
<?php v_foot('welcome');
