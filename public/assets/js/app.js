/* =============================================
   BARANGAY HUB — Main JS
   ============================================= */
const BASE_URL = document.querySelector('meta[name="base-url"]')?.content || '';

// ---- Sidebar Toggle (mobile) ----
const sidebarToggle = document.getElementById('sidebarToggle');
const sidebar       = document.getElementById('sidebar');
const overlay       = document.getElementById('sidebarOverlay');

if (sidebarToggle && sidebar) {
  sidebarToggle.addEventListener('click', () => {
    sidebar.classList.toggle('open');
    overlay?.classList.toggle('open');
  });
  overlay?.addEventListener('click', () => {
    sidebar.classList.remove('open');
    overlay.classList.remove('open');
  });
}

// ---- Notification Popover ----
const notifBtn     = document.getElementById('notifBtn');
const notifPopover = document.getElementById('notifPopover');

if (notifBtn && notifPopover) {
  notifBtn.addEventListener('click', (e) => {
    e.stopPropagation();
    notifPopover.classList.toggle('open');
    if (notifPopover.classList.contains('open')) loadNotifications();
  });
  document.addEventListener('click', () => notifPopover.classList.remove('open'));
  notifPopover.addEventListener('click', e => e.stopPropagation());
}

async function loadNotifications() {
  const list = document.getElementById('notifList');
  if (!list) return;
  list.innerHTML = '<div style="padding:20px;text-align:center"><div class="spinner" style="margin:0 auto"></div></div>';
  try {
    const res  = await fetch(`${BASE_URL}/notifications`);
    const html = await res.text();
    const parser = new DOMParser();
    const doc  = parser.parseFromString(html, 'text/html');
    const items = doc.querySelectorAll('.notif-item-data');
    if (!items.length) {
      list.innerHTML = '<div class="empty-state" style="padding:24px"><div class="empty-icon">🔔</div><p>No notifications yet</p></div>';
      return;
    }
    list.innerHTML = '';
    items.forEach(item => list.appendChild(item));
  } catch {
    list.innerHTML = '<p style="padding:16px;color:#888">Failed to load</p>';
  }
}

async function markAllRead() {
  await fetch(`${BASE_URL}/notifications/read-all`, { method: 'POST', headers: {'X-Requested-With':'XMLHttpRequest'} });
  const dot = document.querySelector('.notif-dot');
  const count = document.getElementById('notifCount');
  if (dot)   dot.style.display = 'none';
  if (count) count.textContent = '0';
}

// ---- Alerts auto-dismiss ----
document.querySelectorAll('.alert').forEach(el => {
  const close = el.querySelector('.alert-close');
  if (close) close.addEventListener('click', () => el.remove());
  setTimeout(() => el.style.transition = 'opacity .4s', 2800);
  setTimeout(() => { el.style.opacity = '0'; setTimeout(() => el.remove(), 400); }, 3200);
});

// ---- Toast Notifications ----
window.showToast = function(message, type = 'default') {
  const container = document.getElementById('toastContainer') || createToastContainer();
  const toast = document.createElement('div');
  const icons = { success: '✅', error: '❌', info: 'ℹ️', default: '💬' };
  toast.className = `toast toast-${type}`;
  toast.innerHTML = `<span>${icons[type] || icons.default}</span><span>${message}</span>`;
  container.appendChild(toast);
  setTimeout(() => { toast.style.opacity = '0'; toast.style.transform = 'translateY(8px)'; setTimeout(() => toast.remove(), 400); }, 3500);
};

function createToastContainer() {
  const c = document.createElement('div');
  c.id = 'toastContainer';
  c.className = 'toast-container';
  document.body.appendChild(c);
  return c;
}

// ---- Modal helpers ----
window.openModal = function(id) {
  const m = document.getElementById(id);
  if (m) { m.classList.add('open'); document.body.style.overflow = 'hidden'; }
};
window.closeModal = function(id) {
  const m = document.getElementById(id);
  if (m) { m.classList.remove('open'); document.body.style.overflow = ''; }
};
document.querySelectorAll('.modal-overlay').forEach(overlay => {
  overlay.addEventListener('click', function(e) {
    if (e.target === this) closeModal(this.id);
  });
});
document.addEventListener('keydown', e => {
  if (e.key === 'Escape') {
    document.querySelectorAll('.modal-overlay.open').forEach(m => {
      m.classList.remove('open'); document.body.style.overflow = '';
    });
  }
});

// ---- Confirm Dialog ----
window.confirmAction = function(message, callback) {
  if (confirm(message)) callback();
};

