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
    <h1 class="page-title"><i class="bi bi-heart-pulse-fill me-2"></i>Specialties</h1>
    <p class="page-subtitle">Manage medical specialties and color labels</p>
  </div>
  <?php if (isAdmin()): ?>
  <a href="<?= url('specialties','add') ?>" class="btn btn-primary">
    <i class="bi bi-plus-circle me-1"></i>Add Specialty
  </a>
  <?php endif; ?>
</div>
<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-hover" id="dataTable">
        <thead>
          <tr>
            <th>#</th>
            <th>Specialty Name</th>
            <th>Color</th>
            <th>Preview</th>
            <?php if (isAdmin()): ?><th>Actions</th><?php endif; ?>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($specialties)): ?>
          <tr><td colspan="5" class="text-center text-muted py-4">No specialties found.</td></tr>
          <?php else: ?>
          <?php foreach ($specialties as $i => $sp): ?>
          <tr>
            <td class="text-muted"><?= $i + 1 ?></td>
            <td class="fw-semibold"><?= e($sp['name']) ?></td>
            <td><code><?= e($sp['color']) ?></code></td>
            <td>
              <span class="spec-badge" style="background:<?= e($sp['color']) ?>">
                <?= e($sp['name']) ?>
              </span>
            </td>
            <?php if (isAdmin()): ?>
            <td>
              <a href="<?= url('specialties','edit') ?>&id=<?= $sp['id'] ?>"
                 class="btn btn-sm btn-outline-primary me-1">
                <i class="bi bi-pencil-fill"></i>
              </a>
              <form id="del-sp-<?= $sp['id'] ?>" method="POST"
                    action="<?= url('specialties','delete') ?>" class="d-inline">
                <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                <input type="hidden" name="id" value="<?= $sp['id'] ?>">
                <button type="button" class="btn btn-sm btn-outline-danger"
                        onclick="confirmDelete('del-sp-<?= $sp['id'] ?>','<?= e(addslashes($sp['name'])) ?>')">
                  <i class="bi bi-trash-fill"></i>
                </button>
              </form>
            </td>
            <?php endif; ?>
          </tr>
          <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php include ROOT . '/includes/footer.php'; ?>
