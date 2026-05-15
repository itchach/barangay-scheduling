<?php
require_once APP_PATH . '/helpers/url_helper.php';
require_once APP_PATH . '/helpers/auth_helper.php';
$pageTitle = 'My Reservations';
require APP_PATH . '/views/layouts/header.php';
?>

<div class="page-header">
  <div class="page-header-icon">📋</div>
  <div><h1>My Reservations</h1><p>Track all your facility booking requests.</p></div>
  <div style="margin-left:auto">
    <a href="<?= url('reservations/create') ?>" class="btn btn-primary">📅 New Booking</a>
  </div>
</div>

<?php if (!empty($flash_success)): ?>
<div class="alert alert-success"><span class="alert-icon">✅</span><?= e($flash_success) ?><button class="alert-close">✕</button></div>
<?php endif; ?>
<?php if (!empty($flash_error)): ?>
<div class="alert alert-error"><span class="alert-icon">❌</span><?= e($flash_error) ?><button class="alert-close">✕</button></div>
<?php endif; ?>

<!-- Filter chips -->
<div class="filter-bar">
  <span class="filter-label">Filter:</span>
  <div class="filter-chips">
    <?php $statuses = ['' => 'All', 'pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected', 'completed' => 'Completed', 'cancelled' => 'Cancelled']; ?>
    <?php foreach ($statuses as $val => $label): ?>
    <a href="<?= url('reservations?status='.$val) ?>"
       class="chip <?= $status === $val ? 'active' : '' ?>"><?= $label ?></a>
    <?php endforeach; ?>
  </div>
  <div style="margin-left:auto">
    <input type="text" id="tableSearch" class="form-control" placeholder="🔍 Search..." style="width:200px">
  </div>
</div>

<?php if ($reservations): ?>
<div class="panel-card">
  <div class="table-wrapper">
    <table class="table">
      <thead>
        <tr>
          <th>#</th>
          <th>Facility</th>
          <th>Event Name</th>
          <th>Date</th>
          <th>Time</th>
          <th>Participants</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($reservations as $r): ?>
        <tr data-searchable id="res_row_<?= $r['reservation_id'] ?>">
          <td style="font-weight:700;color:var(--gray)">#<?= $r['reservation_id'] ?></td>
          <td>
            <div style="display:flex;align-items:center;gap:8px">
              <?php if ($r['facility_image']): ?>
              <img src="<?= facilityImage($r['facility_image']) ?>"
                   style="width:36px;height:36px;object-fit:cover;border-radius:6px;border:1.5px solid var(--border);flex-shrink:0">
              <?php else: ?>
              <div style="width:36px;height:36px;background:var(--bg-alt);border-radius:6px;border:1.5px solid var(--border);display:flex;align-items:center;justify-content:center;flex-shrink:0">🏟️</div>
              <?php endif; ?>
              <span style="font-weight:600"><?= e($r['facility_name']) ?></span>
            </div>
          </td>
          <td><?= e($r['event_name']) ?></td>
          <td>
            <div style="font-weight:600"><?= formatDate($r['reservation_date']) ?></div>
            <div style="font-size:11px;color:var(--gray)"><?= timeAgo($r['created_at']) ?></div>
          </td>
          <td style="white-space:nowrap"><?= formatTime($r['start_time']) ?> – <?= formatTime($r['end_time']) ?></td>
          <td><?= $r['participants'] ? e($r['participants']).' pax' : '—' ?></td>
          <td><span class="badge res-status-badge badge-<?= $r['status'] ?>"><?= ucfirst($r['status']) ?></span></td>
          <td>
            <div class="table-actions">
              <?php if (in_array($r['status'], ['pending','approved'])): ?>
              <button class="btn btn-danger btn-sm"
                onclick="if(confirm('Cancel this reservation?')) { document.getElementById('cancel_<?= $r['reservation_id'] ?>').submit(); }">
                ✕ Cancel
              </button>
              <form id="cancel_<?= $r['reservation_id'] ?>" action="<?= url('reservations/'.$r['reservation_id'].'/cancel') ?>" method="POST" style="display:none">
                <input type="hidden" name="_token" value="<?= csrfToken() ?>">
              </form>
              <?php else: ?>
              <span style="font-size:12px;color:var(--gray)">—</span>
              <?php endif; ?>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php else: ?>
<div class="empty-state panel-card">
  <div class="empty-icon">📅</div>
  <h3><?= $status ? 'No '.ucfirst($status).' Reservations' : 'No Reservations Yet' ?></h3>
  <p>You haven't made any <?= $status ?: '' ?> reservations yet. Start by booking a facility!</p>
  <a href="<?= url('reservations/create') ?>" class="btn btn-primary">📅 Book a Facility</a>
</div>
<?php endif; ?>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>
