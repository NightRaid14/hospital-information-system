<?php
require_once ROOT . '/models/BaseModel.php';

class Specialty extends BaseModel {
    protected string $table       = 'specialties';
    protected bool   $hasIsDeleted = true;   // ← table has is_deleted column

    public function findAll(): array {
        // Only show non-deleted specialties
        $stmt = $this->db->prepare(
            'SELECT * FROM specialties WHERE is_deleted = 0 ORDER BY name ASC'
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare(
            'SELECT * FROM specialties WHERE id = ? AND is_deleted = 0 LIMIT 1'
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $d): bool {
        $stmt = $this->db->prepare(
            'INSERT INTO specialties (name, color) VALUES (?,?)'
        );
        return $stmt->execute([$d['name'], $d['color']]);
    }

    public function update(int $id, array $d): bool {
        $stmt = $this->db->prepare(
            'UPDATE specialties SET name=?, color=? WHERE id=?'
        );
        return $stmt->execute([$d['name'], $d['color'], $id]);
    }

    /**
     * Soft-delete: marks is_deleted = 1 and sets deleted_at.
     * Returns false if any active doctors are still assigned to this specialty.
     */
    public function delete(int $id): bool {
        $check = $this->db->prepare(
            'SELECT COUNT(*) FROM doctors WHERE specialty_id = ? AND is_deleted = 0'
        );
        $check->execute([$id]);
        if ((int) $check->fetchColumn() > 0) {
            return false;   // Cannot delete — doctors still assigned
        }

        $stmt = $this->db->prepare(
            'UPDATE specialties SET is_deleted = 1, deleted_at = NOW() WHERE id = ?'
        );
        return $stmt->execute([$id]);
    }
}