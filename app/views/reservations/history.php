<?php
require_once APP_PATH . '/helpers/url_helper.php';
require_once APP_PATH . '/helpers/auth_helper.php';
$pageTitle = 'Reservation History';
require APP_PATH . '/views/layouts/header.php';
?>

<div class="page-header">
  <div class="page-header-icon">🕓</div>
  <div><h1>Reservation History</h1><p>Complete history of all your past reservations.</p></div>
</div>

<?php if ($reservations): ?>

<!-- Summary cards -->
<?php
$counts = ['total'=>count($reservations), 'approved'=>0, 'rejected'=>0, 'cancelled'=>0, 'completed'=>0, 'pending'=>0];
foreach ($reservations as $r) { $counts[$r['status']] = ($counts[$r['status']] ?? 0) + 1; }
?>
<div class="stats-grid" style="margin-bottom:24px">
  <div class="stat-card"><div class="stat-icon blue">📋</div><div class="stat-info"><div class="stat-num"><?= $counts['total'] ?></div><div class="stat-label">Total</div></div></div>
  <div class="stat-card"><div class="stat-icon green">✅</div><div class="stat-info"><div class="stat-num"><?= $counts['approved'] ?></div><div class="stat-label">Approved</div></div></div>
  <div class="stat-card"><div class="stat-icon yellow">⏳</div><div class="stat-info"><div class="stat-num"><?= $counts['pending'] ?></div><div class="stat-label">Pending</div></div></div>
  <div class="stat-card"><div class="stat-icon red">❌</div><div class="stat-info"><div class="stat-num"><?= $counts['rejected'] ?></div><div class="stat-label">Rejected</div></div></div>
</div>

<div class="panel-card">
  <div class="panel-card-header">
    <span>📜</span><h2>All Reservations</h2>
    <div style="margin-left:auto">
      <input type="text" id="tableSearch" class="form-control" placeholder="🔍 Search..." style="width:200px">
    </div>
  </div>
  <div class="table-wrapper">
    <table class="table">
      <thead>
        <tr>
          <th>#</th><th>Facility</th><th>Event</th><th>Date</th><th>Time</th><th>Status</th><th>Submitted</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($reservations as $r): ?>
        <tr data-searchable>
          <td style="color:var(--gray);font-weight:700">#<?= $r['reservation_id'] ?></td>
          <td style="font-weight:600"><?= e($r['facility_name']) ?></td>
          <td><?= e($r['event_name']) ?></td>
          <td><?= formatDate($r['reservation_date']) ?></td>
          <td style="white-space:nowrap"><?= formatTime($r['start_time']) ?> – <?= formatTime($r['end_time']) ?></td>
          <td><?= statusBadge($r['status']) ?></td>
          <td style="font-size:12px;color:var(--gray)"><?= timeAgo($r['created_at']) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php else: ?>
<div class="empty-state panel-card">
  <div class="empty-icon">🕓</div>
  <h3>No History Yet</h3>
  <p>Your reservation history will appear here once you start booking facilities.</p>
  <a href="<?= url('reservations/create') ?>" class="btn btn-primary">📅 Make Your First Booking</a>
</div>
<?php endif; ?>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>
