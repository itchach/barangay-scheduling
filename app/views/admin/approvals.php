<?php
require_once APP_PATH . '/helpers/url_helper.php';
require_once APP_PATH . '/helpers/auth_helper.php';
$pageTitle = 'Manage Approvals';
require APP_PATH . '/views/layouts/header.php';
?>

<div class="page-header">
  <div class="page-header-icon">✅</div>
  <div><h1>Reservation Approvals</h1><p>Review and manage all reservation requests.</p></div>
</div>

<?php if (!empty($flash_success)): ?>
<div class="alert alert-success"><span class="alert-icon">✅</span><?= e($flash_success) ?><button class="alert-close">✕</button></div>
<?php endif; ?>
<?php if (!empty($flash_error)): ?>
<div class="alert alert-error"><span class="alert-icon">❌</span><?= e($flash_error) ?><button class="alert-close">✕</button></div>
<?php endif; ?>

<!-- Filters -->
<div class="filter-bar">
  <span class="filter-label">Status:</span>
  <div class="filter-chips">
    <?php foreach (['' => 'All', 'pending' => '⏳ Pending', 'approved' => '✅ Approved', 'rejected' => '❌ Rejected', 'cancelled' => '🚫 Cancelled'] as $val => $label): ?>
    <a href="<?= url('admin/approvals?status='.$val.'&facility='.$facilityId) ?>"
       class="chip <?= $status === $val ? 'active' : '' ?>"><?= $label ?></a>
    <?php endforeach; ?>
  </div>
  <form method="GET" action="<?= url('admin/approvals') ?>" style="margin-left:auto;display:flex;gap:8px">
    <select name="facility" class="form-control" style="width:180px" onchange="this.form.submit()">
      <option value="">All Facilities</option>
      <?php foreach ($facilities as $f): ?>
      <option value="<?= $f['facility_id'] ?>" <?= (int)$facilityId===(int)$f['facility_id']?'selected':'' ?>><?= e($f['facility_name']) ?></option>
      <?php endforeach; ?>
    </select>
    <input type="hidden" name="status" value="<?= e($status) ?>">
    <input type="text" id="tableSearch" class="form-control" placeholder="🔍 Search..." style="width:180px">
  </form>
</div>

