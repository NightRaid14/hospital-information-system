<?php include ROOT . '/includes/header.php'; ?>
<?php include ROOT . '/includes/sidebar.php'; ?>
<div class="main-content">
<script>var BASE_URL='<?= BASE_URL ?>';</script>

<style>
.today-card {
  border-radius: 14px;
  border: 1.5px solid var(--border, #e0e7e3);
  background: var(--surface, #fff);
  padding: 0;
  overflow: hidden;
  transition: box-shadow .15s, transform .15s;
}
.today-card:hover {
  box-shadow: 0 6px 24px rgba(0,0,0,.12);
  transform: translateY(-2px);
}
[data-theme="dark"] .today-card {
  background: #1a2e22;
  border-color: #2e4535;
}
.today-card-header {
  padding: 14px 16px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  border-bottom: 1.5px solid var(--border, #e0e7e3);
  background: var(--surface-2, #f8faf8);
}
[data-theme="dark"] .today-card-header {
  border-bottom-color: #2e4535;
  background: rgba(255,255,255,.03);
}
.today-doctor-name {
  font-size: 1rem;
  font-weight: 800;
  color: var(--text-primary, #1a2e1f);
  letter-spacing: -.01em;
  line-height: 1.25;
}
[data-theme="dark"] .today-doctor-name { color: #e8f5e9; }

.today-card-body { padding: 12px 14px; }

/* ── Slot row ─────────────────────────────────────────────── */
.today-slot {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 10px 13px;
  border-radius: 10px;
  margin-bottom: 8px;
  font-size: .85rem;
  position: relative;
  /* text/bg set inline */
}
.today-slot:last-child { margin-bottom: 0; }

/* Pill inside slot */
.today-slot-pill {
  font-size: .72rem;
  font-weight: 900;
  padding: 4px 11px;
  border-radius: 20px;
  letter-spacing: .05em;
  white-space: nowrap;
  flex-shrink: 0;
  /* bg/color/border all set inline for full contrast */
}

.today-time {
  font-size: .85rem;
  font-weight: 700;
  flex-shrink: 0;
  display: flex;
  align-items: center;
  gap: 4px;
}

.today-room-badge {
  font-size: .72rem;
  font-weight: 800;
  padding: 3px 9px;
  border-radius: 7px;
  flex-shrink: 0;
  margin-left: auto;
  letter-spacing: .03em;
  /* bg/color/border set inline */
}

/* Summary bar */
.today-summary {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
  margin-bottom: 20px;
  padding: 14px 18px;
  background: var(--surface, #fff);
  border: 1.5px solid var(--border, #e0e7e3);
  border-radius: 12px;
  align-items: center;
}
[data-theme="dark"] .today-summary {
  background: #1a2e22;
  border-color: #2e4535;
}
.summary-chip {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 5px 14px;
  border-radius: 20px;
  font-size: .78rem;
  font-weight: 700;
}

/* Filter tabs */
.today-tabs {
  display: flex;
  gap: 6px;
  margin-bottom: 18px;
  flex-wrap: wrap;
}
.today-tab {
  padding: 6px 16px;
  border-radius: 20px;
  font-size: .8rem;
  font-weight: 700;
  border: 1.5px solid var(--border, #d0d0d0);
  background: var(--surface-2, #f8f9fa);
  color: var(--text-muted, #6a8a6e);
  cursor: pointer;
  transition: all .15s;
}
[data-theme="dark"] .today-tab {
  background: #162018;
  border-color: #2e4535;
  color: #6a9a72;
}
.today-tab:hover, .today-tab.active {
  background: #1A592D;
  color: #fff;
  border-color: #1A592D;
}

/* Search */
.today-search {
  position: relative;
  max-width: 280px;
  margin-left: auto;
}
.today-search i {
  position: absolute;
  left: 11px;
  top: 50%;
  transform: translateY(-50%);
  color: #1A592D;
  pointer-events: none;
}
.today-search input {
  width: 100%;
  padding: 7px 12px 7px 32px;
  border: 1.5px solid var(--border, #d0d0d0);
  border-radius: 8px;
  font-size: .84rem;
  background: var(--surface-2, #f8f9fa);
  color: var(--text-primary, #1a2e1f);
  outline: none;
}
[data-theme="dark"] .today-search input {
  background: #162018;
  color: #e8f5e9;
  border-color: #2e4535;
}
.today-search input:focus { border-color: #1A592D; }
</style>

<?php if ($flash = getFlash()): ?>
<div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show mb-3">
  <?= e($flash['message']) ?>
  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<?php
$doctorSlots = [];
foreach ($todaySlots as $slot) {
    $did = (int)($slot['doctor_id'] ?? 0);
    if (!$did) continue;
    if (!isset($doctorSlots[$did])) {
        $doctorSlots[$did] = [
            'name'      => $slot['doctor_name']    ?? '—',
            'specialty' => $slot['specialty_name'] ?? '',
            'color'     => $slot['specialty_color'] ?? '#4CAF50',
            'doctor_id' => $did,
            'slots'     => [],
        ];
    }
    $doctorSlots[$did]['slots'][] = $slot;
}

$totalScheduled = count($doctorSlots);
$noClinicCount  = 0;
$cutOffCount    = 0;
$regularCount   = 0;
foreach ($doctorSlots as $d) {
    foreach ($d['slots'] as $s) {
        $t = $s['slot_type'] ?? 'Regular';
        if ($t === 'No-Clinic') $noClinicCount++;
        elseif ($t === 'Cut-Off') $cutOffCount++;
        else $regularCount++;
    }
}
?>

<div class="page-header">
  <div>
    <h1 class="page-title">
      <i class="bi bi-calendar-check-fill me-2"></i>Today's Clinic
    </h1>
    <p class="page-subtitle">
      <?= date('l, F j, Y') ?> — <?= $today ?>'s Schedule
    </p>
  </div>
  <div class="d-flex gap-2">
    <a href="<?= url('doctors','printSchedule') ?>" target="_blank"
       class="btn btn-outline-secondary">
      <i class="bi bi-printer-fill me-1"></i>Print Schedule
    </a>
    <a href="<?= url('doctors','weeklySchedule') ?>" class="btn btn-outline-info">
      <i class="bi bi-grid-3x3-gap-fill me-1"></i>Full Week
    </a>
  </div>
</div>

<!-- Summary bar -->
<div class="today-summary">
  <strong style="font-size:.8rem;color:var(--text-muted);">TODAY:</strong>
  <span class="summary-chip" style="background:#e8f5e9;color:#1A592D;border:1.5px solid #a5d6a7;">
    <i class="bi bi-person-badge-fill"></i><?= $totalScheduled ?> Doctors Scheduled
  </span>
  <span class="summary-chip" style="background:#e3f2fd;color:#0d47a1;border:1.5px solid #90caf9;">
    <i class="bi bi-clock-fill"></i><?= $regularCount ?> Regular Clinics
  </span>
  <span class="summary-chip" style="background:#fff3e0;color:#E65100;border:1.5px solid #ffcc80;">
    <i class="bi bi-exclamation-circle-fill"></i><?= $cutOffCount ?> Cut-Off
  </span>
  <span class="summary-chip" style="background:#f5f5f5;color:#424242;border:1.5px solid #bdbdbd;">
    <i class="bi bi-slash-circle"></i><?= $noClinicCount ?> No-Clinic
  </span>
  <span style="font-size:.76rem;color:var(--text-muted);margin-left:auto;">
    Auto-refreshes every 5 minutes
  </span>
</div>

<!-- Filter + Search row -->
<div class="d-flex align-items-center gap-3 mb-4 flex-wrap">
  <div class="today-tabs">
    <button class="today-tab active" onclick="filterToday('all', this)">All</button>
    <button class="today-tab" onclick="filterToday('regular', this)">Regular</button>
    <button class="today-tab" onclick="filterToday('cut-off', this)">Cut-Off</button>
    <button class="today-tab" onclick="filterToday('no-clinic', this)">No-Clinic</button>
  </div>
  <div class="today-search">
    <i class="bi bi-search"></i>
    <input type="text" id="todaySearch" placeholder="Search doctor..."
           oninput="searchToday()">
  </div>
</div>

<?php if (empty($doctorSlots)): ?>
<div class="card">
  <div class="card-body text-center py-5">
    <i class="bi bi-calendar-x" style="font-size:3rem;opacity:.25;display:block;margin-bottom:12px;"></i>
    <div style="color:var(--text-muted);font-size:.95rem;">
      No doctors scheduled for <?= $today ?>.
    </div>
    <a href="<?= url('doctors','weeklySchedule') ?>" class="btn btn-primary mt-3">
      <i class="bi bi-grid-3x3-gap-fill me-1"></i>View Full Weekly Schedule
    </a>
  </div>
</div>
<?php else: ?>

<div class="row g-3" id="todayGrid">
  <?php foreach ($doctorSlots as $did => $info): ?>
  <?php
  $slotTypes  = array_map(fn($s) => strtolower($s['slot_type'] ?? 'regular'), $info['slots']);
  $filterAttr = implode(' ', array_unique($slotTypes));
  require_once ROOT . '/models/Doctor.php';
  static $doctorModel = null;
  if (!$doctorModel) $doctorModel = new Doctor();
  $doctorRow = $doctorModel->findById($did);
  $curStatus = $doctorRow['status'] ?? 'Available';
  $roomNum   = $doctorRow['room_number'] ?? null;

  // Use getSlotColors for spec badge color too
  $specColors = DoctorSchedule::getSlotColors('Regular', $info['specialty']);
  ?>
  <div class="col-md-6 col-xl-4 today-doctor-card"
       data-name="<?= strtolower(e($info['name'])) ?>"
       data-slots="<?= $filterAttr ?>">
    <div class="today-card h-100">

      <!-- Card Header -->
      <div class="today-card-header">
        <div>
          <div class="today-doctor-name"><?= e($info['name']) ?></div>
          <?php if ($info['specialty']): ?>
          <span class="spec-badge mt-1"
                style="background:<?= $specColors['bg'] ?>;color:<?= $specColors['text'] ?>;border:1.5px solid <?= $specColors['border'] ?>;">
            <?= e($info['specialty']) ?>
          </span>
          <?php endif; ?>
        </div>
        <div class="d-flex flex-column align-items-end gap-1">
          <?= statusBadge($curStatus) ?>
          <?php if ($roomNum): ?>
          <span style="font-size:.72rem;font-weight:700;
                       background:rgba(21,101,192,.1);color:#0d47a1;
                       border:1px solid rgba(21,101,192,.25);
                       padding:3px 9px;border-radius:7px;">
            <i class="bi bi-building" style="font-size:.65rem;margin-right:3px;"></i>Rm <?= e($roomNum) ?>
          </span>
          <?php endif; ?>
        </div>
      </div>

      <!-- Slots -->
      <div class="today-card-body">
        <?php foreach ($info['slots'] as $slot):
          $slotType = $slot['slot_type'] ?? 'Regular';
          $colors   = DoctorSchedule::getSlotColors($slotType, $info['specialty']);

          $slotBg   = $colors['bg'];
          $slotTxt  = $colors['text'];  // '#ffffff' or '#1a0a00' or '#880E4F'
          $border   = $colors['border'];

          // Pill: slightly darker overlay on the slot bg
          // For light text slots: semi-white pill bg; for dark text slots: semi-black pill bg
          $isWhiteTxt = ($slotTxt === '#ffffff');
          $pillBg     = $isWhiteTxt ? 'rgba(0,0,0,.25)'   : 'rgba(0,0,0,.12)';
          $pillBdr    = $isWhiteTxt ? 'rgba(255,255,255,.35)' : 'rgba(0,0,0,.2)';

          // Room badge & time: same color as slot text, full opacity
          $timeTxt    = $slotTxt;
          $roomBg     = $isWhiteTxt ? 'rgba(255,255,255,.2)' : 'rgba(0,0,0,.1)';
          $roomBdr    = $isWhiteTxt ? 'rgba(255,255,255,.4)' : 'rgba(0,0,0,.18)';
        ?>
        <div class="today-slot"
             style="background:<?= $slotBg ?>;color:<?= $slotTxt ?>;
                    box-shadow:inset 0 0 0 1.5px <?= $border ?>;">

          <span class="today-slot-pill"
                style="background:<?= $pillBg ?>;color:<?= $slotTxt ?>;border:1.5px solid <?= $pillBdr ?>;">
            <?= $colors['label'] ?: e($slotType) ?>
          </span>

          <?php if ($slotType !== 'No-Clinic' && $slotType !== 'Leave'): ?>
          <span class="today-time" style="color:<?= $timeTxt ?>;">
            <i class="bi bi-clock-fill" style="opacity:.8;"></i>
            <?= formatTime($slot['start_time']) ?> – <?= formatTime($slot['end_time']) ?>
          </span>
          <?php elseif ($slotType === 'No-Clinic'): ?>
          <span class="today-time" style="color:<?= $timeTxt ?>;">
            <i class="bi bi-slash-circle-fill" style="opacity:.8;"></i>No clinic today
          </span>
          <?php else: ?>
          <span class="today-time" style="color:<?= $timeTxt ?>;">
            <i class="bi bi-calendar-x-fill" style="opacity:.8;"></i>Doctor on leave
          </span>
          <?php endif; ?>

          <?php if (!empty($slot['room_number'])): ?>
          <span class="today-room-badge"
                style="background:<?= $roomBg ?>;color:<?= $slotTxt ?>;border:1px solid <?= $roomBdr ?>;">
            Rm <?= e($slot['room_number']) ?>
          </span>
          <?php endif; ?>

        </div>
        <?php endforeach; ?>
      </div>

    </div>
  </div>
  <?php endforeach; ?>
</div>

<div id="todayNoResults" style="display:none;text-align:center;padding:48px;
     color:var(--text-muted,#888);">
  <i class="bi bi-search" style="font-size:2.5rem;display:block;margin-bottom:10px;opacity:.3;"></i>
  No doctors match your filter.
</div>

<?php endif; ?>

</div>
<?php include ROOT . '/includes/footer.php'; ?>

<script>
function filterToday(type, btn) {
  document.querySelectorAll('.today-tab').forEach(function(t) { t.classList.remove('active'); });
  btn.classList.add('active');
  var cards = document.querySelectorAll('.today-doctor-card');
  var visible = 0;
  cards.forEach(function(card) {
    var slots = card.getAttribute('data-slots') || '';
    var show = type === 'all' || slots.includes(type);
    card.style.display = show ? '' : 'none';
    if (show) visible++;
  });
  checkNoResults(visible);
}

function searchToday() {
  var q     = (document.getElementById('todaySearch').value || '').toLowerCase().trim();
  var cards = document.querySelectorAll('.today-doctor-card');
  var visible = 0;
  cards.forEach(function(card) {
    var name = card.getAttribute('data-name') || '';
    var show = !q || name.includes(q);
    card.style.display = show ? '' : 'none';
    if (show) visible++;
  });
  checkNoResults(visible);
}

function checkNoResults(visible) {
  var noRes = document.getElementById('todayNoResults');
  if (noRes) noRes.style.display = visible === 0 ? 'block' : 'none';
}

setTimeout(function() { window.location.reload(); }, 300000);
</script>