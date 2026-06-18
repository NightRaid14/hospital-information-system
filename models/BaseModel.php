<?php
require_once ROOT . '/config/database.php';

abstract class BaseModel {
    protected PDO    $db;
    protected string $table    = '';

    // Override in subclasses whose PK is not 'id' (e.g. activity_logs uses log_id)
    protected string $primaryKey = 'id';

    // Override to true in subclasses whose table has an is_deleted column
    protected bool $hasIsDeleted = false;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare(
            "SELECT * FROM `{$this->table}` WHERE `{$this->primaryKey}` = ? LIMIT 1"
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function hardDelete(int $id): bool {
        $stmt = $this->db->prepare(
            "DELETE FROM `{$this->table}` WHERE `{$this->primaryKey}` = ?"
        );
        return $stmt->execute([$id]);
    }

    /**
     * Soft-delete: sets deleted_at AND is_deleted (if the table has it).
     */
    public function softDelete(int $id): bool {
        if ($this->hasIsDeleted) {
            $stmt = $this->db->prepare(
                "UPDATE `{$this->table}`
                 SET deleted_at = NOW(), is_deleted = 1
                 WHERE `{$this->primaryKey}` = ?"
            );
        } else {
            $stmt = $this->db->prepare(
                "UPDATE `{$this->table}`
                 SET deleted_at = NOW()
                 WHERE `{$this->primaryKey}` = ?"
            );
        }
        return $stmt->execute([$id]);
    }

    public function countAll(string $extra = ''): int {
        $sql = "SELECT COUNT(*) FROM `{$this->table}` WHERE deleted_at IS NULL";
        if ($extra) $sql .= ' AND ' . $extra;
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    public function getLastId(): int {
        return (int) $this->db->lastInsertId();
    }
}