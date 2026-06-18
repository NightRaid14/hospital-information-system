<?php
function loadEnv(string $path): void {
    if (!file_exists($path)) {
        die('Missing .env file.');
    }
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) continue;
        if (!str_contains($line, '=')) continue;
        [$key, $value] = explode('=', $line, 2);
        $key   = trim($key);
        $value = trim(trim($value), '"\'');
        if (!array_key_exists($key, $_ENV)) {
            $_ENV[$key] = $value;
            putenv("{$key}={$value}");
        }
    }
}

loadEnv(dirname(__DIR__) . '/.env');

$dbHost    = $_ENV['DB_HOST'] ?? 'localhost';
$dbName    = $_ENV['DB_NAME'] ?? '';
$dbUser    = $_ENV['DB_USER'] ?? '';
$dbPass    = $_ENV['DB_PASS'] ?? '';
$dbCharset = 'utf8mb4';

class Database {
    private static ?Database $instance = null;
    private PDO $pdo;

    private function __construct() {
        global $dbHost, $dbName, $dbUser, $dbPass, $dbCharset;
        $dsn = "mysql:host={$dbHost};dbname={$dbName};charset={$dbCharset}";
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::ATTR_TIMEOUT            => 5,
        ];
        try {
            $this->pdo = new PDO($dsn, $dbUser, $dbPass, $options);
        } catch (PDOException $e) {
            error_log('DB Connection Error: ' . $e->getMessage());
            die('Database connection failed. Please contact the administrator.');
        }
    }

    public static function getInstance(): self {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection(): PDO {
        return $this->pdo;
    }

    private function __clone() {}
    public function __wakeup(): void {
        throw new \Exception('Cannot unserialize singleton.');
    }
}