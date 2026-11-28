<?php
require 'config.php';
if (is_admin()) go('admin.php');
$err = ''; $has = (int)$db->query('SELECT COUNT(*) FROM admins')->fetchColumn() > 0;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  check_csrf(); $s = $db->prepare('SELECT * FROM admins WHERE username=?'); $s->execute([trim($_POST['username'] ?? '')]); $a = $s->fetch();
  if ($a && password_verify($_POST['password'] ?? '', $a['password_hash'])) {
    session_regenerate_id(true); unset($_SESSION['v']); $_SESSION['role'] = 'admin'; $_SESSION['admin_name'] = $a['username']; go('admin.php');
  }
  sleep(1); $err = 'Wrong username or password.';
}
?><!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin login</title><link rel="stylesheet" href="assets/style.css"></head><body class="a login"><form method="post" class="card"><h1>🔐 Admin login</h1><p class="sub">Staff only.</p>
<?php if ($err) echo '<p class="err">' . h($err) . '</p>'; ?><?= csrf_field() ?>
<input type="text" name="username" placeholder="Username" required><input type="password" name="password" placeholder="Password" required><button class="btn">Login</button>
<?php if (!$has) echo '<p class="sub"><a href="setup_admin.php">No admin yet? Create one</a></p>'; ?></form></body></html>
