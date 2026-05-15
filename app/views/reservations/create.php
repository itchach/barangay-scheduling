<?php
require_once APP_PATH . '/helpers/url_helper.php';
require_once APP_PATH . '/helpers/auth_helper.php';
$pageTitle = 'Book a Facility';
require APP_PATH . '/views/layouts/header.php';
?>

<div class="page-header">
  <a href="<?= url('reservations') ?>" class="btn btn-ghost btn-sm">← Back</a>
  <div class="page-header-icon">📅</div>
  <div><h1>Book a Facility</h1><p>Fill out the form to submit your reservation request.</p></div>
</div>

<?php if (!empty($error)): ?>
<div class="alert alert-error"><span class="alert-icon">❌</span><?= e($error) ?><button class="alert-close">✕</button></div>
<?php endif; ?>

<!-- Speech bubble tip -->
<div class="alert alert-info" style="margin-bottom:20px">
  <span class="alert-icon">💬</span>
  <div>
    <strong>How it works:</strong> Submit your reservation and an admin will review it.
    You'll receive a notification once it's approved or rejected.
  </div>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:24px">
  <div>
    <form action="<?= url('reservations/create') ?>" method="POST" id="availabilityChecker">
      <input type="hidden" name="_token" value="<?= csrfToken() ?>">

      <div class="panel-card" style="margin-bottom:20px">
        <div class="panel-card-header"><span>🏟️</span><h2>Select Facility & Date</h2></div>
        <div class="panel-card-body">

          <div class="form-group">
            <label class="form-label">Facility <span class="required">*</span></label>
            <select name="facility_id" class="form-control" required id="facilitySelect">
              <option value="">— Choose a facility —</option>
              <?php foreach ($facilities as $f): ?>
              <option value="<?= $f['facility_id'] ?>"
                      data-start="<?= $f['availability_start'] ?>"
                      data-end="<?= $f['availability_end'] ?>"
                      data-capacity="<?= $f['capacity'] ?>"
                      <?= (int)$facilityId === (int)$f['facility_id'] ? 'selected' : '' ?>>
                <?= e($f['facility_name']) ?> (Cap: <?= $f['capacity'] ?>)
              </option>
              <?php endforeach; ?>
            </select>
          </div>

          <!-- Facility quick info -->
          <div id="facilityInfo" style="display:none;padding:12px;background:var(--blue-light);border-radius:8px;border:1.5px solid var(--blue);margin-bottom:16px;font-size:13px">
            <strong>🕐 Available hours:</strong> <span id="facHours">—</span> &nbsp;|&nbsp;
            <strong>👥 Capacity:</strong> <span id="facCap">—</span> persons
          </div>

          <div class="form-group">
            <label class="form-label">Reservation Date <span class="required">*</span></label>
            <input type="date" name="reservation_date" class="form-control"
                   min="<?= date('Y-m-d') ?>"
                   value="<?= e($date) ?>" required>
          </div>

          <div class="form-row">
            <div class="form-group">
              <label class="form-label">Start Time <span class="required">*</span></label>
              <input type="time" name="start_time" class="form-control" required>
            </div>
            <div class="form-group">
              <label class="form-label">End Time <span class="required">*</span></label>
              <input type="time" name="end_time" class="form-control" required>
            </div>
          </div>

          <!-- Availability indicator -->
          <div id="availStatus" style="margin-top:-8px;margin-bottom:10px"></div>

        </div>
      </div>

      <div class="panel-card" style="margin-bottom:20px">
        <div class="panel-card-header"><span>📋</span><h2>Event Details</h2></div>
        <div class="panel-card-body">
          <div class="form-group">
            <label class="form-label">Event Name <span class="required">*</span></label>
            <input type="text" name="event_name" class="form-control"
                   placeholder="e.g. Barangay Assembly Meeting" required>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label class="form-label">Number of Participants</label>
              <input type="number" name="participants" class="form-control" placeholder="e.g. 50" min="1">
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Purpose / Description</label>
            <textarea name="purpose" class="form-control" rows="3"
                      placeholder="Briefly describe the purpose of your event..."></textarea>
          </div>
        </div>
      </div>

      <div style="display:flex;gap:10px;justify-content:flex-end">
        <a href="<?= url('reservations') ?>" class="btn btn-ghost">Cancel</a>
        <button type="submit" class="btn btn-primary btn-lg">📅 Submit Reservation</button>
      </div>
    </form>
  </div>

  <!-- Right: Guidelines -->
  <div>
    <div class="panel-card" style="position:sticky;top:80px">
      <div class="panel-card-header"><span>📌</span><h2>Booking Guidelines</h2></div>
      <div class="panel-card-body" style="padding:12px">
        <?php $guidelines = [
          ['icon'=>'📅','text'=>'Reservations must be submitted at least 1 day in advance.'],
          ['icon'=>'⏳','text'=>'Approval may take 1–2 business days.'],
          ['icon'=>'🚫','text'=>'Do not exceed the facility\'s maximum capacity.'],
          ['icon'=>'🧹','text'=>'Leave the facility clean after use.'],
          ['icon'=>'❌','text'=>'Cancellations must be made 24 hours before the event.'],
          ['icon'=>'🔔','text'=>'You\'ll be notified via the notification center.'],
        ]; ?>
        <?php foreach ($guidelines as $g): ?>
        <div style="display:flex;gap:10px;padding:9px;border-bottom:1.5px solid var(--bg-alt);font-size:13px">
          <span style="font-size:16px;flex-shrink:0"><?= $g['icon'] ?></span>
          <span><?= $g['text'] ?></span>
        </div>
        <?php endforeach; ?>

        <div style="margin-top:14px;padding:12px;background:var(--yellow-light);border-radius:8px;border:1.5px solid var(--yellow);font-size:13px;position:relative">
          <strong>💬 Quick tip!</strong><br>
          Use the calendar view to check which dates are already fully booked before submitting.
          <div style="position:absolute;bottom:-10px;left:20px;width:14px;height:10px;
                      background:var(--yellow-light);clip-path:polygon(0 0,100% 0,50% 100%);
                      border-left:1.5px solid var(--yellow);border-right:1.5px solid var(--yellow)"></div>
        </div>

        <a href="<?= url('reservations/calendar') ?>" class="btn btn-outline btn-block btn-sm" style="margin-top:20px">
          🗓️ View Availability Calendar
        </a>
      </div>
    </div>
  </div>
</div>

<script>
// Show facility info when selected
const facilitySelect = document.getElementById('facilitySelect');
const facilityInfo   = document.getElementById('facilityInfo');
const facHours       = document.getElementById('facHours');
const facCap         = document.getElementById('facCap');

function updateFacilityInfo() {
  const opt = facilitySelect.options[facilitySelect.selectedIndex];
  if (!opt.value) { facilityInfo.style.display='none'; return; }
  const fmt = t => { const [h,m]=t.split(':'); const d=new Date(); d.setHours(+h,+m); return d.toLocaleTimeString([],{hour:'numeric',minute:'2-digit'}); };
  facHours.textContent = fmt(opt.dataset.start) + ' – ' + fmt(opt.dataset.end);
  facCap.textContent   = opt.dataset.capacity;
  facilityInfo.style.display = 'block';
  // Set time constraints
  document.querySelector('[name=start_time]').min = opt.dataset.start;
  document.querySelector('[name=start_time]').max = opt.dataset.end;
  document.querySelector('[name=end_time]').min   = opt.dataset.start;
  document.querySelector('[name=end_time]').max   = opt.dataset.end;
}
facilitySelect.addEventListener('change', updateFacilityInfo);
if (facilitySelect.value) updateFacilityInfo();
</script>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>
