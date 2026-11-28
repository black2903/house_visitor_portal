<?php
require 'config.php'; visitor_only();
if (empty($_SESSION['v']['id'])) go('index.php');
$prev = null;
$s = $db->prepare('SELECT file FROM photos WHERE visitor_id=? ORDER BY id DESC LIMIT 1'); $s->execute([$_SESSION['v']['id']]); $prev = $s->fetchColumn() ?: null;
v_head('Photo', 2); ?>
<h1>📸 Share a memory</h1><p class="sub">Take a photo or pick one — it will play on our floor TVs!</p>
<form method="post" action="save_photo.php" enctype="multipart/form-data" class="card" id="f"><?= csrf_field() ?>
<?php if ($prev): ?><p class="sub" style="margin:0">Welcome back! Your last photo:</p><img class="prev" src="uploads/<?= h($prev) ?>" alt="Your previous photo"><label class="reuse"><input type="checkbox" name="reuse" value="1" id="reuse"> ♻️ Use this photo again</label><?php endif; ?>
<img class="prev" id="pv" alt="" hidden>
<input type="file" name="camera" id="cam" accept="image/*" capture="user" hidden><input type="file" name="gallery" id="gal" accept="image/*" hidden>
<button type="button" class="btn pink" onclick="cam.click()">📷 Open camera</button>
<button type="button" class="btn ghost" onclick="gal.click()">🖼️ Choose from gallery / files</button>
<label>Photo type</label>
<div class="seg"><label><input type="radio" name="ptype" value="individual" checked><span>🙂 Individual</span></label><label><input type="radio" name="ptype" value="family"><span>👨‍👩‍👧‍👦 Family</span></label></div>
<label>Which floor are you visiting?</label>
<div class="seg"><label><input type="radio" name="floor" value="0" checked><span>Any</span></label><label><input type="radio" name="floor" value="1"><span>Floor 1</span></label><label><input type="radio" name="floor" value="2"><span>Floor 2</span></label><label><input type="radio" name="floor" value="3"><span>Floor 3</span></label></div>
<label>A thought or message <small>(optional)</small></label>
<textarea name="message" maxlength="160" rows="2" placeholder="Write something sweet for the TV…"></textarea>
<button class="btn">✅ Save my memory</button></form>
<script>
var cam=document.getElementById('cam'),gal=document.getElementById('gal'),pv=document.getElementById('pv');
function show(e,o){var f=e.target.files[0];if(!f)return;o.value='';var r=new FileReader();r.onload=function(x){pv.src=x.target.result;pv.hidden=false};r.readAsDataURL(f)}
cam.onchange=function(e){gal.value='';show(e,gal)};gal.onchange=function(e){cam.value='';show(e,cam)};
document.getElementById('f').onsubmit=function(){var r=document.getElementById('reuse');if(!(r&&r.checked)&&!cam.files.length&&!gal.files.length){alert('Please add a photo or tick "Use this photo again"');return false}};
</script>
<?php v_foot('photo');
