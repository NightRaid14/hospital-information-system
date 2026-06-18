<?php
require_once ROOT . '/models/BaseModel.php';

class Room extends BaseModel {
    protected string $table      = 'rooms';
    protected string $primaryKey = 'room_id';

    public function findAll(): array {
        $stmt = $this->db->prepare(
            "SELECT r.*
             FROM rooms r
             WHERE r.is_active = 1
             ORDER BY r.floor ASC, r.room_number ASC"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findAllIncludingInactive(): array {
        $stmt = $this->db->prepare(
            "SELECT r.*,
                    d.full_name AS doctor_name
             FROM rooms r
             LEFT JOIN doctors d ON r.doctor_id = d.id AND d.is_deleted = 0
             ORDER BY r.floor ASC, r.room_number ASC"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare(
            "SELECT r.*, d.full_name AS doctor_name
             FROM rooms r
             LEFT JOIN doctors d ON r.doctor_id = d.id
             WHERE r.room_id = ? LIMIT 1"
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Get today's schedule for all rooms.
     * Returns array keyed by room_number → array of schedule slots.
     */
    public function getTodayScheduleByRoom(): array {
        $today = date('l'); // e.g. "Monday"
        $stmt  = $this->db->prepare(
            "SELECT ds.room_number, ds.slot_type, ds.start_time, ds.end_time, ds.description,
                    d.full_name  AS doctor_name,
                    d.id         AS doctor_id,
                    s.name       AS specialty_name,
                    s.color      AS specialty_color
             FROM doctor_schedules ds
             LEFT JOIN doctors     d ON ds.doctor_id   = d.id AND d.is_deleted = 0
             LEFT JOIN specialties s ON d.specialty_id = s.id
             WHERE ds.day_of_week = ?
               AND ds.room_number IS NOT NULL
             ORDER BY ds.room_number ASC, ds.start_time ASC"
        );
        $stmt->execute([$today]);
        $rows = $stmt->fetchAll();

        $byRoom = [];
        foreach ($rows as $row) {
            $byRoom[$row['room_number']][] = $row;
        }
        return $byRoom;
    }

    public function create(array $d): bool {
        $stmt = $this->db->prepare(
            "INSERT INTO rooms (room_number, room_type, floor, is_active, is_under_maintenance, secretary_name, secretary_contact)
             VALUES (?, 'Clinic', ?, 1, 0, ?, ?)"
        );
        return $stmt->execute([
            $d['room_number'],
            $d['floor'] ?: 3,
            $d['secretary_name']    ?: null,
            $d['secretary_contact'] ?: null,
        ]);
    }

    public function update(int $id, array $d): bool {
        $stmt = $this->db->prepare(
            "UPDATE rooms SET room_number=?, floor=?, is_active=?, secretary_name=?, secretary_contact=?
             WHERE room_id=?"
        );
        return $stmt->execute([
            $d['room_number'],
            $d['floor'] ?: 3,
            isset($d['is_active']) ? (int)$d['is_active'] : 1,
            $d['secretary_name']    ?: null,
            $d['secretary_contact'] ?: null,
            $id,
        ]);
    }

    public function assignDoctor(int $roomId, int $doctorId): bool {
        $room = $this->findById($roomId);
        if (!$room) return false;

        $this->db->prepare(
            "UPDATE rooms SET doctor_id = NULL WHERE doctor_id = ?"
        )->execute([$doctorId]);

        $this->db->prepare(
            "UPDATE doctors SET room_number = NULL WHERE room_number = ? AND is_deleted = 0"
        )->execute([$room['room_number']]);

        $this->db->prepare(
            "UPDATE rooms SET doctor_id = ? WHERE room_id = ?"
        )->execute([$doctorId, $roomId]);

        $this->db->prepare(
            "UPDATE doctors SET room_number = ? WHERE id = ? AND is_deleted = 0"
        )->execute([$room['room_number'], $doctorId]);

        return true;
    }

    public function unassignDoctor(int $roomId): bool {
        $room = $this->findById($roomId);
        if (!$room) return false;

        $doctorId = $room['doctor_id'] ?? null;

        $this->db->prepare(
            "UPDATE rooms SET doctor_id = NULL WHERE room_id = ?"
        )->execute([$roomId]);

        if ($doctorId) {
            $this->db->prepare(
                "UPDATE doctors SET room_number = NULL WHERE id = ? AND is_deleted = 0"
            )->execute([$doctorId]);
        }

        return true;
    }

    public function syncFromDoctorProfile(int $doctorId, ?string $newRoomNumber, ?string $oldRoomNumber): void {
        if ($oldRoomNumber !== null && $oldRoomNumber !== '') {
            $this->db->prepare(
                "UPDATE rooms SET doctor_id = NULL WHERE room_number = ? AND doctor_id = ?"
            )->execute([$oldRoomNumber, $doctorId]);
        }

        $this->db->prepare(
            "UPDATE rooms SET doctor_id = NULL WHERE doctor_id = ?"
        )->execute([$doctorId]);

        if ($newRoomNumber !== null && $newRoomNumber !== '') {
            $this->db->prepare(
                "UPDATE doctors SET room_number = NULL WHERE room_number = ? AND id != ? AND is_deleted = 0"
            )->execute([$newRoomNumber, $doctorId]);

            $this->db->prepare(
                "UPDATE rooms SET doctor_id = ? WHERE room_number = ? AND is_active = 1"
            )->execute([$doctorId, $newRoomNumber]);
        }
    }

    public function getDoctorRoom(int $doctorId): ?array {
        $stmt = $this->db->prepare(
            "SELECT * FROM rooms WHERE doctor_id = ? LIMIT 1"
        );
        $stmt->execute([$doctorId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function toggleActive(int $id): bool {
        $stmt = $this->db->prepare(
            "UPDATE rooms SET is_active = NOT is_active WHERE room_id = ?"
        );
        return $stmt->execute([$id]);
    }

    public function clearScheduleRoomReferences(string $roomNumber): void {
        $this->db->prepare(
            "UPDATE doctor_schedules SET room_number = NULL WHERE room_number = ?"
        )->execute([$roomNumber]);
    }

    public function roomNumberExists(string $roomNumber, ?int $excludeId = null): bool {
        $sql    = "SELECT COUNT(*) FROM rooms WHERE room_number = ?";
        $params = [$roomNumber];
        if ($excludeId !== null) {
            $sql     .= " AND room_id != ?";
            $params[] = $excludeId;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function countByStatus(): array {
        $today = date('l');
        $stmt  = $this->db->prepare(
            "SELECT
                COUNT(*)  AS total,
                SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) AS active_rooms,
                (SELECT COUNT(DISTINCT room_number) FROM doctor_schedules
                 WHERE day_of_week = ? AND room_number IS NOT NULL
                   AND slot_type NOT IN ('No-Clinic','Leave','Cancel-Clinic')) AS occupied,
                (SELECT COUNT(*) FROM doctor_schedules
                 WHERE day_of_week = ? AND room_number IS NOT NULL
                   AND slot_type = 'Cancel-Clinic') AS cancelled
             FROM rooms"
        );
        $stmt->execute([$today, $today]);
        $row = $stmt->fetch();
        $occupied = (int)($row['occupied'] ?? 0);
        $total    = (int)($row['active_rooms'] ?? 0);
        return [
            'total'       => (int)($row['total'] ?? 0),
            'available'   => max(0, $total - $occupied),
            'occupied'    => $occupied,
            'cancelled'   => (int)($row['cancelled'] ?? 0),
            'maintenance' => 0,
        ];
    }
}