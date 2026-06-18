<?php include ROOT . '/includes/header.php'; ?>
<?php include ROOT . '/includes/sidebar.php'; ?>

<div class="main-content">
  <div class="page-header">
    <div>
      <h1 class="page-title"><i class="bi bi-person-plus-fill me-2"></i>Add User</h1>
      <p class="page-subtitle">Create a new staff account</p>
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

  <div class="card" style="max-width:600px;">
    <div class="card-header">
      <i class="bi bi-person-fill me-2"></i>New User Details
    </div>
    <div class="card-body">
      <form method="POST" action="<?= url('users', 'add') ?>" novalidate>
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">

        <div class="mb-3">
          <label class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
          <input type="text" name="full_name" class="form-control"
                 value="<?= e($old['full_name'] ?? '') ?>"
                 placeholder="e.g. Juan dela Cruz" required>
        </div>

        <div class="mb-3">
          <label class="form-label fw-semibold">Username <span class="text-danger">*</span></label>
          <input type="text" name="username" class="form-control"
                 value="<?= e($old['username'] ?? '') ?>"
                 placeholder="3–30 chars, letters/numbers/underscores"
                 pattern="[a-zA-Z0-9_]{3,30}" required>
          <div class="form-text">Letters, numbers, and underscores only. 3–30 characters.</div>
        </div>

        <div class="mb-3">
          <label class="form-label fw-semibold">Role <span class="text-danger">*</span></label>
          <select name="role" class="form-select" required>
            <option value="staff"
              <?= ($old['role'] ?? 'staff') === 'staff' ? 'selected' : '' ?>>
              Staff — Can view and manage admissions
            </option>
            <option value="admin"
              <?= ($old['role'] ?? '') === 'admin' ? 'selected' : '' ?>>
              Admin — Full access including user management
            </option>
          </select>
        </div>

        <hr>

        <div class="mb-3">
          <label class="form-label fw-semibold">Password <span class="text-danger">*</span></label>
          <div class="input-group">
            <input type="password" name="password" id="newPass" class="form-control"
                   placeholder="Min 8 chars, 1 uppercase, 1 number" required>
            <button type="button" class="btn btn-outline-secondary"
                    onclick="toggleVis('newPass','eyeNew')">
              <i class="bi bi-eye" id="eyeNew"></i>
            </button>
          </div>
          <!-- Password strength bar -->
          <div class="progress mt-2" style="height:5px;">
            <div class="progress-bar" id="strengthBar" style="width:0%;transition:width .3s"></div>
          </div>
          <div class="form-text" id="strengthText"></div>
        </div>

        <div class="mb-4">
          <label class="form-label fw-semibold">Confirm Password <span class="text-danger">*</span></label>
          <div class="input-group">
            <input type="password" name="password2" id="confPass" class="form-control"
                   placeholder="Re-enter password" required>
            <button type="button" class="btn btn-outline-secondary"
                    onclick="toggleVis('confPass','eyeConf')">
              <i class="bi bi-eye" id="eyeConf"></i>
            </button>
          </div>
          <div class="form-text text-danger" id="matchMsg"></div>
        </div>

        <div class="d-flex gap-2">
          <button type="submit" class="btn btn-primary">
            <i class="bi bi-person-plus-fill me-1"></i>Create User
          </button>
          <a href="<?= url('users') ?>" class="btn btn-outline-secondary">Cancel</a>
        </div>
      </form>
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

// Password strength meter
document.getElementById('newPass').addEventListener('input', function () {
  var val  = this.value;
  var bar  = document.getElementById('strengthBar');
  var txt  = document.getElementById('strengthText');
  var score = 0;
  if (val.length >= 8)               score++;
  if (/[A-Z]/.test(val))             score++;
  if (/[0-9]/.test(val))             score++;
  if (/[^A-Za-z0-9]/.test(val))      score++;

  var levels = [
    { pct: 0,    cls: '',                  label: '' },
    { pct: 25,   cls: 'bg-danger',         label: 'Weak' },
    { pct: 50,   cls: 'bg-warning',        label: 'Fair' },
    { pct: 75,   cls: 'bg-info',           label: 'Good' },
    { pct: 100,  cls: 'bg-success',        label: 'Strong' },
  ];
  var lvl = levels[score];
  bar.style.width     = lvl.pct + '%';
  bar.className       = 'progress-bar ' + lvl.cls;
  txt.textContent     = lvl.label;
  txt.style.color     = score < 2 ? '#dc3545' : score < 4 ? '#fd7e14' : '#198754';
});

// Confirm password match
document.getElementById('confPass').addEventListener('input', function () {
  var msg = document.getElementById('matchMsg');
  if (this.value === '') { msg.textContent = ''; return; }
  if (this.value !== document.getElementById('newPass').value) {
    msg.textContent = 'Passwords do not match.';
  } else {
    msg.textContent = '✓ Passwords match.';
    msg.style.color = '#198754';
  }
});
</script>
</body>
</html>