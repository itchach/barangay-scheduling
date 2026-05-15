<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="base-url" content="<?= BASE_URL ?>">
  <title>Login — BarangayHub</title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<div class="auth-page">

  <!-- Artistic Sidebar -->
  <div class="auth-art">
    <div class="comic-panels-bg">
      <div></div><div></div><div></div><div></div><div></div><div></div>
    </div>
    <div class="auth-art-deco" style="width:300px;height:300px;top:-60px;left:-60px;"></div>
    <div class="auth-art-deco" style="width:200px;height:200px;bottom:-40px;right:-40px;"></div>

    <div class="auth-art-content">
      <div style="font-size:64px;margin-bottom:16px">🏛️</div>
      <h2>BarangayHub</h2>
      <p>Your community scheduling system.<br>Book facilities, track reservations,<br>and stay connected.</p>

      <!-- Comic speech bubble -->
      <div style="margin-top:28px;background:rgba(255,255,255,.1);border:2px solid rgba(255,255,255,.2);
                  border-radius:var(--radius-lg);padding:16px 20px;position:relative;text-align:left">
        <div style="font-size:13px;color:rgba(255,255,255,.8);line-height:1.6">
          💡 <strong>Did you know?</strong><br>
          You can check facility availability in real-time before booking!
        </div>
        <div style="position:absolute;bottom:-10px;left:24px;width:16px;height:10px;
                    background:rgba(255,255,255,.1);clip-path:polygon(0 0,100% 0,50% 100%);
                    border-left:2px solid rgba(255,255,255,.2);border-right:2px solid rgba(255,255,255,.2)"></div>
      </div>
    </div>
  </div>

  <!-- Form Area -->
  <div class="auth-form-area">
    <div class="auth-card">
      <div class="auth-card-header">
        <h1>Welcome Back! 👋</h1>
        <p>Sign in to your account to manage reservations.</p>
      </div>

      <?php if ($error): ?>
      <div class="alert alert-error">
        <span class="alert-icon">❌</span>
        <span><?= e($error) ?></span>
        <button class="alert-close">✕</button>
      </div>
      <?php endif; ?>

      <?php if ($success): ?>
      <div class="alert alert-success">
        <span class="alert-icon">✅</span>
        <span><?= e($success) ?></span>
      </div>
      <?php endif; ?>

      <form action="<?= url('auth/login') ?>" method="POST" autocomplete="on">
        <input type="hidden" name="_token" value="<?= csrfToken() ?>">

        <div class="form-group">
          <label class="form-label" for="email">Email Address <span class="required">*</span></label>
          <input type="email" id="email" name="email" class="form-control"
                 placeholder="you@example.com" required autocomplete="email">
        </div>

        <div class="form-group">
          <label class="form-label" for="password">Password <span class="required">*</span></label>
          <input type="password" id="password" name="password" class="form-control"
                 placeholder="••••••••" required autocomplete="current-password">
        </div>

        <button type="submit" class="btn btn-primary btn-lg btn-block" style="margin-top:8px">
          🔓 Sign In
        </button>
      </form>

      <p style="text-align:center;margin-top:20px;font-size:14px;color:var(--gray)">
        Don't have an account?
        <a href="<?= url('auth/register') ?>" style="font-weight:700">Create one here →</a>
      </p>
    </div>
  </div>

</div>
<div class="toast-container" id="toastContainer"></div>
<script src="<?= BASE_URL ?>/assets/js/app.js"></script>
</body>
</html>
