<?php
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();
// Optional .env loader (see .env.example); defaults match the "student" setup.
if (is_file(__DIR__ . '/.env')) {
  foreach (file(__DIR__ . '/.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $l) {
    if ($l[0] !== '#' && strpos($l, '=') !== false) { [$k, $v] = explode('=', $l, 2); putenv(trim($k) . '=' . trim($v, " \"'")); }
  }
}
define('HOUSE_NAME', getenv('HOUSE_NAME') ?: 'Your House');
define('UPLOAD_DIR', __DIR__ . '/uploads/');
try {
  $db = new PDO(sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', getenv('DB_HOST') ?: 'localhost', getenv('DB_PORT') ?: '3306', getenv('DB_NAME') ?: 'student'),
   getenv('DB_USER') ?: '',
getenv('DB_PASS') ?: '',
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
} catch (PDOException $e) { http_response_code(500); exit('Database connection failed. Import database.sql and check DB settings.'); }

function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function go($u) { header('Location: ' . $u); exit; }
function csrf() { if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16)); return $_SESSION['csrf']; }
function csrf_field() { return '<input type="hidden" name="csrf" value="' . csrf() . '">'; }
function check_csrf() { if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) { http_response_code(400); exit('Invalid request'); } }
function is_admin() { return ($_SESSION['role'] ?? '') === 'admin'; }
// --- Role separation: visitor area and admin area never mix ---
function visitor_only() { if (is_admin()) go('admin.php'); }
function admin_only() { if (!is_admin()) go('admin_login.php'); }

$THOUGHTS = [
  'welcome' => ['Every guest brings a little sunshine. ☀️', 'A warm welcome is the best doorbell.', 'Home is where stories begin. 🏡'],
  'phone' => ['Good friends are just a phone call away. 📞', 'Your number is only used for this visit.'],
  'photo' => ['A photo is a story you can hold. 📸', 'Smile! The house wants to remember you.'],
  'done' => ['Thank you for visiting — come again soon! 💛', 'Memories shared are memories doubled.'],
  'tv' => ['Together is a beautiful place to be. 💕', 'Every visit adds a new memory to this home.', 'Warm hearts make a warm home. 🏡'],
];
function thought($k) { global $THOUGHTS; return $THOUGHTS[$k][array_rand($THOUGHTS[$k])]; }

function save_upload($f) {
  if (empty($f['tmp_name']) || $f['error'] !== UPLOAD_ERR_OK) return null;
  if ($f['size'] > 8 * 1024 * 1024) return null;
  $m = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
  $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$m] ?? null;
  if (!$ext) return null;
  $n = bin2hex(random_bytes(10)) . '.' . $ext;
  return move_uploaded_file($f['tmp_name'], UPLOAD_DIR . $n) ? $n : null;
}

function house_svg() {
  return '<svg class="house" viewBox="0 0 220 170" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><circle cx="175" cy="35" r="20" fill="#ffe08a"/><ellipse cx="55" cy="40" rx="28" ry="11" fill="#fff"/><ellipse cx="75" cy="34" rx="20" ry="10" fill="#fff"/><rect x="40" y="80" width="140" height="75" rx="6" fill="#ffd1e3"/><path d="M30 84 L110 28 L190 84 Z" fill="#b69cf0"/><rect x="95" y="105" width="30" height="50" rx="5" fill="#8a63d2"/><circle cx="118" cy="132" r="2.5" fill="#ffe08a"/><rect x="55" y="98" width="26" height="26" rx="4" fill="#cfe9ff"/><rect x="139" y="98" width="26" height="26" rx="4" fill="#cfe9ff"/><path d="M110 66 c-8 -10 -22 2 -10 11 l10 8 l10 -8 c12 -9 -2 -21 -10 -11z" fill="#ff7eb3"/><rect x="10" y="153" width="200" height="8" rx="4" fill="#9ad5a0"/></svg>';
}
function v_head($title, $step = 0) {
  $labels = ['Welcome', 'Contact', 'Photo', 'Done'];
  echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>' . h($title) . ' · ' . h(HOUSE_NAME) . '</title><link rel="stylesheet" href="assets/style.css"></head><body class="v"><main class="wrap"><div class="steps">';
  foreach ($labels as $i => $l) echo '<span class="' . ($i <= $step ? 'on' : '') . '">' . $l . '</span>';
  echo '</div>';
  if (!empty($_SESSION['err'])) { echo '<p class="err">' . h($_SESSION['err']) . '</p>'; unset($_SESSION['err']); }
}
function v_foot($k) { echo '<div class="thought">💭 ' . h(thought($k)) . '</div></main></body></html>'; }
function a_head($title) {
  echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>' . h($title) . ' · Admin</title><link rel="stylesheet" href="assets/style.css"></head><body class="a">';
  echo '<aside class="side"><h2>🏠 ' . h(HOUSE_NAME) . '</h2><a href="admin.php">📊 Dashboard</a><a href="admin.php#photos">🖼️ Recent photos</a><a href="admin.php#tv">📺 Floor TVs</a><a href="admin_logout.php">🚪 Logout</a></aside><section class="main">';
}
function a_foot() { echo '</section></body></html>'; }
