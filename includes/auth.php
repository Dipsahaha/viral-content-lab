<?php
require_once __DIR__ . '/db.php';

class Auth {

    public static function register(string $fullName, string $email, string $password): array {
        $existing = DB::fetch('SELECT id FROM users WHERE email = ?', [$email]);
        if ($existing) {
            return ['success' => false, 'error' => 'An account with this email already exists.'];
        }

        if (strlen($password) < 6) {
            return ['success' => false, 'error' => 'Password must be at least 6 characters.'];
        }

        $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => BCRYPT_COST]);
        $userId = DB::insert(
            'INSERT INTO users (full_name, email, password_hash, created_at) VALUES (?, ?, ?, NOW())',
            [trim($fullName), strtolower(trim($email)), $hash]
        );

        $user = DB::fetch('SELECT id, full_name, email, plan, generation_count, brand_profile FROM users WHERE id = ?', [$userId]);
        self::setSession($user);

        return ['success' => true, 'user' => $user];
    }

    public static function login(string $email, string $password): array {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';

        DB::execute('DELETE FROM login_attempts WHERE attempt_time < DATE_SUB(NOW(), INTERVAL 15 MINUTE)');

        $attempts = DB::fetch('SELECT COUNT(*) as cnt FROM login_attempts WHERE ip_address = ?', [$ip]);
        if (($attempts['cnt'] ?? 0) >= 5) {
            return ['success' => false, 'error' => 'Too many login attempts. Please try again in 15 minutes.'];
        }

        $user = DB::fetch('SELECT * FROM users WHERE email = ?', [strtolower(trim($email))]);

        if (!$user || !password_verify($password, $user['password_hash'])) {
            DB::insert('INSERT INTO login_attempts (ip_address, attempt_time) VALUES (?, NOW())', [$ip]);
            return ['success' => false, 'error' => 'Invalid email or password.'];
        }

        DB::execute('DELETE FROM login_attempts WHERE ip_address = ?', [$ip]);
        DB::execute('UPDATE users SET last_login = NOW() WHERE id = ?', [$user['id']]);

        $safeUser = [
            'id'               => $user['id'],
            'full_name'        => $user['full_name'],
            'email'            => $user['email'],
            'plan'             => $user['plan'],
            'generation_count' => $user['generation_count'],
            'brand_profile'    => $user['brand_profile'],
        ];
        self::setSession($safeUser);

        return ['success' => true, 'user' => $safeUser];
    }

    public static function logout(): void {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params['path'], $params['domain'],
                $params['secure'], $params['httponly']
            );
        }
        session_destroy();
    }

    public static function check(): bool {
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }

    public static function requireAuth(): void {
        if (!self::check()) {
            if (self::isAjax()) {
                http_response_code(401);
                echo json_encode(['success' => false, 'error' => 'Not authenticated. Please login.']);
                exit;
            }
            header('Location: ' . APP_URL . '/login.php');
            exit;
        }
        
        // INSTANT UPGRADE FIX: This forces the session to sync with the database on every action
        self::refreshUser();
    }

    public static function user(): ?array {
        if (!self::check()) return null;
        return [
            'id'               => $_SESSION['user_id'],
            'full_name'        => $_SESSION['full_name'],
            'email'            => $_SESSION['email'],
            'plan'             => $_SESSION['plan'] ?? 'free',
            'generation_count' => $_SESSION['generation_count'] ?? 0,
            'brand_profile'    => $_SESSION['brand_profile'] ?? '',
        ];
    }

    public static function refreshUser(): void {
        if (!self::check()) return;
        $user = DB::fetch(
            'SELECT id, full_name, email, plan, generation_count, brand_profile FROM users WHERE id = ?',
            [$_SESSION['user_id']]
        );
        if ($user) self::setSession($user);
    }

    public static function checkDailyLimit(): bool {
        if (!self::check()) return false;
        
        if ($_SESSION['plan'] !== 'free') {
            return true;
        }

        $count = DB::fetch(
            'SELECT COUNT(*) as cnt FROM generations WHERE user_id = ? AND DATE(created_at) = CURDATE()',
            [$_SESSION['user_id']]
        );
        return ($count['cnt'] ?? 0) < FREE_DAILY_LIMIT;
    }

    private static function setSession(array $user): void {
        $_SESSION['user_id']          = $user['id'];
        $_SESSION['full_name']        = $user['full_name'];
        $_SESSION['email']            = $user['email'];
        $_SESSION['plan']             = $user['plan'] ?? 'free';
        $_SESSION['generation_count'] = $user['generation_count'] ?? 0;
        $_SESSION['brand_profile']    = $user['brand_profile'] ?? '';
    }

    private static function isAjax(): bool {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }
}