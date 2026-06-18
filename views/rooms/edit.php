<?php include ROOT . '/includes/header.php'; ?>
<?php include ROOT . '/includes/sidebar.php'; ?>
<div style="flex:1;display:flex;flex-direction:column;min-width:0;">
<div class="main-content">
<script>var BASE_URL='<?= BASE_URL ?>';</script>

<div class="page-header">
  <div>
    <h1 class="page-title"><i class="bi bi-pencil-square me-2"></i>Edit Clinic Room</h1>
    <p class="page-subtitle">Update room details</p>
  </div>
  <a href="<?= url('rooms','manage') ?>" class="btn btn-outline-secondary">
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

<div class="section-card" style="max-width:480px;">
  <form method="POST" action="<?= url('rooms','edit') ?>&id=<?= $room['room_id'] ?>">
    <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">

    <div class="mb-3">
      <label class="form-label fw-semibold">
        Room Number <span class="text-danger">*</span>
      </label>
      <input type="text" name="room_number" class="form-control"
             value="<?= e($room['room_number']) ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label fw-semibold">Type</label>
      <input type="text" class="form-control" value="Clinic" disabled
             style="background:#e8f5e9;color:#1A592D;font-weight:700;">
    </div>

    <div class="mb-3">
      <label class="form-label fw-semibold">
        Floor <span class="text-danger">*</span>
      </label>
      <input type="number" name="floor" class="form-control"
             min="1" max="20"
             value="<?= e($room['floor']) ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label fw-semibold">Secretary Name</label>
      <input type="text" name="secretary_name" class="form-control"
             placeholder="e.g. Maria Santos"
             value="<?= e($room['secretary_name'] ?? '') ?>">
    </div>

    <div class="mb-3">
      <label class="form-label fw-semibold">Secretary Contact</label>
      <input type="text" name="secretary_contact" class="form-control"
             placeholder="e.g. 09XX-XXX-XXXX"
             value="<?= e($room['secretary_contact'] ?? '') ?>">
    </div>

    <!-- Active toggle — admin only -->
    <?php if (isAdmin()): ?>
    <div class="mb-4">
      <div class="form-check form-switch">
        <input class="form-check-input" type="checkbox"
               name="is_active" id="isActive" value="1"
               <?= $room['is_active'] ? 'checked' : '' ?>>
        <label class="form-check-label fw-semibold" for="isActive">
          Room is Active
        </label>
      </div>
      <div class="form-text">Inactive rooms are hidden from the room map.</div>
    </div>
    <?php endif; ?>

    <div class="d-flex gap-2">
      <button type="submit" class="btn btn-primary px-4">
        <i class="bi bi-check-lg me-1"></i>Update Room
      </button>
      <a href="<?= url('rooms','manage') ?>" class="btn btn-outline-secondary">Cancel</a>
    </div>
  </form>
</div>

</div></div>
<?php include ROOT . '/includes/footer.php'; ?>