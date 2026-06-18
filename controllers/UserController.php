<?php
require_once ROOT . '/models/User.php';

class UserController {
    private User $model;

    public function __construct() {
        $this->model = new User();
    }

    // ── List all users ───────────────────────────────────────
    public function index(): void {
        requireAdmin();
        $users = $this->model->findAll();
        require ROOT . '/views/users/index.php';
    }

    // ── Add new user ─────────────────────────────────────────
    public function add(): void {
        requireAdmin();
        $errors = [];
        $old    = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verifyCsrf();
            $old  = $_POST;
            $data = [
                'username'  => trim($_POST['username']  ?? ''),
                'full_name' => trim($_POST['full_name'] ?? ''),
                'password'  => $_POST['password']       ?? '',
                'password2' => $_POST['password2']      ?? '',
                'role'      => trim($_POST['role']      ?? 'staff'),
            ];

            // Validate
            if ($data['username'] === '')
                $errors[] = 'Username is required.';
            elseif (!preg_match('/^[a-zA-Z0-9_]{3,30}$/', $data['username']))
                $errors[] = 'Username must be 3–30 characters, letters/numbers/underscores only.';
            elseif ($this->model->usernameExists($data['username']))
                $errors[] = 'Username is already taken.';

            if ($data['full_name'] === '')
                $errors[] = 'Full name is required.';

            if (strlen($data['password']) < 8)
                $errors[] = 'Password must be at least 8 characters.';
            elseif (!preg_match('/[A-Z]/', $data['password']))
                $errors[] = 'Password must contain at least one uppercase letter.';
            elseif (!preg_match('/[0-9]/', $data['password']))
                $errors[] = 'Password must contain at least one number.';
            elseif ($data['password'] !== $data['password2'])
                $errors[] = 'Passwords do not match.';

            if (!in_array($data['role'], ['admin', 'staff']))
                $errors[] = 'Invalid role selected.';

            if (empty($errors)) {
                if ($this->model->create($data)) {
                    logActivity(
                        (int)$_SESSION['user_id'],
                        'ADD_USER',
                        "Created user: {$data['username']} ({$data['role']})"
                    );
                    flashMessage('success', "User '{$data['username']}' created successfully.");
                    redirect(url('users'));
                } else {
                    $errors[] = 'Failed to create user. Please try again.';
                }
            }
        }
        require ROOT . '/views/users/add.php';
    }

    // ── Edit user ────────────────────────────────────────────
    public function edit(): void {
        requireAdmin();
        $id   = (int)($_GET['id'] ?? 0);
        $user = $this->model->findById($id);

        if (!$user) {
            flashMessage('danger', 'User not found.');
            redirect(url('users'));
        }

        // Prevent editing your own role/status to avoid lockout
        $isSelf = ((int)$_SESSION['user_id'] === $id);
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verifyCsrf();
            $action = trim($_POST['action'] ?? 'profile');

            // ── Update profile ───────────────────────────────
            if ($action === 'profile') {
                $data = [
                    'full_name' => trim($_POST['full_name'] ?? ''),
                    'role'      => trim($_POST['role']      ?? $user['role']),
                    'status'    => trim($_POST['status']    ?? $user['status']),
                ];

                if ($data['full_name'] === '')
                    $errors[] = 'Full name is required.';

                if (!in_array($data['role'], ['admin', 'staff']))
                    $errors[] = 'Invalid role.';

                if (!in_array($data['status'], ['active', 'inactive']))
                    $errors[] = 'Invalid status.';

                // Prevent self-demotion or self-deactivation
                if ($isSelf && $data['role'] !== 'admin')
                    $errors[] = 'You cannot change your own role.';
                if ($isSelf && $data['status'] !== 'active')
                    $errors[] = 'You cannot deactivate your own account.';

                if (empty($errors)) {
                    if ($this->model->update($id, $data)) {
                        logActivity(
                            (int)$_SESSION['user_id'],
                            'EDIT_USER',
                            "Updated profile for user ID:{$id} ({$user['username']})"
                        );
                        flashMessage('success', 'User profile updated successfully.');
                        redirect(url('users', ['action' => 'edit', 'id' => $id]));
                    } else {
                        $errors[] = 'Failed to update profile.';
                    }
                }
            }

            // ── Change password ──────────────────────────────
            if ($action === 'password') {
                $newPass  = $_POST['new_password']     ?? '';
                $confirm  = $_POST['confirm_password'] ?? '';
                $current  = $_POST['current_password'] ?? '';

                // If changing own password, require current password
                if ($isSelf && !$this->model->verifyPassword($id, $current))
                    $errors[] = 'Current password is incorrect.';

                if (strlen($newPass) < 8)
                    $errors[] = 'New password must be at least 8 characters.';
                elseif (!preg_match('/[A-Z]/', $newPass))
                    $errors[] = 'New password must contain at least one uppercase letter.';
                elseif (!preg_match('/[0-9]/', $newPass))
                    $errors[] = 'New password must contain at least one number.';
                elseif ($newPass !== $confirm)
                    $errors[] = 'Passwords do not match.';

                if (empty($errors)) {
                    if ($this->model->updatePassword($id, $newPass)) {
                        logActivity(
                            (int)$_SESSION['user_id'],
                            'CHANGE_PASSWORD',
                            "Password changed for user ID:{$id} ({$user['username']})"
                        );
                        flashMessage('success', 'Password updated successfully.');
                        redirect(url('users', ['action' => 'edit', 'id' => $id]));
                    } else {
                        $errors[] = 'Failed to update password.';
                    }
                }
            }

            // Refresh user data after update
            $user = $this->model->findById($id);
        }

        require ROOT . '/views/users/edit.php';
    }

    // ── Toggle active/inactive ───────────────────────────────
    public function toggleStatus(): void {
        requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verifyCsrf();
            $id     = (int)($_POST['id']     ?? 0);
            $status = trim($_POST['status']  ?? '');

            // Cannot deactivate yourself
            if ($id === (int)$_SESSION['user_id']) {
                flashMessage('warning', 'You cannot change your own status.');
                redirect(url('users'));
            }

            if ($id > 0 && in_array($status, ['active', 'inactive'])) {
                if ($this->model->updateStatus($id, $status)) {
                    $user = $this->model->findById($id);
                    $label = $status === 'active' ? 'Activated' : 'Deactivated';
                    logActivity(
                        (int)$_SESSION['user_id'],
                        'TOGGLE_USER_STATUS',
                        "{$label} user ID:{$id} ({$user['username']})"
                    );
                    flashMessage('success', "User {$label} successfully.");
                } else {
                    flashMessage('danger', 'Failed to update user status.');
                }
            }
        }
        redirect(url('users'));
    }
}