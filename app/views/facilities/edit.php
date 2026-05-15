<?php
require_once APP_PATH . '/helpers/url_helper.php';
require_once APP_PATH . '/helpers/auth_helper.php';
$pageTitle = 'Edit: ' . e($facility['facility_name']);
require APP_PATH . '/views/layouts/header.php';
?>

<div class="page-header">
  <a href="<?= url('facilities/'.$facility['facility_id']) ?>" class="btn btn-ghost btn-sm">← Back</a>
  <div class="page-header-icon">✏️</div>
  <div><h1>Edit Facility</h1><p>Update information for <?= e($facility['facility_name']) ?></p></div>
</div>

<?php if (!empty($error)): ?>
<div class="alert alert-error"><span class="alert-icon">❌</span><?= e($error) ?><button class="alert-close">✕</button></div>
<?php endif; ?>

<form action="<?= url('facilities/'.$facility['facility_id'].'/edit') ?>" method="POST" enctype="multipart/form-data">
  <input type="hidden" name="_token" value="<?= csrfToken() ?>">

  <div style="display:grid;grid-template-columns:2fr 1fr;gap:24px">
    <div>
      <div class="panel-card" style="margin-bottom:20px">
        <div class="panel-card-header"><span>📝</span><h2>Basic Information</h2></div>
        <div class="panel-card-body">
          <div class="form-group">
            <label class="form-label">Facility Name <span class="required">*</span></label>
            <input type="text" name="facility_name" class="form-control"
                   value="<?= e($facility['facility_name']) ?>" required>
          </div>
          <div class="form-group">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="4"><?= e($facility['description'] ?? '') ?></textarea>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label class="form-label">Capacity</label>
              <input type="number" name="capacity" class="form-control" value="<?= e($facility['capacity']) ?>" min="1">
            </div>
            <div class="form-group">
              <label class="form-label">Status</label>
              <select name="status" class="form-control">
                <?php foreach (['available','maintenance','closed'] as $s): ?>
                <option value="<?= $s ?>" <?= $facility['status']===$s?'selected':'' ?>>
                  <?= ['available'=>'✅ Available','maintenance'=>'🔧 Maintenance','closed'=>'🚫 Closed'][$s] ?>
                </option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label class="form-label">Available From</label>
              <input type="time" name="availability_start" class="form-control" value="<?= e($facility['availability_start']) ?>">
            </div>
            <div class="form-group">
              <label class="form-label">Available Until</label>
              <input type="time" name="availability_end" class="form-control" value="<?= e($facility['availability_end']) ?>">
            </div>
          </div>
        </div>
      </div>

      <div class="panel-card" style="margin-bottom:20px">
        <div class="panel-card-header"><span>🖼️</span><h2>Update Image</h2></div>
        <div class="panel-card-body">
          <?php if ($facility['image']): ?>
          <div style="margin-bottom:12px">
            <p class="form-hint" style="margin-bottom:6px">Current image:</p>
            <img src="<?= facilityImage($facility['image']) ?>" style="height:120px;object-fit:cover;border-radius:8px;border:2px solid var(--border)">
          </div>
          <?php endif; ?>
          <div class="form-group">
            <label class="form-label">Replace Cover Image</label>
            <input type="file" name="image" class="form-control" accept="image/*" data-preview="editPreview">
            <img id="editPreview" src="" alt="" style="display:none;margin-top:8px;height:100px;object-fit:cover;border-radius:8px;border:2px solid var(--border)">
          </div>
        </div>
      </div>
    </div>

    <!-- Right: Current gallery + submit -->
    <div>
      <?php if (!empty($facility['images'])): ?>
      <div class="panel-card" style="margin-bottom:16px">
        <div class="panel-card-header"><span>🖼️</span><h2>Gallery</h2></div>
        <div class="panel-card-body" style="padding:10px;display:flex;flex-wrap:wrap;gap:8px">
          <?php foreach ($facility['images'] as $img): ?>
          <img src="<?= facilityImage($img['image_path']) ?>"
               style="width:80px;height:70px;object-fit:cover;border-radius:6px;border:1.5px solid var(--border)">
          <?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>

      <div class="panel-card">
        <div class="panel-card-body" style="display:flex;flex-direction:column;gap:10px">
          <button type="submit" class="btn btn-primary btn-block btn-lg">💾 Save Changes</button>
          <a href="<?= url('facilities/'.$facility['facility_id']) ?>" class="btn btn-ghost btn-block">Cancel</a>
        </div>
      </div>
    </div>
  </div>
</form>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>
