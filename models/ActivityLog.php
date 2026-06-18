<?php
require_once ROOT . '/models/BaseModel.php';

class ActivityLog extends BaseModel {
    protected string $table      = 'activity_logs';
    protected string $primaryKey = 'log_id';   // ← real PK in DB (not 'id')

    public function getRecent(int $limit = 20): array {
        $stmt = $this->db->prepare(
            "SELECT al.*, u.username, u.full_name
             FROM activity_logs al
             LEFT JOIN users u ON al.user_id = u.id
             ORDER BY al.created_at DESC
             LIMIT ?"
        );
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findAll(): array {
        return $this->getRecent(200);
    }
}