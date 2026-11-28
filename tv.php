<?php
require 'config.php';
$floor = (int)($_GET['floor'] ?? 0); if (!in_array($floor, [1, 2, 3], true)) { http_response_code(404); exit('Use tv.php?floor=1, 2 or 3'); }
$s = $db->prepare('SELECT * FROM tv_settings WHERE floor=?'); $s->execute([$floor]); $set = $s->fetch();
if (isset($_GET['json'])) {
  header('Content-Type: application/json'); header('Cache-Control: no-store');
  $out = ['enabled' => (int)$set['enabled'], 'seconds' => (int)$set['seconds'], 'slides' => []];
  if ($set['enabled']) foreach ($db->query('SELECT p.id,p.file,p.photo_type,p.message,v.name FROM photos p JOIN visitors v ON v.id=p.visitor_id ORDER BY p.id DESC LIMIT 50') as $r)
    $out['slides'][] = ['id' => (int)$r['id'], 'src' => 'uploads/' . $r['file'], 'name' => $r['name'], 'family' => $r['photo_type'] === 'family' ? 1 : 0, 'caption' => $r['message'] ?: thought('tv')];
  echo json_encode($out); exit;
}
?><!doctype html><html><head><meta charset="utf-8"><title>Floor <?= $floor ?> TV</title><style>
html,body{margin:0;height:100%;background:#0b1f14;overflow:hidden;font-family:Arial,sans-serif;color:#fff}
.layer{position:absolute;left:0;top:0;width:100%;height:100%;background-size:cover;background-position:center;opacity:0;-webkit-transition:opacity 1.2s;transition:opacity 1.2s}
.layer.in,.layer.out{-webkit-animation:kb 12s linear forwards;animation:kb 12s linear forwards}.layer.in{opacity:1}.layer.out{opacity:0}
@-webkit-keyframes kb{from{-webkit-transform:scale(1)}to{-webkit-transform:scale(1.12)}}@keyframes kb{from{transform:scale(1)}to{transform:scale(1.12)}}
#top{position:absolute;left:0;right:0;top:0;padding:28px 48px;font-size:32px;background:-webkit-linear-gradient(rgba(0,0,0,.65),transparent);background:linear-gradient(rgba(0,0,0,.65),transparent)}#top span{float:right;background:#b6f36a;color:#0b3d24;padding:4px 18px;border-radius:30px;font-weight:bold}
#cap{position:absolute;left:0;right:0;bottom:0;padding:60px 56px 40px;font-size:46px;background:-webkit-linear-gradient(transparent,rgba(0,0,0,.85));background:linear-gradient(transparent,rgba(0,0,0,.85))}#cap small{display:block;font-size:26px;opacity:.85;margin-top:10px}
#msg{position:absolute;top:44%;width:100%;text-align:center;font-size:44px}
.embed #top{font-size:14px;padding:10px 14px}.embed #top span{padding:2px 10px}.embed #cap{font-size:18px;padding:30px 16px 14px}.embed #cap small{font-size:12px;margin-top:4px}.embed #msg{font-size:18px}</style></head><body class="<?= isset($_GET['embed']) ? 'embed' : '' ?>">
<div class="layer" id="l0"></div><div class="layer" id="l1"></div><div id="top">🏠 <?= h(HOUSE_NAME) ?><span>Floor <?= $floor ?></span></div><div id="cap"></div><div id="msg">Welcome to <?= h(HOUSE_NAME) ?> 💛</div>
<script>
// Slideshow: crossfade + slow zoom. New uploads are picked up within ~4 seconds and shown IMMEDIATELY.
var slides=[],i=0,secs=<?= (int)$set['seconds'] ?>,enabled=1,timer=null,cur=0,lastId=null,L=[document.getElementById('l0'),document.getElementById('l1')];
function $(x){return document.getElementById(x)}
function restart(){clearInterval(timer);timer=setInterval(show,secs*1000)}
function load(){var x=new XMLHttpRequest();x.open('GET','tv.php?floor=<?= $floor ?>&json=1&t='+(+new Date()));
 x.onload=function(){try{var d=JSON.parse(x.responseText);slides=d.slides;enabled=d.enabled;
  var top=slides.length?slides[0].id:0;
  if(d.seconds!=secs){secs=d.seconds;restart()}
  if(lastId===null){lastId=top}else if(top>lastId){lastId=top;i=0;show();restart()}   // new photo -> play it now
 }catch(e){}};x.send()}
function show(){var c=$('cap'),m=$('msg');
 if(!enabled||!slides.length){L[0].className='layer';L[1].className='layer';c.innerHTML='';m.style.display='block';m.innerHTML=enabled?'Welcome to <?= h(HOUSE_NAME) ?> 💛':'Slideshow paused';return}
 m.style.display='none';var s=slides[i%slides.length];i++;
 var img=new Image();img.onload=function(){var nx=L[1-cur],ol=L[cur];nx.className='layer';nx.style.backgroundImage='url('+s.src+')';void nx.offsetWidth;
  nx.style.webkitAnimationDuration=nx.style.animationDuration=(secs+3)+'s';nx.className='layer in';ol.className='layer out';cur=1-cur;
  c.innerHTML='';c.appendChild(document.createTextNode((s.family?'👨‍👩‍👧 ':'')+s.name));var sm=document.createElement('small');sm.appendChild(document.createTextNode(s.caption));c.appendChild(sm)};
 img.onerror=function(){};img.src=s.src}
load();setInterval(load,4000);restart();setTimeout(show,1200);
</script></body></html>
