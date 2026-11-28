<?php
require 'config.php'; visitor_only();
if (empty($_SESSION['v']['last_photo'])) go('index.php');
if ($_SERVER['REQUEST_METHOD'] === 'POST') { check_csrf(); unset($_SESSION['v']); go('index.php'); }
v_head('Done', 3); ?>
<div class="hero"><div class="tick">✓</div><h1>All done, <?= h($_SESSION['v']['name']) ?>!</h1><p class="sub">Your photo is now playing on the Floor 1, 2 and 3 TVs.</p></div>
<img class="prev" src="uploads/<?= h($_SESSION['v']['last_photo']) ?>" alt="Your saved photo">
<h3>📺 Live on the floor TVs</h3><div class="ss" id="ss"></div>
<script src="assets/slideshow.js"></script><script>startSlideshow(document.getElementById("ss"),"slides.php",5)</script>
<form method="post"><?= csrf_field() ?><button class="btn green">Finish</button></form>
<?php v_foot('done');
