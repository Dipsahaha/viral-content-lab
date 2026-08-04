<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/db.php';

if (isset($_SESSION['user_id'])) { header('Location: dashboard.php'); exit; }

$token = $_GET['token'] ?? '';
$message = '';
$validToken = false;
$email = '';

if ($token) {
    // Validate token and ensure it is less than 1 hour old
    $reset = DB::fetch('SELECT email FROM password_resets WHERE token = ? AND created_at > DATE_SUB(NOW(), INTERVAL 1 HOUR)', [$token]);
    if ($reset) {
        $validToken = true;
        $email = $reset['email'];
    } else {
        $message = '<div class="alert alert-error mb-4">Invalid or expired reset token. Please request a new one.</div>';
    }
} else {
    header('Location: forgot-password.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $validToken) {
    $password = $_POST['password'] ?? '';
    if (strlen($password) < 6) {
        $message = '<div class="alert alert-error mb-4">Password must be at least 6 characters.</div>';
    } else {
        $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => BCRYPT_COST]);
        DB::execute('UPDATE users SET password_hash = ? WHERE email = ?', [$hash, $email]);
        DB::execute('DELETE FROM password_resets WHERE email = ?', [$email]); // Cleanup token
        
        $message = '<div class="alert alert-success mb-4">Password updated successfully! <a href="login.php" style="color:var(--brand);font-weight:bold;">Click here to login</a>.</div>';
        $validToken = false; // Hide the form after success
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Set New Password — Viral Content Lab</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="auth-layout" style="justify-content: center; align-items: center; background: var(--bg2); padding: 1.5rem;">
  <div class="auth-right" style="border-radius: var(--radius-lg); box-shadow: 0 8px 30px var(--shadow);">
    <div class="auth-form-wrap">
      <div class="mb-6 text-center">
        <a href="index.php" class="logo" style="justify-content: center;">
          <div class="logo-icon">⚡</div>
          Viral Content Lab
        </a>
      </div>
      <h1 class="auth-title" style="font-size:1.75rem;text-align:center;">New Password</h1>
      <p class="auth-subtitle" style="text-align:center;">Create a new secure password.</p>

      <?= $message ?>

      <?php if ($validToken): ?>
      <form method="POST" class="flex-col gap-4">
        <div class="form-group mb-4 relative">
          <label class="field-label">New Password</label>
          <input type="password" name="password" id="password" class="field" placeholder="••••••••" required minlength="6" style="padding-right:2.5rem;">
          <button type="button" id="toggle-pass" style="position:absolute;right:0.75rem;bottom:0.6rem;color:var(--muted);font-size:1rem;background:none;border:none;cursor:pointer">👁</button>
        </div>
        <button type="submit" class="btn btn-primary btn-full">Reset Password</button>
      </form>
      <script>
        document.getElementById('toggle-pass').addEventListener('click', function() {
          const p = document.getElementById('password');
          const show = p.type === 'password';
          p.type = show ? 'text' : 'password';
          this.textContent = show ? '🙈' : '👁';
        });
      </script>
      <?php endif; ?>
      
      <?php if (!$validToken): ?>
        <div class="text-center mt-6">
          <a href="login.php" class="text-sm" style="color:var(--muted); font-weight: 500;">&larr; Back to Login</a>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
</body>
</html>