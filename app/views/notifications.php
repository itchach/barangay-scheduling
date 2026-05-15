<?php
require_once APP_PATH . '/helpers/url_helper.php';
require_once APP_PATH . '/helpers/auth_helper.php';
$pageTitle = 'Notifications';
require APP_PATH . '/views/layouts/header.php';
?>

<div class="page-header">
  <div class="page-header-icon">🔔</div>
  <div><h1>Notifications</h1><p>All your booking updates and system alerts.</p></div>
  <?php if ($notifications): ?>
  <div style="margin-left:auto">
    <button class="btn btn-outline" onclick="markAllAndReload()">✅ Mark All as Read</button>
  </div>
  <?php endif; ?>
</div>

<?php if ($notifications): ?>
<div class="panel-card">
  <?php foreach ($notifications as $n): ?>
  <div class="notif-item <?= !$n['is_read'] ? 'unread' : '' ?>"
       id="notif_<?= $n['notification_id'] ?>"
       onclick="markRead(<?= $n['notification_id'] ?>, this)">
    <div class="notif-dot-small"></div>
    <div style="flex:1">
      <?php
      $icon = '📣';
      $msg  = $n['message'];
      if (strpos($msg,'APPROVED') !== false || strpos($msg,'approved') !== false) $icon = '✅';
      elseif (strpos($msg,'REJECTED') !== false || strpos($msg,'rejected') !== false) $icon = '❌';
      elseif (strpos($msg,'submitted') !== false || strpos($msg,'pending') !== false) $icon = '⏳';
      elseif (strpos($msg,'cancelled') !== false) $icon = '🚫';
      ?>
      <div style="display:flex;align-items:flex-start;gap:10px">
        <span style="font-size:20px;flex-shrink:0;margin-top:1px"><?= $icon ?></span>
        <div>
          <div class="notif-msg" style="font-size:14px;line-height:1.5"><?= e($n['message']) ?></div>
          <div class="notif-time" style="font-size:12px;color:var(--gray);margin-top:4px">
            🕐 <?= date('M j, Y g:i A', strtotime($n['created_at'])) ?>
            · <?= timeAgo($n['created_at']) ?>
          </div>
        </div>
      </div>
    </div>
    <?php if (!$n['is_read']): ?>
    <span style="flex-shrink:0;width:10px;height:10px;background:var(--blue);border-radius:50%;margin-top:6px"></span>
    <?php endif; ?>
  </div>
  <?php endforeach; ?>
</div>

<?php else: ?>
<div class="empty-state panel-card">
  <div class="empty-icon">🔔</div>
  <h3>No Notifications Yet</h3>
  <p>You'll receive notifications here when your reservations are reviewed or updated.</p>
  <a href="<?= url('reservations/create') ?>" class="btn btn-primary">📅 Make a Reservation</a>
</div>
<?php endif; ?>

<script>
async function markRead(id, el) {
  try {
    await fetch(`<?= BASE_URL ?>/notifications/${id}/read`, {
      method:'POST', headers:{'X-Requested-With':'XMLHttpRequest'}
    });
    el.classList.remove('unread');
    const dot = el.querySelector('.notif-dot-small');
    if (dot) dot.style.background = 'transparent';
    const badge = el.querySelector('span[style*="border-radius:50%"]:last-child');
    if (badge) badge.remove();
  } catch {}
}

async function markAllAndReload() {
  await fetch(`<?= BASE_URL ?>/notifications/read-all`, {
    method:'POST', headers:{'X-Requested-With':'XMLHttpRequest'}
  });
  document.querySelectorAll('.notif-item.unread').forEach(el => {
    el.classList.remove('unread');
    const dot = el.querySelector('.notif-dot-small');
    if (dot) dot.style.background = 'transparent';
  });
  showToast('All notifications marked as read', 'success');
}
</script>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>
