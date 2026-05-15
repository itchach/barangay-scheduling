<?php
require_once APP_PATH . '/helpers/url_helper.php';
require_once APP_PATH . '/helpers/auth_helper.php';
$pageTitle = 'Add Facility';
require APP_PATH . '/views/layouts/header.php';
?>

<div class="page-header">
  <a href="<?= url('facilities') ?>" class="btn btn-ghost btn-sm">← Back</a>
  <div class="page-header-icon">➕</div>
  <div><h1>Add New Facility</h1><p>Fill in the details for the new barangay facility.</p></div>
</div>

<?php if (!empty($error)): ?>
<div class="alert alert-error"><span class="alert-icon">❌</span><?= e($error) ?><button class="alert-close">✕</button></div>
<?php endif; ?>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:24px">
  <div>
    <form action="<?= url('facilities/create') ?>" method="POST" enctype="multipart/form-data" id="facilityForm">
      <input type="hidden" name="_token" value="<?= csrfToken() ?>">

      <div class="panel-card" style="margin-bottom:20px">
        <div class="panel-card-header"><span>📝</span><h2>Basic Information</h2></div>
        <div class="panel-card-body">
          <div class="form-group">
            <label class="form-label">Facility Name <span class="required">*</span></label>
            <input type="text" name="facility_name" class="form-control" placeholder="e.g. Basketball Court" required>
          </div>
          <div class="form-group">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="4" placeholder="Describe the facility, its features and amenities..."></textarea>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label class="form-label">Capacity (persons) <span class="required">*</span></label>
              <input type="number" name="capacity" class="form-control" placeholder="e.g. 100" min="1" required>
            </div>
            <div class="form-group">
              <label class="form-label">Status</label>
              <select name="status" class="form-control">
                <option value="available">✅ Available</option>
                <option value="maintenance">🔧 Maintenance</option>
                <option value="closed">🚫 Closed</option>
              </select>
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label class="form-label">Available From <span class="required">*</span></label>
              <input type="time" name="availability_start" class="form-control" value="08:00" required>
            </div>
            <div class="form-group">
              <label class="form-label">Available Until <span class="required">*</span></label>
              <input type="time" name="availability_end" class="form-control" value="17:00" required>
            </div>
          </div>
        </div>
      </div>

      <div class="panel-card" style="margin-bottom:20px">
        <div class="panel-card-header"><span>🖼️</span><h2>Images</h2></div>
        <div class="panel-card-body">
          <div class="form-group">
            <label class="form-label">Main Cover Image</label>
            <input type="file" name="image" class="form-control" accept="image/*" data-preview="coverPreview">
            <div class="form-hint">JPG, PNG, WebP — Max 5MB</div>
            <img id="coverPreview" src="" alt="" style="display:none;margin-top:10px;height:140px;object-fit:cover;border-radius:8px;border:2px solid var(--border)">
          </div>
          <div class="form-group">
            <label class="form-label">Gallery Images</label>
            <input type="file" name="gallery[]" class="form-control" accept="image/*" multiple>
            <div class="form-hint">Select multiple images for the gallery</div>
          </div>
        </div>
      </div>

      <div class="panel-card" style="margin-bottom:20px">
        <div class="panel-card-header"><span>📜</span><h2>Facility Rules</h2></div>
        <div class="panel-card-body">
          <div class="form-group">
            <label class="form-label">Rules (one per line)</label>
            <textarea name="rules" class="form-control" rows="6"
              placeholder="No smoking inside the facility&#10;Clean up after use&#10;Maximum capacity must be observed&#10;Reservation required at least 2 days in advance"></textarea>
            <div class="form-hint">Enter each rule on a new line</div>
          </div>
        </div>
      </div>

      <div style="display:flex;gap:10px;justify-content:flex-end">
        <a href="<?= url('facilities') ?>" class="btn btn-ghost">Cancel</a>
        <button type="submit" class="btn btn-primary btn-lg">💾 Save Facility</button>
      </div>
    </form>
  </div>

  <!-- Tips Panel -->
  <div>
    <div class="panel-card" style="position:sticky;top:80px">
      <div class="panel-card-header"><span>💡</span><h2>Tips</h2></div>
      <div class="panel-card-body" style="padding:14px">
        <?php $tips = [
          '📸 Use high-quality images — they help residents make better decisions.',
          '📏 Be accurate with capacity — it ensures safe bookings.',
          '⏰ Set realistic availability hours to avoid scheduling conflicts.',
          '📜 Clear rules reduce disputes and ensure proper facility use.',
          '✅ Keep status updated so residents see real-time availability.',
        ]; ?>
        <?php foreach ($tips as $tip): ?>
        <div style="padding:10px;background:var(--blue-light);border-radius:8px;margin-bottom:8px;font-size:13px;border-left:3px solid var(--blue)">
          <?= $tip ?>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>
