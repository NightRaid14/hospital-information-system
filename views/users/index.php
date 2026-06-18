<?php if (!defined('ROOT')) { http_response_code(403); exit('Direct access not allowed.'); } ?>
<?php include ROOT . '/includes/header.php'; ?>
<?php include ROOT . '/includes/sidebar.php'; ?>
<div class="main-content">
<script>var BASE_URL='<?= BASE_URL ?>';</script>
<?php if ($flash = getFlash()): ?>
<div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show">
  <?= e($flash['message']) ?>
  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="page-header">
  <div>
    <h1 class="page-title"><i class="bi bi-shield-person-fill me-2"></i>User Accounts</h1>
    <p class="page-subtitle">Manage system users and access levels</p>
  </div>
  <a href="<?= url('users','add') ?>" class="btn btn-primary">
    <i class="bi bi-person-plus-fill me-1"></i>Add User
  </a>
</div>

<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-hover" id="dataTable">
        <thead>
          <tr>
            <th>#</th>
            <th>Username</th>
            <th>Full Name</th>
            <th>Role</th>
            <th>Status</th>
            <th>Last Login</th>
            <th>Created</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($users)): ?>
          <tr><td colspan="8" class="text-center text-muted py-4">No users found.</td></tr>
          <?php else: ?>
          <?php foreach ($users as $i => $u): ?>
          <?php $isSelf = ((int)$_SESSION['user_id'] === (int)$u['id']); ?>
          <tr>
            <td class="text-muted"><?= $i + 1 ?></td>
            <td class="fw-semibold">
              <?= e($u['username']) ?>
              <?php if ($isSelf): ?>
              <span class="badge bg-info ms-1">You</span>
              <?php endif; ?>
            </td>
            <td><?= e($u['full_name']) ?></td>
            <td>
              <?php if ($u['role'] === 'admin'): ?>
              <span class="badge bg-danger"><i class="bi bi-shield-fill me-1"></i>Admin</span>
              <?php else: ?>
              <span class="badge bg-secondary"><i class="bi bi-person-fill me-1"></i>Staff</span>
              <?php endif; ?>
            </td>
            <td>
              <?php if ($u['status'] === 'active'): ?>
              <span class="badge bg-success">Active</span>
              <?php else: ?>
              <span class="badge bg-warning text-dark">Inactive</span>
              <?php endif; ?>
            </td>
            <td class="small text-muted">
              <?= $u['last_login_at'] ? date('M d, Y h:i A', strtotime($u['last_login_at'])) : 'Never' ?>
            </td>
            <td class="small text-muted">
              <?= date('M d, Y', strtotime($u['created_at'])) ?>
            </td>
            <td>
              <div class="d-flex gap-1">
                <a href="<?= url('users','edit') ?>&id=<?= $u['id'] ?>"
                   class="btn btn-sm btn-outline-primary" title="Edit User">
                  <i class="bi bi-pencil-fill"></i>
                </a>
                <?php if (!$isSelf): ?>
                <form method="POST" action="<?= url('users','toggleStatus') ?>" class="d-inline">
                  <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                  <input type="hidden" name="id" value="<?= $u['id'] ?>">
                  <input type="hidden" name="status" value="<?= $u['status'] === 'active' ? 'inactive' : 'active' ?>">
                  <button type="submit"
                          class="btn btn-sm <?= $u['status'] === 'active' ? 'btn-outline-warning' : 'btn-outline-success' ?>"
                          title="<?= $u['status'] === 'active' ? 'Deactivate' : 'Activate' ?>">
                    <i class="bi <?= $u['status'] === 'active' ? 'bi-person-slash' : 'bi-person-check' ?>"></i>
                  </button>
                </form>
                <?php endif; ?>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include ROOT . '/includes/footer.php'; ?>