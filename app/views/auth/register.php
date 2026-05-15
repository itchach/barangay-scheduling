<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="base-url" content="<?= BASE_URL ?>">
  <title>Register — BarangayHub</title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<div class="auth-page">

  <div class="auth-art">
    <div class="comic-panels-bg">
      <div></div><div></div><div></div><div></div><div></div><div></div>
    </div>
    <div class="auth-art-content">
      <div style="font-size:64px;margin-bottom:16px">🏘️</div>
      <h2>Join the Community!</h2>
      <p>Create your BarangayHub account to start booking facilities and managing your community reservations.</p>

      <div style="margin-top:24px;display:flex;flex-direction:column;gap:10px;text-align:left">
        <?php foreach(['📅 Book facilities easily','✅ Track your reservations','🔔 Get instant notifications','📊 View availability calendar'] as $f): ?>
        <div style="display:flex;align-items:center;gap:10px;color:rgba(255,255,255,.8);font-size:14px">
          <span><?= $f ?></span>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <div class="auth-form-area">
    <div class="auth-card" style="max-width:520px">
      <div class="auth-card-header">
        <h1>Create Account ✨</h1>
        <p>Fill in your details to register as a resident.</p>
      </div>

      <?php if ($error): ?>
      <div class="alert alert-error">
        <span class="alert-icon">❌</span>
        <span><?= e($error) ?></span>
        <button class="alert-close">✕</button>
      </div>
      <?php endif; ?>

      <form action="<?= url('auth/register') ?>" method="POST" id="registerForm">
        <input type="hidden" name="_token" value="<?= csrfToken() ?>">

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">First Name <span class="required">*</span></label>
            <input type="text" name="first_name" class="form-control" placeholder="Juan" required>
          </div>
          <div class="form-group">
            <label class="form-label">Last Name <span class="required">*</span></label>
            <input type="text" name="last_name" class="form-control" placeholder="Dela Cruz" required>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Email Address <span class="required">*</span></label>
          <input type="email" name="email" class="form-control" placeholder="juan@example.com" required>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Phone Number</label>
            <input type="text" name="phone" class="form-control" placeholder="09XX-XXX-XXXX">
          </div>
          <div class="form-group">
            <label class="form-label">Password <span class="required">*</span></label>
            <input type="password" name="password" class="form-control" id="regPassword"
                   placeholder="Min. 6 characters" required minlength="6">
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Home Address</label>
          <textarea name="address" class="form-control" rows="2" placeholder="Block/Lot, Street, Barangay..."></textarea>
        </div>

        <div class="form-group">
          <label class="form-label">Confirm Password <span class="required">*</span></label>
          <input type="password" id="confirmPassword" class="form-control"
                 placeholder="Re-enter password" required>
          <div class="form-hint" id="pwMatch"></div>
        </div>

        <button type="submit" class="btn btn-primary btn-lg btn-block">
          🎉 Create Account
        </button>
      </form>

      <p style="text-align:center;margin-top:20px;font-size:14px;color:var(--gray)">
        Already have an account?
        <a href="<?= url('auth/login') ?>" style="font-weight:700">Sign in here →</a>
      </p>
    </div>
  </div>
</div>

<script>
const pw = document.getElementById('regPassword');
const cpw = document.getElementById('confirmPassword');
const hint = document.getElementById('pwMatch');
[pw, cpw].forEach(el => el.addEventListener('input', () => {
  if (!cpw.value) { hint.textContent = ''; return; }
  const match = pw.value === cpw.value;
  hint.textContent = match ? '✅ Passwords match' : '❌ Passwords do not match';
  hint.style.color = match ? 'var(--green)' : 'var(--red)';
}));
document.getElementById('registerForm').addEventListener('submit', e => {
  if (pw.value !== cpw.value) { e.preventDefault(); alert('Passwords do not match.'); }
});
</script>
<div class="toast-container" id="toastContainer"></div>
<script src="<?= BASE_URL ?>/assets/js/app.js"></script>
</body>
</html>
