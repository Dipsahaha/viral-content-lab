<?php
require_once dirname(__DIR__) . '/includes/auth.php';
header('Content-Type: application/json');
Auth::logout();
echo json_encode(['success' => true, 'message' => 'Logged out successfully.']);