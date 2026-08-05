<?php
require_once dirname(__DIR__) . '/includes/auth.php';
header('Content-Type: application/json');
Auth::requireAuth();
Auth::refreshUser();
echo json_encode(['success' => true, 'user' => Auth::user()]);