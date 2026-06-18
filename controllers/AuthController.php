<?php
require_once ROOT . '/models/User.php';

class AuthController {
    private User $userModel;

    private const MAX_ATTEMPTS    = 5;
    private const LOCKOUT_SECONDS = 900;

    public function __construct() {
        $this->userModel = new User();
    }

    private function getClientIp(): string {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR']
            ?? $_SERVER['REMOTE_ADDR']
            ?? 'unknown';
        return trim(explode(',', $ip)[0]);
    }

    private function countRecentAttempts(string $ip): int {
        try {
            $db   = Database::getInstance()->getConnection();
            $stmt = $db->prepare(
                "SELECT COUNT(*) FROM login_attempts
                 WHERE ip_address = ?
                   AND attempted_at >= DATE_SUB(NOW(), INTERVAL ? SECOND)"
            );
            $stmt->execute([$ip, self::LOCKOUT_SECONDS]);
            return (int) $stmt->fetchColumn();
        } catch (Exception $e) {
            error_log('Rate limit check error: ' . $e->getMessage());
            return 0;
        }
    }

    private function getSecondsUntilUnlock(string $ip): int {
        try {
            $db   = Database::getInstance()->getConnection();
            $stmt = $db->prepare(
                "SELECT attempted_at FROM login_attempts
                 WHERE ip_address = ?
                 ORDER BY attempted_at ASC
                 LIMIT 1 OFFSET " . (self::MAX_ATTEMPTS - 1)
            );
            $stmt->execute([$ip]);
            $row = $stmt->fetch();
            if (!$row) return 0;
            $unlockAt = strtotime($row['attempted_at']) + self::LOCKOUT_SECONDS;
            return max(0, $unlockAt - time());
        } catch (Exception $e) {
            error_log('Unlock time error: ' . $e->getMessage());
            return 0;
        }
    }

    private function recordAttempt(string $ip, string $username): void {
        try {
            $db   = Database::getInstance()->getConnection();
            $stmt = $db->prepare(
                "INSERT INTO login_attempts (ip_address, username, attempted_at)
                 VALUES (?, ?, NOW())"
            );
            $stmt->execute([$ip, $username]);
        } catch (Exception $e) {
            error_log('Record attempt error: ' . $e->getMessage());
        }
    }

    private function clearAttempts(string $ip): void {
        try {
            $db   = Database::getInstance()->getConnection();
            $stmt = $db->prepare(
                "DELETE FROM login_attempts WHERE ip_address = ?"
            );
            $stmt->execute([$ip]);
        } catch (Exception $e) {
            error_log('Clear attempts error: ' . $e->getMessage());
        }
    }

    private function purgeOldAttempts(): void {
        try {
            $db   = Database::getInstance()->getConnection();
            $stmt = $db->prepare(
                "DELETE FROM login_attempts
                 WHERE attempted_at < DATE_SUB(NOW(), INTERVAL ? SECOND)"
            );
            $stmt->execute([self::LOCKOUT_SECONDS]);
        } catch (Exception $e) {
            error_log('Purge attempts error: ' . $e->getMessage());
        }
    }

    public function login(): void {
        if (!empty($_SESSION['user_id'])) {
            redirect(BASE_URL . '/index.php');
        }

        $this->purgeOldAttempts();

        $ip           = $this->getClientIp();
        $attempts     = $this->countRecentAttempts($ip);
        $isLocked     = $attempts >= self::MAX_ATTEMPTS;
        $secondsLeft  = $isLocked ? $this->getSecondsUntilUnlock($ip) : 0;
        $attemptsLeft = max(0, self::MAX_ATTEMPTS - $attempts);
        $error        = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($isLocked) {
                $error = "Too many failed attempts. Please wait {$this->formatCountdown($secondsLeft)}.";
                require ROOT . '/views/auth/login.php';
                return;
            }

            verifyCsrf();

            $username = trim($_POST['username'] ?? '');
            $password = trim($_POST['password'] ?? '');

            if ($username === '' || $password === '') {
                $error = 'Username and password are required.';
            } else {
                $user = $this->userModel->findByUsername($username);

                if ($user && password_verify($password, $user['password'])) {
                    // ✅ Success
                    $this->clearAttempts($ip);
                    session_regenerate_id(true);
                    $_SESSION['user_id']       = $user['id'];
                    $_SESSION['username']      = $user['username'];
                    $_SESSION['fullname']      = $user['full_name'];
                    $_SESSION['role']          = $user['role'];
                    $_SESSION['last_activity'] = time();
                    $this->userModel->recordLogin((int)$user['id'], $ip);
                    logActivity((int)$user['id'], 'LOGIN',
                        "User {$user['username']} logged in from {$ip}.");
                    redirect(BASE_URL . '/index.php');
                } else {
                    // ❌ Failed
                    $this->recordAttempt($ip, $username);
                    $attempts     = $this->countRecentAttempts($ip);
                    $isLocked     = $attempts >= self::MAX_ATTEMPTS;
                    $secondsLeft  = $isLocked ? self::LOCKOUT_SECONDS : 0;
                    $attemptsLeft = max(0, self::MAX_ATTEMPTS - $attempts);

                    if ($isLocked) {
                        logActivity(0, 'LOGIN_LOCKED',
                            "IP {$ip} locked out after {$attempts} failed attempts.");
                        $error = "Too many failed attempts. Please wait {$this->formatCountdown($secondsLeft)}.";
                    } else {
                        $error = "Invalid username or password. "
                               . "{$attemptsLeft} attempt"
                               . ($attemptsLeft === 1 ? '' : 's')
                               . " remaining before lockout.";
                    }
                }
            }
        }

        require ROOT . '/views/auth/login.php';
    }

    public function logout(): void {
        if (!empty($_SESSION['user_id'])) {
            $ip = $this->getClientIp();
            logActivity((int)$_SESSION['user_id'], 'LOGOUT',
                "User {$_SESSION['username']} logged out from {$ip}.");
        }
        session_unset();
        session_destroy();
        redirect(BASE_URL . '/login.php');
    }

    public function getFullName(): void {
        header('Content-Type: application/json');
        $username = trim($_POST['username'] ?? '');
        if ($username === '') {
            echo json_encode(['full_name' => null]);
            return;
        }
        $user = $this->userModel->findByUsername($username);
        echo json_encode([
            'full_name' => $user ? $user['full_name'] : null,
        ]);
    }

    private function formatCountdown(int $seconds): string {
        if ($seconds <= 0) return '0 seconds';
        $m = intdiv($seconds, 60);
        $s = $seconds % 60;
        if ($m > 0 && $s > 0) return "{$m}m {$s}s";
        if ($m > 0)            return "{$m} minute" . ($m === 1 ? '' : 's');
        return "{$seconds} second" . ($seconds === 1 ? '' : 's');
    }
}