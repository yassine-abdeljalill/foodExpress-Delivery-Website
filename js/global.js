/* FoodExpress — Global JS */

/* ── Loading Screen ─────────────────────── */
window.addEventListener('DOMContentLoaded', () => {
  const screen = document.getElementById('loading-screen');
  const bar    = document.getElementById('loading-bar');
  if (!screen) return;
  requestAnimationFrame(() => { bar.style.width = '100%'; });
  setTimeout(() => {
    screen.style.opacity = '0';
    screen.style.pointerEvents = 'none';
    setTimeout(() => screen.remove(), 400);
  }, 1400);
});

/* ── Custom Cursor ───────────────────────── */
const dot  = document.getElementById('cursor-dot');
const glow = document.getElementById('cursor-glow');
let mx = -100, my = -100, gx = -100, gy = -100;
document.addEventListener('mousemove', e => { mx = e.clientX; my = e.clientY; });
(function animCursor() {
  gx += (mx - gx) * 0.12; gy += (my - gy) * 0.12;
  if (dot)  dot.style.transform  = `translate(${mx-4}px, ${my-4}px)`;
  if (glow) glow.style.transform = `translate(${gx-20}px, ${gy-20}px)`;
  requestAnimationFrame(animCursor);
})();

/* ── Cursor Glow on dark sections ──────── */
function updateCursorContext() {
  const el = document.elementFromPoint(mx, my);
  if (!el) return;
  const dark = el.closest('.dark-bg, section[data-dark]');
  document.body.classList.toggle('dark-section', !!dark);
}
setInterval(updateCursorContext, 200);

/* ── Sticky Navbar ───────────────────────── */
const navbar = document.getElementById('navbar');
const hero   = document.getElementById('hero');
function handleScroll() {
  if (!navbar) return;
  const threshold = hero ? hero.offsetHeight * 0.6 : 80;
  navbar.classList.toggle('scrolled', window.scrollY > threshold);
  navbar.classList.toggle('transparent', window.scrollY <= threshold);
}
window.addEventListener('scroll', handleScroll, { passive: true });
handleScroll();

/* ── Mobile Menu ─────────────────────────── */
const ham   = document.getElementById('hamburger-btn');
const mob   = document.getElementById('mobile-menu');
const mobClose = document.getElementById('mobile-menu-close');
if (ham && mob) {
  ham.addEventListener('click', () => mob.classList.add('open'));
  mobClose?.addEventListener('click', () => mob.classList.remove('open'));
  mob.querySelectorAll('a').forEach(a => a.addEventListener('click', () => mob.classList.remove('open')));
}

/* ── Scroll Reveal ───────────────────────── */
const revealObserver = new IntersectionObserver((entries) => {
  entries.forEach((entry, i) => {
    if (entry.isIntersecting) {
      const delay = entry.target.dataset.delay || 0;
      setTimeout(() => entry.target.classList.add('visible'), Number(delay));
      revealObserver.unobserve(entry.target);
    }
  });
}, { threshold: 0.12 });
document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));

/* ── Animated Counters ───────────────────── */
function animCount(el) {
  const target = parseInt(el.dataset.target || el.textContent);
  const suffix = el.dataset.suffix || '';
  const dur = 1600, start = performance.now();
  function step(now) {
    const p = Math.min((now - start) / dur, 1);
    const ease = 1 - Math.pow(1 - p, 3);
    el.textContent = Math.round(ease * target) + suffix;
    if (p < 1) requestAnimationFrame(step);
  }
  requestAnimationFrame(step);
}
const counterObserver = new IntersectionObserver(entries => {
  entries.forEach(e => {
    if (e.isIntersecting) { animCount(e.target); counterObserver.unobserve(e.target); }
  });
}, { threshold: 0.5 });
document.querySelectorAll('.counter').forEach(el => {
  const t = parseInt(el.textContent);
  const suf = el.textContent.replace(/[0-9]/g,'');
  el.dataset.target = t; el.dataset.suffix = suf;
  el.textContent = '0' + suf;
  counterObserver.observe(el);
});

/* ── Parallax Hero ───────────────────────── */
const heroBg = document.getElementById('hero-bg');
let ticking = false;
window.addEventListener('scroll', () => {
  if (!heroBg || ticking) return;
  ticking = true;
  requestAnimationFrame(() => {
    heroBg.style.transform = `translateY(${window.scrollY * 0.45}px)`;
    ticking = false;
  });
}, { passive: true });

/* ── Wave Parallax ───────────────────────── */
document.querySelectorAll('.wave-para').forEach(w => {
  window.addEventListener('scroll', () => {
    const rect = w.getBoundingClientRect();
    const offset = (window.innerHeight / 2 - rect.top) * 0.06;
    w.style.transform = `translateY(${offset}px)`;
  }, { passive: true });
});

