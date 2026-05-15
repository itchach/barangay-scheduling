<?php
require_once APP_PATH . '/helpers/url_helper.php';
require_once APP_PATH . '/helpers/auth_helper.php';
$pageTitle = 'Availability Calendar';
require APP_PATH . '/views/layouts/header.php';

// Parse month
$monthStr  = $month ?: date('Y-m');
$monthTs   = strtotime($monthStr . '-01');
$monthName = date('F Y', $monthTs);
$daysInMonth = (int)date('t', $monthTs);
$firstDow    = (int)date('N', $monthTs); // 1=Mon … 7=Sun
$prevMonth   = date('Y-m', strtotime($monthStr . '-01 -1 month'));
$nextMonth   = date('Y-m', strtotime($monthStr . '-01 +1 month'));

// Build booked dates map
$bookedMap = [];
foreach ($calData as $entry) {
    $d = $entry['reservation_date'];
    $bookedMap[$d][] = $entry;
}
?>

<div class="page-header">
  <div class="page-header-icon">🗓️</div>
  <div><h1>Availability Calendar</h1><p>See which dates and times are available for booking.</p></div>
  <div style="margin-left:auto">
    <a href="<?= url('reservations/create') ?>" class="btn btn-primary">📅 Book Now</a>
  </div>
</div>

