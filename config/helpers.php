<?php
// ============================================================
// Helper Functions
// ============================================================

// ── Session Timeout ─────────────────────────────────────────
// Automatically logs out inactive users after SESSION_TIMEOUT seconds
// (default: 900 = 15 minutes). Set in .env.
$sessionTimeout = (int)($_ENV['SESSION_TIMEOUT'] ?? 900);

if (!empty($_SESSION['user_id'])) {
    if (isset($_SESSION['last_activity'])) {
        if ((time() - $_SESSION['last_activity']) > $sessionTimeout) {
            // Session expired — destroy and redirect to login
            $expiredUsername = $_SESSION['username'] ?? 'unknown';
            session_unset();
            session_destroy();
            session_start();
            session_regenerate_id(true);
            flashMessage('warning', 'Your session expired due to inactivity. Please log in again.');
            redirect((defined('BASE_URL') ? BASE_URL : '') . '/login.php');
        }
    }
    $_SESSION['last_activity'] = time();
}

// ── Output Escaping ──────────────────────────────────────────
function e(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

function sanitize(string $data): string {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

// ── Redirect ─────────────────────────────────────────────────
function redirect(string $url): void {
    header('Location: ' . $url);
    exit;
}

// ── Auth Checks ──────────────────────────────────────────────
function isAdmin(): bool {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function requireLogin(): void {
    if (empty($_SESSION['user_id'])) {
        redirect(BASE_URL . '/login.php');
    }
    // ── Refresh session data from DB on every request ──────────
    // This ensures that ANY edit made by admin or staff is instantly
    // reflected across ALL logged-in accounts without requiring re-login.
    static $sessionRefreshed = false;
    if (!$sessionRefreshed) {
        $sessionRefreshed = true;
        try {
            require_once ROOT . '/models/User.php';
            $userModel = new User();
            $fresh = $userModel->findById((int)$_SESSION['user_id']);
            if ($fresh) {
                // Update session with latest DB values
                $_SESSION['fullname'] = $fresh['full_name'];
                $_SESSION['role']     = $fresh['role'];
                $_SESSION['username'] = $fresh['username'];
            } else {
                // User was deleted — force logout
                session_unset();
                session_destroy();
                redirect(BASE_URL . '/login.php');
            }
        } catch (Exception $e) {
            // Silently skip on DB error — don't break the page
        }
    }
}

function requireAdmin(): void {
    requireLogin();
    if (!isAdmin()) {
        flashMessage('warning', 'Admin access required.');
        redirect(BASE_URL . '/index.php?page=dashboard');
    }
}

// ── Flash Messages ───────────────────────────────────────────
function flashMessage(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

// ── UI Helpers ───────────────────────────────────────────────
function statusBadge(string $status): string {
    $map = [
        'Active'      => 'status-active',
        'Admitted'    => 'status-active',
        'Available'   => 'status-available',
        'Discharged'  => 'status-discharged',
        'Transferred' => 'status-transferred',
        'Cancelled'   => 'status-cancelled',
        'On Leave'    => 'status-on-leave',
        'In Surgery'  => 'status-in-surgery',
    ];
    $class = $map[$status] ?? 'status-discharged';
    return '<span class="status-badge ' . $class . '">' . e($status) . '</span>';
}

function formatDate(?string $date): string {
    if (!$date) return '—';
    return date('M d, Y', strtotime($date));
}

function formatTime(?string $time): string {
    if (!$time) return '—';
    return date('h:i A', strtotime($time));
}

function calcAge(?string $birthdate): string {
    if (!$birthdate) return '—';
    return (string) date_diff(date_create($birthdate), date_create('today'))->y;
}

// ── URL Builder ──────────────────────────────────────────────
function url(string $page = 'dashboard', $actionOrParams = []): string {
    $params = [];
    if (is_string($actionOrParams) && $actionOrParams !== '') {
        $params = ['action' => $actionOrParams];
    } elseif (is_array($actionOrParams)) {
        $params = $actionOrParams;
    }
    $query = array_merge(['page' => $page], $params);
    return BASE_URL . '/index.php?' . http_build_query($query);
}

// ── Activity Logger ──────────────────────────────────────────
function logActivity(int $userId, string $action, string $description): void {
    try {
        $db   = Database::getInstance()->getConnection();
        $ip   = $_SERVER['HTTP_X_FORWARDED_FOR']
                ?? $_SERVER['REMOTE_ADDR']
                ?? 'unknown';
        // Only take first IP if multiple (proxy chain)
        $ip   = trim(explode(',', $ip)[0]);
        $stmt = $db->prepare(
            'INSERT INTO activity_logs (user_id, action, description, ip_address)
             VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$userId, $action, $description, $ip]);
    } catch (Exception $e) {
        error_log('Log error: ' . $e->getMessage());
    }
}

// ── CSRF Protection ──────────────────────────────────────────
function csrfToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrf(): void {
    $token     = $_POST['csrf_token']      ?? '';
    $sessToken = $_SESSION['csrf_token']   ?? '';
    if ($token === '' || !hash_equals($sessToken, $token)) {
        flashMessage('danger', 'Invalid request token. Please try again.');
        redirect(BASE_URL . '/index.php');
    }
}