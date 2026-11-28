// Live slideshow widget: startSlideshow(element, "slides.php", secondsPerPhoto)
function startSlideshow(box, url, secs) {
  box.innerHTML = '<div class="ly"></div><div class="ly"></div><div class="cap"></div><div class="wl">Loading…</div>';
  var L = box.querySelectorAll('.ly'), cap = box.querySelector('.cap'), wl = box.querySelector('.wl');
  var slides = [], i = 0, cur = 0, lastId = null, timer = null;
  function show() {
    if (!slides.length) { wl.textContent = 'No photos yet'; return; }
    wl.textContent = ''; var s = slides[i % slides.length]; i++;
    var nx = L[1 - cur], ol = L[cur]; nx.className = 'ly'; nx.style.backgroundImage = 'url(' + s.src + ')'; void nx.offsetWidth;
    nx.className = 'ly in'; ol.className = 'ly out'; cur = 1 - cur;
    cap.textContent = (s.family ? '👨‍👩‍👧 ' : '') + s.name;
    var sm = document.createElement('small'); sm.textContent = s.caption; cap.appendChild(sm);
  }
  function restart() { clearInterval(timer); timer = setInterval(show, secs * 1000); }
  function load() {
    fetch(url + '?t=' + Date.now()).then(function (r) { return r.json(); }).then(function (d) {
      slides = d.slides; var top = slides.length ? slides[0].id : 0;
      if (lastId === null) { lastId = top; i = 0; show(); restart(); }
      else if (top > lastId) { lastId = top; i = 0; show(); restart(); }   // a new photo plays straight away
    }).catch(function () {});
  }
  load(); setInterval(load, 4000);
}
