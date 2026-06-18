<?php
require_once ROOT . '/models/BaseModel.php';

class DoctorSchedule extends BaseModel {
    protected string $table = 'doctor_schedules';

    const DAYS = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];

    const SLOT_TYPES = [
        'Regular',
        'No-Clinic',
        'Cut-Off',
        'Cancel-Clinic',
        'By-Appointment',
        'Leave',
    ];

    // Labels shown in forms
    const SLOT_LABELS = [
        'Regular'        => 'Regular Clinic',
        'No-Clinic'      => 'No Clinic',
        'Cut-Off'        => 'Cut-Off',
        'Cancel-Clinic'  => 'Cancel Clinic',
        'By-Appointment' => 'By Appointment Only',
        'Leave'          => 'Doctor on Leave',
    ];

    public function findByDoctor(int $doctorId): array {
        $stmt = $this->db->prepare(
            "SELECT * FROM doctor_schedules
             WHERE doctor_id = ?
             ORDER BY FIELD(day_of_week,
               'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'
             ), start_time ASC"
        );
        $stmt->execute([$doctorId]);
        return $stmt->fetchAll();
    }

    public function findAll(): array {
        $stmt = $this->db->prepare(
            "SELECT ds.*, d.full_name AS doctor_name, d.id AS doctor_id,
                    s.name AS specialty_name, s.color AS specialty_color
             FROM doctor_schedules ds
             LEFT JOIN doctors     d ON ds.doctor_id   = d.id
             LEFT JOIN specialties s ON d.specialty_id = s.id
             WHERE d.deleted_at IS NULL
             ORDER BY FIELD(ds.day_of_week,
               'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'
             ), ds.start_time ASC"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare(
            "SELECT * FROM doctor_schedules WHERE schedule_id = ? LIMIT 1"
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $d): bool {
        $slotType = in_array($d['slot_type'] ?? '', self::SLOT_TYPES)
            ? $d['slot_type'] : 'Regular';

        $noTime = in_array($slotType, ['No-Clinic', 'Leave']);
        $startTime = $noTime ? '00:00:00' : ($d['start_time'] ?? '00:00:00');
        $endTime   = $noTime ? '00:00:00' : ($d['end_time']   ?? '00:00:00');

        $roomNumber  = $d['room_number'] ?? null;
        $description = isset($d['description']) && trim($d['description']) !== ''
            ? trim($d['description']) : null;
        $stmt = $this->db->prepare(
            "INSERT INTO doctor_schedules (doctor_id, slot_type, room_number, day_of_week, start_time, end_time, description)
             VALUES (?,?,?,?,?,?,?)"
        );
        return $stmt->execute([
            $d['doctor_id'], $slotType, $roomNumber, $d['day_of_week'],
            $startTime, $endTime, $description,
        ]);
    }

    public function update(int $id, array $d): bool {
        $slotType = in_array($d['slot_type'] ?? '', self::SLOT_TYPES)
            ? $d['slot_type'] : 'Regular';

        $noTime = in_array($slotType, ['No-Clinic', 'Leave']);
        $startTime = $noTime ? '00:00:00' : ($d['start_time'] ?? '00:00:00');
        $endTime   = $noTime ? '00:00:00' : ($d['end_time']   ?? '00:00:00');

        $roomNumber  = isset($d['room_number']) && $d['room_number'] !== '' ? $d['room_number'] : null;
        $description = isset($d['description']) && trim($d['description']) !== ''
            ? trim($d['description']) : null;

        $stmt = $this->db->prepare(
            "UPDATE doctor_schedules
             SET slot_type=?, room_number=?, day_of_week=?, start_time=?, end_time=?, description=?
             WHERE schedule_id=?"
        );
        return $stmt->execute([
            $slotType, $roomNumber, $d['day_of_week'], $startTime, $endTime, $description, $id,
        ]);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare(
            "DELETE FROM doctor_schedules WHERE schedule_id=?"
        );
        return $stmt->execute([$id]);
    }

    public function hasConflict(int $doctorId, string $day, string $start, string $end, ?int $excludeId = null): bool {
        $sql = "SELECT COUNT(*) FROM doctor_schedules
                WHERE doctor_id = ? AND day_of_week = ?
                  AND slot_type = 'Regular'
                  AND start_time < ? AND end_time > ?";
        $params = [$doctorId, $day, $end, $start];
        if ($excludeId !== null) {
            $sql     .= " AND schedule_id != ?";
            $params[] = $excludeId;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function getWeeklyGrid(): array {
        $all  = $this->findAll();
        $grid = [];
        foreach (self::DAYS as $day) $grid[$day] = [];
        foreach ($all as $row) $grid[$row['day_of_week']][] = $row;
        return $grid;
    }

    /**
     * Returns an array keyed by doctor_id => [slot_type, ...] for a given day.
     * Used by the Slot Type filter on the Doctors list page.
     */
    public function getSlotTypesByDoctorForDay(string $day): array {
        $stmt = $this->db->prepare(
            "SELECT doctor_id, slot_type FROM doctor_schedules WHERE day_of_week = ?"
        );
        $stmt->execute([$day]);
        $rows = $stmt->fetchAll();
        $result = [];
        foreach ($rows as $row) {
            $did = (int)$row['doctor_id'];
            if (!isset($result[$did])) $result[$did] = [];
            if (!in_array($row['slot_type'], $result[$did])) {
                $result[$did][] = $row['slot_type'];
            }
        }
        return $result;
    }

    /**
     * Returns display color info for a schedule slot.
     * Ophthalmology / Urology / ENT / GS → Yellow
     * By-Appointment → Light Pink
     */
    public static function getSlotColors(string $slotType, string $specialtyName): array {
        switch ($slotType) {
            case 'No-Clinic':
                return ['bg' => '#757575', 'border' => '#424242', 'text' => '#ffffff', 'label' => 'NO CLINIC'];
            case 'Cut-Off':
                return ['bg' => '#E65100', 'border' => '#BF360C', 'text' => '#ffffff', 'label' => 'CUT-OFF'];
            case 'Cancel-Clinic':
                return ['bg' => '#C62828', 'border' => '#7f0000', 'text' => '#ffffff', 'label' => 'CANCEL CLINIC'];
            case 'By-Appointment':
                return ['bg' => '#F8BBD0', 'border' => '#F06292', 'text' => '#880E4F', 'label' => 'BY APPT'];
            case 'Leave':
                return ['bg' => '#6A1B9A', 'border' => '#4a148c', 'text' => '#ffffff', 'label' => 'ON LEAVE'];
        }

        // Regular slot — color by specialty name
        $name = strtolower($specialtyName);

        if (str_contains($name, 'internal medicine') || $name === 'internal medicine' || str_contains($name, 'internal')) {
            return ['bg' => '#1565C0', 'border' => '#0D47A1', 'text' => '#ffffff', 'label' => 'IM'];
        }
        if (str_contains($name, 'general surgery') || str_contains($name, 'gen. surgery') || str_contains($name, 'gen surgery')) {
            return ['bg' => '#F9A825', 'border' => '#F57F17', 'text' => '#1a0a00', 'label' => 'GS'];
        }
        if (str_contains($name, 'surgery') || str_contains($name, 'surgeon')) {
            return ['bg' => '#F9A825', 'border' => '#F57F17', 'text' => '#1a0a00', 'label' => 'GS'];
        }
        if (str_contains($name, 'pediatric') || str_contains($name, 'pedia') || str_contains($name, 'peds')) {
            return ['bg' => '#2E7D32', 'border' => '#1b5e20', 'text' => '#ffffff', 'label' => 'PEDIA'];
        }
        if (str_contains($name, 'obstetric') || str_contains($name, 'ob-gyne') ||
            str_contains($name, 'ob gyne') || str_contains($name, 'gynecology') ||
            str_contains($name, 'gyne')) {
            return ['bg' => '#880E4F', 'border' => '#560027', 'text' => '#ffffff', 'label' => 'OB-GYNE'];
        }
        // ── YELLOW group: Ophthalmology, Urology, ENT ──
        if (str_contains($name, 'ophthal') || str_contains($name, 'ophthalmol') || str_contains($name, 'eye')) {
            return ['bg' => '#F9A825', 'border' => '#F57F17', 'text' => '#1a0a00', 'label' => 'OPTHA'];
        }
        if (str_contains($name, 'urology') || str_contains($name, 'urolog')) {
            return ['bg' => '#F9A825', 'border' => '#F57F17', 'text' => '#1a0a00', 'label' => 'UROLOGY'];
        }
        if (str_contains($name, 'otorhinolar') || str_contains($name, 'ear, nose') ||
            str_contains($name, 'ear nose') || ($name === 'ent') || str_contains($name, 'ent /') ||
            str_contains($name, '/ ent') || str_contains($name, 'ent/')) {
            return ['bg' => '#F9A825', 'border' => '#F57F17', 'text' => '#1a0a00', 'label' => 'ENT'];
        }
        // ── Other specialties ──
        if (str_contains($name, 'neurology') || str_contains($name, 'neuro')) {
            return ['bg' => '#6A1B9A', 'border' => '#4a148c', 'text' => '#ffffff', 'label' => 'NEURO'];
        }
        if (str_contains($name, 'cardio')) {
            return ['bg' => '#B71C1C', 'border' => '#7f0000', 'text' => '#ffffff', 'label' => 'CARDIO'];
        }
        if (str_contains($name, 'ortho')) {
            return ['bg' => '#E65100', 'border' => '#BF360C', 'text' => '#ffffff', 'label' => 'ORTHO'];
        }
        if (str_contains($name, 'derma')) {
            return ['bg' => '#00838F', 'border' => '#006064', 'text' => '#ffffff', 'label' => 'DERMA'];
        }
        if (str_contains($name, 'pulmo') || str_contains($name, 'pulmonary')) {
            return ['bg' => '#01579B', 'border' => '#003c6b', 'text' => '#ffffff', 'label' => 'PULMO'];
        }
        if (str_contains($name, 'gastro')) {
            return ['bg' => '#4E342E', 'border' => '#3e2723', 'text' => '#ffffff', 'label' => 'GASTRO'];
        }
        if (str_contains($name, 'rehab') || str_contains($name, 'physical med')) {
            return ['bg' => '#00695C', 'border' => '#004d40', 'text' => '#ffffff', 'label' => 'REHAB'];
        }
        if (str_contains($name, 'psychiatry') || str_contains($name, 'psych')) {
            return ['bg' => '#37474F', 'border' => '#263238', 'text' => '#ffffff', 'label' => 'PSYCH'];
        }

        // Fallback
        $words  = array_filter(explode(' ', trim($specialtyName)));
        $abbrev = implode('', array_map(fn($w) => strtoupper(substr($w, 0, 1)), array_slice(array_values($words), 0, 3)));
        return ['bg' => '#455A64', 'border' => '#263238', 'text' => '#ffffff', 'label' => $abbrev ?: 'REG'];
    }
}