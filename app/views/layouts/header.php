<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="base-url" content="<?= BASE_URL ?>">
  <title><?= isset($pageTitle) ? e($pageTitle) . ' — ' : '' ?>BarangayHub</title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
  <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🏛️</text></svg>">
</head>
<body>
<div class="app-wrapper">

<!-- Sidebar Overlay (mobile) -->
<div id="sidebarOverlay" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.4);z-index:99"
  onclick="document.getElementById('sidebar').classList.remove('open');this.style.display='none'"></div>

<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
  <div class="sidebar-logo">
    <div class="logo-icon">🏛️</div>
    <div>
      <div class="logo-text">BarangayHub</div>
      <div class="logo-sub">Scheduling System</div>
    </div>
  </div>

  <nav class="sidebar-nav">
    <?php $role = Session::getInstance()->get('role'); ?>

    <div class="nav-section-label">Main</div>
    <a href="<?= url('dashboard') ?>" class="nav-item">
      <span class="nav-icon">🏠</span> Dashboard
    </a>
    <a href="<?= url('facilities') ?>" class="nav-item">
      <span class="nav-icon">🏟️</span> Facilities
    </a>

    <div class="nav-section-label">Reservations</div>
    <a href="<?= url('reservations/create') ?>" class="nav-item">
      <span class="nav-icon">📅</span> Book a Facility
    </a>
    <a href="<?= url('reservations') ?>" class="nav-item">
      <span class="nav-icon">📋</span> My Reservations
    </a>
    <a href="<?= url('reservations/calendar') ?>" class="nav-item">
      <span class="nav-icon">🗓️</span> Availability Calendar
    </a>
    <a href="<?= url('reservations/history') ?>" class="nav-item">
      <span class="nav-icon">🕓</span> History
    </a>

    <?php if (in_array($role, ['admin', 'staff'])): ?>
    <div class="nav-section-label">Administration</div>
    <a href="<?= url('admin/approvals') ?>" class="nav-item">
      <span class="nav-icon">✅</span> Approvals
    </a>
    <?php if ($role === 'admin'): ?>
    <a href="<?= url('facilities/create') ?>" class="nav-item">
      <span class="nav-icon">➕</span> Add Facility
    </a>
    <a href="<?= url('admin/users') ?>" class="nav-item">
      <span class="nav-icon">👥</span> Users
    </a>
    <a href="<?= url('admin/reports') ?>" class="nav-item">
      <span class="nav-icon">📊</span> Reports
    </a>
    <?php endif; ?>
    <?php endif; ?>

    <div class="nav-section-label">Account</div>
    <a href="<?= url('notifications') ?>" class="nav-item">
      <span class="nav-icon">🔔</span> Notifications
    </a>
  </nav>

  <div class="sidebar-footer">
    <div class="sidebar-user">
      <div class="avatar"><?= strtoupper(substr(Session::getInstance()->get('name','?'), 0, 1)) ?></div>
      <div class="user-info">
        <div class="user-name"><?= e(Session::getInstance()->get('name','User')) ?></div>
        <div class="user-role"><?= e(Session::getInstance()->get('role','resident')) ?></div>
      </div>
    </div>
    <a href="<?= url('auth/logout') ?>" class="btn btn-ghost btn-sm btn-block mt-2" style="color:rgba(255,255,255,.7);border-color:rgba(255,255,255,.2)">
      🚪 Logout
    </a>
  </div>
</aside>

<!-- Main -->
<div class="main-content">

  <!-- Topbar -->
  <header class="topbar">
    <button class="sidebar-toggle" id="sidebarToggle" onclick="
      document.getElementById('sidebar').classList.toggle('open');
      document.getElementById('sidebarOverlay').style.display = document.getElementById('sidebar').classList.contains('open') ? 'block' : 'none'
    ">☰</button>
    <span class="topbar-title"><?= isset($pageTitle) ? e($pageTitle) : 'Dashboard' ?></span>

    <div class="topbar-search">
      <span>🔍</span>
      <input type="text" placeholder="Search facilities..." id="globalSearch"
        onkeydown="if(event.key==='Enter'){window.location='<?= url('facilities') ?>?search='+this.value}">
    </div>

    <div class="topbar-actions" style="position:relative">
      <button class="topbar-btn" id="notifBtn" title="Notifications">
        🔔
        <?php
          require_once APP_PATH . '/models/Notification.php';
          $nc = (new Notification())->getUnreadCount(Session::getInstance()->getUserId());
          if ($nc > 0): ?>
        <span class="notif-dot"></span>
        <?php endif; ?>
      </button>

      <!-- Notification Popover -->
      <div class="notif-popover" id="notifPopover">
        <div class="notif-header">
          <h4>🔔 Notifications</h4>
          <button class="btn btn-ghost btn-sm" onclick="markAllRead()">Mark all read</button>
        </div>
        <div class="notif-list" id="notifList">
          <div style="padding:20px;text-align:center;color:#888;font-size:13px">Click to load notifications</div>
        </div>
        <div style="padding:10px 16px;text-align:center;border-top:1.5px solid var(--bg-alt)">
          <a href="<?= url('notifications') ?>" class="btn btn-ghost btn-sm">View All</a>
        </div>
      </div>
    </div>
  </header>

  <main class="page-content">
