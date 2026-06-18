<?php include ROOT . '/includes/header.php'; ?>
<?php include ROOT . '/includes/sidebar.php'; ?>
<div class="main-content">
<script>var BASE_URL='<?= BASE_URL ?>';</script>

<div class="page-header">
  <div>
    <h1 class="page-title"><i class="bi bi-plus-circle-fill me-2"></i>Add Schedule Slot</h1>
    <p class="page-subtitle">Dr. <?= e($doctor['full_name']) ?></p>
  </div>
  <a href="<?= url('doctors','schedule') ?>&id=<?= $doctor['id'] ?>"
     class="btn btn-outline-secondary">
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

<!-- Color Legend -->
<div class="card mb-3">
  <div class="card-body py-2 px-3 d-flex flex-wrap gap-2 align-items-center">
    <strong class="text-muted small me-1">LEGEND:</strong>
    <span style="background:#2196F3;color:#fff;padding:2px 10px;border-radius:12px;font-size:.73rem;font-weight:700;">IM — Blue</span>
    <span style="background:#FFC107;color:#000;padding:2px 10px;border-radius:12px;font-size:.73rem;font-weight:700;">Surgery — Yellow</span>
    <span style="background:#4CAF50;color:#fff;padding:2px 10px;border-radius:12px;font-size:.73rem;font-weight:700;">PEDIA — Green</span>
    <span style="background:#E91E63;color:#fff;padding:2px 10px;border-radius:12px;font-size:.73rem;font-weight:700;">OB-GYNE — Pink</span>
    <span style="background:#9E9E9E;color:#fff;padding:2px 10px;border-radius:12px;font-size:.73rem;font-weight:700;">No Clinic — Gray</span>
    <span style="background:#FF9800;color:#fff;padding:2px 10px;border-radius:12px;font-size:.73rem;font-weight:700;">Cut-Off — Orange</span>
    <span style="background:#FF5722;color:#fff;padding:2px 10px;border-radius:12px;font-size:.73rem;font-weight:700;">Cancel Clinic — Red-Orange</span>
    <span style="background:#FF8C69;color:#fff;padding:2px 10px;border-radius:12px;font-size:.73rem;font-weight:700;">By Appointment — Salmon</span>
    <span style="background:#AA7FFF;color:#fff;padding:2px 10px;border-radius:12px;font-size:.73rem;font-weight:700;">On Leave — Lavender</span>
  </div>
</div>

