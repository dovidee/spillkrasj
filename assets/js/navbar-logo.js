/* SpillKrasj navbar logo: picks Big K or Kafka and exposes window.SKLogo for the hero */
(function () {
  var el = document.getElementById('skh-logo');
  if (!el) return;
  var base = el.dataset.assets || '';
  var SETS = {
    k:     { label: 'Big K', ok: 'spillkrasj-logo.webp',  krasj: 'spillkrasj-logo-krasj.webp',  ar: 1200 / 752 },
    kafka: { label: 'Kafka', ok: 'spillkrasj-kafka.webp', krasj: 'spillkrasj-kafka-krasj.webp', ar: 980 / 1027 }
  };
  var name = null;
  try { name = localStorage.getItem('skh-logo'); } catch (e) {}
  if (!SETS[name]) name = SETS[el.dataset.logo] ? el.dataset.logo : 'k';
  function set(n) {
    name = SETS[n] ? n : 'k';
    var s = SETS[name];
    el.querySelector('.skh-logo-ok').src = base + s.ok;
    el.querySelector('.skh-logo-krasj').src = base + s.krasj;
    el.style.setProperty('--skh-logo-url', 'url("' + new URL(base + s.ok, document.baseURI).href + '")');   // absolute, so the CSS file resolves it correctly
    el.style.setProperty('--skh-logo-ar', s.ar);
    el.dataset.logo = name;
    try { localStorage.setItem('skh-logo', name); } catch (e) {}
  }
  set(name);
  window.SKLogo = {
    set: set,
    next: function () { var k = Object.keys(SETS); set(k[(k.indexOf(name) + 1) % k.length]); return SETS[name].label; },
    label: function () { return SETS[name].label; },
    state: function (cls, on) { el.classList.toggle(cls, on); },
    heat: function (v) { el.style.setProperty('--skh-heat', v); }
  };
  el.addEventListener('click', function () { window.SKLogo.next(); });   // easter egg: the choice is saved before the link navigates
})();