/* ── Magnetic Buttons ────────────────────── */
document.querySelectorAll('.magnetic').forEach(btn => {
  btn.addEventListener('mousemove', e => {
    const r = btn.getBoundingClientRect();
    const dx = e.clientX - (r.left + r.width/2);
    const dy = e.clientY - (r.top  + r.height/2);
    btn.style.transform = `translate(${dx*0.25}px,${dy*0.25}px)`;
  });
  btn.addEventListener('mouseleave', () => btn.style.transform = '');
});

/* ── Image Tilt ──────────────────────────── */
document.querySelectorAll('.tilt-card').forEach(card => {
  card.addEventListener('mousemove', e => {
    const r = card.getBoundingClientRect();
    const x = (e.clientX - r.left) / r.width  - 0.5;
    const y = (e.clientY - r.top)  / r.height - 0.5;
    card.style.transform = `perspective(800px) rotateY(${x*10}deg) rotateX(${-y*10}deg) translateY(-4px)`;
  });
  card.addEventListener('mouseleave', () => card.style.transform = '');
});

/* ── Typewriter ──────────────────────────── */
const tw = document.getElementById('typewriter');
if (tw) {
  const text = tw.dataset.text || tw.textContent;
  tw.textContent = '';
  let i = 0;
  const type = () => { if (i < text.length) { tw.textContent += text[i++]; setTimeout(type, 45); } };
  setTimeout(type, 1600);
}

/* ── Cart Drawer ─────────────────────────── */
const cartBtn     = document.getElementById('cart-btn');
const cartDrawer  = document.getElementById('cart-drawer');
const drawerOverlay = document.getElementById('drawer-overlay');
const drawerClose = document.getElementById('drawer-close');
function openDrawer()  { cartDrawer?.classList.add('open'); drawerOverlay?.classList.add('open'); }
function closeDrawer() { cartDrawer?.classList.remove('open'); drawerOverlay?.classList.remove('open'); }
cartBtn?.addEventListener('click', openDrawer);
drawerClose?.addEventListener('click', closeDrawer);
drawerOverlay?.addEventListener('click', closeDrawer);

/* ── Toast System ────────────────────────── */
window.showToast = function(title, msg = '', type = 'success') {
  const container = document.getElementById('toast-container');
  if (!container) return;
  const t = document.createElement('div');
  t.className = 'toast';
  t.innerHTML = `<div class="toast-title">${title}</div><div class="toast-msg">${msg}</div><div class="toast-progress"></div>`;
  container.appendChild(t);
  requestAnimationFrame(() => { requestAnimationFrame(() => t.classList.add('show')); });
  setTimeout(() => { t.classList.remove('show'); setTimeout(() => t.remove(), 400); }, 3200);
};

/* ── Modal System ────────────────────────── */
const modalOverlay = document.getElementById('modal-overlay');
const modalClose   = document.getElementById('modal-close');
window.openModal = () => modalOverlay?.classList.add('open');
window.closeModal = () => modalOverlay?.classList.remove('open');
modalClose?.addEventListener('click', closeModal);
modalOverlay?.addEventListener('click', e => { if (e.target === modalOverlay) closeModal(); });

/* ── Add to Cart ─────────────────────────── */
let cartCount = 0;
const cartBadge = document.getElementById('cart-badge');
document.querySelectorAll('.add-to-cart').forEach(btn => {
  btn.addEventListener('click', function() {
    cartCount++;
    if (cartBadge) cartBadge.textContent = cartCount;
    showToast('Added to cart! 🛒', this.dataset.name || 'Item added');
    btn.textContent = 'Added ✓';
    btn.style.background = '#22C55E';
    setTimeout(() => { btn.textContent = 'Add to Cart'; btn.style.background = ''; }, 1800);
  });
});

/* ── Heart Toggle ────────────────────────── */
document.querySelectorAll('.heart-btn').forEach(btn => {
  btn.addEventListener('click', function() {
    const active = this.classList.toggle('active');
    this.style.color = active ? '#F97316' : '';
    this.style.transform = 'scale(1.3)';
    setTimeout(() => this.style.transform = '', 300);
  });
});

/* ── Smooth Scroll ───────────────────────── */
document.querySelectorAll('a[href^="#"]').forEach(a => {
  a.addEventListener('click', e => {
    const target = document.querySelector(a.getAttribute('href'));
    if (target) { e.preventDefault(); target.scrollIntoView({ behavior: 'smooth' }); }
  });
});
