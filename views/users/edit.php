<?php include ROOT . '/includes/header.php'; ?>
<?php include ROOT . '/includes/sidebar.php'; ?>

<?php $isSelf = ((int)$_SESSION['user_id'] === (int)$user['id']); ?>

<div class="main-content">
  <?php $flash = getFlash(); ?>
  <?php if ($flash): ?>
  <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show">
    <?= e($flash['message']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
  <?php endif; ?>

  <div class="page-header">
    <div>
      <h1 class="page-title"><i class="bi bi-person-gear me-2"></i>Edit User</h1>
      <p class="page-subtitle"><?= e($user['full_name']) ?> &mdash; <code><?= e($user['username']) ?></code></p>
    </div>
    <a href="<?= url('users') ?>" class="btn btn-outline-secondary">
      <i class="bi bi-arrow-left me-1"></i>Back
    </a>
  </div>

  <?php if (!empty($errors)): ?>
  <div class="alert alert-danger">
    <i class="bi bi-exclamation-triangle-fill me-2"></i>
    <strong>Please fix the following:</strong>
    <ul class="mb-0 mt-1">
      <?php foreach ($errors as $err): ?>
      <li><?= e($err) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
  <?php endif; ?>

  <div class="row g-4" style="max-width:900px;">

    <!-- Profile Card -->
    <div class="col-md-6">
      <div class="card h-100">
        <div class="card-header">
          <i class="bi bi-person-fill me-2"></i>Profile Information
        </div>
        <div class="card-body">
          <form method="POST"
                action="<?= url('users', ['action' => 'edit', 'id' => $user['id']]) ?>"
                novalidate>
            <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
            <input type="hidden" name="action" value="profile">

            <div class="mb-3">
              <label class="form-label fw-semibold">Username</label>
              <input type="text" class="form-control"
                     value="<?= e($user['username']) ?>" disabled>
              <div class="form-text">Username cannot be changed.</div>
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
              <input type="text" name="full_name" class="form-control"
                     value="<?= e($user['full_name']) ?>" required>
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold">Role</label>
              <select name="role" class="form-select"
                      <?= $isSelf ? 'disabled' : '' ?>>
                <option value="staff"  <?= $user['role'] === 'staff'  ? 'selected' : '' ?>>Staff</option>
                <option value="admin"  <?= $user['role'] === 'admin'  ? 'selected' : '' ?>>Admin</option>
              </select>
              <?php if ($isSelf): ?>
              <input type="hidden" name="role" value="<?= e($user['role']) ?>">
              <div class="form-text">You cannot change your own role.</div>
              <?php endif; ?>
            </div>

            <div class="mb-4">
              <label class="form-label fw-semibold">Status</label>
              <select name="status" class="form-select"
                      <?= $isSelf ? 'disabled' : '' ?>>
                <option value="active"   <?= $user['status'] === 'active'   ? 'selected' : '' ?>>Active</option>
                <option value="inactive" <?= $user['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
              </select>
              <?php if ($isSelf): ?>
              <input type="hidden" name="status" value="<?= e($user['status']) ?>">
              <div class="form-text">You cannot deactivate your own account.</div>
              <?php endif; ?>
            </div>

            <button type="submit" class="btn btn-primary w-100">
              <i class="bi bi-save-fill me-1"></i>Save Profile
            </button>
          </form>
        </div>
      </div>
    </div>

    <!-- Password Card -->
    <div class="col-md-6">
      <div class="card h-100">
        <div class="card-header">
          <i class="bi bi-key-fill me-2"></i>Change Password
        </div>
        <div class="card-body">
          <form method="POST"
                action="<?= url('users', ['action' => 'edit', 'id' => $user['id']]) ?>"
                novalidate>
            <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
            <input type="hidden" name="action" value="password">

            <?php if ($isSelf): ?>
            <div class="mb-3">
              <label class="form-label fw-semibold">Current Password <span class="text-danger">*</span></label>
              <div class="input-group">
                <input type="password" name="current_password" id="curPass"
                       class="form-control" required>
                <button type="button" class="btn btn-outline-secondary"
                        onclick="toggleVis('curPass','eyeCur')">
                  <i class="bi bi-eye" id="eyeCur"></i>
                </button>
              </div>
            </div>
            <?php endif; ?>

            <div class="mb-3">
              <label class="form-label fw-semibold">New Password <span class="text-danger">*</span></label>
              <div class="input-group">
                <input type="password" name="new_password" id="editNewPass"
                       class="form-control"
                       placeholder="Min 8 chars, 1 uppercase, 1 number" required>
                <button type="button" class="btn btn-outline-secondary"
                        onclick="toggleVis('editNewPass','eyeNew')">
                  <i class="bi bi-eye" id="eyeNew"></i>
                </button>
              </div>
              <div class="progress mt-2" style="height:5px;">
                <div class="progress-bar" id="strengthBar" style="width:0%;transition:width .3s"></div>
              </div>
              <div class="form-text" id="strengthText"></div>
            </div>

            <div class="mb-4">
              <label class="form-label fw-semibold">Confirm New Password <span class="text-danger">*</span></label>
              <div class="input-group">
                <input type="password" name="confirm_password" id="editConfPass"
                       class="form-control" required>
                <button type="button" class="btn btn-outline-secondary"
                        onclick="toggleVis('editConfPass','eyeConf')">
                  <i class="bi bi-eye" id="eyeConf"></i>
                </button>
              </div>
              <div class="form-text text-danger" id="matchMsg"></div>
            </div>

            <button type="submit" class="btn btn-warning w-100 text-white">
              <i class="bi bi-key-fill me-1"></i>Update Password
            </button>
          </form>
        </div>
      </div>

      <!-- Last Login Info -->
      <div class="card mt-3">
        <div class="card-body py-3">
          <div class="small text-muted mb-1"><i class="bi bi-clock-history me-1"></i>Last Login</div>
          <div class="fw-semibold">
            <?= $user['last_login_at']
                ? date('F d, Y h:i A', strtotime($user['last_login_at']))
                : 'Never logged in' ?>
          </div>
          <?php if ($user['last_login_ip']): ?>
          <div class="small text-muted">From IP: <?= e($user['last_login_ip']) ?></div>
          <?php endif; ?>
          <div class="small text-muted mt-1">
            Member since <?= formatDate($user['created_at']) ?>
          </div>
        </div>
      </div>
    </div>

  </div>
</div><!-- end main-content -->
</div><!-- end wrapper -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>var BASE_URL = '<?= BASE_URL ?>';</script>
<script src="<?= BASE_URL ?>/assets/js/app.js"></script>
<script>
function toggleVis(inputId, iconId) {
  var i = document.getElementById(inputId);
  var e = document.getElementById(iconId);
  if (!i) return;
  i.type = i.type === 'password' ? 'text' : 'password';
  e.className = i.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
}

document.getElementById('editNewPass').addEventListener('input', function () {
  var val  = this.value;
  var bar  = document.getElementById('strengthBar');
  var txt  = document.getElementById('strengthText');
  var score = 0;
  if (val.length >= 8)           score++;
  if (/[A-Z]/.test(val))         score++;
  if (/[0-9]/.test(val))         score++;
  if (/[^A-Za-z0-9]/.test(val))  score++;
  var levels = [
    { pct: 0,   cls: '',           label: '' },
    { pct: 25,  cls: 'bg-danger',  label: 'Weak' },
    { pct: 50,  cls: 'bg-warning', label: 'Fair' },
    { pct: 75,  cls: 'bg-info',    label: 'Good' },
    { pct: 100, cls: 'bg-success', label: 'Strong' },
  ];
  var lvl = levels[score];
  bar.style.width = lvl.pct + '%';
  bar.className   = 'progress-bar ' + lvl.cls;
  txt.textContent = lvl.label;
  txt.style.color = score < 2 ? '#dc3545' : score < 4 ? '#fd7e14' : '#198754';
});

document.getElementById('editConfPass').addEventListener('input', function () {
  var msg = document.getElementById('matchMsg');
  if (this.value === '') { msg.textContent = ''; return; }
  if (this.value !== document.getElementById('editNewPass').value) {
    msg.textContent = 'Passwords do not match.';
    msg.style.color = '#dc3545';
  } else {
    msg.textContent = '✓ Passwords match.';
    msg.style.color = '#198754';
  }
});
</script>
</body>
</html>