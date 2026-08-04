<?php
require_once __DIR__ . '/config.php';
if (isset($_SESSION['user_id'])) { header('Location: dashboard.php'); exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sign Up — Viral Content Lab</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="auth-layout">
  <!-- Left -->
  <div class="auth-left">
    <div class="auth-left-glow"></div>
    <div style="position:relative;z-index:1;display:flex;flex-direction:column;height:100%">
      <a href="index.php" class="logo" style="color:white">
        <div class="logo-icon">⚡</div>
        Viral Content Lab
      </a>
      <div style="flex:1;display:flex;flex-direction:column;justify-content:center;margin-top:3rem">
        <h2 style="font-family:var(--font-display);font-weight:800;font-size:2.2rem;color:white;line-height:1.2;margin-bottom:1.5rem">
          Join 48,000+<br>creators growing<br>with AI.
        </h2>
        <?php foreach([
          ['Free forever plan', 'No credit card needed'],
          ['6 AI tools included', 'Everything to start creating'],
          ['Setup in 2 minutes', 'Start generating immediately'],
        ] as [$label, $desc]): ?>
        <div style="display:flex;align-items:flex-start;gap:0.75rem;margin-bottom:1rem">
          <div style="width:22px;height:22px;border-radius:50%;background:rgba(255,61,51,0.2);display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:2px;font-size:0.7rem;color:#ff7066">✓</div>
          <div>
            <div style="color:white;font-weight:500;font-size:0.9rem"><?= $label ?></div>
            <div style="color:#6b7280;font-size:0.8rem"><?= $desc ?></div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
      <div style="font-size:0.8rem;color:#4b5563">© <?= date('Y') ?> Viral Content Lab</div>
    </div>
  </div>

  <!-- Right form -->
  <div class="auth-right">
    <div class="auth-form-wrap">
      <a href="index.php" style="font-size:0.85rem;color:var(--muted);display:inline-flex;align-items:center;gap:0.35rem;margin-bottom:2rem" onmouseover="this.style.color='#ff3d33'" onmouseout="this.style.color='var(--muted)'">← Back</a>

      <div class="auth-title">Create your account</div>
      <p class="auth-subtitle">Start creating viral content today — free.</p>

      <div id="signup-error" class="alert alert-error mb-4 hidden" style="display:none"></div>

      <form id="signup-form" style="display:flex;flex-direction:column;gap:1rem">
        <div>
          <label class="field-label">Full name</label>
          <input type="text" name="full_name" class="field" placeholder="Jane Creator" autocomplete="name">
        </div>
        <div>
          <label class="field-label">Email address</label>
          <input type="email" name="email" class="field" placeholder="you@example.com" required autocomplete="email">
        </div>
        <div>
          <label class="field-label">Password</label>
          <div class="relative">
            <input type="password" name="password" id="password" class="field" placeholder="Min. 6 characters" required autocomplete="new-password" style="padding-right:2.5rem">
            <button type="button" id="toggle-pass" style="position:absolute;right:0.75rem;top:50%;transform:translateY(-50%);color:var(--muted);font-size:1rem;background:none;border:none;cursor:pointer">👁</button>
          </div>
          <div class="strength-bars mt-2">
            <div class="strength-bar"></div>
            <div class="strength-bar"></div>
            <div class="strength-bar"></div>
          </div>
        </div>
        <label style="display:flex;align-items:flex-start;gap:0.6rem;cursor:pointer">
          <input type="checkbox" name="agree" style="margin-top:3px;accent-color:#ff3d33">
          <span class="text-xs" style="color:var(--muted)">
            I agree to the <a href="#" style="color:var(--brand);text-decoration:underline">Terms of Service</a>
            and <a href="#" style="color:var(--brand);text-decoration:underline">Privacy Policy</a>
          </span>
        </label>
        <button type="submit" class="btn btn-primary btn-full">Create Free Account 🚀</button>
      </form>

      <div class="text-center mt-6">
        <p class="text-sm" style="color:var(--muted)">
          Already have an account?
          <a href="login.php" style="color:var(--brand);font-weight:600"> Sign in</a>
        </p>
      </div>
    </div>
  </div>
</div>
<div id="toast-container" class="toast-container"></div>
<script src="assets/js/app.js"></script>
</body>
</html>