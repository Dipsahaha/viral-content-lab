<?php
require_once dirname(__DIR__) . '/includes/auth.php';
header('Content-Type: application/json');
Auth::requireAuth();

$userId = Auth::user()['id'];
$plan   = Auth::user()['plan'];

$total   = DB::fetch('SELECT COUNT(*) as cnt FROM generations WHERE user_id = ?', [$userId]);
$week    = DB::fetch('SELECT COUNT(*) as cnt FROM generations WHERE user_id = ? AND created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)', [$userId]);
$month   = DB::fetch('SELECT COUNT(*) as cnt FROM generations WHERE user_id = ? AND created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)', [$userId]);
$today   = DB::fetch('SELECT COUNT(*) as cnt FROM generations WHERE user_id = ? AND DATE(created_at) = CURDATE()', [$userId]);
$byTool  = DB::fetchAll('SELECT tool_type, COUNT(*) as cnt FROM generations WHERE user_id = ? GROUP BY tool_type', [$userId]);

$toolMap = [];
foreach ($byTool as $row) {
    $toolMap[$row['tool_type']] = (int)$row['cnt'];
}

$remaining = ($plan === 'free') 
    ? max(0, FREE_DAILY_LIMIT - (int)($today['cnt'] ?? 0)) 
    : 'Unlimited';

echo json_encode([
    'success'   => true,
    'total'     => (int)($total['cnt']   ?? 0),
    'thisWeek'  => (int)($week['cnt']    ?? 0),
    'thisMonth' => (int)($month['cnt']   ?? 0),
    'today'     => (int)($today['cnt']   ?? 0),
    'remaining' => $remaining,
    'byTool'    => $toolMap,
]);