<?php
require_once ROOT . '/models/Specialty.php';

class SpecialtyController {
    private Specialty $model;

    public function __construct() {
        $this->model = new Specialty();
    }

    public function index(): void {
        requireLogin();
        $specialties = $this->model->findAll();
        require ROOT . '/views/specialties/index.php';
    }

    public function add(): void {
        requireAdmin();
        $errors = [];
        $old    = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verifyCsrf();
            $old  = $_POST;
            $data = [
                'name'  => trim($_POST['name']  ?? ''),
                'color' => trim($_POST['color'] ?? '#4CAF50'),
            ];
            if ($data['name'] === '') $errors[] = 'Specialty name is required.';
            if (!preg_match('/^#[0-9A-Fa-f]{6}$/', $data['color'])) {
                $data['color'] = '#4CAF50';
            }
            if (empty($errors)) {
                if ($this->model->create($data)) {
                    logActivity((int)$_SESSION['user_id'], 'ADD_SPECIALTY', "Added specialty: {$data['name']}");
                    flashMessage('success', 'Specialty added.');
                    redirect(url('specialties'));
                } else {
                    $errors[] = 'Failed to add specialty.';
                }
            }
        }
        require ROOT . '/views/specialties/add.php';
    }

    public function edit(): void {
        requireAdmin();
        $id        = (int)($_GET['id'] ?? 0);
        $specialty = $this->model->findById($id);
        if (!$specialty) {
            flashMessage('danger', 'Specialty not found.');
            redirect(url('specialties'));
        }
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verifyCsrf();
            $data = [
                'name'  => trim($_POST['name']  ?? ''),
                'color' => trim($_POST['color'] ?? '#4CAF50'),
            ];
            if ($data['name'] === '') $errors[] = 'Specialty name is required.';
            if (!preg_match('/^#[0-9A-Fa-f]{6}$/', $data['color'])) {
                $data['color'] = '#4CAF50';
            }
            if (empty($errors)) {
                if ($this->model->update($id, $data)) {
                    logActivity((int)$_SESSION['user_id'], 'EDIT_SPECIALTY', "Updated specialty ID:{$id}");
                    flashMessage('success', 'Specialty updated.');
                    redirect(url('specialties'));
                } else {
                    $errors[] = 'Failed to update specialty.';
                }
            }
        }
        require ROOT . '/views/specialties/edit.php';
    }

    public function delete(): void {
        requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verifyCsrf();
            $id = (int)($_POST['id'] ?? 0);
            if ($id > 0) {
                if ($this->model->delete($id)) {
                    logActivity((int)$_SESSION['user_id'], 'DELETE_SPECIALTY', "Deleted specialty ID:{$id}");
                    flashMessage('success', 'Specialty deleted.');
                } else {
                    flashMessage('danger', 'Cannot delete: specialty is assigned to doctors.');
                }
            }
        }
        redirect(url('specialties'));
    }
}
