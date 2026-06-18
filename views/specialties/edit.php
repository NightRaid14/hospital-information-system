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
  <div><h1 class="page-title"><i class="bi bi-pencil-square me-2"></i>Edit Specialty</h1></div>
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
  <form method="POST" action="<?= url('specialties','edit') ?>&id=<?= $specialty['id'] ?>">
    <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
    <div class="mb-3">
      <label class="form-label">Specialty Name <span class="text-danger">*</span></label>
      <input type="text" name="name" class="form-control"
             value="<?= e($specialty['name']) ?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Color</label>
      <div class="d-flex align-items-center gap-2">
        <input type="color" name="color" class="form-control form-control-color"
               value="<?= e($specialty['color']) ?>" style="width:60px;height:40px">
        <span class="spec-badge" id="colorPreview" style="background:<?= e($specialty['color']) ?>">
          <?= e($specialty['name']) ?>
        </span>
      </div>
    </div>
    <div class="mt-3 d-flex gap-2">
      <button type="submit" class="btn btn-primary">
        <i class="bi bi-check-lg me-1"></i>Update
      </button>
      <a href="<?= url('specialties') ?>" class="btn btn-outline-secondary">Cancel</a>
    </div>
  </form>
</div>
<script>
document.querySelector('input[type="color"]').addEventListener('input', function() {
  document.getElementById('colorPreview').style.background = this.value;
});
</script>
<?php include ROOT . '/includes/footer.php'; ?>
