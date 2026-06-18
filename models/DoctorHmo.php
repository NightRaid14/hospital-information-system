<?php
require_once ROOT . '/models/BaseModel.php';

class DoctorHmo extends BaseModel {
    protected string $table = 'doctor_hmos';

    /**
     * Get all HMOs with accreditation status for a specific doctor.
     * Returns each HMO row plus an `accredited` flag (1 or 0).
     */
    public function getAllWithStatus(int $doctorId): array {
        $stmt = $this->db->prepare(
            "SELECT h.*,
                    CASE WHEN dh.id IS NOT NULL THEN 1 ELSE 0 END AS accredited,
                    dh.id AS pivot_id,
                    dh.created_at AS accredited_at
             FROM hmos h
             LEFT JOIN doctor_hmos dh
               ON dh.hmo_id = h.id AND dh.doctor_id = ?
             ORDER BY h.name ASC"
        );
        $stmt->execute([$doctorId]);
        return $stmt->fetchAll();
    }

    /**
     * Get only the accredited HMOs for a doctor.
     */
    public function getByDoctor(int $doctorId): array {
        $stmt = $this->db->prepare(
            "SELECT h.*
             FROM hmos h
             INNER JOIN doctor_hmos dh ON dh.hmo_id = h.id
             WHERE dh.doctor_id = ?
             ORDER BY h.name ASC"
        );
        $stmt->execute([$doctorId]);
        return $stmt->fetchAll();
    }

    /**
     * Count how many HMOs a doctor is accredited to.
     */
    public function countByDoctor(int $doctorId): int {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM doctor_hmos WHERE doctor_id = ?"
        );
        $stmt->execute([$doctorId]);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Total number of HMOs in the system.
     */
    public function countAll(string $extra = ''): int {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM hmos");
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    /**
     * Add an HMO accreditation for a doctor.
     */
    public function add(int $doctorId, int $hmoId): bool {
        $stmt = $this->db->prepare(
            "INSERT IGNORE INTO doctor_hmos (doctor_id, hmo_id) VALUES (?, ?)"
        );
        return $stmt->execute([$doctorId, $hmoId]);
    }

    /**
     * Remove an HMO accreditation for a doctor.
     */
    public function remove(int $doctorId, int $hmoId): bool {
        $stmt = $this->db->prepare(
            "DELETE FROM doctor_hmos WHERE doctor_id = ? AND hmo_id = ?"
        );
        return $stmt->execute([$doctorId, $hmoId]);
    }

    /**
     * Toggle: add if not present, remove if present.
     * Returns true if now accredited, false if now removed.
     */
    public function toggle(int $doctorId, int $hmoId): bool {
        $stmt = $this->db->prepare(
            "SELECT id FROM doctor_hmos WHERE doctor_id = ? AND hmo_id = ? LIMIT 1"
        );
        $stmt->execute([$doctorId, $hmoId]);
        if ($stmt->fetch()) {
            $this->remove($doctorId, $hmoId);
            return false;
        } else {
            $this->add($doctorId, $hmoId);
            return true;
        }
    }

    /**
     * Get all HMOs (master list).
     */
    public function getAllHmos(): array {
        $stmt = $this->db->prepare("SELECT * FROM hmos ORDER BY name ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Get accredited HMO IDs for a doctor as a flat array.
     */
    public function getAccreditedIds(int $doctorId): array {
        $stmt = $this->db->prepare(
            "SELECT hmo_id FROM doctor_hmos WHERE doctor_id = ?"
        );
        $stmt->execute([$doctorId]);
        return array_column($stmt->fetchAll(), 'hmo_id');
    }
}