<div style="display:grid;grid-template-columns:1fr 340px;gap:24px">

  <!-- Calendar Panel -->
  <div class="panel-card">
    <div class="panel-card-header">
      <!-- Facility Selector -->
      <form method="GET" action="<?= url('reservations/calendar') ?>" style="display:flex;align-items:center;gap:10px;flex:1">
        <label style="font-weight:700;font-size:13px;white-space:nowrap">🏟️ Facility:</label>
        <select name="facility" class="form-control" onchange="this.form.submit()" style="max-width:220px">
          <option value="">— Select facility —</option>
          <?php foreach ($facilities as $f): ?>
          <option value="<?= $f['facility_id'] ?>" <?= (int)$facilityId===(int)$f['facility_id']?'selected':'' ?>>
            <?= e($f['facility_name']) ?>
          </option>
          <?php endforeach; ?>
        </select>
        <input type="hidden" name="month" value="<?= e($monthStr) ?>">
      </form>
    </div>

    <div class="panel-card-body">
      <!-- Month navigation -->
      <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px">
        <a href="?facility=<?= $facilityId ?>&month=<?= $prevMonth ?>" class="btn btn-outline btn-sm">← Prev</a>
        <h2 style="font-family:var(--font-display);font-size:22px;letter-spacing:1px"><?= $monthName ?></h2>
        <a href="?facility=<?= $facilityId ?>&month=<?= $nextMonth ?>" class="btn btn-outline btn-sm">Next →</a>
      </div>

      <!-- Legend -->
      <div style="display:flex;gap:12px;margin-bottom:14px;flex-wrap:wrap;font-size:12px">
        <?php $legend = [
          ['color'=>'var(--yellow-light)','border'=>'var(--yellow)','label'=>'Today'],
          ['color'=>'var(--green-light)', 'border'=>'var(--green)', 'label'=>'Available'],
          ['color'=>'var(--orange-light)','border'=>'var(--orange)','label'=>'Partially Booked'],
          ['color'=>'var(--red-light)',   'border'=>'var(--red)',   'label'=>'Fully Booked'],
        ]; ?>
        <?php foreach ($legend as $l): ?>
        <div style="display:flex;align-items:center;gap:5px">
          <div style="width:14px;height:14px;background:<?= $l['color'] ?>;border:1.5px solid <?= $l['border'] ?>;border-radius:3px"></div>
          <span style="color:var(--gray);font-weight:600"><?= $l['label'] ?></span>
        </div>
        <?php endforeach; ?>
      </div>

      <!-- Day names -->
      <div class="calendar-grid" style="margin-bottom:6px">
        <?php foreach (['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] as $dn): ?>
        <div class="cal-day-name"><?= $dn ?></div>
        <?php endforeach; ?>
      </div>

      <!-- Days -->
      <div class="calendar-grid" id="calendarGrid">
        <!-- Empty cells before first day -->
        <?php for ($i = 1; $i < $firstDow; $i++): ?>
        <div class="cal-day disabled other-month"></div>
        <?php endfor; ?>

        <?php for ($day = 1; $day <= $daysInMonth; $day++):
          $dateStr = $monthStr . '-' . str_pad($day, 2, '0', STR_PAD_LEFT);
          $isToday = $dateStr === date('Y-m-d');
          $isPast  = $dateStr < date('Y-m-d');
          $entries = $bookedMap[$dateStr] ?? [];

          // Determine booking density
          $cls = $isPast ? 'disabled' : '';
          if ($isToday) $cls = 'today';
          if ($entries && !$isPast) {
            // Count hours booked
            $totalMins = 0;
            foreach ($entries as $e) {
              $s = strtotime($e['start_time']); $en = strtotime($e['end_time']);
              $totalMins += ($en - $s) / 60;
            }
            $cls .= $totalMins >= 480 ? ' booked' : ' partial';
          }
        ?>
        <div class="cal-day <?= $cls ?>"
             data-date="<?= $dateStr ?>"
             data-entries="<?= htmlspecialchars(json_encode($entries)) ?>"
             <?= (!$isPast && $facilityId) ? 'onclick="selectDay(this)"' : '' ?>>
          <?= $day ?>
          <?php if ($entries && !$isPast): ?>
          <span style="position:absolute;bottom:2px;right:3px;width:5px;height:5px;background:<?= count($entries)>2?'var(--red)':'var(--orange)' ?>;border-radius:50%"></span>
          <?php endif; ?>
        </div>
        <?php endfor; ?>
      </div>

      <?php if (!$facilityId): ?>
      <div style="text-align:center;padding:20px;color:var(--gray);font-size:14px">
        👆 Select a facility above to see availability
      </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Sidebar: selected day info + time slots -->
  <div>
    <div class="panel-card" style="margin-bottom:16px" id="dayInfoPanel">
      <div class="panel-card-header"><span>📌</span><h2>Selected Date</h2></div>
      <div class="panel-card-body" id="dayInfoBody">
        <div style="text-align:center;color:var(--gray);font-size:13px;padding:16px">
          Click a date on the calendar to see time slot details.
        </div>
      </div>
    </div>

    <div class="panel-card">
      <div class="panel-card-header"><span>🎯</span><h2>Quick Book</h2></div>
      <div class="panel-card-body">
        <p style="font-size:13px;color:var(--gray);margin-bottom:12px">
          Found your date? Jump straight to booking!
        </p>
        <a href="<?= url('reservations/create'.($facilityId?'?facility='.$facilityId:'')) ?>"
           class="btn btn-primary btn-block" id="quickBookBtn">
          📅 Book This Facility
        </a>
      </div>
    </div>
  </div>
</div>

<script>
function selectDay(el) {
  document.querySelectorAll('.cal-day.selected').forEach(d => d.classList.remove('selected'));
  el.classList.add('selected');

  const date    = el.dataset.date;
  const entries = JSON.parse(el.dataset.entries || '[]');
  const panel   = document.getElementById('dayInfoBody');

  const fmtTime = t => {
    const [h, m] = t.split(':');
    const d = new Date(); d.setHours(+h, +m);
    return d.toLocaleTimeString([], { hour: 'numeric', minute: '2-digit' });
  };
  const fmtDate = d => new Date(d + 'T00:00:00').toLocaleDateString([], { weekday:'long', year:'numeric', month:'long', day:'numeric' });

  let html = `<div style="font-weight:700;font-size:15px;margin-bottom:12px">${fmtDate(date)}</div>`;

  if (!entries.length) {
    html += `<div style="padding:14px;background:var(--green-light);border-radius:8px;border:1.5px solid var(--green);text-align:center;font-size:14px;font-weight:600;color:#14532d">
      ✅ No bookings — Fully Available!
    </div>`;
  } else {
    html += `<div style="font-size:12px;font-weight:700;text-transform:uppercase;color:var(--gray);margin-bottom:8px;letter-spacing:.5px">${entries.length} Booking(s)</div>`;
    entries.forEach(e => {
      const statusColors = { pending: '#fbbf24', approved: '#16a34a', rejected: '#dc2626' };
      html += `
        <div style="padding:10px;background:var(--bg);border-radius:8px;border:1.5px solid var(--border);margin-bottom:8px">
          <div style="font-weight:700;font-size:13px;margin-bottom:4px">${e.event_name || 'Reserved'}</div>
          <div style="font-size:12px;color:var(--gray)">🕐 ${fmtTime(e.start_time)} – ${fmtTime(e.end_time)}</div>
          <div style="margin-top:4px">
            <span style="display:inline-flex;align-items:center;padding:2px 8px;border-radius:12px;font-size:11px;font-weight:700;background:var(--${e.status==='approved'?'green':'yellow'}-light);border:1px solid ${statusColors[e.status]||'#ccc'}">${e.status}</span>
          </div>
        </div>`;
    });
  }

  // Quick book link with pre-filled date
  const bookUrl = `<?= url('reservations/create') ?>?facility=<?= $facilityId ?>&date=${date}`;
  html += `<a href="${bookUrl}" class="btn btn-primary btn-block btn-sm" style="margin-top:8px">📅 Book on this date</a>`;
  panel.innerHTML = html;
}
</script>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>
