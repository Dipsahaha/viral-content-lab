<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/db.php';

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

// Track unique website visits per day
try {
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    $date = date('Y-m-d');
    DB::execute('INSERT IGNORE INTO website_visits (ip_address, visit_date) VALUES (?, ?)', [$ip, $date]);
} catch (Exception $e) {}

// Fetch dynamic pricing
$price_creator_usd = '19';
$price_agency_usd = '79';

try {
    $rows = DB::fetchAll("SELECT * FROM app_settings WHERE setting_key IN ('price_creator_usd', 'price_agency_usd')");
    foreach ($rows as $row) {
        if ($row['setting_key'] === 'price_creator_usd') $price_creator_usd = $row['setting_value'];
        if ($row['setting_key'] === 'price_agency_usd') $price_agency_usd = $row['setting_value'];
    }
} catch (Exception $e) {}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Viral Content Lab — AI-Powered Content Creation Studio</title>
<meta name="description" content="Generate viral ideas, hooks, scripts, and thumbnails with AI. The ultimate content creation toolkit for modern creators.">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav class="navbar" id="navbar">
  <div class="nav-inner">
    <a href="index.php" class="logo">
      <div class="logo-icon">⚡</div>
      Viral Content Lab
    </a>
    <div class="nav-links">
      <a href="#features"     class="nav-link">Features</a>
      <a href="#how-it-works" class="nav-link">How It Works</a>
      <a href="#pricing"      class="nav-link">Pricing</a>
      <a href="#testimonials" class="nav-link">Testimonials</a>
    </div>
    <div class="nav-actions">
      <button data-action="toggle-theme" class="btn btn-ghost btn-sm" title="Toggle theme">
        <span data-theme-icon>☀️</span>
      </button>
      <a href="login.php"  class="btn btn-secondary btn-sm">Log in</a>
      <a href="signup.php" class="btn btn-primary btn-sm">Start Free</a>
    </div>
    <button class="hamburger btn btn-ghost btn-sm" onclick="document.getElementById('mobile-menu').classList.toggle('hidden')">☰</button>
  </div>
  <div id="mobile-menu" class="hidden" style="background:var(--bg);border-top:1px solid var(--border);padding:1rem 1.5rem;display:flex;flex-direction:column;gap:0.75rem">
    <a href="#features"     class="nav-link">Features</a>
    <a href="#how-it-works" class="nav-link">How It Works</a>
    <a href="#pricing"      class="nav-link">Pricing</a>
    <div class="flex gap-2 mt-2">
      <a href="login.php"  class="btn btn-secondary btn-sm flex-1 text-center">Log in</a>
      <a href="signup.php" class="btn btn-primary btn-sm flex-1 text-center">Start Free</a>
    </div>
  </div>
</nav>

<section class="hero">
  <div class="hero-bg">
    <div class="hero-grid"></div>
    <div class="hero-glow"></div>
  </div>
  <div class="hero-content">
    <div class="badge badge-brand mb-4 fade-up" style="display:inline-flex">
      <span style="width:7px;height:7px;border-radius:50%;background:var(--brand);animation:pulse-dot 2s infinite"></span>
      AI-Powered Content Creation Studio
    </div>
    <h1 class="hero-title fade-up delay-1">
      Create Content That<br>
      <span class="text-gradient">Actually Goes Viral</span>
    </h1>
    <p class="hero-desc fade-up delay-2">
      Stop guessing what works. Use AI to generate ideas, hooks, scripts, and thumbnails — in seconds, not hours.
    </p>
    <div class="hero-actions fade-up delay-3">
      <a href="signup.php" class="btn btn-primary btn-lg">
        Start Creating for Free →
      </a>
      <a href="#features" class="btn btn-secondary btn-lg">
        ▶ See How It Works
      </a>
    </div>
    <p class="hero-note fade-up delay-4">No credit card required · Free tier · Setup in 2 minutes</p>

    <div class="card fade-up delay-5" style="margin-top:3rem;text-align:left;padding:1.5rem;max-width:700px;margin-left:auto;margin-right:auto">
      <div class="flex items-center gap-2 mb-4">
        <span style="width:12px;height:12px;border-radius:50%;background:#ef4444;display:block"></span>
        <span style="width:12px;height:12px;border-radius:50%;background:var(--border);display:block"></span>
        <span style="width:12px;height:12px;border-radius:50%;background:var(--border);display:block"></span>
        <span class="font-mono text-xs" style="color:var(--muted);margin-left:0.5rem">viral-idea-generator · fitness · TikTok</span>
      </div>
      <div style="display:flex;flex-direction:column;gap:0.6rem;font-size:0.875rem">
        <div class="flex gap-3"><span style="color:var(--brand);font-family:var(--font-mono);font-weight:700">→</span><span style="color:var(--muted)">Generating 5 viral ideas for <strong style="color:var(--text)">fitness</strong> on <strong style="color:var(--text)">TikTok</strong>...</span></div>
        <div class="flex gap-3"><span style="color:#22c55e;font-family:var(--font-mono)">✓</span><span style="color:var(--text2)">"I tried eating like a $500/day athlete for 30 days" · Score: 9.2/10</span></div>
        <div class="flex gap-3"><span style="color:#22c55e;font-family:var(--font-mono)">✓</span><span style="color:var(--text2)">"The gym mistake 99% of beginners make (not your fault)" · Score: 8.8/10</span></div>
        <div class="flex gap-3"><span style="color:#22c55e;font-family:var(--font-mono)">✓</span><span style="color:var(--text2)">"POV: 10-min workout science says beats 60 mins of cardio" · Score: 9.5/10</span></div>
        <div class="flex gap-3"><span style="color:var(--brand);font-family:var(--font-mono);animation:pulse-dot 1s infinite">▌</span><span style="color:var(--muted)">Generating more ideas...</span></div>
      </div>
    </div>
  </div>
