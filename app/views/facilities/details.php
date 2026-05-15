      <?php
      require_once APP_PATH . '/helpers/url_helper.php';
      require_once APP_PATH . '/helpers/auth_helper.php';
      $pageTitle = e($facility['facility_name']);
      require APP_PATH . '/views/layouts/header.php';
      ?>

      <div class="page-header">
        <a href="<?= url('facilities') ?>" class="btn btn-ghost btn-sm">← Back</a>
        <div class="page-header-icon">🏟️</div>
        <div>
          <h1><?= e($facility['facility_name']) ?></h1>
          <p>Facility details and availability</p>
        </div>
        <?php if ($facility['status'] === 'available'): ?>
        <div style="margin-left:auto">
          <a href="<?= url('reservations/create?facility='.$facility['facility_id']) ?>" class="btn btn-primary btn-lg">📅 Book This Facility</a>
        </div>
        <?php endif; ?>
      </div>

      <div style="display:grid;grid-template-columns:2fr 1fr;gap:24px">

        <!-- Left Column -->
        <div>
          <!-- Main Image -->
          <div class="panel-card" style="margin-bottom:20px">
            <div style="height:320px;overflow:hidden;border-radius:12px 12px 0 0;border-bottom:2px solid var(--border)">
              <?php if ($facility['image']): ?>
              <img src="<?= facilityImage($facility['image']) ?>" alt="<?= e($facility['facility_name']) ?>"
                  style="width:100%;height:100%;object-fit:cover" id="mainImg">
              <?php else: ?>
              <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-size:80px;background:var(--bg-alt)">🏟️</div>
              <?php endif; ?>
            </div>

            <!-- Gallery Thumbnails -->
            <?php if (!empty($facility['images'])): ?>
            <div style="display:flex;gap:8px;padding:12px;overflow-x:auto;border-bottom:2px solid var(--border)">
              <?php if ($facility['image']): ?>
              <img src="<?= facilityImage($facility['image']) ?>" alt="main"
                  onclick="document.getElementById('mainImg').src=this.src"
                  style="width:72px;height:60px;object-fit:cover;border-radius:8px;border:2px solid var(--border);cursor:pointer;flex-shrink:0">
              <?php endif; ?>
              <?php foreach ($facility['images'] as $img): ?>
              <img src="<?= facilityImage($img['image_path']) ?>" alt="gallery"
                  onclick="document.getElementById('mainImg').src=this.src"
                  style="width:72px;height:60px;object-fit:cover;border-radius:8px;border:2px solid var(--border);cursor:pointer;flex-shrink:0">
              <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <!-- Description -->
            <div class="panel-card-body">
              <h3 style="font-family:var(--font-display);font-size:18px;margin-bottom:10px">About This Facility</h3>
              <p style="color:var(--gray);line-height:1.7;font-size:15px"><?= nl2br(e($facility['description'] ?? 'No description available.')) ?></p>
            </div>
          </div>

          <!-- Rules -->
          <?php if (!empty($facility['rules'])): ?>
          <div class="panel-card">
            <div class="panel-card-header"><span>📜</span><h2>Facility Rules</h2></div>
            <div class="panel-card-body">
              <ul style="list-style:none;display:flex;flex-direction:column;gap:8px">
                <?php foreach ($facility['rules'] as $i => $rule): ?>
                <li style="display:flex;gap:10px;align-items:flex-start;padding:10px;background:var(--bg);border-radius:8px;border:1.5px solid var(--border)">
                  <span style="background:var(--ink);color:#fff;width:24px;height:24px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;flex-shrink:0"><?= $i+1 ?></span>
                  <span style="font-size:14px"><?= e($rule['rule_text']) ?></span>
                </li>
                <?php endforeach; ?>
              </ul>
            </div>
          </div>
          <?php endif; ?>
        </div>

        <!-- Right Column -->
        <div style="display:flex;flex-direction:column;gap:16px">

          <!-- Quick Info -->
          <div class="panel-card">
            <div class="panel-card-header"><span>ℹ️</span><h2>Quick Info</h2></div>
            <div class="panel-card-body" style="padding:12px">
              <?php $details = [
                ['icon'=>'📊','label'=>'Status',    'value'=>statusBadge($facility['status'])],
                ['icon'=>'👥','label'=>'Capacity',  'value'=>$facility['capacity'].' persons'],
                ['icon'=>'🕐','label'=>'Opens',     'value'=>formatTime($facility['availability_start'])],
                ['icon'=>'🕐','label'=>'Closes',    'value'=>formatTime($facility['availability_end'])],
                ['icon'=>'📅','label'=>'Added',     'value'=>formatDate($facility['created_at'])],
              ]; ?>
              <?php foreach ($details as $d): ?>
              <div style="display:flex;align-items:center;gap:10px;padding:10px;border-bottom:1.5px solid var(--bg-alt)">
                <span style="font-size:18px;width:28px;text-align:center"><?= $d['icon'] ?></span>
                <div>
                  <div style="font-size:11px;color:var(--gray);font-weight:700;text-transform:uppercase;letter-spacing:.5px"><?= $d['label'] ?></div>
                  <div style="font-size:14px;font-weight:600;margin-top:1px"><?= $d['value'] ?></div>
                </div>
              </div>
              <?php endforeach; ?>
            </div>
          </div>

          <!-- Booking CTA -->
          <?php if ($facility['status'] === 'available'): ?>
          <div class="panel-card" style="background:var(--blue);border-color:var(--ink);color:#fff">
            <div class="panel-card-body" style="text-align:center;padding:24px">
              <div style="font-size:40px;margin-bottom:10px">📅</div>
              <h3 style="font-family:var(--font-display);font-size:20px;color:#fff;margin-bottom:8px">Ready to Book?</h3>
              <p style="color:rgba(255,255,255,.8);font-size:13px;margin-bottom:16px">Reserve this facility now for your event</p>
              <a href="<?= url('reservations/create?facility='.$facility['facility_id']) ?>"
                class="btn btn-yellow btn-block">📅 Reserve Now</a>
              <a href="<?= url('reservations/calendar?facility='.$facility['facility_id']) ?>"
                class="btn btn-ghost btn-block mt-2" style="color:#fff;border-color:rgba(255,255,255,.4)">
                🗓️ Check Availability
              </a>
            </div>
          </div>
          <?php else: ?>
          <div class="alert alert-warning">
            <span class="alert-icon">⚠️</span>
            <div>
              <strong>Not Available</strong><br>
              <span style="font-size:13px">This facility is currently <?= e($facility['status']) ?>.</span>
            </div>
          </div>
          <?php endif; ?>

          <?php if (isAdmin()): ?>
          <div style="display:flex;flex-direction:column;gap:8px">
            <a href="<?= url('facilities/'.$facility['facility_id'].'/edit') ?>" class="btn btn-outline btn-block">✏️ Edit Facility</a>
            <button class="btn btn-danger btn-block"
                    data-delete-url="<?= url('facilities/'.$facility['facility_id'].'/delete') ?>"
                    data-label="<?= e($facility['facility_name']) ?>"
                    onclick="if(confirm('Delete this facility?')) window.location='<?= url('facilities/'.$facility['facility_id'].'/delete') ?>'">
              🗑️ Delete Facility
            </button>
          </div>
          <?php endif; ?>
        </div>
      </div>

      <?php require APP_PATH . '/views/layouts/footer.php'; ?>