<div class="section-card">
  <form method="POST" action="<?= url('doctors','addSchedule') ?>&id=<?= $doctor['id'] ?>">
    <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">

    <div class="row g-3">

      <!-- Slot Type -->
      <div class="col-md-4">
        <label class="form-label fw-semibold">
          Slot Type <span class="text-danger">*</span>
        </label>
        <select name="slot_type" id="slotType" class="form-select" required
                onchange="onSlotTypeChange()">
          <?php foreach ($slotTypes as $st): ?>
          <?php $label = DoctorSchedule::SLOT_LABELS[$st] ?? $st; ?>
          <option value="<?= $st ?>"
            <?= ($old['slot_type'] ?? 'Regular') === $st ? 'selected' : '' ?>>
            <?= $label ?>
          </option>
          <?php endforeach; ?>
        </select>
        <div class="form-text fw-semibold" id="slotTypeHint" style="color:#666;"></div>
      </div>

      <!-- Day -->
      <div class="col-md-4">
        <label class="form-label fw-semibold">
          Day <span class="text-danger">*</span>
        </label>
        <select name="day_of_week" class="form-select" required>
          <option value="">— Select day —</option>
          <?php foreach ($days as $day): ?>
          <option value="<?= $day ?>"
            <?= ($old['day_of_week'] ?? ($_GET['day'] ?? '')) === $day ? 'selected' : '' ?>>
            <?= $day ?>
          </option>
          <?php endforeach; ?>
        </select>
      </div>

      <!-- Clinic Room -->
      <div class="col-md-4">
        <label class="form-label fw-semibold">
          Clinic Room
        </label>
        <select name="room_number" class="form-select">
          <option value="">— No Room Assigned —</option>
          <?php foreach ($rooms as $room): ?>
          <option value="<?= e($room['room_number']) ?>"
            <?= ($old['room_number'] ?? '') === $room['room_number'] ? 'selected' : '' ?>>
            Room <?= e($room['room_number']) ?> (Floor <?= (int)$room['floor'] ?>)
          </option>
          <?php endforeach; ?>
        </select>
        <div class="form-text">Selecting a room updates the Clinic Room Map & Today's Clinic.</div>
      </div>

      <div class="col-md-4 d-flex align-items-end">
        <div id="noTimeNote" class="alert alert-secondary py-2 mb-0 w-100"
             style="display:none;font-size:.83rem;">
          <i class="bi bi-info-circle me-1"></i>
          No time needed for this slot type.
        </div>
      </div>

      <!-- Start Time -->
      <div class="col-md-4" id="startTimeField">
        <label class="form-label fw-semibold">
          Start Time <span class="text-danger">*</span>
        </label>
        <input type="time" name="start_time" id="startTime" class="form-control"
               value="<?= e($old['start_time'] ?? '08:00') ?>">
      </div>

      <!-- End Time -->
      <div class="col-md-4" id="endTimeField">
        <label class="form-label fw-semibold">
          End Time <span class="text-danger">*</span>
        </label>
        <input type="time" name="end_time" id="endTime" class="form-control"
               value="<?= e($old['end_time'] ?? '17:00') ?>">
      </div>

    </div>

      <!-- Description -->
      <div class="col-12">
        <label class="form-label fw-semibold">
          <i class="bi bi-card-text me-1"></i>Description / Special Request
        </label>
        <textarea name="description" class="form-control" rows="2"
                  maxlength="500" placeholder="e.g. Doctor requests no walk-ins after 11AM, priority for senior patients, bring referral letter, etc."
        ><?= e($old['description'] ?? '') ?></textarea>
        <div class="form-text">Optional — visible on the Clinic Room board for staff reference.</div>
      </div>

    </div>

    <div class="mt-4 d-flex gap-2">
      <button type="submit" class="btn btn-primary px-4">
        <i class="bi bi-check-lg me-1"></i>Save Slot
      </button>
      <a href="<?= url('doctors','schedule') ?>&id=<?= $doctor['id'] ?>"
         class="btn btn-outline-secondary">Cancel</a>
    </div>
  </form>
</div>

<script>
var slotConfig = {
  'Regular':        { hint: 'Normal clinic hours — time range required.',         noTime: false, bg: '#e8f5e9', color: '#1A592D' },
  'No-Clinic':      { hint: 'Doctor has no clinic this day — no time needed.',    noTime: true,  bg: '#f5f5f5', color: '#616161' },
  'Cut-Off':        { hint: 'Clinic is full — no more patients accepted.',        noTime: false, bg: '#fff3e0', color: '#E65100' },
  'Cancel-Clinic':  { hint: 'Clinic is cancelled for this day.',                  noTime: false, bg: '#fbe9e7', color: '#BF360C' },
  'By-Appointment': { hint: 'By appointment only — no walk-in patients.',         noTime: false, bg: '#fff0eb', color: '#D2622A' },
  'Leave':          { hint: 'Doctor is on leave — no time needed.',               noTime: true,  bg: '#f3e5f5', color: '#7C4DFF' },
};

function onSlotTypeChange() {
  var type   = document.getElementById('slotType').value;
  var cfg    = slotConfig[type] || slotConfig['Regular'];
  var hint   = document.getElementById('slotTypeHint');
  var start  = document.getElementById('startTimeField');
  var end    = document.getElementById('endTimeField');
  var note   = document.getElementById('noTimeNote');
  var sInp   = document.getElementById('startTime');
  var eInp   = document.getElementById('endTime');
  var sel    = document.getElementById('slotType');

  hint.textContent = cfg.hint;
  sel.style.background = cfg.bg;
  sel.style.color      = cfg.color;
  sel.style.fontWeight = '700';

  if (cfg.noTime) {
    start.style.display = 'none';
    end.style.display   = 'none';
    note.style.display  = 'block';
    sInp.removeAttribute('required');
    eInp.removeAttribute('required');
  } else {
    start.style.display = '';
    end.style.display   = '';
    note.style.display  = 'none';
    sInp.setAttribute('required', '');
    eInp.setAttribute('required', '');
  }
}
onSlotTypeChange();
</script>

<?php include ROOT . '/includes/footer.php'; ?>