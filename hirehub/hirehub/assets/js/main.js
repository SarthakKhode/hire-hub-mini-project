// Theme toggle (saved in a cookie, read by PHP on the next page load)
const root = document.documentElement, tbtn = document.getElementById('themeBtn');
tbtn.addEventListener('click', () => {
  const t = root.dataset.theme === 'dark' ? 'light' : 'dark';
  root.dataset.theme = t; tbtn.textContent = t === 'dark' ? '☀' : '☾';
  document.cookie = 'theme=' + t + ';path=/;max-age=31536000';
});
document.getElementById('burger').addEventListener('click', () => document.getElementById('menu').classList.toggle('open'));
// Confirm before destructive actions
document.querySelectorAll('[data-confirm]').forEach(f => f.addEventListener('submit', e => { if (!confirm(f.dataset.confirm)) e.preventDefault(); }));
// Client-side validation for forms with class "v"
document.querySelectorAll('form.v').forEach(form => {
  const rules = {
    name: v => v.trim().length >= 2 || 'Enter your full name (min 2 characters).',
    email: v => /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v) || 'Enter a valid email address.',
    password: v => v.length >= 6 || 'Password must be at least 6 characters.',
    confirm: v => v === form.password.value || 'Passwords do not match.',
    phone: v => v === '' || /^[0-9+\-\s]{10,15}$/.test(v) || 'Enter a valid phone number.',
    title: v => v.trim().length >= 3 || 'Title is required.',
    message: v => v.trim().length >= 10 || 'Write at least 10 characters.',
    description: v => v.trim().length >= 20 || 'Describe the role in at least 20 characters.'
  };
  const check = el => {
    const r = rules[el.name], msg = r ? r(el.value) : true, s = el.nextElementSibling;
    if (s && s.classList.contains('err')) s.textContent = msg === true ? '' : msg;
    return msg === true;
  };
  form.querySelectorAll('input,textarea').forEach(el => el.addEventListener('blur', () => check(el)));
  form.addEventListener('submit', e => {
    let ok = true; form.querySelectorAll('input,textarea').forEach(el => { if (!check(el)) ok = false; });
    if (!ok) e.preventDefault();
  });
});
