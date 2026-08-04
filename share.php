<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/db.php';

$shareId = preg_replace('/[^a-zA-Z0-9]/', '', $_GET['id'] ?? '');

if (!$shareId) {
    die('Invalid link.');
}

$gen = DB::fetch('
    SELECT g.tool_type, g.output_data, g.created_at, u.full_name 
    FROM generations g 
    JOIN users u ON g.user_id = u.id 
    WHERE g.share_id = ?
', [$shareId]);

if (!$gen) {
    die('Content not found or the link has expired.');
}

$creatorName = explode(' ', $gen['full_name'] ?? '')[0] ?: 'A creator';
$toolName = ucwords(str_replace('-', ' ', $gen['tool_type']));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Shared Content — Viral Content Lab</title>
<link rel="stylesheet" href="assets/css/style.css">
<style>
    .share-banner { background: linear-gradient(135deg, #ff3d33, #c8140a); color: white; padding: 0.75rem; text-align: center; font-size: 0.9rem; font-weight: 500; }
    .share-banner a { text-decoration: underline; font-weight: 700; }
</style>
</head>
<body style="background:var(--bg2)">

<div class="share-banner">
    ⚡ This <?= $toolName ?> was generated with AI. <a href="index.php">Create your own for free at Viral Content Lab.</a>
</div>

<div class="container" style="max-width: 800px; padding: 3rem 1.5rem;">
    <div class="card p-0" style="overflow: hidden;">
        <div style="background: var(--bg); padding: 1.5rem; border-bottom: 1px solid var(--border); display:flex; justify-content:space-between; align-items:center;">
            <div>
                <h1 style="font-family:var(--font-display);font-weight:700;font-size:1.2rem;margin-bottom:0.25rem"><?= $toolName ?></h1>
                <p class="text-xs" style="color:var(--muted)">Shared by <?= htmlspecialchars($creatorName) ?> on <?= date('M j, Y', strtotime($gen['created_at'])) ?></p>
            </div>
            <button onclick="copyToClipboard()" id="copy-btn" class="btn btn-secondary btn-sm">📋 Copy Text</button>
        </div>
        <div style="padding: 2rem; background: var(--card);">
            <pre id="output-text" style="font-family:var(--font-body); font-size:0.95rem; line-height:1.8; color:var(--text); white-space:pre-wrap; word-break:break-word;"><?= htmlspecialchars($gen['output_data']) ?></pre>
        </div>
    </div>
</div>

<div id="toast-container" class="toast-container"></div>
<script src="assets/js/app.js"></script>
<script>
function copyToClipboard() {
    const text = document.getElementById('output-text').textContent;
    const btn = document.getElementById('copy-btn');
    navigator.clipboard.writeText(text).then(() => {
        btn.innerHTML = '✓ Copied!';
        btn.style.color = '#22c55e';
        btn.style.borderColor = '#22c55e';
        setTimeout(() => { 
            btn.innerHTML = '📋 Copy Text'; 
            btn.style.color = ''; 
            btn.style.borderColor = ''; 
        }, 2000);
        Toast.success('Copied to clipboard!');
    });
}
</script>
</body>
</html>