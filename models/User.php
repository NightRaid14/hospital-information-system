<?php
require_once ROOT . '/models/BaseModel.php';

class User extends BaseModel {
    protected string $table = 'users';

    public function findByUsername(string $username): ?array {
        $stmt = $this->db->prepare(
            "SELECT * FROM users WHERE username = ? AND status = 'active' LIMIT 1"
        );
        $stmt->execute([$username]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare(
            "SELECT id, username, full_name, role, status, created_at,
                    updated_at, last_login_at, last_login_ip
             FROM users WHERE id = ? LIMIT 1"
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findAll(): array {
        $stmt = $this->db->prepare(
            "SELECT id, username, full_name, role, status,
                    created_at, updated_at, last_login_at, last_login_ip
             FROM users
             ORDER BY id DESC"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function usernameExists(string $username, ?int $excludeId = null): bool {
        $sql    = "SELECT COUNT(*) FROM users WHERE username = ?";
        $params = [$username];
        if ($excludeId !== null) {
            $sql    .= " AND id != ?";
            $params[] = $excludeId;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function create(array $d): bool {
        $stmt = $this->db->prepare(
            "INSERT INTO users (username, password, full_name, role, status)
             VALUES (?, ?, ?, ?, 'active')"
        );
        return $stmt->execute([
            $d['username'],
            password_hash($d['password'], PASSWORD_DEFAULT),
            $d['full_name'],
            $d['role'] ?? 'staff',
        ]);
    }

    public function update(int $id, array $d): bool {
        $stmt = $this->db->prepare(
            "UPDATE users
             SET full_name = ?, role = ?, status = ?, updated_at = NOW()
             WHERE id = ?"
        );
        return $stmt->execute([
            $d['full_name'],
            $d['role'],
            $d['status'],
            $id,
        ]);
    }

    public function updatePassword(int $id, string $newPassword): bool {
        $stmt = $this->db->prepare(
            "UPDATE users SET password = ?, updated_at = NOW() WHERE id = ?"
        );
        return $stmt->execute([
            password_hash($newPassword, PASSWORD_DEFAULT),
            $id,
        ]);
    }

    public function updateStatus(int $id, string $status): bool {
        $stmt = $this->db->prepare(
            "UPDATE users SET status = ?, updated_at = NOW() WHERE id = ?"
        );
        return $stmt->execute([$status, $id]);
    }

    public function recordLogin(int $id, string $ip): bool {
        $stmt = $this->db->prepare(
            "UPDATE users
             SET last_login_at = NOW(), last_login_ip = ?
             WHERE id = ?"
        );
        return $stmt->execute([$ip, $id]);
    }

    public function countAll(string $extra = ''): int {
        $sql = "SELECT COUNT(*) FROM users WHERE 1=1";
        if ($extra) $sql .= ' AND ' . $extra;
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }

    public function verifyPassword(int $id, string $password): bool {
        $stmt = $this->db->prepare(
            "SELECT password FROM users WHERE id = ? LIMIT 1"
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row && password_verify($password, $row['password']);
    }
}