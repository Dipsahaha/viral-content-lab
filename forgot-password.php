<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/db.php';

if (isset($_SESSION['user_id'])) { header('Location: dashboard.php'); exit; }

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    
    if ($email && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $user = DB::fetch('SELECT id, full_name FROM users WHERE email = ?', [$email]);
        
        if ($user) {
            // Generate a secure, 64-character random token
            $token = bin2hex(random_bytes(32));
            
            // Delete any existing tokens for this user, then insert the new one
            DB::execute('DELETE FROM password_resets WHERE email = ?', [$email]);
            DB::insert('INSERT INTO password_resets (email, token, created_at) VALUES (?, ?, NOW())', [$email, $token]);

            $resetLink = APP_URL . '/reset-password.php?token=' . $token;
            $subject = "Reset your password - " . APP_NAME;
            $body = "Hi " . ($user['full_name'] ?: 'Creator') . ",\n\nWe received a request to reset your password.\n\nClick the link below to set a new password:\n" . $resetLink . "\n\nIf you did not request this, you can safely ignore this email.\n\nThanks,\n" . APP_NAME;
            $headers = "From: noreply@" . parse_url(APP_URL, PHP_URL_HOST) . "\r\n";

            @mail($email, $subject, $body, $headers);
        }
        
        // We always show a success message even if the email doesn't exist to prevent hackers from "guessing" registered emails
        $message = '<div class="alert alert-success mb-4">If an account exists with that email, we have sent a password reset link. Please check your inbox.</div>';
    } else {
        $message = '<div class="alert alert-error mb-4">Please enter a valid email address.</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Forgot Password — Viral Content Lab</title>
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
      <h1 class="auth-title" style="font-size:1.75rem;text-align:center;">Reset Password</h1>
      <p class="auth-subtitle" style="text-align:center;">Enter your email to receive a secure reset link.</p>

      <?= $message ?>

      <form method="POST" class="flex-col gap-4">
        <div class="form-group mb-4">
          <label class="field-label">Email Address</label>
          <input type="email" name="email" class="field" placeholder="you@example.com" required>
        </div>
        <button type="submit" class="btn btn-primary btn-full">Send Reset Link</button>
      </form>

      <div class="text-center mt-6">
        <a href="login.php" class="text-sm" style="color:var(--muted); font-weight: 500;">&larr; Back to Login</a>
      </div>
    </div>
  </div>
</div>
</body>
</html>