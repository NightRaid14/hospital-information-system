<?php
require_once ROOT . '/models/Doctor.php';
require_once ROOT . '/models/Room.php';
require_once ROOT . '/models/Specialty.php';
require_once ROOT . '/models/DoctorSchedule.php';
require_once ROOT . '/models/DoctorHmo.php';

class DoctorController {
    private Doctor         $model;
    private Room           $roomModel;
    private Specialty      $specialtyModel;
    private DoctorSchedule $scheduleModel;
    private DoctorHmo      $hmoModel;

    public function __construct() {
        $this->model          = new Doctor();
        $this->roomModel      = new Room();
        $this->specialtyModel = new Specialty();
        $this->scheduleModel  = new DoctorSchedule();
        $this->hmoModel       = new DoctorHmo();
    }

    public function index(): void {
        requireLogin();
        $search            = trim($_GET['q'] ?? '');
        $selectedSpecialty = (int)($_GET['specialty_id'] ?? 0);
        $specialties       = $this->specialtyModel->findAll();

        if ($search && $selectedSpecialty) {
            $doctors = $this->model->searchWithSpecialty($search, $selectedSpecialty);
        } elseif ($selectedSpecialty) {
            $doctors = $this->model->findBySpecialty($selectedSpecialty);
        } elseif ($search) {
            $doctors = $this->model->search($search);
        } else {
            $doctors = $this->model->findAll();
        }

        // Fetch today's slot types per doctor for the Slot Type filter
        $today = date('l');
        $todaySlotsByDoctor = $this->scheduleModel->getSlotTypesByDoctorForDay($today);

        require ROOT . '/views/doctors/index.php';
    }

