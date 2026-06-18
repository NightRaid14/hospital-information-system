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
    <h1 class="page-title"><i class="bi bi-plus-circle me-2"></i>Add Specialty</h1>
  </div>
  <a href="<?= url('specialties') ?>" class="btn btn-outline-secondary">
    <i class="bi bi-arrow-left me-1"></i>Back
  </a>
</div>
<?php if (!empty($errors)): ?>
<div class="alert alert-danger">
  <?php foreach ($errors as $err): ?><div><?= e($err) ?></div><?php endforeach; ?>
</div>
<?php endif; ?>
<div class="section-card" style="max-width:480px">
  <form method="POST" action="<?= url('specialties','add') ?>">
    <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
    <div class="mb-3">
      <label class="form-label">Specialty Name <span class="text-danger">*</span></label>
      <input type="text" name="name" class="form-control"
             value="<?= e($old['name'] ?? '') ?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Color</label>
      <div class="d-flex align-items-center gap-2">
        <input type="color" name="color" class="form-control form-control-color"
               value="<?= e($old['color'] ?? '#4CAF50') ?>" style="width:60px;height:40px">
        <span class="text-muted small">Choose a color for this specialty label</span>
      </div>
    </div>
    <div class="mt-3 d-flex gap-2">
      <button type="submit" class="btn btn-primary">
        <i class="bi bi-check-lg me-1"></i>Save
      </button>
      <a href="<?= url('specialties') ?>" class="btn btn-outline-secondary">Cancel</a>
    </div>
  </form>
</div>
<?php include ROOT . '/includes/footer.php'; ?>
