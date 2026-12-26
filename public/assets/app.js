// Small helpers. Every page also works with this file blocked.
const $$ = (s, el = document) => [...el.querySelectorAll(s)];

// Header gets lower once the page scrolls.
const head = document.querySelector('.head');
const shrink = () => head.classList.toggle('small', scrollY > 60);
addEventListener('scroll', shrink, { passive: true });
shrink();

// Phone menu
const burger = document.querySelector('.burger');
const nav = document.querySelector('.nav');
const menu = (open) => {
  nav.classList.toggle('open', open);
  burger.setAttribute('aria-expanded', open);
  document.body.style.overflow = open ? 'hidden' : '';
};
burger.addEventListener('click', () => menu(!nav.classList.contains('open')));
addEventListener('keydown', (e) => {
  if (e.key === 'Escape' && nav.classList.contains('open')) { menu(false); burger.focus(); }
});
document.addEventListener('click', (e) => {
  if (nav.classList.contains('open') && !e.target.closest('.nav, .burger')) menu(false);
});

// Messages leave on their own, errors stay until closed.
$$('.toast').forEach((toast) => {
  const close = () => { toast.classList.add('bye'); setTimeout(() => toast.remove(), 350); };
  toast.querySelector('button').addEventListener('click', close);
  if (!toast.classList.contains('bad')) setTimeout(close, 6000);
});

// The pressed button turns into a progress bar, and a second press does nothing.
document.addEventListener('submit', (e) => {
  const button = e.submitter ?? e.target.querySelector('[type=submit]');
  if (!button || e.target.method === 'get') return;
  if (button.classList.contains('busy')) return e.preventDefault();
  button.classList.add('busy');
  button.setAttribute('aria-busy', 'true');
});
addEventListener('pageshow', () => $$('.busy').forEach((b) => { b.classList.remove('busy'); b.removeAttribute('aria-busy'); }));

// Hold to confirm, for cancel and delete.
$$('.hold').forEach((button) => {
  const label = button.querySelector('span');
  const text = label.textContent;
  let timer;
  let byPointer = false;
  const stop = () => { clearTimeout(timer); button.classList.remove('on'); };

  button.addEventListener('pointerdown', (e) => {
    if (e.button) return;
    byPointer = true;
    button.classList.add('on');
    timer = setTimeout(() => { stop(); button.form.requestSubmit(); }, 900);
  });
  ['pointerup', 'pointerleave', 'pointercancel'].forEach((type) => button.addEventListener(type, stop));
  button.addEventListener('contextmenu', (e) => e.preventDefault());
  button.addEventListener('click', (e) => {
    e.preventDefault();
    if (byPointer) {
      byPointer = false;
      label.textContent = 'Keep holding';
      setTimeout(() => { label.textContent = text; }, 1600);
    } else if (confirm(button.dataset.ask)) {
      button.form.requestSubmit(); // keyboard and screen reader users
    }
  });
});

// Ticket counter with a live total
$$('.count').forEach((box) => {
  const input = box.querySelector('input');
  const [less, more] = box.querySelectorAll('button');
  const total = document.querySelector('[data-total]');
  const show = () => {
    const n = Math.min(+input.max, Math.max(1, parseInt(input.value, 10) || 1));
    less.disabled = n <= 1;
    more.disabled = n >= +input.max;
    const sum = n * +total.dataset.total;
    total.textContent = sum ? `${total.dataset.currency} ${sum.toLocaleString('en-US')}` : 'Free';
    return n;
  };
  less.addEventListener('click', () => { input.value = show() - 1; show(); });
  more.addEventListener('click', () => { input.value = show() + 1; show(); });
  input.addEventListener('input', show);
  input.addEventListener('blur', () => { input.value = show(); });
  show();
});

$$('[data-print]').forEach((b) => b.addEventListener('click', () => print()));

// Demo accounts on the login page fill the form.
$$('[data-fill]').forEach((b) => b.addEventListener('click', () => {
  document.getElementById('email').value = b.dataset.fill;
  document.getElementById('password').value = b.dataset.pass;
  document.getElementById('email').form.requestSubmit();
}));
