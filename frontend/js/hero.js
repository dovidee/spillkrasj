/* SpillKrasj hero: three.js scene, mascot physics, crash cycle, trending games.
   Reads the games from the JSON block in hero.html. */
// Hele 3D-scenen bygges først etter at siden er ferdig lastet (se bunnen av filen). Oppsettet kompilerer
// shadere og låste ellers siden i over ett sekund før noe kunne brukes.
function skhStart() {
  const root = document.getElementById('skh');
  if (!root) return;
  const $ = id => document.getElementById(id);
  const games = JSON.parse($('skh-data').textContent);
  const N = games.length, TAU = Math.PI * 2, SLOT = TAU / N;
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const IDLE = 3.0, WARN = 2.2;                        // seconds calm, seconds of build-up before each crash
  const assets = root.dataset.assets || '';
  const logo = window.SKLogo || null;                  // the navbar logo, if it is on the page

  /* one call updates the hero and the navbar logo together */
  const bus = (cls, on) => { root.classList.toggle(cls, on); if (logo) logo.state(cls, on); };
  let lastHeat = '';
  const setHeat = v => { const s = (+v).toFixed(2); if (s === lastHeat) return; lastHeat = s; root.style.setProperty('--skh-heat', s); if (logo) logo.heat(s); };

  /* ---------- colour: OKLCH in, linear RGB out ---------- */
  const OK = { yellow: [0.852, 0.199, 91.9], orange: [0.646, 0.222, 41.1], rose: [0.712, 0.194, 13.4],
               fuchsia: [0.591, 0.293, 322.9], green: [0.792, 0.209, 151.7], lime: [0.768, 0.233, 130.9] };
  function lin([L, C, h]) {
    const a = C * Math.cos(h * Math.PI / 180), b = C * Math.sin(h * Math.PI / 180);
    const l = (L + 0.3963377774*a + 0.2158037573*b) ** 3, m = (L - 0.1055613458*a - 0.0638541728*b) ** 3, s = (L - 0.0894841775*a - 1.2914855480*b) ** 3;
    const c = v => Math.min(1, Math.max(0, v));
    return [c(4.0767416621*l - 3.3077115913*m + 0.2309699292*s), c(-1.2684380046*l + 2.6097574011*m - 0.3413193965*s), c(-0.0041960863*l - 0.7034186147*m + 1.7076147010*s)];
  }
  const toSrgb = v => v <= 0.0031308 ? 12.92 * v : 1.055 * v ** (1 / 2.4) - 0.055;
  const cssOf = k => { const [L, C, h] = OK[k] || OK.orange; return `oklch(${L * 100}% ${C} ${h})`; };
  const rgbStr = (k, a = 1) => { const [r, g, b] = lin(OK[k] || OK.orange).map(v => Math.round(toSrgb(v) * 255)); return `rgba(${r},${g},${b},${a})`; };

  /* ---------- card, dots, status ---------- */
  const card = $('skh-card'), dots = $('skh-dots'), hud = $('skh-hud');
  let current = 0, held = false;
  games.forEach((g, i) => {
    const d = document.createElement('button');
    d.type = 'button'; d.className = 'skh-dot'; d.setAttribute('role', 'tab'); d.setAttribute('aria-label', g.navn);
    d.addEventListener('click', () => goTo(i, true));
    dots.appendChild(d);
  });
  function fillCard(i) {
    const g = games[i];
    root.style.setProperty('--skh-accent', cssOf(g.farge));
    $('skh-rank').textContent = `Trender #${i + 1} av ${N}`;
    $('skh-status').textContent = g.status;
    $('skh-game').textContent = g.navn;
    const up = g.endring >= 0, strong = document.createElement('strong'), em = document.createElement('em');
    strong.textContent = g.rapporter; em.className = up ? 'up' : 'down';
    em.textContent = `${up ? '▲' : '▼'} ${Math.abs(g.endring)} %`;
    $('skh-meta').replaceChildren(strong, ' krasj-rapporter denne uka · ', em);
    $('skh-code').textContent = g.kode; $('skh-err').textContent = g.feil;
    [...dots.children].forEach((d, k) => { d.classList.toggle('is-on', k === i); d.setAttribute('aria-selected', String(k === i)); });
  }
  function swapCard(i) {
    card.classList.add('skh-out');
    setTimeout(() => { fillCard(i); card.classList.remove('skh-out'); }, reduce ? 0 : 280);
  }
  function setHud(label, code, rest, crash) {
    const b = document.createElement('b'); b.textContent = code;
    hud.replaceChildren(label + ' ', b, ' · ' + rest); hud.classList.toggle('is-crash', crash);
  }
  // openNewTicketModal() ligger i app.js. Den får spillet som vises, og sier fra hvis det ikke er utgitt.
  $('skh-report').addEventListener('click', () => { if (typeof window.openNewTicketModal === 'function') window.openNewTicketModal(games[current].id); });
  $('skh-cases').addEventListener('click', () => { location.href = 'tickets.php'; });
  for (const el of [card, dots]) {                      // pause only while reading the card or using the dots
    el.addEventListener('pointerenter', () => { held = true; });
    el.addEventListener('pointerleave', () => { held = false; });
    el.addEventListener('focusin', () => { held = true; });
    el.addEventListener('focusout', e => { if (!el.contains(e.relatedTarget)) held = false; });
  }


  /* ---------- navbar: transparent over the hero, solid once you scroll past it ---------- */
  const nav = document.querySelector('[data-skh-nav]');
  function syncNav() {
    if (!nav) return;
    const h = nav.offsetHeight;
    root.style.setProperty('--skh-nav-h', h + 'px');
    let p = 1;
    if (!root.hidden && root.offsetParent !== null) {
      const r = root.getBoundingClientRect();
      p = 1 - (r.bottom - h) / Math.max(1, r.height - h);   // 0 at the top of the page, 1 when the hero has scrolled away
      p = Math.min(1, Math.max(0, (p - 0.25) / 0.6));
    }
    nav.style.backgroundColor = `oklch(14.5% 0.004 60 / ${p.toFixed(3)})`;
    nav.style.borderBottomColor = `oklch(27% 0.004 60 / ${p.toFixed(3)})`;
    nav.style.backdropFilter = nav.style.webkitBackdropFilter = p > 0.02 ? `blur(${Math.round(p * 12)}px)` : 'none';
  }
  if (nav) {
    nav.style.transition = 'background-color 0.15s linear, border-color 0.15s linear';
    addEventListener('scroll', syncNav, { passive: true });
    addEventListener('resize', syncNav);
    syncNav();
  }
  /* only show on the dashboard tab (the site's own switchTab) */
  function hookTabs() {
    const orig = window.switchTab;
    if (typeof orig !== 'function' || orig.__skh) return;
    const wrapped = function (tab) { const r = orig.apply(this, arguments); root.hidden = tab !== 'dashboard'; syncNav(); return r; };
    wrapped.__skh = true; window.switchTab = wrapped;
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', hookTabs); else hookTabs();

  let scene3d = null;
  function goTo(i, byUser) {
    if (scene3d) scene3d.show(i, byUser);
    else { current = i; swapCard(i); }
  }
  fillCard(0);

  /* ---------- no WebGL: the card and the logo still crash on schedule ---------- */
  function cssCrashLoop() {
    const cycle = () => {
      if (held || root.hidden) { setTimeout(cycle, 500); return; }
      bus('is-warn', true); const t0 = performance.now();
      const heatT = setInterval(() => setHeat(Math.min(1, (performance.now() - t0) / (WARN * 1000))), 60);
      setTimeout(() => {
        clearInterval(heatT); bus('is-warn', false); bus('is-glitch', true); bus('is-crashing', true);
        const next = (current + 1) % N, g = games[next]; setHud('FATAL', g.kode, g.feil, true);
        setTimeout(() => {
          bus('is-glitch', false); bus('is-impact', true); bus('is-dazed', true);
          current = next; swapCard(next); setHud('DUMP', 'written', `${g.id}.dmp`, true);
          setTimeout(() => bus('is-impact', false), 110);
          setTimeout(() => {
            bus('is-crashing', false); bus('is-dazed', false); setHeat(0);
            setHud('STATUS', '0x00000000', 'running', false); setTimeout(cycle, IDLE * 1000);
          }, 1500);
        }, 800);
      }, WARN * 1000);
    };
    if (!reduce) setTimeout(cycle, 800);
  }

  /* ================= 3D ================= */
  if (!window.THREE || !THREE.EffectComposer) { cssCrashLoop(); return; }
  const canvas = $('skh-gl');
  let renderer;
  try { renderer = new THREE.WebGLRenderer({ canvas, antialias: true, powerPreference: 'high-performance' }); } catch (e) { cssCrashLoop(); return; }
  renderer.setPixelRatio(Math.min(devicePixelRatio, 2));
  renderer.toneMapping = THREE.ACESFilmicToneMapping; renderer.toneMappingExposure = 1.05;
  renderer.outputEncoding = THREE.sRGBEncoding;

  const C = k => new THREE.Color(...lin(OK[k] || OK.orange));
  const rand = (a, b) => a + Math.random() * (b - a);
  const pick = a => a[Math.floor(Math.random() * a.length)];
  const scene = new THREE.Scene();
  {
    const c = document.createElement('canvas'); c.width = 512; c.height = 256; const x = c.getContext('2d');
    const lg = x.createLinearGradient(0, 0, 512, 0);
    lg.addColorStop(0, '#3a1a08'); lg.addColorStop(0.45, '#2a120a'); lg.addColorStop(1, '#1a0d0c');
    x.fillStyle = lg; x.fillRect(0, 0, 512, 256);
    for (const [cx, cy, r, col] of [[360, 130, 300, 'rgba(245,110,20,0.30)'], [110, 150, 260, 'rgba(253,199,0,0.14)'], [250, 250, 320, 'rgba(200,0,222,0.10)']]) {
      const g = x.createRadialGradient(cx, cy, 0, cx, cy, r); g.addColorStop(0, col); g.addColorStop(1, 'rgba(0,0,0,0)');
      x.fillStyle = g; x.fillRect(0, 0, 512, 256);
    }
    const t = new THREE.CanvasTexture(c); t.encoding = THREE.sRGBEncoding; scene.background = t;
  }
  const pmrem = new THREE.PMREMGenerator(renderer);
  scene.environment = pmrem.fromScene(new THREE.RoomEnvironment(), 0.04).texture;

  const camera = new THREE.PerspectiveCamera(30, 2, 0.1, 100);
  const CAM = new THREE.Vector3(0, 0.3, 9);
  camera.position.copy(CAM);
  const key = new THREE.DirectionalLight(0xffffff, 1.5); key.position.set(-3, 4, 5); scene.add(key);
  const rimA = new THREE.PointLight(C('fuchsia'), 55, 12); scene.add(rimA);
  const rimB = new THREE.PointLight(C('green'), 35, 12); scene.add(rimB);

  /* ---------- the round candy mascot ---------- */
  const R = 0.95;
  const head = new THREE.Group(); scene.add(head);
  const body = new THREE.Group(); head.add(body);       // squash, stretch and wobble live here
  const candy = new THREE.MeshPhysicalMaterial({
    color: C('orange'), roughness: 0.18, clearcoat: 1, clearcoatRoughness: 0.05,
    sheen: 0.7, sheenColor: C('yellow'), sheenRoughness: 0.3,
    transmission: 0.15, thickness: 1.4, attenuationColor: C('orange'), attenuationDistance: 0.9,
    emissive: C('orange'), emissiveIntensity: 0.12
  });
  const ball = new THREE.Mesh(new THREE.SphereGeometry(R, 96, 64), candy);
  body.add(ball);
  const glowRing = new THREE.Mesh(new THREE.RingGeometry(R * 1.0, R * 1.09, 96),
    new THREE.MeshBasicMaterial({ color: C('yellow').multiplyScalar(1.6), transparent: true, opacity: 0.55, blending: THREE.AdditiveBlending, depthWrite: false }));
  glowRing.position.z = -0.05; head.add(glowRing);
  const onSurface = (x, y, lift = 0) => new THREE.Vector3(x, y, Math.sqrt(Math.max(0, R * R - x * x - y * y)) + lift);
  const socket = new THREE.MeshPhysicalMaterial({ color: new THREE.Color(0.03, 0.008, 0.004), roughness: 0.35, clearcoat: 1 });
  const eyeGlow = new THREE.MeshBasicMaterial({ color: new THREE.Color(1, 1, 1).multiplyScalar(2) });
  const mouthGlow = new THREE.MeshBasicMaterial({ color: C('rose').multiplyScalar(1.6) });
  const eyes = [];
  for (const sx of [-1, 1]) {
    const p = onSurface(sx * 0.33, 0.14, -0.02);
    const g = new THREE.Group(); g.position.copy(p); g.lookAt(p.clone().multiplyScalar(2));
    const lid = new THREE.Mesh(new THREE.CapsuleGeometry(0.07, 0.2, 8, 16), socket); lid.rotation.z = Math.PI / 2 + sx * -0.4; g.add(lid);
    const core = new THREE.Mesh(new THREE.SphereGeometry(0.055, 16, 12), eyeGlow); core.position.set(sx * 0.02, -0.01, 0.06); g.add(core);
    body.add(g); eyes.push(g);
  }
  const arc = Math.PI * 0.62;
  const mouth = new THREE.Mesh(new THREE.TorusGeometry(0.33, 0.06, 16, 64, arc), socket);
  mouth.rotation.set(0.73, 0, (Math.PI - arc) / 2); mouth.position.set(0, -0.58, 0.72); body.add(mouth);
  const mouthCore = new THREE.Mesh(new THREE.TorusGeometry(0.33, 0.018, 8, 64, arc), mouthGlow);
  mouthCore.rotation.copy(mouth.rotation); mouthCore.position.set(0, -0.55, 0.77); body.add(mouthCore);
  const mouthTip = new THREE.Vector3(0, -0.36, 0.9);

  /* eye lasers */
  const beams = [];
  const UP = new THREE.Vector3(0, 1, 0);
  eyes.forEach((eye, i) => {
    const sx = i === 0 ? -1 : 1;
    for (const [k, w, off] of [['fuchsia', 0.016, 0.07], ['yellow', 0.02, 0], ['green', 0.016, -0.07]]) {
      const len = 9, geo = new THREE.CylinderGeometry(w, w * 0.35, len, 8, 1, true); geo.translate(0, len / 2, 0);
      const m = new THREE.Mesh(geo, new THREE.MeshBasicMaterial({ color: C(k).multiplyScalar(2.6), transparent: true, opacity: 0.8, blending: THREE.AdditiveBlending, depthWrite: false }));
      m.userData = { eye, dir: new THREE.Vector3(sx, -0.36 + off, 0.25).normalize() };
      scene.add(m); beams.push(m);
    }
  });

  /* ---------- arena ---------- */
  const FLOOR = -1.6;
  const gridMat = new THREE.ShaderMaterial({
    transparent: true, depthWrite: false, extensions: { derivatives: true },
    uniforms: { uTime: { value: 0 }, uNear: { value: C('orange') }, uFar: { value: C('fuchsia') }, uPulse: { value: 0 }, uCx: { value: 0 } },
    vertexShader: 'varying vec3 vW; void main(){ vec4 w = modelMatrix * vec4(position,1.); vW = w.xyz; gl_Position = projectionMatrix * viewMatrix * w; }',
    fragmentShader: `uniform float uTime,uPulse,uCx; uniform vec3 uNear,uFar; varying vec3 vW;
      void main(){ vec2 g = vW.xz*0.9 + vec2(0., uTime*1.1); vec2 f = abs(fract(g)-.5)/fwidth(g);
        float line = 1.-min(min(f.x,f.y),1.); float d = length(vW.xz - vec2(uCx,0.));
        float fade = smoothstep(24.,1.5,d);
        float ring = uPulse * smoothstep(1.1,0.,abs(d-(1.-uPulse)*8.));
        vec3 col = mix(uFar,uNear,smoothstep(12.,0.,d))*(1.3+ring*3.5);
        gl_FragColor = vec4(col,(line*0.75+ring*0.7)*fade); }`
  });
  const grid = new THREE.Mesh(new THREE.PlaneGeometry(80, 50), gridMat);
  grid.rotation.x = -Math.PI / 2; grid.position.y = FLOOR; scene.add(grid);
  function radial(inner) {
    const c = document.createElement('canvas'); c.width = c.height = 128; const x = c.getContext('2d');
    const g = x.createRadialGradient(64, 64, 0, 64, 64, 64); g.addColorStop(0, inner); g.addColorStop(1, 'rgba(0,0,0,0)');
    x.fillStyle = g; x.fillRect(0, 0, 128, 128); return new THREE.CanvasTexture(c);
  }
  const shadow = new THREE.Mesh(new THREE.PlaneGeometry(2.2, 0.7), new THREE.MeshBasicMaterial({ map: radial(rgbStr('orange', 0.5)), transparent: true, depthWrite: false }));
  shadow.rotation.x = -Math.PI / 2.3; shadow.position.y = FLOOR + 0.01; scene.add(shadow);
  const shock = new THREE.Mesh(new THREE.RingGeometry(0.85, 1, 72), new THREE.MeshBasicMaterial({ color: C('orange').multiplyScalar(2.6), transparent: true, opacity: 0, blending: THREE.AdditiveBlending, depthWrite: false, side: THREE.DoubleSide }));
  shock.rotation.x = -Math.PI / 2; shock.position.y = FLOOR + 0.02; scene.add(shock);

  /* crash-dump windows drifting in the back, across the full width */
  const HEX = ['0xDEADBEEF', '0xCAFEBABE', '0xC0000005', '0x8BADF00D', '0xBAADF00D', '0xFEEDFACE', '0x00000004', '0xDEADC0DE', '0x0000007E', '0xC0000409'];
  // De 20 flytende FATAL.exe-vinduene er fjernet: på skjermen så de ut som pengesedler, ikke minneadresser.
  const DUST = 260, dustGeo = new THREE.BufferGeometry(), dp = new Float32Array(DUST * 3);
  for (let i = 0; i < DUST; i++) { dp[i*3] = rand(-14, 12); dp[i*3+1] = rand(FLOOR, 4); dp[i*3+2] = rand(-8, 2); }
  dustGeo.setAttribute('position', new THREE.BufferAttribute(dp, 3));
  scene.add(new THREE.Points(dustGeo, new THREE.PointsMaterial({ color: C('yellow').multiplyScalar(1.5), size: 0.04, transparent: true, opacity: 0.65, blending: THREE.AdditiveBlending, depthWrite: false })));

  /* ---------- the five trending games: portrait cards with cover art and optional 3D models ---------- */
  const TW = 400, TH = 520, PW = 1.25, PH = PW * TH / TW;
  function roundRect(x, X, Y, w, h, r) { x.beginPath(); x.moveTo(X + r, Y); x.arcTo(X + w, Y, X + w, Y + h, r); x.arcTo(X + w, Y + h, X, Y + h, r); x.arcTo(X, Y + h, X, Y, r); x.arcTo(X, Y, X + w, Y, r); x.closePath(); }
  function wrapText(x, text, cx, y, maxW, lh) {
    const words = text.split(' '); let line = '', lines = [];
    for (const w of words) { const t = line ? line + ' ' + w : w; if (x.measureText(t).width > maxW && line) { lines.push(line); line = w; } else line = t; }
    lines.push(line); lines.forEach((l, k) => x.fillText(l, cx, y + (k - (lines.length - 1) / 2) * lh));
  }
  function drawTile(tile) {
    const { g, i, img, hasModel } = tile.userData;
    const c = tile.userData.canvas, x = c.getContext('2d');
    x.clearRect(0, 0, TW, TH);
    roundRect(x, 6, 6, TW - 12, TH - 12, 28);
    x.fillStyle = 'rgba(16,14,14,0.9)'; x.fill();
    x.save(); roundRect(x, 18, 58, TW - 36, TH - 140, 18); x.clip();
    if (img) {                                            // cover art, cropped to fill
      const s = Math.max((TW - 36) / img.width, (TH - 140) / img.height), w = img.width * s, h = img.height * s;
      x.drawImage(img, 18 + (TW - 36 - w) / 2, 58 + (TH - 140 - h) / 2, w, h);
      if (hasModel) { x.fillStyle = 'rgba(10,8,8,0.55)'; x.fillRect(0, 0, TW, TH); }
    } else {                                              // no cover yet: colour field with the full game name
      const gr = x.createLinearGradient(0, 58, 0, TH - 82); gr.addColorStop(0, rgbStr(g.farge, 0.9)); gr.addColorStop(1, 'rgba(20,10,8,0.95)');
      x.fillStyle = gr; x.fillRect(0, 0, TW, TH);
      if (!hasModel) { x.fillStyle = '#fff'; x.font = '900 46px Inter, system-ui, sans-serif'; x.textAlign = 'center'; x.textBaseline = 'middle'; wrapText(x, g.navn, TW / 2, 58 + (TH - 140) / 2, TW - 80, 50); }
    }
    if (hasModel) {                                       // a pool of light for the model to float in
      const rg = x.createRadialGradient(TW / 2, TH / 2 - 20, 10, TW / 2, TH / 2 - 20, 190); rg.addColorStop(0, rgbStr(g.farge, 0.55)); rg.addColorStop(1, 'rgba(0,0,0,0)');
      x.fillStyle = rg; x.fillRect(0, 0, TW, TH);
    }
    x.restore();
    x.textAlign = 'left'; x.textBaseline = 'alphabetic';
    x.font = '700 22px ui-monospace, Consolas, monospace'; x.fillStyle = rgbStr(g.farge); x.fillText(`#${i + 1} TRENDER`, 24, 42);
    x.textAlign = 'right'; x.fillStyle = g.endring >= 0 ? rgbStr('rose') : rgbStr('green');
    x.fillText(`${g.endring >= 0 ? '▲' : '▼'}${Math.abs(g.endring)}%`, TW - 24, 42);
    x.textAlign = 'center'; x.font = '800 30px Inter, system-ui, sans-serif'; x.fillStyle = 'rgba(248,246,242,0.95)';
    const name = g.navn.length > 22 ? g.navn.slice(0, 21) + '…' : g.navn;
    x.fillText(name, TW / 2, TH - 38);
    roundRect(x, 6, 6, TW - 12, TH - 12, 28);
    x.lineWidth = tile.userData.active ? 8 : 4; x.strokeStyle = rgbStr(g.farge, tile.userData.active ? 1 : 0.7); x.stroke();
    tile.userData.tex.needsUpdate = true;
  }
  const gltf = THREE.GLTFLoader ? new THREE.GLTFLoader() : null;
  const tiles = games.map((g, i) => {
    const group = new THREE.Group(); group.userData.index = i;
    const canvasT = document.createElement('canvas'); canvasT.width = TW; canvasT.height = TH;
    const tex = new THREE.CanvasTexture(canvasT); tex.encoding = THREE.sRGBEncoding; tex.anisotropy = 4;
    const plane = new THREE.Mesh(new THREE.PlaneGeometry(PW, PH), new THREE.MeshBasicMaterial({ map: tex, transparent: true, depthWrite: false, side: THREE.DoubleSide }));
    plane.userData.index = i; group.add(plane);
    const holder = new THREE.Group(); holder.position.set(0, 0.12, 0.35); group.add(holder);
    group.userData = { index: i, g, i, canvas: canvasT, tex, plane, holder, img: null, hasModel: false, active: false };
    drawTile(group);
    if (g.bilde) {
      const img = new Image();
      img.onload = () => { group.userData.img = img; drawTile(group); };
      img.src = assets + g.bilde;                         // missing cover: stays on the colour card
    }
    if (g.modell && gltf) {
      gltf.load(assets + g.modell, res => {
        const obj = res.scene;
        const box = new THREE.Box3().setFromObject(obj), size = box.getSize(new THREE.Vector3()), mid = box.getCenter(new THREE.Vector3());
        obj.position.sub(mid);
        holder.scale.setScalar((g.modellStorrelse || 0.95) / Math.max(size.x, size.y, size.z, 1e-6));
        obj.traverse(o => { o.userData.index = i; });
        holder.add(obj);
        group.userData.hasModel = true; drawTile(group);
      }, undefined, () => {});                            // missing model: the cover card is enough
    }
    scene.add(group);
    return group;
  });
  if (document.fonts) document.fonts.ready.then(() => tiles.forEach(drawTile)).catch(() => {});

  /* ---------- memory addresses: spit, splatter and the rain beside him ---------- */
  const texCache = new Map();
  function wordTex(word, k) {
    const key2 = word + k; if (texCache.has(key2)) return texCache.get(key2);
    const c = document.createElement('canvas'); c.width = 640; c.height = 96; const x = c.getContext('2d');
    x.font = '700 58px ui-monospace, Consolas, monospace'; x.textAlign = 'center'; x.textBaseline = 'middle';
    // Mørk "terminal-brikke" bak teksten, så det leses som en minneadresse og ikke som glødende pengesedler.
    const bw = Math.min(632, x.measureText(word).width + 44), bx = 320 - bw / 2;
    x.fillStyle = 'rgba(8,6,6,0.82)'; x.strokeStyle = rgbStr(k, 0.75); x.lineWidth = 3;
    x.beginPath(); x.roundRect(bx, 8, bw, 80, 14); x.fill(); x.stroke();
    x.shadowColor = rgbStr(k); x.shadowBlur = 6; x.fillStyle = rgbStr(k); x.fillText(word, 320, 50);
    const t = new THREE.CanvasTexture(c); t.encoding = THREE.sRGBEncoding; texCache.set(key2, t); return t;
  }
  const pool = [];
  for (let i = 0; i < 140; i++) {
    // Vanlig blanding (ikke Additive): med Additive blir den mørke brikken bak teksten usynlig.
    // depthTest: false og høy renderOrder: adressene tegnes alltid foran spillkortene, ellers skjuler kortene dem.
    const s = new THREE.Sprite(new THREE.SpriteMaterial({ transparent: true, depthWrite: false, depthTest: false }));
    s.visible = false; s.renderOrder = 100; scene.add(s);
    pool.push({ s, pos: new THREE.Vector3(), vel: new THREE.Vector3(), age: 0, life: 1, on: false, g: 2.3, size: 0.4, fromMouth: false });
  }
  function emit(o) {
    const p = pool.find(q => !q.on); if (!p) return;
    // needsUpdate bare første gang spriten får en tekstur (null til tekstur). Å bytte fra en tekstur til
    // en annen krever det ikke, og ellers sjekker three.js shaderen på nytt for hver minneadresse.
    if (!p.s.material.map) p.s.material.needsUpdate = true;
    p.s.material.map = wordTex(o.word, o.tint);
    p.vel.copy(o.vel); p.life = o.life; p.age = -(o.delay || 0); p.on = true; p.mode = 'fall'; p.s.material.rotation = 0;
    p.g = o.gravity ?? 2.3; p.size = o.size ?? 0.4; p.fromMouth = !!o.fromMouth;
    if (o.pos) p.pos.copy(o.pos);
    p.s.visible = false;
  }
  let mouthFlash = 0, heat = 0;
  function spit(g, n = 18) {
    const words = [g.kode, g.feil, g.kode, g.id + '.exe', pick(HEX)];
    for (let i = 0; i < n; i++) emit({ word: pick(words), tint: pick([g.farge, g.farge, 'yellow', 'orange']), fromMouth: true,
      vel: new THREE.Vector3(rand(-1, 1), rand(-2.1, -0.9), rand(-0.6, -0.05)), life: rand(1.4, 2.1), delay: i * 0.04 });
    mouthFlash = 0.9;
  }
  function splatter(g, n = 34) {
    const words = [g.kode, g.feil, 'spillkrasj.dmp', ...HEX];
    for (let i = 0; i < n; i++) emit({ word: pick(words), tint: pick([g.farge, 'orange', 'yellow', 'rose', 'green']), fromMouth: true,
      vel: new THREE.Vector3(rand(-3.4, 3.4), rand(0.6, 3.4), rand(-1.8, 0.1)), life: rand(1.2, 1.9), delay: i * 0.005, size: 0.45 });
  }
  /* ---------- stack war: two call stacks beside him push addresses, pop them and fire at each other ----------
     Grønn stabel til venstre, rosa til høyre. push = ny adresse legges øverst, pop = den øverste skytes mot
     den andre stabelen og slår av toppen der. Under WARN fylles stablene raskt (minnet går fullt), og når han
     krasjer flyter begge over (STACK_OVERFLOW) og sprenges. Han selv sitter bare der. */
  const STACK_MAX = 10, SLOT_H = 0.16, WORD_W = 0.95;
  const stacks = [
    { side: -1, tints: ['green', 'lime'],    items: [], pushT: 0,   fireT: 1.4 },
    { side: 1,  tints: ['rose', 'fuchsia'],  items: [], pushT: 0.3, fireT: 2.3 }
  ];
  const shots = [];
  const stackX = s => base.x + s.side * 1.55 * head.scale.x;
  const slotY = k => FLOOR + (0.1 + k * SLOT_H) * head.scale.x;
  function place(p, w, rot) { p.s.position.copy(p.pos); p.s.scale.set(w, w * 0.15, 1); p.s.material.opacity = 1; p.s.material.rotation = rot || 0; }
  function push(s) {
    if (s.items.length >= STACK_MAX) return;
    const p = pool.find(q => !q.on); if (!p) return;
    if (!p.s.material.map) p.s.material.needsUpdate = true;
    p.s.material.map = wordTex(pick(HEX), pick(s.tints));
    p.on = true; p.mode = 'stack'; p.s.visible = true;
    p.pos.set(stackX(s), slotY(s.items.length) + 0.6, rand(-0.2, 0.1));       // drops in from above
    s.items.push(p);
  }
  function knock(p, dir) {                               // hit or overflowed: tumbles away with normal physics
    p.mode = 'fall'; p.fromMouth = false; p.s.material.rotation = 0;
    p.vel.set(dir * rand(0.6, 1.8), rand(0.8, 2.4), rand(-0.4, 0.4)); p.g = 6; p.age = 0.2; p.life = rand(0.9, 1.4); p.size = WORD_W;
  }
  function fire(s, target) {
    const p = s.items.pop(); if (!p) return;
    p.mode = 'fly';
    shots.push({ p, from: p.pos.clone(), target, t: 0, dur: rand(0.5, 0.75), dir: -s.side });
  }
  function overflow() {                                  // the crash: both stacks overflow and blow apart
    for (const s of stacks) { s.items.forEach(p => knock(p, s.side)); s.items.length = 0; s.pushT = 1.2; }
    shots.forEach(sh => knock(sh.p, sh.dir)); shots.length = 0;
  }
  const aim = new THREE.Vector3();
  function stackWar(dt) {
    const sc = head.scale.x, w = WORD_W * sc;
    const crashing = state === 'glitch' || state === 'fall' || state === 'impact';
    if (crashing) { if (stacks[0].items.length || stacks[1].items.length) overflow(); }
    stacks.forEach((s, i) => {
      if (!crashing) {
        s.pushT -= dt; s.fireT -= dt;
        if (s.pushT <= 0) { push(s); s.pushT = state === 'warn' ? rand(0.07, 0.16) : rand(0.55, 1.2); }
        if (s.fireT <= 0 && s.items.length > 1) { fire(s, stacks[1 - i]); s.fireT = state === 'warn' ? rand(0.25, 0.5) : rand(1.0, 2.2); }
      }
      s.items.forEach((p, k) => {                        // each address slides down into its slot
        p.pos.x += (stackX(s) - p.pos.x) * Math.min(1, dt * 10);
        p.pos.y += (slotY(k) - p.pos.y) * Math.min(1, dt * 12);
        place(p, w, Math.sin(t * 3 + k) * 0.03);
      });
    });
    for (let i = shots.length - 1; i >= 0; i--) {         // shots fly in an arc and knock off the enemy's top address
      const sh = shots[i]; sh.t += dt / sh.dur;
      const top = sh.target.items[sh.target.items.length - 1];
      if (top) aim.copy(top.pos); else aim.set(stackX(sh.target), slotY(0), 0);
      const k = Math.min(1, sh.t);
      sh.p.pos.lerpVectors(sh.from, aim, k); sh.p.pos.y += Math.sin(k * Math.PI) * 0.7 * sc;
      place(sh.p, w * 1.1, sh.dir * (k - 0.5) * -0.8);
      if (k >= 1) {
        shots.splice(i, 1); knock(sh.p, -sh.dir);
        if (top) { sh.target.items.pop(); knock(top, sh.dir); shake = Math.max(shake, 0.04); }
      }
    }
  }

  /* ---------- layout ---------- */
  const composer = new THREE.EffectComposer(renderer);
  composer.addPass(new THREE.RenderPass(scene, camera));
  const bloom = new THREE.UnrealBloomPass(new THREE.Vector2(1, 1), 0.8, 0.5, 0.72);
  composer.addPass(bloom);
  composer.addPass(new THREE.ShaderPass(THREE.GammaCorrectionShader));
  let halfW = 5, halfH = 2.4, narrow = false;
  const base = new THREE.Vector3();
  const RX = 2.75, RZ = 1.5;
  function resize() {
    const w = root.clientWidth, h = root.clientHeight; if (!w || !h) return;
    renderer.setSize(w, h, false); composer.setSize(w, h);
    camera.aspect = w / h; camera.updateProjectionMatrix();
    halfH = CAM.z * Math.tan(THREE.MathUtils.degToRad(camera.fov / 2)); halfW = halfH * camera.aspect;
    narrow = w < 768;
    const sc = narrow ? 0.62 : 1;
    head.scale.setScalar(sc);
    base.set(narrow ? 0 : Math.min(halfW * 0.4, halfW - (RX + 0.9)), narrow ? halfH * 0.38 : 0.05, 0);
  }
  new ResizeObserver(resize).observe(root); resize();

  /* ---------- state ---------- */
  // float -> warn -> glitch -> fall -> impact -> rise -> float      (the crash, every few seconds)
  // grab -> thrown -> return -> float                               (when you pick him up)
  let state = 'float', st = 0, idleT = IDLE - 0.8, vy = 0, shake = 0, shockAge = -1, pending = -1;
  let ringAngle = 0, ringTarget = 0;
  const dodge = new THREE.Vector2(), dodgeTarget = new THREE.Vector2();
  const vel = new THREE.Vector3(), returnFrom = new THREE.Vector3();
  let bounceSquash = 0, bounceT = 9, thrownT = 0;
  const go = s => { state = s; st = 0; };
  const nearest = target => { while (target - ringTarget > Math.PI) target -= TAU; while (ringTarget - target > Math.PI) target += TAU; return target; };
  const ease = k => k < 0.5 ? 4 * k * k * k : 1 - (-2 * k + 2) ** 3 / 2;
  const easeOutBack = k => 1 + 2.4 * (k - 1) ** 3 + 1.4 * (k - 1) ** 2;
  let t = 0;
  const floatY = () => base.y + Math.sin(t * 1.3) * (reduce ? 0.02 : 0.08);
  const flash = (cls, ms) => { if (reduce) return; bus(cls, true); setTimeout(() => bus(cls, false), ms); };

  scene3d = {
    show(i) {                                           // picked by hand: swing the ring, spit, no crash
      current = i; ringTarget = nearest(-i * SLOT); swapCard(i);
      spit(games[i], 12); idleT = 0;
    }
  };

  function crashTo(next) {
    pending = next; go('glitch'); bus('is-warn', false); bus('is-glitch', true); bus('is-crashing', true);
    const g = games[pending]; setHud('FATAL', g.kode, g.feil, true);
  }

  function runState(dt) {
    st += dt;
    let sx = 1, sy = 1, jx = 0, tilt = 0;
    const sc = head.scale.x, floorY = FLOOR + R * sc;
    if (state === 'float') {
      head.position.y = floatY();
      if (!held && !root.hidden) idleT += dt;
      if (idleT > IDLE) { idleT = 0; if (reduce) goTo((current + 1) % N, true); else go('warn'); }
    } else if (state === 'warn') {                     // trembling, overheating, memory filling up
      const k = Math.min(1, st / WARN);
      head.position.y = floatY() + (Math.random() - 0.5) * 0.05 * k;
      jx = (Math.random() - 0.5) * 0.09 * k * k;
      tilt = Math.sin(t * 40) * 0.05 * k;
      heat = k;
      setHud('WARN', `MEM ${Math.min(99, Math.floor(71 + k * 29))}%`, k < 0.6 ? 'heap pressure' : 'not responding', k > 0.6);
      if (st > WARN) crashTo((current + 1) % N);
    } else if (state === 'glitch') {
      head.position.y = floatY() + (Math.random() - 0.5) * 0.12; jx = (Math.random() - 0.5) * 0.16;
      tilt = (Math.random() - 0.5) * 0.3;
      if (st > 0.8) { go('fall'); vy = 1.3; bus('is-glitch', false); }
    } else if (state === 'fall') {                     // hop, then drop like a rock
      vy -= 17 * dt; head.position.y += vy * dt;
      sy = 1 + Math.min(0.2, Math.abs(vy) * 0.022); sx = 1 / Math.sqrt(sy);
      if (head.position.y <= floorY) {
        head.position.y = floorY; go('impact');
        const g = games[pending];
        current = pending; ringTarget = nearest(-pending * SLOT); swapCard(pending); heat = 0;
        shake = reduce ? 0 : 0.5; shockAge = 0; splatter(g); flash('is-impact', 110); bus('is-dazed', true);
        setHud('DUMP', 'written', `${g.id}.dmp`, true);
      }
    } else if (state === 'impact') {                   // squash like candy, then wobble dazed
      const k = st;
      sy = 1 - 0.4 * Math.exp(-5 * k) * Math.cos(20 * k); sx = 1 / Math.sqrt(Math.max(0.4, sy));
      head.position.y = floorY - (1 - sy) * R * 0.5 * sc;
      tilt = Math.sin(k * 9) * 0.35 * Math.exp(-1.8 * k);
      if (st > 1.6) { go('rise'); bus('is-crashing', false); bus('is-dazed', false); setHud('RESTART', '0x00000001', 'rebooting', false); }
    } else if (state === 'rise') {                     // spring back up with an overshoot
      const k = Math.min(1, st / 1.1);
      head.position.y = floorY + (floatY() - floorY) * easeOutBack(k);
      if (k >= 1) { go('float'); idleT = 0; heat = 0; setHud('STATUS', '0x00000000', 'running', false); }
    } else if (state === 'grab') {
      /* position is set by the pointer */
    } else if (state === 'thrown') {                   // real bounces off the floor, walls and ceiling
      thrownT += dt;
      vel.y -= 16 * dt;
      head.position.addScaledVector(vel, dt);
      const xMin = -halfW + R * sc, xMax = halfW - R * sc, yMax = CAM.y + halfH - R * sc - 0.15;
      if (head.position.y < floorY) {
        head.position.y = floorY;
        if (vel.y < 0) {
          const hit = -vel.y;
          vel.y = hit > 1.2 ? hit * 0.62 : 0; vel.x *= 0.86;
          if (hit > 1.5) { bounceSquash = Math.min(0.38, hit * 0.035); bounceT = 0; }
          if (hit > 6) { shockAge = 0; shake = Math.min(0.35, hit * 0.03); splatter(games[current], 12); flash('is-impact', 70); }
        } else vel.x *= Math.exp(-3 * dt);            // rolling to a stop
      }
      if (head.position.x < xMin) { head.position.x = xMin; if (vel.x < 0) { vel.x = -vel.x * 0.7; bounceSquash = Math.min(0.3, Math.abs(vel.x) * 0.03); bounceT = 0; } }
      if (head.position.x > xMax) { head.position.x = xMax; if (vel.x > 0) { vel.x = -vel.x * 0.7; bounceSquash = Math.min(0.3, Math.abs(vel.x) * 0.03); bounceT = 0; } }
      if (head.position.y > yMax) { head.position.y = yMax; if (vel.y > 0) vel.y = -vel.y * 0.5; }
      const resting = head.position.y <= floorY + 0.01 && Math.abs(vel.y) < 0.2 && Math.abs(vel.x) < 0.6;
      if ((thrownT > 0.9 && resting) || thrownT > 4.5) { returnFrom.copy(head.position); go('return'); }
    } else if (state === 'return') {                   // drifts back to his spot and floats again
      const k = ease(Math.min(1, st / 1.0));
      head.position.x = returnFrom.x + (base.x - returnFrom.x) * k;
      head.position.y = returnFrom.y + (floatY() - returnFrom.y) * k;
      if (st >= 1.0) { go('float'); idleT = 0; }
    }
    /* squash and stretch after bounces */
    bounceT += dt;
    if (bounceSquash > 0) {
      const w = bounceSquash * Math.exp(-7 * bounceT) * Math.cos(18 * bounceT);
      sy *= 1 - w; sx *= 1 + w * 0.7;
      if (bounceT > 1) bounceSquash = 0;
    }
    if (state === 'thrown' || state === 'grab') {     // stretch along the direction he flies
      const s = Math.min(0.18, vel.length() * 0.012);
      sy *= 1 + s; sx *= 1 - s * 0.5;
    }
    return { sx, sy, jx, tilt };
  }

  /* ---------- pointer: grab & throw him, drag empty space to spin the games, click a game ---------- */
  const ray = new THREE.Raycaster(), ndc = new THREE.Vector2(), look = new THREE.Vector2();
  const zPlane = new THREE.Plane(new THREE.Vector3(0, 0, 1), 0);
  let down = null, hovered = -1;
  const samples = [];
  const isUi = e => !!e.target.closest('.skh-card, .skh-dots, .skh-swap, button, a');
  function toNdc(e) { const r = canvas.getBoundingClientRect(); ndc.set((e.clientX - r.left) / r.width * 2 - 1, -((e.clientY - r.top) / r.height * 2 - 1)); }
  function pointerWorld() { ray.setFromCamera(ndc, camera); const p = new THREE.Vector3(); return ray.ray.intersectPlane(zPlane, p) ? p : null; }
  function tileIndexOf(o) { while (o) { if (o.userData && Number.isInteger(o.userData.index)) return o.userData.index; o = o.parent; } return -1; }
  function hit() {
    ray.setFromCamera(ndc, camera);
    const hits = ray.intersectObjects([ball, ...tiles], true);
    if (!hits.length) return null;
    const o = hits[0].object;
    return o === ball ? { mascot: true } : { tile: tileIndexOf(o) };
  }
  const grabbable = () => state === 'float' || state === 'warn' || state === 'return' || state === 'thrown';
  root.addEventListener('pointermove', e => {
    toNdc(e); look.set(ndc.x, -ndc.y);
    if (down && down.mode === 'mascot') {
      const p = pointerWorld();
      if (p) {
        if (!down.moved && Math.hypot(e.clientX - down.x, e.clientY - down.y) > 5) { down.moved = true; }
        if (down.moved) {
          const sc = head.scale.x;
          head.position.set(
            Math.min(halfW - R * sc, Math.max(-halfW + R * sc, p.x + down.off.x)),
            Math.min(CAM.y + halfH - R * sc, Math.max(FLOOR + R * sc, p.y + down.off.y)), 0);
          samples.push({ x: head.position.x, y: head.position.y, t: performance.now() });
          while (samples.length > 8) samples.shift();
        }
      }
      return;
    }
    if (down && down.mode === 'ring') {
      const dx = e.clientX - down.x;
      if (!down.drag && Math.abs(dx) > 6) { down.drag = true; root.classList.add('is-grab'); }
      if (down.drag) { ringAngle = ringTarget = down.angle + dx * 0.009; }
      return;
    }
    if (isUi(e)) { hovered = -1; root.classList.remove('is-point', 'is-grabbable'); return; }
    const h = hit();
    hovered = h && h.tile !== undefined ? h.tile : -1;
    root.classList.toggle('is-point', hovered >= 0);
    root.classList.toggle('is-grabbable', !!(h && h.mascot));
  });
  root.addEventListener('pointerdown', e => {
    if (isUi(e) || e.button !== 0) return;
    toNdc(e);
    const h = hit();
    if (h && h.mascot && grabbable()) {
      const p = pointerWorld() || head.position.clone();
      if (state === 'warn') { heat = 0; bus('is-warn', false); setHud('STATUS', '0x00000000', 'running', false); }
      down = { mode: 'mascot', x: e.clientX, y: e.clientY, moved: false, off: head.position.clone().sub(p) };
      go('grab'); vel.set(0, 0, 0); samples.length = 0;
      samples.push({ x: head.position.x, y: head.position.y, t: performance.now() });
      root.classList.add('is-grab');
      try { root.setPointerCapture(e.pointerId); } catch (err) {}
      return;
    }
    down = { mode: 'ring', x: e.clientX, angle: ringAngle, drag: false, tile: h && h.tile !== undefined ? h.tile : -1 };
  });
  function release() {
    if (!down) return;
    const d = down; down = null; root.classList.remove('is-grab');
    if (d.mode === 'mascot') {
      if (!d.moved) { spit(games[current]); returnFrom.copy(head.position); go('return'); return; }   // a click: he spits
      const now = performance.now(), recent = samples.filter(s => now - s.t < 120);
      const a = recent[0] || samples[0], b = samples[samples.length - 1];
      const dtS = Math.max(0.016, (b.t - a.t) / 1000);
      vel.set((b.x - a.x) / dtS, (b.y - a.y) / dtS, 0);
      if (vel.length() > 16) vel.setLength(16);
      thrownT = 0; go('thrown');
      return;
    }
    if (d.drag) {                                       // snap the ring to the nearest game and select it
      const k = Math.round(-ringAngle / SLOT), i = ((k % N) + N) % N;
      ringTarget = -k * SLOT;
      if (i !== current) goTo(i, true);
      return;
    }
    if (d.tile >= 0) goTo(d.tile, true);
  }
  addEventListener('pointerup', release);
  addEventListener('pointercancel', release);
  root.addEventListener('pointerleave', () => { if (!down) { hovered = -1; look.set(0, 0); } });

  /* ---------- frame ---------- */
  let visible = true, last = performance.now();
  new IntersectionObserver(es => { visible = es[0].isIntersecting; }).observe(root);
  const v = new THREE.Vector3(), hp = new THREE.Vector3();
  const YOFF = [0.5, -0.3, 0.42, -0.36, 0.15, -0.2], ROLL = [0.13, -0.1, 0.15, -0.12, 0.05, -0.08];   // ^ - \ ^ - scatter

  function update(dt) {
    t += dt;
    const { sx, sy, jx, tilt } = runState(dt);
    const sc = head.scale.x;
    bus('is-warn', state === 'warn');
    setHeat(heat);

    /* x: he sits at his spot unless you are throwing him around */
    const physical = state === 'grab' || state === 'thrown' || state === 'return';
    dodgeTarget.set(0, 0);
    if (!physical && hovered >= 0 && state === 'float') {
      const tile = tiles[hovered];
      hp.copy(head.position).project(camera); v.copy(tile.position).project(camera);
      if (tile.position.z < head.position.z + 0.3 && Math.abs(v.x - hp.x) < 0.32 && Math.abs(v.y - hp.y) < 0.6) {
        dodgeTarget.set((hp.x >= v.x ? 1 : -1) * 1.6 * sc, 0.4 * sc);
      }
    }
    dodge.lerp(dodgeTarget, Math.min(1, dt * 6));
    if (!physical) {
      head.position.x = base.x + dodge.x + jx;
      if (state === 'float') head.position.y += dodge.y;
    }
    head.rotation.y += ((look.x * 0.3) - head.rotation.y) * 0.06;     // looks toward the pointer, no spinning
    head.rotation.x += ((look.y * 0.22 + 0.04) - head.rotation.x) * 0.06;
    body.rotation.z += (tilt - body.rotation.z) * 0.5;
    body.scale.set(sx, sy, sx);

    const hurt = state === 'glitch' || state === 'fall' || state === 'impact';
    const flick = state === 'warn' && Math.random() < heat * 0.35;
    if (hurt || flick) eyeGlow.color.copy(C('fuchsia')).multiplyScalar(2.8 + Math.random() * 1.6);
    else eyeGlow.color.setRGB(1, 1, 1).multiplyScalar(1.8 + Math.sin(t * 5) * 0.3);
    candy.emissive.copy(C('orange')).lerp(C('rose'), heat);
    candy.emissiveIntensity = 0.12 + heat * (0.45 + Math.sin(t * 18) * 0.15);
    glowRing.material.color.copy(C('yellow')).lerp(C('rose'), heat).multiplyScalar(1.6 + heat * 1.5);
    glowRing.material.opacity = 0.55 + heat * 0.35 * (0.6 + Math.sin(t * 22) * 0.4);
    glowRing.visible = !hurt;
    mouthFlash = Math.max(0, mouthFlash - dt);
    mouthGlow.color.copy(C('rose')).multiplyScalar(2.2 + mouthFlash * 3);
    rimA.position.set(head.position.x + 2.4, head.position.y + 1.2, -1.6);
    rimB.position.set(head.position.x - 2.6, head.position.y - 0.4, -1.4);
    rimA.intensity = hurt ? 90 + Math.random() * 60 : 55 + heat * (60 + Math.sin(t * 16) * 30);

    head.updateMatrixWorld(true);
    for (const b of beams) {
      b.visible = state === 'float' || state === 'rise' || state === 'return' || (state === 'warn' && Math.random() > heat * 0.5);
      b.position.copy(b.userData.eye.getWorldPosition(v)); b.quaternion.setFromUnitVectors(UP, b.userData.dir);
      b.material.opacity = 0.5 + Math.sin(t * 9 + b.id) * 0.25 + heat * 0.3;
    }

    /* floor, shadow, shockwave */
    gridMat.uniforms.uTime.value = t; gridMat.uniforms.uCx.value = head.position.x;
    const hNorm = Math.min(1, Math.max(0, (head.position.y - FLOOR - R * sc) / 1.8));
    shadow.position.x = head.position.x; shadow.scale.setScalar(sc * (1.2 - hNorm * 0.45));
    shadow.material.opacity = 1 - hNorm * 0.45;
    shock.position.x = head.position.x;
    if (shockAge >= 0) {
      shockAge += dt; const k = shockAge / 1.1;
      shock.scale.setScalar(1 + k * 6); shock.material.opacity = Math.max(0, 1 - k); gridMat.uniforms.uPulse.value = Math.max(0, 1 - k);
      if (k >= 1) { shockAge = -1; gridMat.uniforms.uPulse.value = 0; }
    }
    bloom.strength = hurt ? 1.25 : 0.8 + heat * 0.35;

    const pos = dustGeo.attributes.position;
    for (let i = 0; i < DUST; i++) { let y = pos.getY(i) + dt * 0.25; if (y > 4) y = FLOOR; pos.setY(i, y); }
    pos.needsUpdate = true;

    /* the five games around him: scattered up and down, tilted, all readable */
    if (!down || down.mode !== 'ring' || !down.drag) ringAngle += (ringTarget - ringAngle) * Math.min(1, dt * 3.4);
    tiles.forEach((g, i) => {
      const a = ringAngle + i * SLOT + Math.PI * 0.5 + 0.95;          // the chosen game rests front-left, near the text
      const x = Math.cos(a) * RX * sc, z = Math.sin(a) * RZ * sc;
      const lift = (narrow ? 0.4 : 1) * YOFF[i];
      g.position.set(base.x + x, base.y + (lift + Math.sin(t * 0.6 + i * 1.3) * 0.07) * sc, z);
      g.quaternion.copy(camera.quaternion); g.rotateZ(ROLL[i]);
      const front = (z / (RZ * sc) + 1) / 2, active = i === current, hov = i === hovered;
      g.scale.setScalar((0.74 + front * 0.3) * (active ? 1.12 : hov ? 1.07 : 1) * sc);
      g.userData.plane.material.opacity = active || hov ? 1 : 0.66 + front * 0.3;
      g.renderOrder = Math.round(z * 10) + 10;
      if (g.userData.active !== active) { g.userData.active = active; drawTile(g); }
      const hd = g.userData.holder;                   // models: slow turn, gentle bob
      hd.rotation.y = t * 0.6 + i; hd.position.y = 0.12 + Math.sin(t * 1.4 + i) * 0.04;
    });

    if (!reduce) stackWar(dt);
    const mouthWorld = body.localToWorld(mouthTip.clone());
    for (const p of pool) {
      if (!p.on || p.mode !== 'fall') continue;         // stack and fly are moved by stackWar()
      p.age += dt; if (p.age < 0) continue;
      if (!p.s.visible) { if (p.fromMouth) p.pos.copy(mouthWorld); p.s.visible = true; }
      if (p.age > p.life || p.pos.y < FLOOR - 0.2) { p.on = false; p.s.visible = false; continue; }
      p.vel.y -= p.g * dt; p.pos.addScaledVector(p.vel, dt);
      const k = p.age / p.life, w = (p.size + k * 0.35) * sc;
      p.s.position.copy(p.pos); p.s.scale.set(w, w * 0.15, 1);
      p.s.material.opacity = Math.min(1, p.age * 5) * (1 - k) ** 1.2;
    }

    shake *= Math.exp(-6 * dt);
    if (state === 'warn' && !reduce) shake = Math.max(shake, heat * heat * 0.05);
    camera.position.set(CAM.x + (Math.random() - 0.5) * shake, CAM.y + (Math.random() - 0.5) * shake, CAM.z);
    camera.lookAt(0, -0.1, 0);
  }

  function frame(now) {
    const dt = Math.min(0.05, (now - last) / 1000); last = now;
    if (visible && !document.hidden && !root.hidden && root.clientWidth) { update(dt); composer.render(); }
    requestAnimationFrame(frame);
  }
  requestAnimationFrame(frame);
}
// Første tegning kompilerer alle shaderne (målt: frame() 770 ms), og pmrem.fromScene() gjør det samme under
// oppsettet. Derfor venter vi til siden er ferdig lastet: siden vises og kan brukes med en gang,
// og 3D-scenen kommer rett etterpå.
if (document.readyState === 'complete') skhStart();
else window.addEventListener('load', skhStart, { once: true });
