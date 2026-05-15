<?php
require_once APP_PATH . '/helpers/url_helper.php';
require_once APP_PATH . '/helpers/auth_helper.php';
$pageTitle = 'User Management';
require APP_PATH . '/views/layouts/header.php';
$currentUserId = Session::getInstance()->getUserId();
?>

<div class="page-header">
  <div class="page-header-icon">👥</div>
  <div><h1>User Management</h1><p>Manage all registered residents and staff.</p></div>
</div>

<?php if (!empty($flash_success)): ?>
<div class="alert alert-success"><span class="alert-icon">✅</span><?= e($flash_success) ?><button class="alert-close">✕</button></div>
<?php endif; ?>

<!-- Stats Row -->
<?php
$roleCounts = ['admin'=>0,'staff'=>0,'resident'=>0];
foreach ($users as $u) { $roleCounts[$u['role']] = ($roleCounts[$u['role']] ?? 0) + 1; }
?>
<div class="stats-grid" style="margin-bottom:20px">
  <div class="stat-card"><div class="stat-icon blue">👥</div><div class="stat-info"><div class="stat-num"><?= count($users) ?></div><div class="stat-label">Total Users</div></div></div>
  <div class="stat-card"><div class="stat-icon red">👑</div><div class="stat-info"><div class="stat-num"><?= $roleCounts['admin'] ?></div><div class="stat-label">Admins</div></div></div>
  <div class="stat-card"><div class="stat-icon yellow">🛡️</div><div class="stat-info"><div class="stat-num"><?= $roleCounts['staff'] ?></div><div class="stat-label">Staff</div></div></div>
  <div class="stat-card"><div class="stat-icon green">🏘️</div><div class="stat-info"><div class="stat-num"><?= $roleCounts['resident'] ?></div><div class="stat-label">Residents</div></div></div>
</div>

<div class="panel-card">
  <div class="panel-card-header">
    <span>📋</span><h2>All Users</h2>
    <div style="margin-left:auto">
      <input type="text" id="tableSearch" class="form-control" placeholder="🔍 Search name, email..." style="width:220px">
    </div>
  </div>
  <div class="table-wrapper">
    <table class="table">
      <thead>
        <tr>
          <th>#</th><th>Name</th><th>Email</th><th>Phone</th>
          <th>Role</th><th>Reservations</th><th>Joined</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($users as $u): ?>
        <tr data-searchable id="user_row_<?= $u['user_id'] ?>">
          <td style="color:var(--gray);font-weight:700">#<?= $u['user_id'] ?></td>
          <td>
            <div style="display:flex;align-items:center;gap:10px">
              <div style="width:36px;height:36px;background:var(--blue-light);border:2px solid var(--border);
                          border-radius:50%;display:flex;align-items:center;justify-content:center;
                          font-weight:800;font-size:14px;flex-shrink:0;color:var(--blue)">
                <?= strtoupper(substr($u['first_name'],0,1)) ?>
              </div>
              <div>
                <div style="font-weight:700"><?= e($u['first_name'].' '.$u['last_name']) ?>
                  <?= $u['user_id'] == $currentUserId ? '<span style="font-size:10px;background:var(--yellow);padding:1px 6px;border-radius:10px;font-weight:700;border:1px solid var(--border)">YOU</span>' : '' ?>
                </div>
              </div>
            </div>
          </td>
          <td style="font-size:13px"><?= e($u['email']) ?></td>
          <td style="font-size:13px"><?= e($u['phone'] ?? '—') ?></td>
          <td>
            <span class="badge badge-<?= $u['role'] ?>"><?= ucfirst($u['role']) ?></span>
          </td>
          <td style="text-align:center">
            <span style="font-weight:700;font-size:14px"><?= $u['reservation_count'] ?></span>
          </td>
          <td style="font-size:12px;color:var(--gray)"><?= formatDate($u['created_at']) ?></td>
          <td>
            <div class="table-actions">
              <button class="btn btn-outline btn-sm" onclick="openModal('userModal_<?= $u['user_id'] ?>')">
                ✏️ Edit
              </button>
              <?php if ($u['user_id'] != $currentUserId): ?>
              <button class="btn btn-danger btn-sm"
                      onclick="deleteUser(<?= $u['user_id'] ?>, '<?= e($u['first_name'].' '.$u['last_name']) ?>')">
                🗑️
              </button>
              <?php endif; ?>
            </div>
          </td>
        </tr>

        <!-- Edit Role Modal -->
        <div class="modal-overlay" id="userModal_<?= $u['user_id'] ?>">
          <div class="modal" style="max-width:420px">
            <div class="modal-header">
              <span>✏️</span>
              <h3>Edit User Role</h3>
              <button class="modal-close" onclick="closeModal('userModal_<?= $u['user_id'] ?>')">✕</button>
            </div>
            <div class="modal-body">
              <div style="display:flex;align-items:center;gap:12px;padding:14px;background:var(--bg);border-radius:8px;margin-bottom:16px">
                <div style="width:48px;height:48px;background:var(--blue-light);border:2px solid var(--border);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:20px;font-weight:800;color:var(--blue)">
                  <?= strtoupper(substr($u['first_name'],0,1)) ?>
                </div>
                <div>
                  <div style="font-weight:700"><?= e($u['first_name'].' '.$u['last_name']) ?></div>
                  <div style="font-size:13px;color:var(--gray)"><?= e($u['email']) ?></div>
                </div>
              </div>
              <div class="form-group">
                <label class="form-label">Assign Role</label>
                <select class="form-control" id="roleSelect_<?= $u['user_id'] ?>">
                  <?php foreach (['resident','staff','admin'] as $role): ?>
                  <option value="<?= $role ?>" <?= $u['role']===$role?'selected':'' ?>><?= ucfirst($role) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
            <div class="modal-footer">
              <button class="btn btn-ghost" onclick="closeModal('userModal_<?= $u['user_id'] ?>')">Cancel</button>
              <button class="btn btn-primary" onclick="updateRole(<?= $u['user_id'] ?>)">💾 Save Role</button>
            </div>
          </div>
        </div>

        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
async function updateRole(userId) {
  const role = document.getElementById('roleSelect_' + userId).value;
  const fd   = new FormData(); fd.append('role', role);
  try {
    const res  = await fetch(`<?= BASE_URL ?>/admin/users/${userId}/update`, {
      method:'POST', body:fd, headers:{'X-Requested-With':'XMLHttpRequest'}
    });
    const data = await res.json();
    if (data.success) {
      closeModal('userModal_' + userId);
      showToast('Role updated!', 'success');
      setTimeout(() => location.reload(), 800);
    }
  } catch { showToast('Failed to update role', 'error'); }
}

async function deleteUser(userId, name) {
  if (!confirm(`Delete user "${name}"? This cannot be undone.`)) return;
  try {
    const res  = await fetch(`<?= BASE_URL ?>/admin/users/${userId}/delete`, {
      method:'POST', headers:{'X-Requested-With':'XMLHttpRequest'}
    });
    const data = await res.json();
    if (data.success) {
      const row = document.getElementById('user_row_' + userId);
      if (row) { row.style.opacity='0'; setTimeout(()=>row.remove(), 300); }
      showToast('User deleted.', 'success');
    } else { showToast(data.message || 'Failed', 'error'); }
  } catch { showToast('Network error', 'error'); }
}
</script>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>
