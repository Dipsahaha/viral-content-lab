<?php
// ============================================================
//  Viral Content Lab — Central Configuration (Production + ENV)
// ============================================================

// ── Native .env Parser (No Composer Required) ────────────────
$envFile = __DIR__ . '/.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue; // Skip comments
        list($name, $value) = explode('=', $line, 2);
        $name = trim($name);
        $value = trim($value, " \t\n\r\0\x0B\"'"); // Remove quotes and spaces
        if (!array_key_exists($name, $_SERVER) && !array_key_exists($name, $_ENV)) {
            putenv(sprintf('%s=%s', $name, $value));
            $_ENV[$name] = $value;
            $_SERVER[$name] = $value;
        }
    }
}

// ── Database ─────────────────────────────────────────────────
define('DB_HOST', $_ENV['DB_HOST'] ?? 'localhost');
define('DB_NAME', $_ENV['DB_NAME'] ?? 'vcl_db');
define('DB_USER', $_ENV['DB_USER'] ?? 'root');
define('DB_PASS', $_ENV['DB_PASS'] ?? '');
define('DB_CHARSET', 'utf8mb4');

// ── Groq AI API ──────────────────────────────────────────────
define('GROQ_API_KEY', $_ENV['GROQ_API_KEY'] ?? '');
define('GROQ_MODEL',   'llama-3.3-70b-versatile');
define('GROQ_API_URL', 'https://api.groq.com/openai/v1/chat/completions');

// ── App Settings ─────────────────────────────────────────────
define('APP_NAME',    'Viral Content Lab');
define('APP_URL',     $_ENV['APP_URL'] ?? 'http://localhost/VCL'); 
define('APP_VERSION', '1.0.0');

// ── Security ─────────────────────────────────────────────────
define('SESSION_NAME',   'vcl_session');
define('SESSION_EXPIRE', 86400 * 7);   
define('BCRYPT_COST',    12);
define('FREE_DAILY_LIMIT', 30);   

// ── Error display ────────────────────────────────────────────
define('DEBUG_MODE', filter_var($_ENV['DEBUG_MODE'] ?? false, FILTER_VALIDATE_BOOLEAN));

// ─────────────────────────────────────────────────────────────
// System Initialization
// ─────────────────────────────────────────────────────────────
if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

ini_set('session.name', SESSION_NAME);
ini_set('session.gc_maxlifetime', SESSION_EXPIRE);
ini_set('session.cookie_httponly', 1);
ini_set('session.use_strict_mode', 1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set('UTC');