<?php if ($reservations): ?>
<div class="panel-card">
  <div class="table-wrapper">
    <table class="table">
      <thead>
        <tr>
          <th>#</th><th>Resident</th><th>Facility</th><th>Event</th>
          <th>Date & Time</th><th>Participants</th><th>Status</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($reservations as $r): ?>
        <tr data-searchable id="res_row_<?= $r['reservation_id'] ?>">
          <td style="font-weight:700;color:var(--gray)">#<?= $r['reservation_id'] ?></td>
          <td>
            <div style="font-weight:700"><?= e($r['first_name'].' '.$r['last_name']) ?></div>
            <div style="font-size:11px;color:var(--gray)"><?= e($r['email']) ?></div>
          </td>
          <td style="font-weight:600"><?= e($r['facility_name']) ?></td>
          <td>
            <div style="font-weight:600"><?= e($r['event_name']) ?></div>
            <?php if ($r['purpose']): ?>
            <div style="font-size:11px;color:var(--gray);max-width:160px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis"><?= e($r['purpose']) ?></div>
            <?php endif; ?>
          </td>
          <td>
            <div style="font-weight:600;white-space:nowrap"><?= formatDate($r['reservation_date']) ?></div>
            <div style="font-size:12px;color:var(--gray)"><?= formatTime($r['start_time']) ?> – <?= formatTime($r['end_time']) ?></div>
          </td>
          <td><?= $r['participants'] ? e($r['participants']).' pax' : '—' ?></td>
          <td><span class="badge res-status-badge badge-<?= $r['status'] ?>"><?= ucfirst($r['status']) ?></span></td>
          <td>
            <div class="table-actions">
              <button class="btn btn-primary btn-sm" onclick="openModal('modal_<?= $r['reservation_id'] ?>')">
                👁 Review
              </button>
              <?php if ($r['status'] === 'pending'): ?>
              <button class="btn btn-success btn-sm"
                      data-approve="<?= $r['reservation_id'] ?>"
                      data-decision="approved">✅</button>
              <button class="btn btn-danger btn-sm"
                      data-approve="<?= $r['reservation_id'] ?>"
                      data-decision="rejected">❌</button>
              <?php endif; ?>
            </div>
          </td>
        </tr>

        <!-- Review Modal -->
        <div class="modal-overlay" id="modal_<?= $r['reservation_id'] ?>">
          <div class="modal" style="max-width:600px">
            <div class="modal-header">
              <span style="font-size:22px">📋</span>
              <h3>Reservation #<?= $r['reservation_id'] ?></h3>
              <button class="modal-close" onclick="closeModal('modal_<?= $r['reservation_id'] ?>')">✕</button>
            </div>
            <div class="modal-body">

              <!-- Resident Info -->
              <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:18px">
                <?php $fields = [
                  ['👤','Resident', $r['first_name'].' '.$r['last_name']],
                  ['📧','Email',    $r['email']],
                  ['🏟️','Facility', $r['facility_name']],
                  ['🎉','Event',    $r['event_name']],
                  ['📅','Date',     formatDate($r['reservation_date'])],
                  ['🕐','Time',     formatTime($r['start_time']).' – '.formatTime($r['end_time'])],
                  ['👥','Participants', ($r['participants'] ?? '—').' pax'],
                  ['📊','Status',   ucfirst($r['status'])],
                ]; ?>
                <?php foreach ($fields as [$icon, $label, $value]): ?>
                <div style="padding:10px;background:var(--bg);border-radius:8px;border:1.5px solid var(--border)">
                  <div style="font-size:11px;color:var(--gray);text-transform:uppercase;letter-spacing:.5px;font-weight:700;margin-bottom:3px"><?= $icon ?> <?= $label ?></div>
                  <div style="font-weight:600;font-size:14px"><?= e((string)$value) ?></div>
                </div>
                <?php endforeach; ?>
              </div>

              <?php if ($r['purpose']): ?>
              <div style="padding:12px;background:var(--bg-alt);border-radius:8px;border:1.5px solid var(--border);margin-bottom:16px">
                <div style="font-size:11px;color:var(--gray);font-weight:700;text-transform:uppercase;margin-bottom:4px">📝 Purpose</div>
                <p style="font-size:14px;line-height:1.6"><?= e($r['purpose']) ?></p>
              </div>
              <?php endif; ?>

              <?php if ($r['status'] === 'pending'): ?>
              <div style="background:var(--yellow-light);border:1.5px solid var(--yellow);border-radius:8px;padding:14px">
                <div style="font-weight:700;margin-bottom:10px">📝 Admin Remarks (optional)</div>
                <textarea id="remarks_<?= $r['reservation_id'] ?>" class="form-control" rows="2"
                          placeholder="Add a note for the resident..."></textarea>
              </div>
              <?php endif; ?>
            </div>
            <div class="modal-footer">
              <button class="btn btn-ghost" onclick="closeModal('modal_<?= $r['reservation_id'] ?>')">Close</button>
              <?php if ($r['status'] === 'pending'): ?>
              <button class="btn btn-danger"
                      data-approve="<?= $r['reservation_id'] ?>"
                      data-decision="rejected">❌ Reject</button>
              <button class="btn btn-success"
                      data-approve="<?= $r['reservation_id'] ?>"
                      data-decision="approved">✅ Approve</button>
              <?php endif; ?>
            </div>
          </div>
        </div>

        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php else: ?>
<div class="empty-state panel-card">
  <div class="empty-icon">✅</div>
  <h3><?= $status ? 'No '.ucfirst($status).' Reservations' : 'No Reservations Found' ?></h3>
  <p>There are no reservation requests matching the current filter.</p>
</div>
<?php endif; ?>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>
