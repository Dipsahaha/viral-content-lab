<?php
require_once dirname(__DIR__) . '/includes/auth.php';
require_once dirname(__DIR__) . '/includes/groq.php';

Auth::requireAuth();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit;
}

if (!Auth::checkDailyLimit()) {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false,
        'error'   => 'Daily generation limit reached (' . FREE_DAILY_LIMIT . '/day on free plan). Upgrade or try again tomorrow.'
    ]);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
if (!$data) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'error' => 'Invalid JSON body.']);
    exit;
}

$tool = $data['tool'] ?? '';
unset($data['tool']);

$validTools = ['viral-ideas', 'hook-generator', 'script-generator', 'thumbnail-ideas', 'viral-score', 'short-form', 'seo-optimizer'];
if (!in_array($tool, $validTools)) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'error' => 'Unknown tool: ' . $tool]);
    exit;
}

$requiredFields = [
    'viral-ideas'      => ['niche', 'platform'],
    'hook-generator'   => ['topic'],
    'script-generator' => ['topic'],
    'thumbnail-ideas'  => ['title'],
    'seo-optimizer'    => ['title', 'platform'],
    'viral-score'      => ['content'],
    'short-form'       => ['topic'],
];

foreach ($requiredFields[$tool] as $field) {
    if (empty($data[$field])) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'error' => "Field '{$field}' is required."]);
        exit;
    }
}

// Set headers for Streaming
header('Content-Type: text/event-stream');
header('Cache-Control: no-cache');
header('Connection: keep-alive');

$streamCallback = function($chunk) {
    echo "data: " . json_encode(['chunk' => $chunk]) . "\n\n";
    @ob_flush();
    @flush();
};

$methodMap = [
    'viral-ideas'      => 'viralIdeas',
    'hook-generator'   => 'hookGenerator',
    'script-generator' => 'scriptGenerator',
    'thumbnail-ideas'  => 'thumbnailIdeas',
    'seo-optimizer'    => 'seoOptimizer',
    'viral-score'      => 'viralScore',
    'short-form'       => 'shortForm',
];

$method = $methodMap[$tool];

// Execute with language support
$result = Groq::$method($data, $streamCallback);

if (!$result['success']) {
    echo "data: " . json_encode(['error' => $result['error']]) . "\n\n";
    exit;
}

echo "data: [DONE]\n\n";
@ob_flush();
@flush();

try {
    $userId = Auth::user()['id'];
    
    // 1. Save the generation to the database
    DB::insert(
        'INSERT INTO generations (user_id, tool_type, input_data, output_data, tokens_used, created_at)
         VALUES (?, ?, ?, ?, ?, NOW())',
        [
            $userId,
            $tool,
            json_encode($data),
            $result['text'],
            $result['tokens'] ?? 0,
        ]
    );
    
    // 2. InfinityFree Workaround: Manually update the user's generation count
    DB::execute('UPDATE users SET generation_count = generation_count + 1 WHERE id = ?', [$userId]);
    
} catch (Exception $e) {
    error_log('Failed to save generation: ' . $e->getMessage());
}