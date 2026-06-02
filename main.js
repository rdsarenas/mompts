const nav = document.getElementById('nav');
window.addEventListener('scroll', () => nav.classList.toggle('s', scrollY > 30));

const obs = new IntersectionObserver(e => e.forEach(x => { if(x.isIntersecting) x.target.classList.add('on'); }), {threshold:.1});
document.querySelectorAll('.rv').forEach(el => obs.observe(el));

document.querySelectorAll('a[href^="#"]').forEach(a => {
  a.addEventListener('click', e => {
    const t = document.querySelector(a.getAttribute('href'));
    if(t){ e.preventDefault(); t.scrollIntoView({behavior:'smooth', block:'start'}); }
  });
});

// ── SCROLL TO BOTTOM CTA ──────────────────────────────────────────────
function goToBottomForm() {
  var section = document.getElementById('bottom-cta');
  var y = section.getBoundingClientRect().top + window.pageYOffset - 80;
  window.scrollTo({ top: y, behavior: 'smooth' });
  setTimeout(function() {
    var inp = document.getElementById('bottom-firstname');
    if (inp) inp.focus();
  }, 600);
}

function handleNotify(e) {
  e.preventDefault();
  const btn = e.target.querySelector('button[type="submit"]');
  const orig = btn.textContent;
  btn.textContent = "✓ We'll let you know!";
  btn.disabled = true;
  setTimeout(() => { btn.textContent = orig; btn.disabled = false; e.target.reset(); }, 5000);
}