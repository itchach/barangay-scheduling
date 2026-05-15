<?php
require_once APP_PATH . '/helpers/url_helper.php';
require_once APP_PATH . '/helpers/auth_helper.php';
$pageTitle = 'Facilities';
require APP_PATH . '/views/layouts/header.php';
?>

<div class="page-header">
  <div class="page-header-icon">🏟️</div>
  <div>
    <h1>Facilities</h1>
    <p>Browse all barangay facilities available for booking.</p>
  </div>
  <?php if (isAdmin()): ?>
  <div style="margin-left:auto">
    <a href="<?= url('facilities/create') ?>" class="btn btn-primary">➕ Add Facility</a>
  </div>
  <?php endif; ?>
</div>

<?php if (!empty($flash_success)): ?>
<div class="alert alert-success"><span class="alert-icon">✅</span><?= e($flash_success) ?><button class="alert-close">✕</button></div>
<?php endif; ?>

<!-- Search / Filter Bar -->
<div class="filter-bar">
  <span class="filter-label">Search:</span>
  <form action="<?= url('facilities') ?>" method="GET" style="display:flex;gap:8px;flex:1">
    <input type="text" name="search" class="form-control" placeholder="Search facilities..."
           value="<?= e($search) ?>" style="max-width:300px">
    <button type="submit" class="btn btn-primary btn-sm">🔍 Search</button>
    <?php if ($search): ?>
    <a href="<?= url('facilities') ?>" class="btn btn-ghost btn-sm">✕ Clear</a>
    <?php endif; ?>
  </form>
</div>

<?php if ($facilities): ?>
<div class="facility-grid">
  <?php foreach ($facilities as $f): ?>
  <div class="facility-card" data-searchable>
    <div class="facility-card-img">
      <?php if ($f['image']): ?>
      <img src="<?= facilityImage($f['image']) ?>" alt="<?= e($f['facility_name']) ?>">
      <?php else: ?>
      <div class="facility-placeholder">🏟️</div>
      <?php endif; ?>
      <div class="status-badge-img"><?= statusBadge($f['status']) ?></div>
    </div>
    <div class="facility-card-body">
      <div class="facility-card-name"><?= e($f['facility_name']) ?></div>
      <div class="facility-card-desc"><?= e($f['description'] ?? '') ?></div>
      <div class="facility-card-meta">
        <span>👥 <?= $f['capacity'] ?> pax</span>
        <span>🕐 <?= formatTime($f['availability_start']) ?>–<?= formatTime($f['availability_end']) ?></span>
      </div>
    </div>
    <div class="facility-card-footer">
      <a href="<?= url('facilities/'.$f['facility_id']) ?>" class="btn btn-ghost btn-sm">👁 Details</a>
      <?php if ($f['status'] === 'available'): ?>
      <a href="<?= url('reservations/create?facility='.$f['facility_id']) ?>" class="btn btn-primary btn-sm">📅 Book</a>
      <?php endif; ?>
      <?php if (isAdmin()): ?>
      <a href="<?= url('facilities/'.$f['facility_id'].'/edit') ?>" class="btn btn-outline btn-sm">✏️</a>
      <button class="btn btn-danger btn-sm"
              data-delete-url="<?= url('facilities/'.$f['facility_id'].'/delete') ?>"
              data-label="<?= e($f['facility_name']) ?>">🗑</button>
      <?php endif; ?>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<?php else: ?>
<div class="empty-state panel-card">
  <div class="empty-icon">🏟️</div>
  <h3><?= $search ? 'No results found' : 'No Facilities Yet' ?></h3>
  <p><?= $search ? "Try a different search term." : "No facilities have been added yet." ?></p>
  <?php if (isAdmin()): ?>
  <a href="<?= url('facilities/create') ?>" class="btn btn-primary">➕ Add First Facility</a>
  <?php endif; ?>
</div>
<?php endif; ?>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>
