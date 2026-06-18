<?php include ROOT . '/includes/header.php'; ?>
<?php include ROOT . '/includes/sidebar.php'; ?>
<div class="main-content">
<script>var BASE_URL='<?= BASE_URL ?>';</script>

<style>
.bulk-day-row {
  background: var(--surface, #fff);
  border: 1.5px solid var(--border, #e0e7e3);
  border-radius: 12px;
  padding: 14px 18px;
  margin-bottom: 10px;
  display: flex;
  align-items: center;
  gap: 16px;
  flex-wrap: wrap;
  transition: border-color .2s, background .2s;
}
[data-theme="dark"] .bulk-day-row {
  background: #1a2e22;
  border-color: #2e4535;
}
.bulk-day-row.active-row {
  border-color: #1A592D;
  background: rgba(26,89,45,.04);
}
[data-theme="dark"] .bulk-day-row.active-row {
  border-color: #4CAF50;
  background: rgba(76,175,80,.08);
}
.bulk-day-name {
  font-weight: 800;
  font-size: .9rem;
  color: var(--text-primary, #1a2e1f);
  min-width: 100px;
}
[data-theme="dark"] .bulk-day-name { color: #e8f5e9; }
.bulk-day-today {
  font-size: .68rem;
  background: #FFC107;
  color: #000;
  padding: 1px 7px;
  border-radius: 10px;
  font-weight: 800;
  margin-left: 4px;
}
.bulk-time-fields {
  display: flex;
  align-items: center;
  gap: 8px;
  flex-wrap: wrap;
}
.bulk-time-fields label {
  font-size: .75rem;
  font-weight: 600;
  color: var(--text-muted, #6a8a6e);
}
.bulk-select, .bulk-time, .bulk-room {
  padding: 6px 10px;
  border: 1.5px solid var(--border, #d0d0d0);
  border-radius: 8px;
  font-size: .82rem;
  background: var(--surface-2, #f8f9fa);
  color: var(--text-primary, #1a2e1f);
  outline: none;
  transition: border-color .2s;
}
[data-theme="dark"] .bulk-select,
[data-theme="dark"] .bulk-time,
[data-theme="dark"] .bulk-room {
  background: #162018;
  color: #e8f5e9;
  border-color: #2e4535;
}
.bulk-select:focus, .bulk-time:focus, .bulk-room:focus { border-color: #1A592D; }
.bulk-no-clinic-note {
  font-size: .78rem;
  color: #757575;
  font-style: italic;
}
</style>

<div class="page-header">
  <div>
    <h1 class="page-title">
      <i class="bi bi-calendar-plus-fill me-2"></i>Bulk Add Schedule
    </h1>
    <p class="page-subtitle">Dr. <?= e($doctor['full_name']) ?> — Set multiple days at once</p>
  </div>
  <div class="d-flex gap-2">
    <a href="<?= url('doctors','schedule') ?>&id=<?= $doctor['id'] ?>"
       class="btn btn-outline-secondary">
      <i class="bi bi-arrow-left me-1"></i>Back to Schedule
    </a>
  </div>
</div>

<?php if (!empty($errors)): ?>
<div class="alert alert-danger mb-3">
  <?php foreach ($errors as $err): ?>
  <div><i class="bi bi-x-circle me-1"></i><?= e($err) ?></div>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<!-- Color legend -->
<div class="card mb-3">
  <div class="card-body py-2 px-3 d-flex flex-wrap gap-2 align-items-center">
    <strong class="text-muted small me-1">COLORS:</strong>
    <?php $specColors = DoctorSchedule::getSlotColors('Regular', $doctor['specialty_name'] ?? ''); ?>
    <span style="background:<?= $specColors['bg'] ?>;color:<?= $specColors['text'] === '#000000' ? '#333' : '#fff' ?>;
                 padding:2px 10px;border-radius:12px;font-size:.74rem;font-weight:700;
                 border:1px solid <?= $specColors['border'] ?>;">
      Regular → <?= $specColors['label'] ?: e($doctor['specialty_name'] ?? 'Specialty Color') ?>
    </span>
    <span style="background:#9E9E9E;color:#fff;padding:2px 10px;border-radius:12px;font-size:.74rem;font-weight:700;">
      No-Clinic → Gray
    </span>
    <span style="background:#FF9800;color:#fff;padding:2px 10px;border-radius:12px;font-size:.74rem;font-weight:700;">
      Cut-Off → Orange
    </span>
    <span style="background:#FF8C69;color:#fff;padding:2px 10px;border-radius:12px;font-size:.74rem;font-weight:700;">
      By Appointment → Salmon
    </span>
  </div>
</div>

<!-- Apply to all shortcut -->
<div class="card mb-3">
  <div class="card-body py-2 px-3 d-flex flex-wrap gap-3 align-items-center">
    <strong style="font-size:.82rem;color:var(--text-muted);">
      <i class="bi bi-lightning-fill me-1" style="color:#FFC107;"></i>Apply to All Days:
    </strong>
    <button type="button" onclick="applyAll('Regular','08:00','17:00')"
            class="btn btn-sm btn-outline-success">
      Regular 8AM–5PM
    </button>
    <button type="button" onclick="applyAll('Regular','08:00','12:00')"
            class="btn btn-sm btn-outline-info">
      Regular 8AM–12PM
    </button>
    <button type="button" onclick="applyAll('No-Clinic','','')"
            class="btn btn-sm btn-outline-secondary">
      All No-Clinic
    </button>
    <button type="button" onclick="clearAll()"
            class="btn btn-sm btn-outline-danger">
      Clear All
    </button>
  </div>
</div>

<form method="POST" action="<?= url('doctors','bulkSchedule') ?>&id=<?= $doctor['id'] ?>">
  <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">

  <?php $today = date('l'); ?>
  <?php foreach ($days as $day): ?>
  <div class="bulk-day-row" id="row-<?= $day ?>">

    <!-- Day name -->
    <div class="bulk-day-name">
      <?= $day ?>
      <?php if ($day === $today): ?>
      <span class="bulk-day-today">TODAY</span>
      <?php endif; ?>
    </div>

    <!-- Slot type -->
    <div>
      <label style="font-size:.74rem;font-weight:700;color:var(--text-muted);display:block;margin-bottom:3px;">
        Slot Type
      </label>
      <select name="slot_type[<?= $day ?>]"
              class="bulk-select slot-type-sel"
              data-day="<?= $day ?>"
              onchange="onTypeChange('<?= $day ?>')">
        <option value="none">— Skip —</option>
        <?php foreach ($slotTypes as $st): ?>
        <option value="<?= $st ?>"><?= $st ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <!-- Clinic Room -->
    <div id="room-wrap-<?= $day ?>" style="display:none;">
      <label style="font-size:.74rem;font-weight:700;color:var(--text-muted);display:block;margin-bottom:3px;">
        Clinic Room
      </label>
      <select name="room_number[<?= $day ?>]" class="bulk-room">
        <option value="">— No Room —</option>
        <?php foreach ($rooms as $room): ?>
        <option value="<?= e($room['room_number']) ?>">
          Room <?= e($room['room_number']) ?> (Fl.<?= (int)$room['floor'] ?>)
        </option>
        <?php endforeach; ?>
      </select>
    </div>

    <!-- Time fields -->
    <div class="bulk-time-fields" id="times-<?= $day ?>" style="display:none;">
      <div>
        <label>Start Time</label>
        <input type="time" name="start_time[<?= $day ?>]"
               class="bulk-time start-time"
               value="08:00" disabled>
      </div>
      <span style="color:var(--text-muted);font-size:.85rem;">—</span>
      <div>
        <label>End Time</label>
        <input type="time" name="end_time[<?= $day ?>]"
               class="bulk-time end-time"
               value="17:00" disabled>
      </div>
    </div>

    <!-- No-clinic note -->
    <div class="bulk-no-clinic-note" id="note-<?= $day ?>" style="display:none;">
      <i class="bi bi-slash-circle me-1"></i>No time needed
    </div>

    <!-- Description -->
    <div class="mt-2" id="desc-<?= $day ?>">
      <label style="font-size:.78rem;font-weight:600;color:var(--text-muted);margin-bottom:2px;">
        <i class="bi bi-card-text me-1"></i>Description / Special Request <span style="font-weight:400;">(optional)</span>
      </label>
      <input type="text" name="description[<?= $day ?>]"
             class="form-control form-control-sm"
             maxlength="500"
             placeholder="e.g. No walk-ins after 11AM, priority for seniors…"
             disabled>
    </div>

  </div>
  <?php endforeach; ?>

  <div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-primary px-5">
      <i class="bi bi-check-lg me-1"></i>Save All Slots
    </button>
    <a href="<?= url('doctors','schedule') ?>&id=<?= $doctor['id'] ?>"
       class="btn btn-outline-secondary">Cancel</a>
  </div>
</form>

<script>
function onTypeChange(day) {
  var sel      = document.querySelector('[data-day="' + day + '"]');
  var type     = sel.value;
  var row      = document.getElementById('row-'       + day);
  var times    = document.getElementById('times-'     + day);
  var note     = document.getElementById('note-'      + day);
  var roomWrap = document.getElementById('room-wrap-' + day);
  var descWrap = document.getElementById('desc-'      + day);
  var start    = times.querySelector('.start-time');
  var end      = times.querySelector('.end-time');
  var descInp  = descWrap ? descWrap.querySelector('input') : null;

  if (type === 'none') {
    row.classList.remove('active-row');
    times.style.display    = 'none';
    note.style.display     = 'none';
    roomWrap.style.display = 'none';
    if (descWrap) descWrap.style.display = 'none';
    start.disabled = true;
    end.disabled   = true;
    if (descInp) descInp.disabled = true;
  } else if (type === 'No-Clinic' || type === 'Leave') {
    row.classList.add('active-row');
    times.style.display    = 'none';
    note.style.display     = 'block';
    roomWrap.style.display = 'flex';
    if (descWrap) descWrap.style.display = 'block';
    start.disabled = true;
    end.disabled   = true;
    if (descInp) descInp.disabled = false;
  } else {
    row.classList.add('active-row');
    times.style.display    = 'flex';
    note.style.display     = 'none';
    roomWrap.style.display = 'flex';
    if (descWrap) descWrap.style.display = 'block';
    start.disabled = false;
    end.disabled   = false;
    if (descInp) descInp.disabled = false;
  }
}

function applyAll(type, start, end) {
  var selects = document.querySelectorAll('.slot-type-sel');
  selects.forEach(function(sel) {
    sel.value = type;
    var day = sel.getAttribute('data-day');
    onTypeChange(day);
    if (start) {
      var row = document.getElementById('row-' + day);
      var st  = row.querySelector('.start-time');
      var et  = row.querySelector('.end-time');
      if (st) st.value = start;
      if (et) et.value = end;
    }
  });
}

function clearAll() {
  var selects = document.querySelectorAll('.slot-type-sel');
  selects.forEach(function(sel) {
    sel.value = 'none';
    onTypeChange(sel.getAttribute('data-day'));
  });
}
</script>

<?php include ROOT . '/includes/footer.php'; ?>