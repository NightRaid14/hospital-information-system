<?php
require_once ROOT . '/models/Room.php';
require_once ROOT . '/models/Doctor.php';
require_once ROOT . '/models/DoctorSchedule.php';

class RoomController {
    private Room   $model;
    private Doctor $doctorModel;

    public function __construct() {
        $this->model       = new Room();
        $this->doctorModel = new Doctor();
    }

    public function index(): void {
        requireLogin();
        $rooms          = $this->model->findAll();
        $stats          = $this->model->countByStatus();
        $doctors        = $this->doctorModel->findAll();
        $todaySchedule  = $this->model->getTodayScheduleByRoom();

        $byFloor = [];
        foreach ($rooms as $room) {
            $byFloor[$room['floor']][] = $room;
        }
        ksort($byFloor);

        require ROOT . '/views/rooms/index.php';
    }

    public function manage(): void {
        requireLogin();
        $rooms = $this->model->findAllIncludingInactive();
        $stats = $this->model->countByStatus();
        require ROOT . '/views/rooms/manage.php';
    }

    public function add(): void {
        requireLogin();
        $errors = [];
        $old    = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verifyCsrf();
            $old  = $_POST;
            $data = [
                'room_number'       => trim($_POST['room_number'] ?? ''),
                'floor'             => (int)($_POST['floor'] ?? 3),
                'secretary_name'    => trim($_POST['secretary_name'] ?? '') ?: null,
                'secretary_contact' => trim($_POST['secretary_contact'] ?? '') ?: null,
            ];

            if ($data['room_number'] === '')
                $errors[] = 'Room number is required.';
            if ($data['floor'] < 1)
                $errors[] = 'Floor must be at least 1.';
            if (empty($errors) && $this->model->roomNumberExists($data['room_number']))
                $errors[] = "Room number '{$data['room_number']}' already exists.";

            if (empty($errors)) {
                if ($this->model->create($data)) {
                    logActivity((int)$_SESSION['user_id'], 'ADD_ROOM',
                        "Added clinic room {$data['room_number']}");
                    flashMessage('success', "Room {$data['room_number']} added successfully.");
                    redirect(url('rooms', 'manage'));
                } else {
                    $errors[] = 'Failed to add room.';
                }
            }
        }
        require ROOT . '/views/rooms/add.php';
    }

    public function edit(): void {
        requireLogin();
        $id   = (int)($_GET['id'] ?? 0);
        $room = $this->model->findById($id);

        if (!$room) {
            flashMessage('danger', 'Room not found.');
            redirect(url('rooms', 'manage'));
        }

        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verifyCsrf();
            $data = [
                'room_number'       => trim($_POST['room_number'] ?? ''),
                'floor'             => (int)($_POST['floor'] ?? 3),
                'is_active'         => isset($_POST['is_active']) ? 1 : 0,
                'secretary_name'    => trim($_POST['secretary_name'] ?? '') ?: null,
                'secretary_contact' => trim($_POST['secretary_contact'] ?? '') ?: null,
            ];

            if (!isAdmin()) {
                $data['is_active'] = $room['is_active'];
            }

            if ($data['room_number'] === '')
                $errors[] = 'Room number is required.';
            if ($data['floor'] < 1)
                $errors[] = 'Floor must be at least 1.';
            if (empty($errors) && $this->model->roomNumberExists($data['room_number'], $id))
                $errors[] = "Room number '{$data['room_number']}' already exists.";

            if (empty($errors)) {
                if ($this->model->update($id, $data)) {
                    logActivity((int)$_SESSION['user_id'], 'EDIT_ROOM',
                        "Updated clinic room {$data['room_number']}");
                    flashMessage('success', 'Room updated successfully.');
                    redirect(url('rooms', 'manage'));
                } else {
                    $errors[] = 'Failed to update room.';
                }
            }
        }
        require ROOT . '/views/rooms/edit.php';
    }

    public function delete(): void {
        requireLogin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verifyCsrf();
            $id   = (int)($_POST['id'] ?? 0);
            $room = $this->model->findById($id);

            if (!$room) {
                flashMessage('danger', 'Room not found.');
                redirect(url('rooms', 'manage'));
            }

            // Clear doctor assignment before deleting
            if (!empty($room['doctor_id'])) {
                $this->model->unassignDoctor($id);
            }

            // Clear schedule room references via Room model method
            $this->model->clearScheduleRoomReferences($room['room_number']);

            if ($this->model->hardDelete($id)) {
                logActivity((int)$_SESSION['user_id'], 'DELETE_ROOM',
                    "Deleted clinic room {$room['room_number']}");
                flashMessage('success', "Room {$room['room_number']} deleted.");
            } else {
                flashMessage('danger', 'Could not delete room.');
            }
        }
        redirect(url('rooms', 'manage'));
    }

    public function assign(): void {
        requireLogin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verifyCsrf();
            $roomId   = (int)($_POST['room_id']   ?? 0);
            $doctorId = (int)($_POST['doctor_id'] ?? 0);

            $room   = $this->model->findById($roomId);
            $doctor = $this->doctorModel->findById($doctorId);

            if (!$room || !$doctor) {
                flashMessage('danger', 'Room or doctor not found.');
                redirect(url('rooms'));
            }

            if ($this->model->assignDoctor($roomId, $doctorId)) {
                logActivity((int)$_SESSION['user_id'], 'ROOM_ASSIGN',
                    "Assigned Dr. {$doctor['full_name']} to Room {$room['room_number']}");
                flashMessage('success',
                    "Dr. {$doctor['full_name']} assigned to Room {$room['room_number']}.");
            } else {
                flashMessage('danger', 'Failed to assign doctor to room.');
            }
        }
        redirect(url('rooms'));
    }

    public function unassign(): void {
        requireLogin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verifyCsrf();
            $roomId = (int)($_POST['room_id'] ?? 0);
            $room   = $this->model->findById($roomId);

            if (!$room) {
                flashMessage('danger', 'Room not found.');
                redirect(url('rooms'));
            }

            if ($this->model->unassignDoctor($roomId)) {
                logActivity((int)$_SESSION['user_id'], 'ROOM_UNASSIGN',
                    "Cleared doctor from Room {$room['room_number']}");
                flashMessage('success', "Room {$room['room_number']} is now available.");
            } else {
                flashMessage('danger', 'Failed to clear room.');
            }
        }
        redirect(url('rooms'));
    }

    public function toggleStatus(): void {
        requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verifyCsrf();
            $id   = (int)($_POST['id'] ?? 0);
            $room = $this->model->findById($id);
            if ($id > 0 && $room && $this->model->toggleActive($id)) {
                $status = $room['is_active'] ? 'deactivated' : 'activated';
                logActivity((int)$_SESSION['user_id'], 'TOGGLE_ROOM',
                    "Room {$room['room_number']} {$status}");
                flashMessage('success', "Room {$room['room_number']} {$status}.");
            } else {
                flashMessage('danger', 'Could not update room status.');
            }
        }
        redirect(url('rooms', 'manage'));
    }
}