</section>

<div class="stats-band">
  <div class="stats-band-grid">
    <?php
    $stats = [
      ['2.4M+', 'Pieces generated'],
      ['48K+',  'Active creators'],
      ['94%',   'Satisfaction rate'],
      ['10×',   'Average engagement lift'],
    ];
    foreach ($stats as $s): ?>
    <div class="text-center">
      <div class="stat-big text-gradient"><?= $s[0] ?></div>
      <div class="text-sm mt-2" style="color:var(--muted)"><?= $s[1] ?></div>
    </div>
    <?php endforeach; ?>
  </div>
</div>

<section class="section" id="features">
  <div class="container text-center">
    <span class="badge badge-brand">6 Powerful AI Tools</span>
    <h2 class="section-title mt-4">Everything You Need to<br><span class="text-gradient">Dominate the Algorithm</span></h2>
    <p class="section-desc">Each tool is fine-tuned for viral performance across every major platform.</p>
    <div class="features-grid">
      <?php
      $features = [
        ['⚡','Viral Idea Generator','from-orange-to-red','grad-1','Generate platform-optimized viral content ideas in seconds based on your niche and audience.'],
        ['📈','Hook Generator','grad-2','grad-2','Create scroll-stopping opening hooks that demand attention from the very first second.'],
        ['📄','Script Generator','grad-3','grad-3','Full video scripts with stage directions, timing, B-roll notes, and natural CTAs.'],
        ['🖼️','Thumbnail Ideas','grad-4','grad-4','Detailed thumbnail concepts with layout, colors, text, and psychological click triggers.'],
        ['📊','Viral Score Analyzer','grad-5','grad-5','Score your content\'s viral potential with a full breakdown and actionable improvements.'],
        ['📱','Short-form Generator','grad-6','grad-6','Ready-to-post tweets, captions, LinkedIn posts, and carousel content — instantly.'],
      ];
      foreach ($features as [$icon, $title, , $grad, $desc]): ?>
      <div class="feature-card card">
        <div class="feature-icon <?= $grad ?>"><?= $icon ?></div>
        <div class="feature-title"><?= $title ?></div>
        <p class="feature-desc"><?= $desc ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section-alt" id="how-it-works">
  <div class="container text-center">
    <h2 class="section-title">From Blank Page to<br><span class="text-gradient">Viral Content in 60 Seconds</span></h2>
    <div class="grid-3 mt-8" style="max-width:900px;margin-left:auto;margin-right:auto">
      <?php
      $steps = [
        ['01','Pick Your Tool','Choose from 6 AI-powered tools. Enter your niche, topic, or content.'],
        ['02','AI Generates','Groq AI analyzes viral patterns and generates optimized content for your platform.'],
        ['03','Publish & Grow','Copy, customize, and post. Watch your engagement metrics climb.'],
      ];
      foreach ($steps as [$num, $title, $desc]): ?>
      <div class="text-center">
        <div style="width:60px;height:60px;border-radius:16px;background:linear-gradient(135deg,#ff3d33,#c8140a);display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;font-family:var(--font-display);font-weight:800;font-size:1.4rem;color:white"><?= $num ?></div>
        <h3 style="font-family:var(--font-display);font-weight:700;font-size:1.1rem;margin-bottom:0.5rem"><?= $title ?></h3>
        <p style="color:var(--text2);font-size:0.9rem;line-height:1.65"><?= $desc ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section" id="testimonials">
  <div class="container text-center">
    <h2 class="section-title">Creators Who Said<br><span class="text-gradient">"This Changed Everything"</span></h2>
    <div class="testimonials-grid mt-8">
      <?php
      $testimonials = [
        ['Aria Chen','@ariamakes','TikTok Creator · 2.4M followers','AC',
         'Viral Content Lab changed my workflow completely. I used to spend 3 hours brainstorming. Now I generate 20 ideas in 2 minutes and my best-performing content all started here.'],
        ['Marcus Webb','@marcusgrows','YouTube Creator · 890K subscribers','MW',
         'The Script Generator is insane. It outputs full scripts with b-roll notes and timing — like having a $500/hr content strategist available 24/7.'],
        ['Priya Nair','@priyacreates','Instagram & LinkedIn · 1.1M reach','PN',
         'Hook Generator alone is worth 10× the price. My engagement rate tripled in 30 days. Every post now starts with a hook from this tool.'],
      ];
      foreach ($testimonials as [$name, $handle, $role, $avatar, $text]): ?>
      <div class="testimonial-card card">
        <div class="stars">★★★★★</div>
        <p class="testimonial-text">"<?= htmlspecialchars($text) ?>"</p>
        <div class="testimonial-author">
          <div class="author-avatar"><?= $avatar ?></div>
          <div>
            <div class="author-name"><?= $name ?></div>
            <div class="author-role"><?= $role ?></div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section-alt" id="pricing">
  <div class="container text-center">
    <h2 class="section-title">Simple, <span class="text-gradient">Creator-First</span> Pricing</h2>
    <p class="section-desc">Start free. Scale when you're ready.</p>
    <div class="pricing-grid">
      <?php
      $plans = [
        ['Starter','Perfect for creators just starting','Free','','50 AI generations/day,All 6 tools,Generation history,Copy & export', false],
        ['Creator','For serious creators scaling content','$' . htmlspecialchars($price_creator_usd),'/month','Unlimited generations,All 6 tools,Priority AI speed,Full history & search,Bulk generation,API access', true],
        ['Agency','For teams and content agencies','$' . htmlspecialchars($price_agency_usd),'/month','Everything in Creator,Up to 10 team members,Brand voice profiles,White-label exports,Analytics dashboard,Priority support', false],
      ];
      foreach ($plans as [$name, $desc, $price, $period, $features, $featured]): ?>
      <div class="pricing-card card <?= $featured ? 'featured' : '' ?>">
        <?php if ($featured): ?><div class="pricing-badge">Most Popular</div><?php endif; ?>
        <div class="pricing-name"><?= $name ?></div>
        <div class="pricing-desc"><?= $desc ?></div>
        <div class="pricing-price">
          <span class="pricing-amount"><?= $price ?></span>
          <span class="pricing-period"><?= $period ?></span>
        </div>
        <ul class="pricing-features">
          <?php foreach (explode(',', $features) as $f): ?>
          <li><span class="check-icon">✓</span><?= $f ?></li>
          <?php endforeach; ?>
        </ul>
        <a href="signup.php" class="btn <?= $featured ? 'btn-primary' : 'btn-secondary' ?> btn-full">
          <?= $featured ? 'Start Creating' : ($name === 'Agency' ? 'Contact Sales' : 'Start Free') ?>
        </a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="cta-section">
  <div class="cta-glow"></div>
  <div style="position:relative;z-index:1;max-width:700px;margin:0 auto">
    <h2 class="section-title">Your Next Viral Post<br><span class="text-gradient">Starts Here</span></h2>
    <p class="section-desc" style="margin-bottom:2rem">Join 48,000+ creators who use Viral Content Lab to grow faster and create smarter.</p>
    <a href="signup.php" class="btn btn-primary btn-lg">Create Your Free Account →</a>
  </div>
</section>

<footer>
  <div class="footer-inner">
    <a href="index.php" class="logo">
      <div class="logo-icon">⚡</div>
      Viral Content Lab
    </a>
    <p class="text-xs" style="color:var(--muted)">© <?= date('Y') ?> Viral Content Lab. Built for creators.</p>
    <div class="footer-links">
      <a href="#">Privacy</a>
      <a href="#">Terms</a>
      <a href="#">Contact</a>
    </div>
  </div>
</footer>

<div id="toast-container" class="toast-container"></div>
<script src="assets/js/app.js"></script>
</body>
</html>