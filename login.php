<?php
require_once __DIR__ . '/config.php';
if (isset($_SESSION['user_id'])) { header('Location: dashboard.php'); exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login — Viral Content Lab</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="auth-layout">
  <div class="auth-left">
    <div class="auth-left-glow"></div>
    <div style="position:relative;z-index:1;display:flex;flex-direction:column;height:100%">
      <a href="index.php" class="logo" style="color:white">
        <div class="logo-icon">⚡</div>
        Viral Content Lab
      </a>
      <div style="flex:1;display:flex;flex-direction:column;justify-content:center;margin-top:3rem">
        <h2 style="font-family:var(--font-display);font-weight:800;font-size:2.2rem;color:white;line-height:1.2;margin-bottom:1.5rem">
          Your viral content<br>awaits inside.
        </h2>
        <p style="color:#9ca3af;line-height:1.7;margin-bottom:2rem;font-size:0.95rem">
          Generate ideas, hooks, scripts, and thumbnails instantly using advanced AI tailored for your niche.
        </p>
        <div class="flex items-center gap-4" style="margin-top:auto">
          <div class="flex" style="gap:-10px">
            <div style="width:36px;height:36px;border-radius:50%;background:#3b82f6;border:2px solid #0c0c12"></div>
            <div style="width:36px;height:36px;border-radius:50%;background:#ef4444;border:2px solid #0c0c12;margin-left:-12px"></div>
            <div style="width:36px;height:36px;border-radius:50%;background:#22c55e;border:2px solid #0c0c12;margin-left:-12px"></div>
          </div>
          <div class="text-sm" style="color:#9ca3af">Join 48,000+ creators</div>
        </div>
      </div>
    </div>
  </div>

  <div class="auth-right">
    <div class="auth-form-wrap">
      <h1 class="auth-title">Welcome back</h1>
      <p class="auth-subtitle">Log in to continue creating viral content.</p>

      <div id="login-error" class="alert alert-error mb-4 hidden"></div>

      <form id="login-form" class="flex-col gap-4">
        <div class="form-group mb-1">
          <label class="field-label">Email Address</label>
          <input type="email" name="email" class="field" placeholder="you@example.com" required autocomplete="email">
        </div>
        <div class="form-group mb-4">
          <div class="flex items-center justify-between mb-1">
            <label class="field-label" style="margin-bottom:0">Password</label>
            <a href="forgot-password.php" style="font-size:0.78rem;color:var(--brand)">Forgot password?</a>
          </div>
          <div class="relative">
            <input type="password" name="password" id="password" class="field" placeholder="••••••••" required autocomplete="current-password" style="padding-right:2.5rem">
            <button type="button" id="toggle-pass" style="position:absolute;right:0.75rem;top:50%;transform:translateY(-50%);color:var(--muted);font-size:1rem;background:none;border:none;cursor:pointer">👁</button>
          </div>
        </div>
        <button type="submit" class="btn btn-primary btn-full" style="margin-top:0.25rem">Sign in to Dashboard</button>
      </form>

      <div class="text-center mt-6">
        <p class="text-sm" style="color:var(--muted)">
          Don't have an account?
          <a href="signup.php" style="color:var(--brand);font-weight:600"> Sign up free</a>
        </p>
      </div>

    </div>
  </div>
</div>

<div id="toast-container" class="toast-container"></div>
<script src="assets/js/app.js"></script>
</body>
</html>