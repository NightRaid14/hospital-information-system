<?php include ROOT . '/includes/header.php'; ?>
<?php include ROOT . '/includes/sidebar.php'; ?>
<div style="flex:1;display:flex;flex-direction:column;min-width:0;">
<div class="main-content">
<script>var BASE_URL='<?= BASE_URL ?>';</script>
<?php if ($flash = getFlash()): ?>
<div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show mb-3">
  <?= e($flash['message']) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="page-header">
  <div>
    <h1 class="page-title"><i class="bi bi-gear-fill me-2"></i>Manage Clinic Rooms</h1>
    <p class="page-subtitle">Add, edit, and delete 3rd Floor Clinic rooms</p>
  </div>
  <div class="d-flex gap-2">
    <a href="<?= url('rooms') ?>" class="btn btn-outline-secondary">
      <i class="bi bi-building me-1"></i>Room Map
    </a>
    <a href="<?= url('rooms','add') ?>" class="btn btn-primary">
      <i class="bi bi-plus-circle me-1"></i>Add Room
    </a>
  </div>
</div>

<div class="card">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table mb-0">
        <thead>
          <tr>
            <th style="width:48px;text-align:center;">#</th>
            <th>Room</th>
            <th>Type</th>
            <th>Floor</th>
            <th>Status</th>
            <th>Secretary</th>
            <th>Assigned Doctor</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($rooms)): ?>
          <tr><td colspan="8" class="text-center py-4 text-muted">No rooms found.</td></tr>
          <?php else: ?>
          <?php foreach ($rooms as $i => $r):
            $isOccupied = !empty($r['doctor_name']);
          ?>
          <tr>
            <td class="text-center text-muted"><?= $i + 1 ?></td>
            <td style="font-size:.95rem;font-weight:800;color:#1A592D;">
              <?= e($r['room_number']) ?>
            </td>
            <td>
              <span style="background:#1565C022;color:#1565C0;border:1px solid #1565C066;
                           padding:3px 10px;border-radius:6px;font-size:.76rem;font-weight:700;">
                Clinic
              </span>
            </td>
            <td class="fw-semibold">Floor <?= (int)$r['floor'] ?></td>
            <td>
              <?php if ($isOccupied): ?>
                <span class="status-badge status-in-surgery">Occupied</span>
              <?php elseif (!$r['is_active']): ?>
                <span class="status-badge status-discharged">Inactive</span>
              <?php else: ?>
                <span class="status-badge status-active">Available</span>
              <?php endif; ?>
            </td>
            <td>
              <?php if (!empty($r['secretary_name'])): ?>
              <div class="fw-semibold" style="font-size:.82rem;"><?= e($r['secretary_name']) ?></div>
              <div class="text-muted" style="font-size:.72rem;"><?= e($r['secretary_contact'] ?? '') ?></div>
              <?php else: ?>
              <span class="text-muted small">—</span>
              <?php endif; ?>
            </td>
            <td>
              <?php if ($isOccupied): ?>
              <span class="fw-semibold" style="font-size:.85rem;">
                <?= e($r['doctor_name']) ?>
              </span>
              <?php else: ?>
              <span class="text-muted small">—</span>
              <?php endif; ?>
            </td>
            <td>
              <div class="d-flex gap-1">
                <a href="<?= url('rooms','edit') ?>&id=<?= $r['room_id'] ?>"
                   class="btn btn-sm btn-outline-primary" title="Edit Room">
                  <i class="bi bi-pencil-fill"></i>
                </a>
                <?php if (isAdmin()): ?>
                <form method="POST" action="<?= url('rooms','toggleStatus') ?>" class="d-inline">
                  <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                  <input type="hidden" name="id" value="<?= $r['room_id'] ?>">
                  <button type="submit"
                          class="btn btn-sm <?= $r['is_active'] ? 'btn-outline-secondary' : 'btn-outline-success' ?>"
                          title="<?= $r['is_active'] ? 'Deactivate' : 'Activate' ?>"
                          onclick="return confirm('<?= $r['is_active'] ? 'Deactivate' : 'Activate' ?> Room <?= e(addslashes($r['room_number'])) ?>?')">
                    <i class="bi bi-toggle-<?= $r['is_active'] ? 'on' : 'off' ?>"></i>
                  </button>
                </form>
                <?php endif; ?>
                <!-- Delete — available to all logged-in staff -->
                <form method="POST" action="<?= url('rooms','delete') ?>" class="d-inline">
                  <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                  <input type="hidden" name="id" value="<?= $r['room_id'] ?>">
                  <button type="submit"
                          class="btn btn-sm btn-outline-danger"
                          title="Delete Room"
                          onclick="return confirm('Delete Room <?= e(addslashes($r['room_number'])) ?>? This cannot be undone.')">
                    <i class="bi bi-trash-fill"></i>
                  </button>
                </form>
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
</div></div>
<?php include ROOT . '/includes/footer.php'; ?>