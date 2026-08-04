/* ============================================================
   Viral Content Lab — Global JS (app.js)
   Loaded on ALL pages (landing + auth)
   ============================================================ */

// ── Theme ────────────────────────────────────────────────────
const ThemeManager = {
  init() {
    const saved = localStorage.getItem('vcl-theme') || 'dark';
    this.apply(saved);
  },
  apply(theme) {
    document.body.classList.toggle('dark', theme === 'dark');
    localStorage.setItem('vcl-theme', theme);
    document.querySelectorAll('[data-theme-icon]').forEach(el => {
      el.textContent = theme === 'dark' ? '☀️' : '🌙';
    });
  },
  toggle() {
    const current = document.body.classList.contains('dark') ? 'dark' : 'light';
    this.apply(current === 'dark' ? 'light' : 'dark');
  }
};

// ── Toast ────────────────────────────────────────────────────
const Toast = {
  container: null,
  init() {
    this.container = document.getElementById('toast-container');
    if (!this.container) {
      this.container = document.createElement('div');
      this.container.id = 'toast-container';
      this.container.className = 'toast-container';
      document.body.appendChild(this.container);
    }
  },
  show(message, type = 'info', duration = 4000) {
    if (!this.container) this.init();
    const icons = { success: '✓', error: '✕', info: 'ℹ' };
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    toast.innerHTML = `<span style="font-weight:700">${icons[type] || '·'}</span>${message}`;
    this.container.appendChild(toast);
    setTimeout(() => {
      toast.style.opacity = '0';
      toast.style.transform = 'translateX(20px)';
      toast.style.transition = 'all 0.3s ease';
      setTimeout(() => toast.remove(), 300);
    }, duration);
  },
  success(msg) { this.show(msg, 'success'); },
  error(msg)   { this.show(msg, 'error'); },
  info(msg)    { this.show(msg, 'info'); },
};

// ── API Client ───────────────────────────────────────────────
const API = {
  base: '', // same-origin PHP

  async request(url, options = {}) {
    const defaults = {
      headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
      credentials: 'same-origin',
    };
    const config = { ...defaults, ...options };
    if (options.headers) config.headers = { ...defaults.headers, ...options.headers };

    const res = await fetch(url, config);
    const data = await res.json();
    if (!data.success && data.error) throw new Error(data.error);
    return data;
  },

  post(url, body) {
    return this.request(url, { method: 'POST', body: JSON.stringify(body) });
  },

  get(url) {
    return this.request(url);
  },

  delete(url) {
    return this.request(url, { method: 'DELETE' });
  }
};

// ── Navbar scroll effect ─────────────────────────────────────
function initNavbar() {
  const navbar = document.getElementById('navbar');
  if (!navbar) return;
  const onScroll = () => navbar.classList.toggle('scrolled', window.scrollY > 20);
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
}

// ── Auth forms ───────────────────────────────────────────────
function initLoginForm() {
  const form = document.getElementById('login-form');
  if (!form) return;

  const togglePass = document.getElementById('toggle-pass');
  const passField  = document.getElementById('password');
  if (togglePass && passField) {
    togglePass.addEventListener('click', () => {
      const show = passField.type === 'password';
      passField.type = show ? 'text' : 'password';
      togglePass.textContent = show ? '🙈' : '👁';
    });
  }

  form.addEventListener('submit', async e => {
    e.preventDefault();
    const btn = form.querySelector('[type=submit]');
    const errEl = document.getElementById('login-error');

    const email    = form.email.value.trim();
    const password = form.password.value;

    if (errEl) errEl.classList.add('hidden');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner spinner-sm" style="display:inline-block;margin-right:6px"></span>Signing in...';

    try {
      await API.post('api/login.php', { email, password });
      Toast.success('Welcome back! 🔥');
      setTimeout(() => window.location.href = 'dashboard.php', 500);
    } catch (err) {
      if (errEl) { errEl.textContent = err.message; errEl.classList.remove('hidden'); }
      else Toast.error(err.message);
      btn.disabled = false;
      btn.innerHTML = 'Sign in to Dashboard';
    }
  });
}

function initSignupForm() {
  const form = document.getElementById('signup-form');
  if (!form) return;

  const passField  = document.getElementById('password');
  const strengthBars = document.querySelectorAll('.strength-bar');

  if (passField && strengthBars.length) {
    passField.addEventListener('input', () => {
      const v = passField.value;
      const strength = v.length === 0 ? 0 : v.length < 6 ? 1 : v.length < 10 ? 2 : 3;
      const colors = ['', '#ef4444', '#f59e0b', '#22c55e'];
      strengthBars.forEach((bar, i) => {
        bar.style.background = i < strength ? colors[strength] : 'var(--border)';
      });
    });
  }

  const togglePass = document.getElementById('toggle-pass');
  if (togglePass && passField) {
    togglePass.addEventListener('click', () => {
      const show = passField.type === 'password';
      passField.type = show ? 'text' : 'password';
      togglePass.textContent = show ? '🙈' : '👁';
    });
  }

  form.addEventListener('submit', async e => {
    e.preventDefault();
    const btn    = form.querySelector('[type=submit]');
    const errEl  = document.getElementById('signup-error');
    const agreed = form.querySelector('[name=agree]');

    if (agreed && !agreed.checked) {
      Toast.error('Please agree to the terms of service.');
      return;
    }

    const full_name = form.full_name.value.trim();
    const email     = form.email.value.trim();
    const password  = form.password.value;

    if (errEl) errEl.classList.add('hidden');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner spinner-sm" style="display:inline-block;margin-right:6px"></span>Creating account...';

    try {
      await API.post('api/signup.php', { full_name, email, password });
      Toast.success('Account created! Welcome to Viral Content Lab 🚀');
      setTimeout(() => window.location.href = 'dashboard.php', 600);
    } catch (err) {
      if (errEl) { errEl.textContent = err.message; errEl.classList.remove('hidden'); }
      else Toast.error(err.message);
      btn.disabled = false;
      btn.innerHTML = 'Create Free Account 🚀';
    }
  });
}

// ── Copy to clipboard ────────────────────────────────────────
function copyText(text, btn) {
  navigator.clipboard.writeText(text).then(() => {
    const orig = btn.innerHTML;
    btn.innerHTML = '✓ Copied!';
    btn.style.color = '#22c55e';
    setTimeout(() => { btn.innerHTML = orig; btn.style.color = ''; }, 2000);
    Toast.success('Copied to clipboard!');
  }).catch(() => Toast.error('Copy failed — try selecting manually.'));
}

// ── Init on DOM ready ────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
  ThemeManager.init();
  Toast.init();
  initNavbar();
  initLoginForm();
  initSignupForm();

  // Theme toggle buttons
  document.querySelectorAll('[data-action="toggle-theme"]').forEach(btn => {
    btn.addEventListener('click', () => ThemeManager.toggle());
  });
});