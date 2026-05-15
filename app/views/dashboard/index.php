<?php
require_once APP_PATH . '/helpers/url_helper.php';
require_once APP_PATH . '/helpers/auth_helper.php';
$pageTitle = 'Dashboard';
require APP_PATH . '/views/layouts/header.php';
?>

<?php if ($flash_success): ?>
<div class="alert alert-success"><span class="alert-icon">✅</span><?= e($flash_success) ?><button class="alert-close">✕</button></div>
<?php endif; ?>
<?php if ($flash_error): ?>
<div class="alert alert-error"><span class="alert-icon">❌</span><?= e($flash_error) ?><button class="alert-close">✕</button></div>
<?php endif; ?>

<div class="page-header">
  <div class="page-header-icon">🏠</div>
  <div>
    <h1>Welcome, <?= e(explode(' ', Session::getInstance()->get('name','User'))[0]) ?>! 👋</h1>
    <p><?= date('l, F j, Y') ?> • <?= ucfirst($role) ?> Account</p>
  </div>
</div>

<?php if (in_array($role, ['admin','staff'])): ?>
<!-- ===== ADMIN DASHBOARD ===== -->
<div class="stats-grid">
  <?php $counts = $stats['counts']; ?>
  <div class="stat-card">
    <div class="stat-icon blue">📅</div>
    <div class="stat-info">
      <div class="stat-num"><?= array_sum($counts) ?></div>
      <div class="stat-label">Total Reservations</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon yellow">⏳</div>
    <div class="stat-info">
      <div class="stat-num"><?= $counts['pending'] ?></div>
      <div class="stat-label">Pending Approval</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon green">✅</div>
    <div class="stat-info">
      <div class="stat-num"><?= $counts['approved'] ?></div>
      <div class="stat-label">Approved</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon red">❌</div>
    <div class="stat-info">
      <div class="stat-num"><?= $counts['rejected'] ?></div>
      <div class="stat-label">Rejected</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon orange">👥</div>
    <div class="stat-info">
      <div class="stat-num"><?= is_int($stats['total_users']) ? $stats['total_users'] : '—' ?></div>
      <div class="stat-label">Registered Users</div>
    </div>
  </div>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;margin-bottom:24px">
  <!-- Monthly Chart -->
  <div class="panel-card">
    <div class="panel-card-header">
      <span>📊</span>
      <h2>Monthly Reservations</h2>
    </div>
    <div class="panel-card-body">
      <canvas id="monthlyChart" height="180"></canvas>
    </div>
  </div>

  <!-- Popular Facilities -->
  <div class="panel-card">
    <div class="panel-card-header">
      <span>🏆</span>
      <h2>Top Facilities</h2>
    </div>
    <div class="panel-card-body" style="padding:12px">
      <?php foreach ($stats['popular'] as $i => $f): ?>
      <div style="display:flex;align-items:center;gap:10px;padding:8px;border-radius:8px;margin-bottom:4px;background:<?= $i===0?'var(--yellow-light)':($i===1?'var(--blue-light)':'var(--bg)') ?>">
        <span style="font-size:18px"><?= ['🥇','🥈','🥉','4️⃣','5️⃣'][$i] ?? '•' ?></span>
        <div style="flex:1;min-width:0">
          <div style="font-size:13px;font-weight:700;white-space:nowrap;overflow:hidden;text-overflow:ellipsis"><?= e($f['facility_name']) ?></div>
          <div style="font-size:11px;color:var(--gray)"><?= $f['booking_count'] ?> bookings</div>
        </div>
      </div>
      <?php endforeach; ?>
      <?php if (!$stats['popular']): ?>
      <p style="color:var(--gray);font-size:13px;text-align:center;padding:16px">No data yet</p>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- Pending Requests -->
<div class="panel-card">
  <div class="panel-card-header">
    <span>⏳</span>
    <h2>Recent Pending Requests</h2>
    <a href="<?= url('admin/approvals?status=pending') ?>" class="btn btn-outline btn-sm" style="margin-left:auto">View All</a>
  </div>
  <div class="panel-card-body" style="padding:0">
    <?php if ($stats['pending']): ?>
    <div class="table-wrapper">
      <table class="table">
        <thead><tr>
          <th>Resident</th><th>Facility</th><th>Event</th><th>Date</th><th>Status</th><th>Action</th>
        </tr></thead>
        <tbody>
        <?php foreach ($stats['pending'] as $r): ?>
        <tr>
          <td><strong><?= e($r['first_name'].' '.$r['last_name']) ?></strong></td>
          <td><?= e($r['facility_name']) ?></td>
          <td><?= e($r['event_name']) ?></td>
          <td><?= formatDate($r['reservation_date']) ?></td>
          <td><?= statusBadge($r['status']) ?></td>
          <td>
            <a href="<?= url('admin/approvals') ?>" class="btn btn-primary btn-sm">Review</a>
          </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php else: ?>
    <div class="empty-state"><div class="empty-icon">🎉</div><h3>All caught up!</h3><p>No pending reservations.</p></div>
    <?php endif; ?>
  </div>
</div>

