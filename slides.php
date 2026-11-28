<?php
// JSON feed of all photos for the live slideshow shown to visitors (success page) and admins (dashboard).
require 'config.php';
header('Content-Type: application/json'); header('Cache-Control: no-store');
$out = ['slides' => []];
foreach ($db->query('SELECT p.id,p.file,p.photo_type,p.message,v.name FROM photos p JOIN visitors v ON v.id=p.visitor_id ORDER BY p.id DESC LIMIT 50') as $r)
  $out['slides'][] = ['id' => (int)$r['id'], 'src' => 'uploads/' . $r['file'], 'name' => $r['name'], 'family' => $r['photo_type'] === 'family' ? 1 : 0, 'caption' => $r['message'] ?: thought('tv')];
echo json_encode($out);