// ---- Delete with AJAX ----
document.querySelectorAll('[data-delete-url]').forEach(btn => {
  btn.addEventListener('click', function() {
    const url = this.dataset.deleteUrl;
    const label = this.dataset.label || 'this item';
    confirmAction(`Delete ${label}? This cannot be undone.`, async () => {
      try {
        const res = await fetch(url, { method: 'POST', headers: {'X-Requested-With': 'XMLHttpRequest'} });
        const data = await res.json();
        if (data.success) {
          const row = btn.closest('tr') || btn.closest('.facility-card');
          if (row) { row.style.opacity = '0'; setTimeout(() => row.remove(), 300); }
          showToast('Deleted successfully!', 'success');
        } else { showToast(data.message || 'Delete failed', 'error'); }
      } catch { showToast('Network error', 'error'); }
    });
  });
});

// ---- Approval buttons ----
document.querySelectorAll('[data-approve]').forEach(btn => {
  btn.addEventListener('click', async function() {
    const id       = this.dataset.approve;
    const decision = this.dataset.decision;
    const remarks  = document.getElementById(`remarks_${id}`)?.value || '';
    const label    = decision === 'approved' ? 'approve' : 'reject';

    confirmAction(`Are you sure you want to ${label} this reservation?`, async () => {
      const formData = new FormData();
      formData.append('decision', decision);
      formData.append('remarks', remarks);
      try {
        const res  = await fetch(`${BASE_URL}/admin/approvals/${id}/decide`, {
          method: 'POST', body: formData,
          headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
        const data = await res.json();
        if (data.success) {
          const row = document.getElementById(`res_row_${id}`);
          if (row) {
            const badge = row.querySelector('.res-status-badge');
            if (badge) {
              badge.className = `badge badge-${data.decision}`;
              badge.textContent = data.decision.charAt(0).toUpperCase() + data.decision.slice(1);
            }
          }
          showToast(`Reservation ${data.decision}!`, 'success');
          const modal = document.getElementById(`modal_${id}`);
          if (modal) closeModal(`modal_${id}`);
        }
      } catch { showToast('Action failed', 'error'); }
    });
  });
});

// ---- Availability Checker ----
const availForm = document.getElementById('availabilityChecker');
if (availForm) {
  const inputs = ['facility_id','reservation_date','start_time','end_time'].map(n => availForm.querySelector(`[name="${n}"]`));
  const checkFn = debounce(async () => {
    if (inputs.some(i => !i?.value)) return;
    const params = new URLSearchParams({
      facility_id: inputs[0].value,
      date: inputs[1].value,
      start_time: inputs[2].value,
      end_time: inputs[3].value,
    });
    const statusEl = document.getElementById('availStatus');
    if (!statusEl) return;
    statusEl.innerHTML = '<span style="color:#888">Checking...</span>';
    try {
      const res  = await fetch(`${BASE_URL}/reservations/availability?${params}`, { headers: {'X-Requested-With':'XMLHttpRequest'} });
      const data = await res.json();
      statusEl.innerHTML = data.available
        ? '<span class="badge badge-approved">✅ Available</span>'
        : '<span class="badge badge-rejected">❌ ' + (data.message||'Not available') + '</span>';
    } catch { statusEl.innerHTML = ''; }
  }, 500);
  inputs.forEach(i => i?.addEventListener('change', checkFn));
}

function debounce(fn, ms) {
  let t; return function(...args) { clearTimeout(t); t = setTimeout(() => fn.apply(this, args), ms); };
}

// ---- Active nav item ----
const currentPath = window.location.pathname;
document.querySelectorAll('.nav-item').forEach(link => {
  const href = link.getAttribute('href');
  if (href && currentPath.startsWith(href) && href !== '/') {
    link.classList.add('active');
  } else if (href === '/' && currentPath === '/') {
    link.classList.add('active');
  }
});

// ---- Image preview on file input ----
document.querySelectorAll('[data-preview]').forEach(input => {
  input.addEventListener('change', function() {
    const preview = document.getElementById(this.dataset.preview);
    if (preview && this.files[0]) {
      preview.src = URL.createObjectURL(this.files[0]);
      preview.style.display = 'block';
    }
  });
});

// ---- Simple search filter ----
const tableSearch = document.getElementById('tableSearch');
if (tableSearch) {
  tableSearch.addEventListener('input', function() {
    const term = this.value.toLowerCase();
    document.querySelectorAll('[data-searchable]').forEach(row => {
      row.style.display = row.textContent.toLowerCase().includes(term) ? '' : 'none';
    });
  });
}