<?php else: ?>
<!-- ===== RESIDENT DASHBOARD ===== -->
<div class="stats-grid">
  <?php $my = $stats['my_reservations']; $upcoming = $stats['upcoming']; ?>
  <div class="stat-card">
    <div class="stat-icon blue">📅</div>
    <div class="stat-info">
      <div class="stat-num"><?= count($my) ?></div>
      <div class="stat-label">Total Bookings</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon green">✅</div>
    <div class="stat-info">
      <div class="stat-num"><?= count($upcoming) ?></div>
      <div class="stat-label">Upcoming</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon yellow">⏳</div>
    <div class="stat-info">
      <div class="stat-num"><?= count(array_filter($my, fn($r) => $r['status']==='pending')) ?></div>
      <div class="stat-label">Pending</div>
    </div>
  </div>
</div>

<!-- Quick actions speech bubble -->
<div style="display:flex;gap:16px;margin-bottom:24px;flex-wrap:wrap">
  <a href="<?= url('reservations/create') ?>" class="btn btn-yellow btn-lg">📅 Book a Facility</a>
  <a href="<?= url('reservations') ?>" class="btn btn-outline btn-lg">📋 My Reservations</a>
  <a href="<?= url('reservations/calendar') ?>" class="btn btn-outline btn-lg">🗓️ View Calendar</a>
</div>

<!-- Upcoming reservations -->
<?php if ($upcoming): ?>
<div class="panel-card" style="margin-bottom:24px">
  <div class="panel-card-header">
    <span>🟢</span><h2>Upcoming Reservations</h2>
  </div>
  <div class="panel-card-body" style="padding:0">
    <div class="table-wrapper">
      <table class="table">
        <thead><tr><th>Event</th><th>Facility</th><th>Date</th><th>Time</th><th>Status</th></tr></thead>
        <tbody>
        <?php foreach (array_slice($upcoming, 0, 5) as $r): ?>
        <tr>
          <td><strong><?= e($r['event_name']) ?></strong></td>
          <td><?= e($r['facility_name']) ?></td>
          <td><?= formatDate($r['reservation_date']) ?></td>
          <td><?= formatTime($r['start_time']) ?> – <?= formatTime($r['end_time']) ?></td>
          <td><?= statusBadge($r['status']) ?></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php endif; ?>
<?php endif; ?>

<!-- Facilities Section -->
<div class="panel-card">
  <div class="panel-card-header">
    <span>🏟️</span><h2>Available Facilities</h2>
    <a href="<?= url('facilities') ?>" class="btn btn-outline btn-sm" style="margin-left:auto">View All</a>
  </div>
  <div class="panel-card-body">
    <?php if ($facilities): ?>
    <div class="facility-grid">
      <?php foreach (array_slice($facilities, 0, 6) as $f): ?>
      <div class="facility-card">
        <div class="facility-card-img">
          <?php if ($f['image']): ?>
          <img src="<?= facilityImage($f['image']) ?>" alt="<?= e($f['facility_name']) ?>">
          <?php else: ?>
          <div class="facility-placeholder">🏟️<span style="font-size:13px;color:var(--gray)"><?= e($f['facility_name']) ?></span></div>
          <?php endif; ?>
          <div class="status-badge-img"><?= statusBadge($f['status']) ?></div>
        </div>
        <div class="facility-card-body">
          <div class="facility-card-name"><?= e($f['facility_name']) ?></div>
          <div class="facility-card-desc"><?= e($f['description'] ?? 'No description') ?></div>
          <div class="facility-card-meta">
            <span>👥 Capacity: <?= $f['capacity'] ?></span>
            <span>🕐 <?= formatTime($f['availability_start']) ?>–<?= formatTime($f['availability_end']) ?></span>
          </div>
        </div>
        <div class="facility-card-footer">
          <a href="<?= url('facilities/'.$f['facility_id']) ?>" class="btn btn-ghost btn-sm">Details</a>
          <?php if ($f['status'] === 'available'): ?>
          <a href="<?= url('reservations/create?facility='.$f['facility_id']) ?>" class="btn btn-primary btn-sm">📅 Book Now</a>
          <?php endif; ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="empty-state"><div class="empty-icon">🏟️</div><h3>No Facilities Yet</h3>
      <?php if (in_array($role,['admin','staff'])): ?>
      <a href="<?= url('facilities/create') ?>" class="btn btn-primary">Add First Facility</a>
      <?php endif; ?>
    </div>
    <?php endif; ?>
  </div>
</div>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>

<?php if (in_array($role, ['admin','staff']) && !empty($stats['monthly'])): ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const monthly = <?= json_encode($stats['monthly']) ?>;
const ctx = document.getElementById('monthlyChart');
if (ctx && monthly.length) {
  new Chart(ctx, {
    type: 'bar',
    data: {
      labels: monthly.map(m => m.month),
      datasets: [
        { label: 'Approved', data: monthly.map(m => m.approved), backgroundColor: '#dcfce7', borderColor: '#16a34a', borderWidth: 2 },
        { label: 'Pending',  data: monthly.map(m => m.pending),  backgroundColor: '#fef3c7', borderColor: '#fbbf24', borderWidth: 2 },
      ]
    },
    options: {
      responsive: true, maintainAspectRatio: false,
      plugins: { legend: { position: 'bottom' } },
      scales: { x: { stacked: false }, y: { beginAtZero: true, ticks: { stepSize: 1 } } }
    }
  });
}
</script>
<?php endif; ?>
