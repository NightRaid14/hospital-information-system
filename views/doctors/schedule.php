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
    <h1 class="page-title"><i class="bi bi-calendar2-week-fill me-2"></i>Schedule</h1>
    <p class="page-subtitle"><?= e($doctor['full_name']) ?></p>
  </div>
  <div class="d-flex gap-2">
    <a href="<?= url('doctors', 'weeklySchedule') ?>" class="btn btn-outline-secondary">
      <i class="bi bi-grid-3x3-gap me-1"></i>Weekly View
    </a>
    <a href="<?= url('doctors', 'addSchedule') ?>&id=<?= $doctor['id'] ?>"
       class="btn btn-primary">
      <i class="bi bi-plus-circle me-1"></i>Add Slot
    </a>
    <a href="<?= url('doctors', 'bulkSchedule') ?>&id=<?= $doctor['id'] ?>"
       class="btn btn-outline-success">
      <i class="bi bi-calendar-plus-fill me-1"></i>Bulk Add
    </a>
    <a href="<?= url('doctors') ?>" class="btn btn-outline-secondary">
      <i class="bi bi-arrow-left me-1"></i>Back
    </a>
  </div>
</div>

<div class="card mb-3">
  <div class="card-body py-3">
    <div class="d-flex align-items-center gap-3 flex-wrap">
      <span class="spec-badge"
            style="background:<?= e($doctor['specialty_color'] ?? '#4CAF50') ?>">
        <?= e($doctor['specialty_name'] ?? '—') ?>
      </span>
      <?php if (!empty($doctor['email'])): ?>
      <span class="text-muted small"><i class="bi bi-envelope me-1"></i><?= e($doctor['email']) ?></span>
      <?php endif; ?>
      <?php if (!empty($doctor['phone'])): ?>
      <span class="text-muted small"><i class="bi bi-telephone me-1"></i><?= e($doctor['phone']) ?></span>
      <?php endif; ?>
      <?= statusBadge($doctor['status']) ?>
    </div>
  </div>
</div>

<?php
$byDay = [];
foreach (DoctorSchedule::DAYS as $d) $byDay[$d] = [];
foreach ($schedules as $s) $byDay[$s['day_of_week']][] = $s;
$today = date('l');
?>

<?php if (empty($schedules)): ?>
<div class="card">
  <div class="card-body text-center text-muted py-5">
    <i class="bi bi-calendar-x" style="font-size:3rem;opacity:.3"></i>
    <div class="mt-3">No schedule set for this doctor yet.</div>
    <a href="<?= url('doctors', 'addSchedule') ?>&id=<?= $doctor['id'] ?>"
       class="btn btn-primary mt-3">
      <i class="bi bi-plus-circle me-1"></i>Add First Slot
    </a>
  </div>
</div>
<?php else: ?>
<div class="row g-3">
  <?php foreach (DoctorSchedule::DAYS as $day): ?>
  <?php $isToday = $day === $today; ?>
  <div class="col-sm-6 col-md-4 col-lg-3">
    <div class="card h-100" style="<?= $isToday ? 'border:2px solid #1A592D;' : '' ?>">
      <div class="card-header d-flex justify-content-between align-items-center py-2"
           style="<?= $isToday ? 'background:#1A592D;color:#fff;' : '' ?>">
        <span class="fw-semibold"><?= $day ?></span>
        <?php if ($isToday): ?>
        <span class="badge bg-warning text-dark" style="font-size:.65rem;">TODAY</span>
        <?php endif; ?>
      </div>
      <div class="card-body py-2 px-3">
        <?php if (empty($byDay[$day])): ?>
        <div class="text-muted text-center py-2" style="font-size:.8rem;">Off / Not scheduled</div>
        <?php else: ?>
        <?php foreach ($byDay[$day] as $slot):
          $colors = DoctorSchedule::getSlotColors(
            $slot['slot_type'] ?? 'Regular',
            $doctor['specialty_name'] ?? ''
          );
        ?>
        <div class="d-flex justify-content-between align-items-center py-1 border-bottom"
             style="font-size:.85rem;">
          <div>
            <!-- Colored slot type pill -->
            <span style="display:inline-block;background:<?= $colors['bg'] ?>;color:<?= $colors['text'] ?>;
                         border:1px solid <?= $colors['border'] ?>;padding:1px 8px;
                         border-radius:10px;font-size:.7rem;font-weight:700;margin-right:4px;">
              <?= $colors['label'] ?: e($slot['slot_type']) ?>
            </span>
            <?php if (($slot['slot_type'] ?? 'Regular') !== 'No-Clinic'): ?>
            <span style="font-size:.78rem;color:var(--text-muted);">
              <i class="bi bi-clock me-1"></i>
              <?= formatTime($slot['start_time']) ?> — <?= formatTime($slot['end_time']) ?>
            </span>
            <?php endif; ?>
          </div>
          <div class="d-flex gap-1">
            <a href="<?= url('doctors', 'editSchedule') ?>&sid=<?= $slot['schedule_id'] ?>"
               class="btn btn-sm py-0 px-1 btn-outline-primary">
              <i class="bi bi-pencil-fill" style="font-size:.7rem;"></i>
            </a>
            <form method="POST" action="<?= url('doctors', 'deleteSchedule') ?>"
                  class="d-inline" onsubmit="return confirm('Remove this slot?')">
              <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
              <input type="hidden" name="sid" value="<?= $slot['schedule_id'] ?>">
              <button type="submit" class="btn btn-sm py-0 px-1 btn-outline-danger">
                <i class="bi bi-trash-fill" style="font-size:.7rem;"></i>
              </button>
            </form>
          </div>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>
      </div>
      <div class="card-footer py-1 px-3">
        <a href="<?= url('doctors', 'addSchedule') ?>&id=<?= $doctor['id'] ?>&day=<?= $day ?>"
           class="btn btn-sm w-100" style="font-size:.75rem;border:1px dashed #ccc;">
          <i class="bi bi-plus me-1"></i>Add <?= $day ?> slot
        </a>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>

</div>
<?php include ROOT . '/includes/footer.php'; ?>