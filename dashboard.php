<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/auth.php';
Auth::requireAuth();
$user = Auth::user();
$firstName = explode(' ', $user['full_name'] ?? '')[0] ?: explode('@', $user['email'])[0];
$hour = (int)date('G');
$greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');

$tools = [
  'viral-ideas'      => ['⚡', 'Viral Idea Generator',    'grad-1'],
  'hook-generator'   => ['📈', 'Hook Generator',           'grad-2'],
  'script-generator' => ['📄', 'Script Generator',         'grad-3'],
  'thumbnail-ideas'  => ['🖼️', 'Thumbnail Ideas',          'grad-4'],
  'seo-optimizer'    => ['🔍', 'SEO & Description',        'grad-2'],
  'viral-score'      => ['📊', 'Viral Score Analyzer',     'grad-5'],
  'short-form'       => ['📱', 'Short-form Generator',     'grad-6'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard — Viral Content Lab</title>
<link rel="stylesheet" href="assets/css/style.css">
<script>
  window.UserBrand = <?= json_encode($user['brand_profile'] ?? '') ?>;
</script>
</head>
<body>

<div class="dash-layout">
  <aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
      <a href="index.php" class="logo">
        <div class="logo-icon" style="width:30px;height:30px;font-size:0.9rem">⚡</div>
        <div>
          <div style="font-family:var(--font-display);font-weight:700;font-size:0.95rem;line-height:1.1">Viral Content</div>
          <div style="font-family:var(--font-display);font-weight:700;font-size:0.95rem;line-height:1.1" class="text-gradient">Lab</div>
        </div>
      </a>
    </div>

    <div id="ai-status" class="ai-status-pill checking">
      <span class="status-dot checking"></span> Checking AI...
    </div>

    <nav class="sidebar-nav">
      <div class="sidebar-section-title">Dashboard</div>
      <button class="nav-item" data-tool="overview">
        <span class="nav-icon">🏠</span> Overview
      </button>

      <div class="sidebar-section-title mt-3">AI Tools</div>
      <?php foreach ($tools as $id => [$icon, $label, ]): ?>
      <button class="nav-item" data-tool="<?= $id ?>">
        <span class="nav-icon"><?= $icon ?></span>
        <?= $label ?>
      </button>
      <?php endforeach; ?>

      <div class="sidebar-section-title mt-3">Account</div>
      <button class="nav-item" data-tool="history">
        <span class="nav-icon">📁</span> History
      </button>
      <a href="settings.php" class="nav-item" style="text-decoration:none">
        <span class="nav-icon">⚙️</span> Settings & Billing
      </a>

      <?php if ((int)$user['id'] === 1): ?>
      <div class="sidebar-section-title mt-3">Admin</div>
      <a href="admin.php" class="nav-item" style="text-decoration:none; color: #d97706;">
        <span class="nav-icon">👑</span> Admin Panel
      </a>
      <?php endif; ?>
    </nav>

    <div class="sidebar-footer">
      <div class="user-chip">
        <div class="user-avatar"><?= strtoupper(substr($user['full_name'] ?: $user['email'], 0, 1)) ?></div>
        <div style="min-width:0;flex:1">
          <div class="text-sm font-semibold truncate"><?= htmlspecialchars($firstName) ?></div>
          <div class="text-xs truncate" style="color:var(--muted)"><?= htmlspecialchars($user['email']) ?></div>
        </div>
      </div>
      <div class="flex gap-2">
        <button data-action="toggle-theme" class="btn btn-ghost btn-sm flex-1">
          <span data-theme-icon>☀️</span> Theme
        </button>
        <button onclick="doLogout()" class="btn btn-ghost btn-sm flex-1" style="color:var(--muted)" onmouseover="this.style.color='#ef4444'" onmouseout="this.style.color='var(--muted)'">
          ↩ Logout
        </button>
      </div>
    </div>
  </aside>

  <div class="sidebar-overlay" id="sidebar-overlay"></div>

  <div class="dash-main">
    <div class="dash-topbar">
      <button id="menu-btn" class="btn btn-ghost btn-sm">☰</button>
      <a href="index.php" class="logo">
        <div class="logo-icon" style="width:26px;height:26px;font-size:0.8rem">⚡</div>
        <span style="font-family:var(--font-display);font-weight:700;font-size:0.95rem">Viral Content Lab</span>
      </a>
      <button data-action="toggle-theme" class="btn btn-ghost btn-sm" style="margin-left:auto">
        <span data-theme-icon>☀️</span>
      </button>
    </div>

    <div class="tool-panel dash-content" id="panel-overview">
      <div class="mb-8">
        <h1 style="font-family:var(--font-display);font-weight:800;font-size:1.85rem;margin-bottom:0.3rem">
          <?= $greeting ?>, <?= htmlspecialchars($firstName) ?> 👋
        </h1>
        <p style="color:var(--text2)">Ready to create something viral today?</p>
      </div>

      <div class="stats-grid mb-8">
        <?php
        $statCards = [
          ['stat-total', '—', 'Total Generated',    '📊'],
          ['stat-week',  '—', 'This Week',           '📈'],
          ['stat-today', '—', 'Today',               '⚡'],
          ['stat-remain','—', 'Remaining Today',     '🎯'],
        ];
        foreach ($statCards as [$id, $default, $label, $icon]): ?>
        <div class="stat-card card">
          <div class="stat-label"><?= $icon ?> <?= $label ?></div>
          <div class="stat-value" id="<?= $id ?>"><?= $default ?></div>
        </div>
        <?php endforeach; ?>
      </div>

      <h2 style="font-family:var(--font-display);font-weight:700;font-size:1.2rem;margin-bottom:1rem">Your AI Tools</h2>
      <div class="tools-grid">
        <?php foreach ($tools as $id => [$icon, $label, $grad]): ?>
        <div class="tool-card card" onclick="switchTool('<?= $id ?>')">
          <div class="tool-card-icon <?= $grad ?>"><?= $icon ?></div>
          <div style="font-family:var(--font-display);font-weight:700;font-size:0.95rem;margin-bottom:0.3rem"><?= $label ?></div>
          <div class="text-sm" style="color:var(--text2)">Click to open →</div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

    <?php foreach ($tools as $toolId => [$icon, $label, $grad]): ?>
    <div class="tool-panel dash-content" id="panel-<?= $toolId ?>">
      <div class="tool-header">
        <div class="tool-icon-wrap <?= $grad ?>"><?= $icon ?></div>
        <div>
          <h1 style="font-family:var(--font-display);font-weight:800;font-size:1.6rem;margin-bottom:0.25rem"><?= $label ?></h1>
          <p class="text-sm" style="color:var(--text2)" id="tool-desc-<?= $toolId ?>">Configure your settings and generate content.</p>
        </div>
      </div>

      <div class="tool-grid">
        <div>
          <div class="card form-card">
            <h3>Configuration</h3>
            <div id="form-<?= $toolId ?>"></div>

            <div class="form-group mt-4 pt-4" style="border-top: 1px solid var(--border);">
              <label class="field-label">Output Language</label>
              <select id="lang-<?= $toolId ?>" class="field">
                <option value="English">English</option>
                <option value="Bengali">Bengali (Bangla)</option>
                <option value="Hindi">Hindi</option>
                <option value="Spanish">Spanish</option>
                <option value="French">French</option>
                <option value="German">German</option>
              </select>
            </div>

            <div id="tips-<?= $toolId ?>" class="mt-4 p-3 rounded-lg" style="background:var(--bg2);display:none">
              <div class="text-xs font-semibold uppercase tracking-wide mb-2" style="color:var(--muted)">💡 Tips</div>
              <ul id="tips-list-<?= $toolId ?>" style="list-style:none;display:flex;flex-direction:column;gap:0.4rem"></ul>
            </div>

            <button id="gen-btn-<?= $toolId ?>"
              onclick="generateContent('<?= $toolId ?>')"
              class="btn btn-primary btn-full mt-4">
              ✦ Generate
            </button>
          </div>
        </div>

        <div class="card output-card">
          <div class="output-header">
            <span class="text-sm font-semibold" style="color:var(--text2)">Output</span>
            <div class="flex gap-2">
              <button id="copy-btn-<?= $toolId ?>"
                onclick="copyOutput('<?= $toolId ?>')"
                class="btn btn-secondary btn-sm" style="display:none">
                📋 Copy
              </button>
              <button onclick="downloadCSV('<?= $toolId ?>')"
                class="btn btn-secondary btn-sm" id="csv-btn-<?= $toolId ?>" style="display:none">
                📊 CSV
              </button>
              <button onclick="downloadOutput('<?= $toolId ?>')"
                class="btn btn-secondary btn-sm" id="dl-btn-<?= $toolId ?>" style="display:none">
                💾 PDF
              </button>
              <button onclick="clearOutput('<?= $toolId ?>')"
                class="btn btn-ghost btn-sm" id="clear-btn-<?= $toolId ?>" style="display:none;color:var(--muted)">
                ✕
              </button>
            </div>
          </div>
          <div id="output-body-<?= $toolId ?>" class="output-body">
            <div id="output-loading-<?= $toolId ?>" class="output-loading" style="display:none">
              <div class="<?= $grad ?>" style="width:56px;height:56px;border-radius:16px;display:flex;align-items:center;justify-content:center;font-size:1.5rem;animation:pulse-dot 2s infinite"><?= $icon ?></div>
              <div class="text-center">
                <p class="font-semibold mb-1">AI is generating...</p>
                <p class="text-sm" style="color:var(--muted)">Groq processes this in seconds</p>
              </div>
              <div class="progress-bar" style="width:180px"><div class="progress-fill"></div></div>
            </div>

            <div id="output-empty-<?= $toolId ?>" class="output-empty" style="display:flex">
              <div class="<?= $grad ?>" style="width:52px;height:52px;border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:1.35rem;opacity:0.4"><?= $icon ?></div>
              <div>
                <p class="font-semibold" style="color:var(--text2)">Output will appear here</p>
                <p class="text-sm" style="color:var(--muted)">Fill in the form and click Generate</p>
              </div>
            </div>

            <div id="output-result-<?= $toolId ?>" class="output-result" style="display:none">
              <pre id="output-text-<?= $toolId ?>" class="output-text"></pre>
            </div>
          </div>
        </div>
      </div>
    </div>
    <?php endforeach; ?>

    <div class="tool-panel dash-content" id="panel-history">
      <div class="flex justify-between items-center mb-6">
        <div>
          <h1 style="font-family:var(--font-display);font-weight:800;font-size:1.6rem;margin-bottom:0.25rem">Generation History</h1>
          <p class="text-sm" style="color:var(--text2)">Your recent AI-generated content</p>
        </div>
        <div class="flex gap-2">
          <button id="tab-all" onclick="State.historyFilter='all'; loadHistory();" class="btn btn-secondary btn-sm" style="border-color:var(--brand);color:var(--brand)">All</button>
          <button id="tab-favorites" onclick="State.historyFilter='favorites'; loadHistory();" class="btn btn-secondary btn-sm">⭐ Favorites</button>
        </div>
      </div>
      
      <div id="history-list">
        <div style="color:var(--muted);font-size:0.875rem;padding:1rem">Loading history...</div>
      </div>
      <button onclick="loadHistory()" class="btn btn-secondary btn-sm mt-4">↻ Refresh</button>
    </div>

  </div></div><div id="toast-container" class="toast-container"></div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script src="assets/js/app.js"></script>
<script src="assets/js/dashboard.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
  Object.entries(TOOLS).forEach(([toolId, tool]) => {
    if (!tool.tips) return;
    const tipsBox  = document.getElementById('tips-' + toolId);
    const tipsList = document.getElementById('tips-list-' + toolId);
    if (tipsBox && tipsList) {
      tipsList.innerHTML = tool.tips.map(t =>
        `<li class="text-xs" style="color:var(--text2);display:flex;gap:0.5rem"><span style="color:var(--brand);flex-shrink:0">·</span>${t}</li>`
      ).join('');
      tipsBox.style.display = 'block';
    }
    const desc = document.getElementById('tool-desc-' + toolId);
    if (desc) desc.textContent = getToolDesc(toolId);
  });
});

function getToolDesc(toolId) {
  const descs = {
    'viral-ideas':      'Generate platform-optimized viral content ideas in seconds.',
    'hook-generator':   'Create scroll-stopping hooks that demand attention immediately.',
    'script-generator': 'Full video scripts with stage directions, timing, and CTAs.',
    'thumbnail-ideas':  'Detailed thumbnail concepts with layout, colors, and psychology.',
    'seo-optimizer':    'Generate algorithm-friendly SEO descriptions, tags, and hashtags.',
    'viral-score':      'Score your content viral potential with actionable improvements.',
    'short-form':       'Ready-to-post tweets, captions, and LinkedIn content — instantly.',
  };
  return descs[toolId] || '';
}
</script>
</body>
</html>