    public function add(): void {
        requireLogin(); // Staff and admin can add doctors
        $specialties = $this->specialtyModel->findAll();
        $errors      = [];
        $old         = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verifyCsrf();
            $old  = $_POST;
            $data = [
                'full_name'    => trim($_POST['full_name']     ?? ''),
                'specialty_id' => (int)($_POST['specialty_id'] ?? 0),
                'subspecialty' => trim($_POST['subspecialty']  ?? ''),
                'email'        => trim($_POST['email']         ?? ''),
                'phone'        => trim($_POST['phone']         ?? ''),
                'room_number'  => trim($_POST['room_number']   ?? ''),
                'status'       => $_POST['status'] ?? 'Available',
            ];
            if ($data['full_name'] === '')   $errors[] = 'Full name is required.';
            if ($data['specialty_id'] === 0) $errors[] = 'Specialty is required.';
            if (!in_array($data['status'], ['Available','On Leave','In Surgery']))
                $errors[] = 'Invalid status.';
            if (empty($errors)) {
                if ($this->model->create($data)) {
                    logActivity((int)$_SESSION['user_id'], 'ADD_DOCTOR',
                        "Added doctor: {$data['full_name']}");
                    flashMessage('success', 'Doctor added successfully.');
                    redirect(url('doctors'));
                } else {
                    $errors[] = 'Failed to add doctor.';
                }
            }
        }
        require ROOT . '/views/doctors/add.php';
    }

    public function edit(): void {
        requireLogin(); // Staff and admin can edit doctors
        $id     = (int)($_GET['id'] ?? 0);
        $doctor = $this->model->findById($id);
        if (!$doctor) {
            flashMessage('danger', 'Doctor not found.');
            redirect(url('doctors'));
        }
        $specialties = $this->specialtyModel->findAll();
        $errors      = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verifyCsrf();
            $data = [
                'full_name'    => trim($_POST['full_name']     ?? ''),
                'specialty_id' => (int)($_POST['specialty_id'] ?? 0),
                'subspecialty' => trim($_POST['subspecialty']  ?? ''),
                'email'        => trim($_POST['email']         ?? ''),
                'phone'        => trim($_POST['phone']         ?? ''),
                'room_number'  => trim($_POST['room_number']   ?? ''),
                'status'       => $_POST['status'] ?? 'Available',
            ];
            if ($data['full_name'] === '')   $errors[] = 'Full name is required.';
            if ($data['specialty_id'] === 0) $errors[] = 'Specialty is required.';
            if (empty($errors)) {
                if ($this->model->update($id, $data)) {
                    // Sync room assignment — update rooms.doctor_id to match doctors.room_number
                    $oldRoomNumber = $doctor['room_number'] ?? null;
                    $newRoomNumber = $data['room_number'] !== '' ? $data['room_number'] : null;
                    $this->roomModel->syncFromDoctorProfile($id, $newRoomNumber, $oldRoomNumber);

                    logActivity((int)$_SESSION['user_id'], 'EDIT_DOCTOR',
                        "Updated doctor ID:{$id}");
                    flashMessage('success', 'Doctor updated successfully.');
                    redirect(url('doctors'));
                } else {
                    $errors[] = 'Failed to update doctor.';
                }
            }
        }
        require ROOT . '/views/doctors/edit.php';
    }

    public function delete(): void {
        requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verifyCsrf();
            $id = (int)($_POST['id'] ?? 0);
            if ($id > 0 && $this->model->softDelete($id)) {
                logActivity((int)$_SESSION['user_id'], 'DELETE_DOCTOR',
                    "Soft-deleted doctor ID:{$id}");
                flashMessage('success', 'Doctor deleted.');
            } else {
                flashMessage('danger', 'Could not delete doctor.');
            }
        }
        redirect(url('doctors'));
    }

    public function schedule(): void {
        requireLogin();
        $id     = (int)($_GET['id'] ?? 0);
        $doctor = $this->model->findById($id);
        if (!$doctor) {
            flashMessage('danger', 'Doctor not found.');
            redirect(url('doctors'));
        }
        $schedules = $this->scheduleModel->findByDoctor($id);
        $days      = DoctorSchedule::DAYS;
        require ROOT . '/views/doctors/schedule.php';
    }

    public function addSchedule(): void {
        requireLogin();
        $doctorId = (int)($_GET['id'] ?? 0);
        $doctor   = $this->model->findById($doctorId);
        if (!$doctor) {
            flashMessage('danger', 'Doctor not found.');
            redirect(url('doctors'));
        }
        $days      = DoctorSchedule::DAYS;
        $slotTypes = DoctorSchedule::SLOT_TYPES;
        $rooms     = $this->roomModel->findAll();
        $errors    = [];
        $old       = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verifyCsrf();
            $old      = $_POST;
            $slotType = trim($_POST['slot_type'] ?? 'Regular');
            if (!in_array($slotType, $slotTypes)) $slotType = 'Regular';
            $roomNumber = trim($_POST['room_number'] ?? '');

            $data = [
                'doctor_id'   => $doctorId,
                'slot_type'   => $slotType,
                'room_number' => $roomNumber !== '' ? $roomNumber : null,
                'day_of_week' => trim($_POST['day_of_week'] ?? ''),
                'start_time'  => in_array($slotType, ['No-Clinic','Leave']) ? '00:00' : trim($_POST['start_time'] ?? ''),
                'end_time'    => in_array($slotType, ['No-Clinic','Leave']) ? '00:00' : trim($_POST['end_time']   ?? ''),
                'description' => trim($_POST['description'] ?? ''),
            ];

            if (!in_array($data['day_of_week'], $days))
                $errors[] = 'Invalid day selected.';

            $needsTime = !in_array($slotType, ['No-Clinic', 'Leave']);
            if ($needsTime) {
                if ($data['start_time'] === '') $errors[] = 'Start time is required.';
                if ($data['end_time']   === '') $errors[] = 'End time is required.';
                if (!empty($data['start_time']) && !empty($data['end_time'])
                    && $data['end_time'] <= $data['start_time'])
                    $errors[] = 'End time must be after start time.';
            }

            // Only check conflicts for Regular slots
            if ($slotType === 'Regular' && empty($errors)) {
                if ($this->scheduleModel->hasConflict(
                    $doctorId, $data['day_of_week'], $data['start_time'], $data['end_time']
                )) {
                    $errors[] = 'This schedule overlaps with an existing regular slot.';
                }
            }

            if (empty($errors)) {
                if ($this->scheduleModel->create($data)) {
                    logActivity((int)$_SESSION['user_id'], 'ADD_SCHEDULE',
                        "Added {$slotType} schedule for Dr. {$doctor['full_name']} on {$data['day_of_week']}");
                    flashMessage('success', 'Schedule slot added.');
                    redirect(url('doctors', 'schedule') . '&id=' . $doctorId);
                } else {
                    $errors[] = 'Failed to save schedule.';
                }
            }
        }
        require ROOT . '/views/doctors/add_schedule.php';
    }

    public function editSchedule(): void {
        requireLogin();
        $scheduleId = (int)($_GET['sid'] ?? 0);
        $schedule   = $this->scheduleModel->findById($scheduleId);
        if (!$schedule) {
            flashMessage('danger', 'Schedule not found.');
            redirect(url('doctors'));
        }
        $doctor    = $this->model->findById($schedule['doctor_id']);
        $days      = DoctorSchedule::DAYS;
        $slotTypes = DoctorSchedule::SLOT_TYPES;
        $rooms     = $this->roomModel->findAll();
        $errors    = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verifyCsrf();
            $slotType   = trim($_POST['slot_type'] ?? 'Regular');
            if (!in_array($slotType, $slotTypes)) $slotType = 'Regular';
            $roomNumber = trim($_POST['room_number'] ?? '');

            $data = [
                'slot_type'   => $slotType,
                'room_number' => $roomNumber !== '' ? $roomNumber : null,
                'day_of_week' => trim($_POST['day_of_week'] ?? ''),
                'start_time'  => in_array($slotType, ['No-Clinic','Leave']) ? '00:00' : trim($_POST['start_time'] ?? ''),
                'end_time'    => in_array($slotType, ['No-Clinic','Leave']) ? '00:00' : trim($_POST['end_time']   ?? ''),
                'description' => trim($_POST['description'] ?? ''),
            ];

            if (!in_array($data['day_of_week'], $days))
                $errors[] = 'Invalid day selected.';

            if ($slotType === 'Regular' || $slotType === 'Cut-Off') {
                if ($data['start_time'] === '') $errors[] = 'Start time is required.';
                if ($data['end_time']   === '') $errors[] = 'End time is required.';
                if (!empty($data['start_time']) && !empty($data['end_time'])
                    && $data['end_time'] <= $data['start_time'])
                    $errors[] = 'End time must be after start time.';
            }

            if ($slotType === 'Regular' && empty($errors)) {
                if ($this->scheduleModel->hasConflict(
                    $schedule['doctor_id'], $data['day_of_week'],
                    $data['start_time'], $data['end_time'], $scheduleId
                )) {
                    $errors[] = 'This schedule overlaps with an existing regular slot.';
                }
            }

            if (empty($errors)) {
                if ($this->scheduleModel->update($scheduleId, $data)) {
                    logActivity((int)$_SESSION['user_id'], 'EDIT_SCHEDULE',
                        "Updated schedule ID:{$scheduleId}");
                    flashMessage('success', 'Schedule updated.');
                    redirect(url('doctors', 'schedule') . '&id=' . $schedule['doctor_id']);
                } else {
                    $errors[] = 'Failed to update schedule.';
                }
            }
        }
        require ROOT . '/views/doctors/edit_schedule.php';
    }

    public function deleteSchedule(): void {
        requireLogin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verifyCsrf();
            $scheduleId = (int)($_POST['sid'] ?? 0);
            $schedule   = $this->scheduleModel->findById($scheduleId);
            if ($scheduleId > 0 && $schedule && $this->scheduleModel->delete($scheduleId)) {
                logActivity((int)$_SESSION['user_id'], 'DELETE_SCHEDULE',
                    "Deleted schedule ID:{$scheduleId}");
                flashMessage('success', 'Schedule slot removed.');
                redirect(url('doctors', 'schedule') . '&id=' . $schedule['doctor_id']);
            } else {
                flashMessage('danger', 'Could not delete schedule.');
                redirect(url('doctors'));
            }
        }
    }

    public function weeklySchedule(): void {
        requireLogin();
        $grid    = $this->scheduleModel->getWeeklyGrid();
        $days    = DoctorSchedule::DAYS;
        $doctors = $this->model->findAll();
        require ROOT . '/views/doctors/weekly_schedule.php';
    }

    public function hmo(): void {
        requireLogin();
        $id     = (int)($_GET['id'] ?? 0);
        $doctor = $this->model->findById($id);
        if (!$doctor) {
            flashMessage('danger', 'Doctor not found.');
            redirect(url('doctors'));
        }
        $hmos            = $this->hmoModel->getAllWithStatus($id);
        $totalHmos       = $this->hmoModel->countAll();
        $accredited      = array_filter($hmos, fn($h) => $h['accredited']);
        $accreditedCount = count($accredited);
        require ROOT . '/views/doctors/hmo.php';
    }

    public function toggleHmo(): void {
        requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(url('doctors'));
        }
        verifyCsrf();
        $doctorId = (int)($_POST['doctor_id'] ?? 0);
        $hmoId    = (int)($_POST['hmo_id']    ?? 0);

        if ($doctorId < 1 || $hmoId < 1) {
            if (isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Invalid request.']);
                exit;
            }
            flashMessage('danger', 'Invalid request.');
            redirect(url('doctors', 'hmo') . '&id=' . $doctorId);
        }

        $doctor = $this->model->findById($doctorId);
        if (!$doctor) {
            if (isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Doctor not found.']);
                exit;
            }
            flashMessage('danger', 'Doctor not found.');
            redirect(url('doctors'));
        }

        $nowAccredited = $this->hmoModel->toggle($doctorId, $hmoId);
        $action = $nowAccredited ? 'HMO_ACCREDIT' : 'HMO_REMOVE';
        logActivity(
            (int)$_SESSION['user_id'],
            $action,
            ($nowAccredited ? 'Added' : 'Removed') . " HMO ID:{$hmoId} for Dr. {$doctor['full_name']}"
        );

        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
            header('Content-Type: application/json');
            $count = $this->hmoModel->countByDoctor($doctorId);
            echo json_encode([
                'success'    => true,
                'accredited' => $nowAccredited,
                'count'      => $count,
            ]);
            exit;
        }

        flashMessage('success', $nowAccredited
            ? 'HMO accreditation added.'
            : 'HMO accreditation removed.');
        redirect(url('doctors', 'hmo') . '&id=' . $doctorId);
    }

    // ── Today's Clinic ───────────────────────────────────────
    public function todayClinic(): void {
        requireLogin();
        $today     = date('l'); // e.g. "Friday"
        $grid      = $this->scheduleModel->getWeeklyGrid();
        $todaySlots = $grid[$today] ?? [];
        $days      = DoctorSchedule::DAYS;
        require ROOT . '/views/doctors/today_clinic.php';
    }

    // ── Quick Toggle Status ──────────────────────────────────
    public function quickToggleStatus(): void {
        requireLogin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verifyCsrf();
            $id     = (int)($_POST['id']     ?? 0);
            $status = trim($_POST['status']  ?? '');
            $doctor = $this->model->findById($id);

            if (!$doctor) {
                flashMessage('danger', 'Doctor not found.');
                redirect(url('doctors'));
            }

            $allowed = ['Available', 'On Leave', 'In Surgery'];
            if (!in_array($status, $allowed)) {
                flashMessage('danger', 'Invalid status.');
                redirect(url('doctors'));
            }

            $data = array_merge($doctor, ['status' => $status]);
            if ($this->model->update($id, $data)) {
                logActivity((int)$_SESSION['user_id'], 'EDIT_DOCTOR',
                    "Quick status change: Dr. {$doctor['full_name']} → {$status}");
                flashMessage('success', "Dr. {$doctor['full_name']} status set to {$status}.");
            } else {
                flashMessage('danger', 'Failed to update status.');
            }
        }
        redirect(url('doctors'));
    }

    // ── Print Weekly Schedule ────────────────────────────────
    public function printSchedule(): void {
        requireLogin();
        $grid    = $this->scheduleModel->getWeeklyGrid();
        $days    = DoctorSchedule::DAYS;
        $doctors = $this->model->findAll();
        $slotsByDoctor = [];
        foreach ($grid as $day => $slots) {
            foreach ($slots as $slot) {
                $did = $slot['doctor_id'] ?? null;
                if ($did) $slotsByDoctor[(int)$did][$day][] = $slot;
            }
        }
        require ROOT . '/views/doctors/print_schedule.php';
    }

    // ── Bulk Schedule Entry ──────────────────────────────────
    public function bulkSchedule(): void {
        requireLogin();
        $id     = (int)($_GET['id'] ?? 0);
        $doctor = $this->model->findById($id);
        if (!$doctor) {
            flashMessage('danger', 'Doctor not found.');
            redirect(url('doctors'));
        }
        $days      = DoctorSchedule::DAYS;
        $slotTypes = DoctorSchedule::SLOT_TYPES;
        $rooms     = $this->roomModel->findAll();
        $errors    = [];
        $success   = 0;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verifyCsrf();
            foreach ($days as $day) {
                $slotType  = trim($_POST['slot_type'][$day]  ?? '');
                $startTime = trim($_POST['start_time'][$day] ?? '');
                $endTime   = trim($_POST['end_time'][$day]   ?? '');
                $roomNum   = trim($_POST['room_number'][$day] ?? '');

                if (empty($slotType) || $slotType === 'none') continue;
                if (!in_array($slotType, $slotTypes))          continue;

                if (!in_array($slotType, ['No-Clinic','Leave'])) {
                    if (empty($startTime) || empty($endTime)) continue;
                    if ($endTime <= $startTime) {
                        $errors[] = "{$day}: End time must be after start time.";
                        continue;
                    }
                }

                $data = [
                    'doctor_id'   => $id,
                    'slot_type'   => $slotType,
                    'room_number' => $roomNum !== '' ? $roomNum : null,
                    'day_of_week' => $day,
                    'start_time'  => in_array($slotType, ['No-Clinic','Leave']) ? '00:00' : $startTime,
                    'end_time'    => in_array($slotType, ['No-Clinic','Leave']) ? '00:00' : $endTime,
                    'description' => trim($_POST['description'][$day] ?? ''),
                ];

                if ($this->scheduleModel->create($data)) {
                    $success++;
                }
            }

            if ($success > 0) {
                logActivity((int)$_SESSION['user_id'], 'ADD_SCHEDULE',
                    "Bulk added {$success} schedule slots for Dr. {$doctor['full_name']}");
                flashMessage('success', "{$success} schedule slot(s) added for Dr. {$doctor['full_name']}.");
                redirect(url('doctors', 'schedule') . '&id=' . $id);
            } elseif (empty($errors)) {
                $errors[] = 'No slots were selected. Please fill in at least one day.';
            }
        }

        require ROOT . '/views/doctors/bulk_schedule.php';
    }

}