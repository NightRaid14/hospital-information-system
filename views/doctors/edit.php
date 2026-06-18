<?php if (!defined('ROOT')) { http_response_code(403); exit; } ?>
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
    <h1 class="page-title"><i class="bi bi-pencil-square me-2"></i>Edit Doctor</h1>
    <p class="page-subtitle">Update doctor information</p>
  </div>
  <a href="<?= url('doctors') ?>" class="btn btn-outline-secondary">
    <i class="bi bi-arrow-left me-1"></i>Back
  </a>
</div>

<?php if (!empty($errors)): ?>
<div class="alert alert-danger">
  <?php foreach ($errors as $err): ?>
  <div><i class="bi bi-x-circle me-1"></i><?= e($err) ?></div>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<div class="section-card">
  <form method="POST" action="<?= url('doctors','edit') ?>&id=<?= $doctor['id'] ?>">
    <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Full Name <span class="text-danger">*</span></label>
        <input type="text" name="full_name" class="form-control"
               value="<?= e($doctor['full_name']) ?>" required>
      </div>
      <div class="col-md-6">
        <label class="form-label">Specialty <span class="text-danger">*</span></label>
        <select name="specialty_id" class="form-select" required>
          <option value="">-- Select Specialty --</option>
          <?php foreach ($specialties as $sp): ?>
          <option value="<?= $sp['id'] ?>"
            <?= $doctor['specialty_id'] == $sp['id'] ? 'selected' : '' ?>>
            <?= e($sp['name']) ?>
          </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-6">
        <label class="form-label">Subspecialty</label>
        <input type="text" name="subspecialty" class="form-control"
               placeholder="e.g. Nephrology, Cardiology"
               value="<?= e($doctor['subspecialty'] ?? '') ?>">
      </div>
      <div class="col-md-6">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control"
               value="<?= e($doctor['email'] ?? '') ?>">
      </div>
      <div class="col-md-6">
        <label class="form-label">Phone</label>
        <input type="text" name="phone" class="form-control"
               value="<?= e($doctor['phone'] ?? '') ?>">
      </div>
    </div>
    <div class="mt-4 d-flex gap-2">
      <button type="submit" class="btn btn-primary px-4">
        <i class="bi bi-check-lg me-1"></i>Update Doctor
      </button>
      <a href="<?= url('doctors') ?>" class="btn btn-outline-secondary">Cancel</a>
    </div>
  </form>
</div>
<?php include ROOT . '/includes/footer.php'; ?>