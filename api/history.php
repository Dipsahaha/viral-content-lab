<?php
require_once dirname(__DIR__) . '/includes/auth.php';

header('Content-Type: application/json');
Auth::requireAuth();

$user   = Auth::user();
$userId = $user['id'];

// Handle GET requests (Fetching history)
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $page     = max(1, (int)($_GET['page']     ?? 1));
    $limit    = min(50, max(5, (int)($_GET['limit'] ?? 20)));
    $filter   = $_GET['filter'] ?? 'all';
    $offset   = ($page - 1) * $limit;

    $where  = 'WHERE user_id = ?';
    $params = [$userId];

    if ($filter === 'favorites') {
        $where .= ' AND is_favorite = 1';
    }

    $total = DB::fetch("SELECT COUNT(*) as cnt FROM generations {$where}", $params);
    
    // We now select the full `output_data` so the frontend can generate PDFs from it
    $rows  = DB::fetchAll(
        "SELECT id, tool_type, input_data, LEFT(output_data, 200) as preview, output_data, tokens_used, created_at, is_favorite, share_id
         FROM generations {$where}
         ORDER BY created_at DESC
         LIMIT {$limit} OFFSET {$offset}",
        $params
    );

    foreach ($rows as &$row) {
        $row['input_data'] = json_decode($row['input_data'], true);
    }

    echo json_encode([
        'success' => true,
        'history' => $rows,
        'total'   => (int)($total['cnt'] ?? 0),
        'page'    => $page,
        'pages'   => ceil(($total['cnt'] ?? 0) / $limit),
    ]);
} 
// Handle POST requests (Toggle Favorite, Generate Share Link)
elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $action = $data['action'] ?? '';
    $id = (int)($data['id'] ?? 0);

    if (!$id) {
        echo json_encode(['success' => false, 'error' => 'ID required']);
        exit;
    }

    if ($action === 'toggle_favorite') {
        $current = DB::fetch('SELECT is_favorite FROM generations WHERE id = ? AND user_id = ?', [$id, $userId]);
        if ($current) {
            $newVal = $current['is_favorite'] ? 0 : 1;
            DB::execute('UPDATE generations SET is_favorite = ? WHERE id = ?', [$newVal, $id]);
            echo json_encode(['success' => true, 'is_favorite' => $newVal]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Not found']);
        }
        exit;
    }

    if ($action === 'generate_share') {
        $current = DB::fetch('SELECT share_id FROM generations WHERE id = ? AND user_id = ?', [$id, $userId]);
        if ($current) {
            $shareId = $current['share_id'];
            if (!$shareId) {
                // Generate a random 12 char ID
                $shareId = bin2hex(random_bytes(6));
                DB::execute('UPDATE generations SET share_id = ? WHERE id = ?', [$shareId, $id]);
            }
            echo json_encode(['success' => true, 'share_url' => APP_URL . '/share.php?id=' . $shareId]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Not found']);
        }
        exit;
    }

    echo json_encode(['success' => false, 'error' => 'Invalid action']);
} 
else {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
}