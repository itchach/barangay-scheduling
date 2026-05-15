<?php
require_once APP_PATH . '/helpers/url_helper.php';
require_once APP_PATH . '/helpers/auth_helper.php';
$pageTitle = 'Reports & Analytics';
require APP_PATH . '/views/layouts/header.php';
$totalRes = array_sum($counts);
?>

<div class="page-header">
  <div class="page-header-icon">📊</div>
  <div><h1>Reports & Analytics</h1><p>System-wide overview and booking statistics.</p></div>
</div>

<!-- Summary Stats -->
<div class="stats-grid" style="margin-bottom:24px">
  <div class="stat-card"><div class="stat-icon blue">📅</div><div class="stat-info"><div class="stat-num"><?= $totalRes ?></div><div class="stat-label">Total Reservations</div></div></div>
  <div class="stat-card"><div class="stat-icon yellow">⏳</div><div class="stat-info"><div class="stat-num"><?= $counts['pending'] ?></div><div class="stat-label">Pending</div></div></div>
  <div class="stat-card"><div class="stat-icon green">✅</div><div class="stat-info"><div class="stat-num"><?= $counts['approved'] ?></div><div class="stat-label">Approved</div></div></div>
  <div class="stat-card"><div class="stat-icon red">❌</div><div class="stat-info"><div class="stat-num"><?= $counts['rejected'] ?></div><div class="stat-label">Rejected</div></div></div>
  <div class="stat-card"><div class="stat-icon orange">👥</div><div class="stat-info"><div class="stat-num"><?= $totalUsers ?></div><div class="stat-label">Registered Users</div></div></div>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;margin-bottom:24px">

  <!-- Monthly Chart -->
  <div class="panel-card">
    <div class="panel-card-header"><span>📈</span><h2>Monthly Reservation Trends</h2></div>
    <div class="panel-card-body">
      <canvas id="monthlyChart" height="200"></canvas>
      <?php if (!$monthly): ?>
      <div class="empty-state" style="padding:30px"><div class="empty-icon" style="font-size:36px">📊</div><p>No monthly data yet.</p></div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Status Pie -->
  <div class="panel-card">
    <div class="panel-card-header"><span>🥧</span><h2>Status Breakdown</h2></div>
    <div class="panel-card-body">
      <canvas id="statusChart" height="200"></canvas>
    </div>
  </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:24px">

  <!-- Popular Facilities -->
  <div class="panel-card">
    <div class="panel-card-header"><span>🏆</span><h2>Most Booked Facilities</h2></div>
    <div class="panel-card-body" style="padding:12px">
      <?php if ($popular): ?>
      <?php foreach ($popular as $i => $f): ?>
      <div style="display:flex;align-items:center;gap:10px;padding:10px;border-radius:8px;margin-bottom:6px;background:var(--bg);border:1.5px solid var(--border)">
        <span style="font-size:20px"><?= ['🥇','🥈','🥉','4️⃣','5️⃣'][$i] ?? '•' ?></span>
        <div style="flex:1">
          <div style="font-weight:700;font-size:14px"><?= e($f['facility_name']) ?></div>
          <div style="height:6px;background:var(--bg-alt);border-radius:3px;margin-top:4px;overflow:hidden">
            <?php $maxBookings = max(array_column($popular,'booking_count')) ?: 1; ?>
            <div style="height:100%;background:var(--blue);border-radius:3px;width:<?= round(($f['booking_count']/$maxBookings)*100) ?>%"></div>
          </div>
        </div>
        <span style="font-weight:700;font-size:14px;color:var(--gray)"><?= $f['booking_count'] ?></span>
      </div>
      <?php endforeach; ?>
      <?php else: ?>
      <div class="empty-state" style="padding:20px"><div class="empty-icon" style="font-size:36px">🏆</div><p>No data yet.</p></div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Audit Logs -->
  <div class="panel-card">
    <div class="panel-card-header"><span>📜</span><h2>Recent Activity</h2></div>
    <div style="max-height:320px;overflow-y:auto">
      <?php if ($logs): ?>
      <?php foreach ($logs as $log): ?>
      <div style="display:flex;gap:10px;padding:10px 16px;border-bottom:1.5px solid var(--bg-alt);font-size:13px">
        <div style="width:32px;height:32px;background:var(--bg-alt);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:14px;flex-shrink:0">
          <?= strpos($log['action'],'login')!==false ? '🔑' : (strpos($log['action'],'Created')!==false ? '➕' : (strpos($log['action'],'Deleted')!==false ? '🗑️' : '📝')) ?>
        </div>
        <div style="flex:1;min-width:0">
          <div style="font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis"><?= e($log['action']) ?></div>
          <div style="color:var(--gray);font-size:11px"><?= e($log['first_name'].' '.$log['last_name']) ?> · <?= timeAgo($log['log_time']) ?></div>
        </div>
      </div>
      <?php endforeach; ?>
      <?php else: ?>
      <div class="empty-state" style="padding:20px"><div class="empty-icon" style="font-size:36px">📜</div><p>No activity yet.</p></div>
      <?php endif; ?>
    </div>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
// Monthly bar chart
<?php if ($monthly): ?>
const monthlyData = <?= json_encode($monthly) ?>;
new Chart(document.getElementById('monthlyChart'), {
  type: 'bar',
  data: {
    labels: monthlyData.map(m => m.month),
    datasets: [
      { label:'Approved', data: monthlyData.map(m=>+m.approved), backgroundColor:'#dcfce7', borderColor:'#16a34a', borderWidth:2, borderRadius:4 },
      { label:'Pending',  data: monthlyData.map(m=>+m.pending),  backgroundColor:'#fef3c7', borderColor:'#fbbf24', borderWidth:2, borderRadius:4 },
    ]
  },
  options: {
    responsive:true, maintainAspectRatio:false,
    plugins:{ legend:{ position:'bottom' } },
    scales:{ y:{ beginAtZero:true, ticks:{ stepSize:1 } } }
  }
});
<?php endif; ?>

// Status doughnut
const statusData = {
  labels: ['Pending','Approved','Rejected','Completed','Cancelled'],
  datasets:[{
    data: [<?= implode(',', [$counts['pending'],$counts['approved'],$counts['rejected'],$counts['completed'],$counts['cancelled']]) ?>],
    backgroundColor: ['#fef3c7','#dcfce7','#fee2e2','#dbeafe','#f3f4f6'],
    borderColor:     ['#fbbf24','#16a34a','#dc2626','#2563eb','#9ca3af'],
    borderWidth: 2
  }]
};
new Chart(document.getElementById('statusChart'), {
  type: 'doughnut',
  data: statusData,
  options: {
    responsive:true, maintainAspectRatio:false,
    plugins:{ legend:{ position:'bottom', labels:{ font:{ size:12 } } } },
    cutout:'60%'
  }
});
</script>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>
