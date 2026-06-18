<?php
require_once ROOT . '/models/BaseModel.php';

class Doctor extends BaseModel {
    protected string $table       = 'doctors';
    protected bool   $hasIsDeleted = true;   // ← table has is_deleted column

    public function findAll(): array {
        $stmt = $this->db->prepare(
            "SELECT d.*, s.name AS specialty_name, s.color AS specialty_color
             FROM doctors d
             LEFT JOIN specialties s ON d.specialty_id = s.id
             WHERE d.is_deleted = 0
             ORDER BY d.full_name ASC"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare(
            "SELECT d.*, s.name AS specialty_name, s.color AS specialty_color
             FROM doctors d
             LEFT JOIN specialties s ON d.specialty_id = s.id
             WHERE d.id = ? AND d.is_deleted = 0 LIMIT 1"
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $d): bool {
        // email is NOT NULL in DB — fall back to a placeholder if left blank
        $email = ($d['email'] !== '' && $d['email'] !== null)
            ? $d['email']
            : ('doctor_' . uniqid() . '@placeholder.local');

        $stmt = $this->db->prepare(
            'INSERT INTO doctors (full_name, specialty_id, subspecialty, email, phone, room_number, status)
             VALUES (?,?,?,?,?,?,?)'
        );
        return $stmt->execute([
            $d['full_name'],
            $d['specialty_id'],
            $d['subspecialty'] ?: null,
            $email,
            $d['phone']       ?: null,
            $d['room_number'] ?: null,
            $d['status'],
        ]);
    }

    public function update(int $id, array $d): bool {
        // Keep existing email if field left blank on edit
        if ($d['email'] === '' || $d['email'] === null) {
            $stmt = $this->db->prepare(
                'UPDATE doctors SET full_name=?, specialty_id=?, subspecialty=?, phone=?,
                 room_number=?, status=? WHERE id=?'
            );
            return $stmt->execute([
                $d['full_name'], $d['specialty_id'],
                $d['subspecialty'] ?: null,
                $d['phone']        ?: null,
                $d['room_number']  ?: null,
                $d['status'], $id,
            ]);
        }

        $stmt = $this->db->prepare(
            'UPDATE doctors SET full_name=?, specialty_id=?, subspecialty=?, email=?, phone=?,
             room_number=?, status=? WHERE id=?'
        );
        return $stmt->execute([
            $d['full_name'], $d['specialty_id'],
            $d['subspecialty'] ?: null,
            $d['email'],
            $d['phone']       ?: null,
            $d['room_number'] ?: null,
            $d['status'], $id,
        ]);
    }

    public function countAvailable(): int {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM doctors WHERE status = 'Available' AND is_deleted = 0"
        );
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    public function countAll(string $extra = ''): int {
        $sql = 'SELECT COUNT(*) FROM doctors WHERE is_deleted = 0';
        if ($extra) $sql .= ' AND ' . $extra;
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    public function search(string $q): array {
        $like = "%{$q}%";
        $stmt = $this->db->prepare(
            "SELECT d.*, s.name AS specialty_name, s.color AS specialty_color
             FROM doctors d
             LEFT JOIN specialties s ON d.specialty_id = s.id
             WHERE d.is_deleted = 0
               AND (d.full_name LIKE ? OR s.name LIKE ? OR d.status LIKE ? OR d.room_number LIKE ?)
             ORDER BY d.full_name ASC"
        );
        $stmt->execute([$like, $like, $like, $like]);
        return $stmt->fetchAll();
    }

    public function isAvailable(int $doctorId, string $admDate, string $disDate, ?int $excludeId = null): bool {
        $sql = "SELECT COUNT(*) FROM admissions
                WHERE doctor_id = ?
                  AND status = 'Active'
                  AND is_deleted = 0
                  AND admission_date < ?
                  AND expected_discharge_date > ?";
        $params = [$doctorId, $disDate, $admDate];
        if ($excludeId !== null) {
            $sql     .= ' AND id != ?';
            $params[] = $excludeId;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn() === 0;
    }

    public function findBySpecialty(int $specialtyId): array {
        $stmt = $this->db->prepare(
            "SELECT d.*, s.name AS specialty_name, s.color AS specialty_color
             FROM doctors d
             LEFT JOIN specialties s ON d.specialty_id = s.id
             WHERE d.is_deleted = 0 AND d.specialty_id = ?
             ORDER BY d.full_name ASC"
        );
        $stmt->execute([$specialtyId]);
        return $stmt->fetchAll();
    }

    public function searchWithSpecialty(string $q, int $specialtyId): array {
        $like = "%{$q}%";
        $stmt = $this->db->prepare(
            "SELECT d.*, s.name AS specialty_name, s.color AS specialty_color
             FROM doctors d
             LEFT JOIN specialties s ON d.specialty_id = s.id
             WHERE d.is_deleted = 0
               AND d.specialty_id = ?
               AND (d.full_name LIKE ? OR d.subspecialty LIKE ? OR d.status LIKE ? OR d.room_number LIKE ?)
             ORDER BY d.full_name ASC"
        );
        $stmt->execute([$specialtyId, $like, $like, $like, $like]);
        return $stmt->fetchAll();
    }
}