<?php
require 'config.php'; visitor_only();
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['v']['id'])) go('index.php');
check_csrf();
$file = save_upload($_FILES['camera'] ?? []) ?: save_upload($_FILES['gallery'] ?? []);
if (!$file && !empty($_POST['reuse'])) { $s = $db->prepare('SELECT file FROM photos WHERE visitor_id=? ORDER BY id DESC LIMIT 1'); $s->execute([$_SESSION['v']['id']]); $file = $s->fetchColumn() ?: null; }
if (!$file) { $_SESSION['err'] = 'Please add a JPG, PNG or WebP photo up to 8 MB.'; go('photo.php'); }
$ptype = ($_POST['ptype'] ?? '') === 'family' ? 'family' : 'individual';
$floor = (int)($_POST['floor'] ?? 0); $floor = in_array($floor, [1, 2, 3], true) ? $floor : null;
$msg = trim($_POST['message'] ?? ''); $msg = $msg === '' ? null : mb_substr($msg, 0, 160);
$db->prepare('INSERT INTO photos (visitor_id,file,photo_type,floor,message) VALUES (?,?,?,?,?)')->execute([$_SESSION['v']['id'], $file, $ptype, $floor, $msg]);
$_SESSION['v']['last_photo'] = $file; go('success.php');
