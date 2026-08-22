document.addEventListener('click', (e) => {
  const menuBtn = e.target.closest('[data-menu]');
  if (menuBtn) {
    document.querySelector('.nav')?.classList.toggle('open');
  }
  const catBtn = e.target.closest('[data-cats]');
  if (catBtn) {
    document.getElementById('catMenu')?.classList.toggle('open');
  } else if (!e.target.closest('#catMenu')) {
    document.getElementById('catMenu')?.classList.remove('open');
  }
  const tab = e.target.closest('[data-tab]');
  if (tab) {
    const wrap = tab.closest('.product-tabs');
    wrap.querySelectorAll('[data-tab]').forEach((b) => b.classList.toggle('is-on', b === tab));
    wrap.querySelectorAll('[data-pane]').forEach((p) => p.classList.toggle('is-on', p.getAttribute('data-pane') === tab.getAttribute('data-tab')));
  }
  if (e.target.closest('[data-sidebar]')) {
    document.getElementById('adminSidebar')?.classList.toggle('open');
  }
});

function addLine(containerId, html) {
  const el = document.getElementById(containerId);
  if (!el) return;
  const first = el.firstElementChild;
  if (first && !html) {
    el.appendChild(first.cloneNode(true));
    return;
  }
  const wrap = document.createElement('div');
  wrap.className = 'grid-2';
  wrap.style.marginTop = '8px';
  wrap.innerHTML = html;
  el.appendChild(wrap);
}

function formatTzs(n) {
  return 'TZS ' + Math.round(n).toLocaleString('en-US');
}

function cartCsrf() {
  return document.querySelector('input[name="_csrf"]')?.value || '';
}

function toast(message) {
  const stack = document.getElementById('toastStack');
  if (!stack || !message) return;
  const el = document.createElement('div');
  el.className = 'toast';
  el.textContent = message;
  stack.appendChild(el);
  setTimeout(() => el.remove(), 2800);
}

function updateHeaderCart(count, total) {
  const badge = document.getElementById('cartCountBadge');
  const moneyEl = document.getElementById('cartHeaderTotal');
  if (badge && typeof count !== 'undefined' && count !== null) badge.textContent = String(count);
  if (moneyEl && typeof total === 'number') moneyEl.textContent = formatTzs(total);
}

function saveCartQty(id, qty) {
  const body = new URLSearchParams();
  body.set('_csrf', cartCsrf());
  body.set('product_id', id);
  body.set('qty', qty);
  const url = document.getElementById('cartTable')?.dataset.update || (window.location.pathname.replace(/\/cart.*/, '') + '/cart/update');
  return fetch(url, {
    method: 'POST',
    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
    body
  }).then((r) => r.json()).catch(() => null);
}

function refreshCartTotals() {
  let subtotal = 0;
  document.querySelectorAll('.cart-row').forEach((row) => {
    const unit = parseFloat(row.dataset.unit || '0');
    const qty = Math.max(1, parseInt(row.querySelector('.qty-input')?.value || '1', 10));
    const line = unit * qty;
    subtotal += line;
    const cell = row.querySelector('.line-total');
    if (cell) cell.textContent = formatTzs(line);
  });
  const sub = document.getElementById('cartSubtotal');
  if (sub) sub.textContent = formatTzs(subtotal);
}

document.addEventListener('click', (e) => {
  const btn = e.target.closest('.qty-btn');
  if (!btn) return;
  const box = btn.closest('.qty-box');
  const input = box?.querySelector('.qty-input');
  if (!input) return;
  const max = parseInt(input.getAttribute('max') || '999', 10);
  const next = Math.min(max, Math.max(1, (parseInt(input.value || '1', 10) || 1) + parseInt(btn.dataset.delta, 10)));
  input.value = String(next);
  const row = btn.closest('.cart-row');
  if (!row) return;
  refreshCartTotals();
  saveCartQty(row.dataset.id, next).then((data) => {
    if (data && data.ok) updateHeaderCart(data.count, data.total);
  });
});

document.addEventListener('change', (e) => {
  const input = e.target.closest('.qty-input');
  if (!input) return;
  const row = input.closest('.cart-row');
  let qty = parseInt(input.value || '1', 10);
  if (!qty || qty < 1) qty = 1;
  input.value = String(qty);
  if (!row) return;
  refreshCartTotals();
  saveCartQty(row.dataset.id, qty).then((data) => {
    if (data && data.ok) updateHeaderCart(data.count, data.total);
  });
});

document.addEventListener('input', (e) => {
  if (!e.target.closest('.cart-row .qty-input')) return;
  refreshCartTotals();
});

window.addEventListener('scroll', () => {
  document.querySelector('.site-header')?.classList.toggle('is-scrolled', window.scrollY > 8);
}, { passive: true });

if ('IntersectionObserver' in window) {
  const io = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add('in');
        io.unobserve(entry.target);
      }
    });
  }, { threshold: 0.12 });
  document.querySelectorAll('.reveal').forEach((el) => io.observe(el));
} else {
  document.querySelectorAll('.reveal').forEach((el) => el.classList.add('in'));
}
