<?php include ROOT . '/includes/header.php'; ?>
<?php include ROOT . '/includes/sidebar.php'; ?>
<div class="main-content">
<script>var BASE_URL='<?= BASE_URL ?>';</script>

<style>
/* ── Weekly Schedule Page Styles ───────────────────────── */
.ws-page { padding: 0; }

/* Filter bar */
.ws-filterbar {
  background: var(--surface, #fff);
  border: 1px solid var(--border, #e0e0e0);
  border-radius: 12px;
  padding: 14px 18px;
  margin-bottom: 18px;
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
  align-items: center;
}
[data-theme="dark"] .ws-filterbar {
  background: var(--surface, #1e2d22);
  border-color: var(--border, #2e4535);
}

.ws-filterbar input,
.ws-filterbar select {
  border-radius: 8px;
  border: 1px solid var(--border, #d0d0d0);
  padding: 7px 12px;
  font-size: .85rem;
  background: var(--surface-2, #f8f9fa);
  color: var(--text-primary, #1a2e1f);
  outline: none;
  transition: border-color .2s;
}
[data-theme="dark"] .ws-filterbar input,
[data-theme="dark"] .ws-filterbar select {
  background: #162018;
  color: #e8f5e9;
  border-color: #2e4535;
}
.ws-filterbar input:focus,
.ws-filterbar select:focus {
  border-color: #1A592D;
  box-shadow: 0 0 0 3px rgba(26,89,45,.12);
}

/* Legend */
.ws-legend {
  background: var(--surface, #fff);
  border: 1px solid var(--border, #e0e0e0);
  border-radius: 12px;
  padding: 10px 18px;
  margin-bottom: 18px;
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
  align-items: center;
}
[data-theme="dark"] .ws-legend {
  background: var(--surface, #1e2d22);
  border-color: #2e4535;
}

.legend-pill {
  padding: 4px 13px;
  border-radius: 20px;
  font-size: .77rem;
  font-weight: 700;
  letter-spacing: .03em;
  display: inline-flex;
  align-items: center;
  gap: 5px;
  border: 1.5px solid transparent;
}

/* Table wrapper */
.ws-table-wrap {
  background: var(--surface, #fff);
  border: 1px solid var(--border, #e0e0e0);
  border-radius: 14px;
  overflow: hidden;
}
[data-theme="dark"] .ws-table-wrap {
  background: #1e2d22;
  border-color: #2e4535;
}

.ws-table {
  width: 100%;
  border-collapse: separate;
  border-spacing: 0;
  min-width: 1100px;
}

/* Header row */
.ws-table thead tr {
  background: #1A592D;
}
.ws-table thead th {
  padding: 14px 12px;
  font-size: .78rem;
  font-weight: 800;
  letter-spacing: .06em;
  text-transform: uppercase;
  color: #fff;
  border: none;
  text-align: center;
}
.ws-table thead th.col-doctor {
  text-align: left;
  width: 190px;
  min-width: 190px;
}
.ws-table thead th.col-today {
  background: #145224;
}

/* Doctor rows */
.ws-table tbody tr {
  border-bottom: 1px solid var(--border, #e8f0ea);
  transition: background .12s;
}
[data-theme="dark"] .ws-table tbody tr {
  border-bottom-color: #2e4535;
}
.ws-table tbody tr:last-child { border-bottom: none; }
.ws-table tbody tr:hover {
  background: rgba(26,89,45,.03);
}
[data-theme="dark"] .ws-table tbody tr:hover {
  background: rgba(76,175,80,.05);
}

/* Doctor name cell */
.ws-doctor-cell {
  padding: 14px 16px;
  vertical-align: middle;
  background: var(--surface-2, #f8faf8);
  border-right: 2px solid var(--border, #e0e0e0);
  min-width: 190px;
}
[data-theme="dark"] .ws-doctor-cell {
  background: #162018;
  border-right-color: #2e4535;
}
.ws-doctor-name {
  font-size: .88rem;
  font-weight: 700;
  color: var(--text-primary, #1a2e1f);
  margin-bottom: 2px;
}
[data-theme="dark"] .ws-doctor-name { color: #e8f5e9; }
.ws-doctor-spec {
  font-size: .72rem;
  color: var(--text-muted, #6a8a6e);
  margin-bottom: 5px;
}
.ws-full-link {
  font-size: .68rem;
  color: #1A592D;
  text-decoration: none;
  font-weight: 600;
}
[data-theme="dark"] .ws-full-link { color: #69f0ae; }
.ws-full-link:hover { text-decoration: underline; }

/* Day cell */
.ws-day-cell {
  padding: 8px;
  vertical-align: top;
  border-right: 1px solid var(--border, #e8f0ea);
  min-width: 130px;
}
[data-theme="dark"] .ws-day-cell { border-right-color: #2e4535; }
.ws-day-cell:last-child { border-right: none; }
.ws-day-cell.today-col {
  background: rgba(26,89,45,.04);
}
[data-theme="dark"] .ws-day-cell.today-col {
  background: rgba(76,175,80,.06);
}

/* Slot card */
.ws-slot {
  border-radius: 8px;
  padding: 8px 10px;
  margin-bottom: 6px;
  border-left: 4px solid transparent;
  position: relative;
}
.ws-slot-label {
  font-size: .8rem;
  font-weight: 800;
  letter-spacing: .04em;
  margin-bottom: 2px;
}
.ws-slot-time {
  font-size: .73rem;
  margin-bottom: 5px;
  display: flex;
  align-items: center;
  gap: 4px;
}
.ws-slot-no-clinic {
  font-size: .72rem;
  font-style: italic;
  margin-bottom: 5px;
  opacity: .85;
}
.ws-slot-actions {
  display: flex;
  gap: 4px;
}
.ws-btn {
  font-size: .67rem;
  padding: 2px 8px;
  border-radius: 5px;
  border: none;
  cursor: pointer;
  display: inline-flex;
  align-items: center;
  gap: 3px;
  font-weight: 700;
  text-decoration: none;
  transition: opacity .15s;
}
.ws-btn:hover { opacity: .8; text-decoration: none; }

/* Add Slot button */
.ws-add-btn {
  display: block;
  text-align: center;
  font-size: .72rem;
  font-weight: 600;
  color: #1A592D;
  text-decoration: none;
  padding: 5px 4px;
  margin-top: 2px;
  border: 1.5px dashed #a8c5aa;
  border-radius: 7px;
  background: rgba(26,89,45,.03);
  transition: background .15s, border-color .15s;
}
[data-theme="dark"] .ws-add-btn {
  color: #69f0ae;
  border-color: #2e5c36;
  background: rgba(76,175,80,.05);
}
.ws-add-btn:hover {
  background: rgba(26,89,45,.1);
  border-color: #1A592D;
  text-decoration: none;
}
[data-theme="dark"] .ws-add-btn:hover {
  background: rgba(76,175,80,.12);
  border-color: #4CAF50;
}

/* No-doctor row message */
.ws-empty {
  text-align: center;
  padding: 48px;
  color: var(--text-muted, #888);
  font-size: .9rem;
}

/* Hidden by filter */
.ws-row-hidden { display: none !important; }
</style>

<!-- Page Header -->
<div class="page-header">
  <div>
    <h1 class="page-title">
      <i class="bi bi-grid-3x3-gap-fill me-2"></i>Weekly Schedule
    </h1>
    <p class="page-subtitle">All doctors — this week at a glance</p>
  </div>
  <a href="<?= url('doctors') ?>" class="btn btn-outline-secondary">
    <i class="bi bi-arrow-left me-1"></i>Back to Doctors
  </a>
</div>

<!-- Filter Bar -->
<div class="ws-filterbar">
  <i class="bi bi-funnel-fill" style="color:#1A592D;font-size:1rem;"></i>
  <strong style="font-size:.82rem;color:var(--text-muted,#6a8a6e);">FILTER:</strong>

  <!-- Search -->
  <input type="text" id="wsSearch" placeholder="🔍 Search doctor..."
         style="width:200px;" oninput="applyWsFilters()">

  <!-- Specialty filter -->
  <select id="wsSpecialty" onchange="applyWsFilters()" style="min-width:180px;">
    <option value="">— All Specialties —</option>
    <?php
    require_once ROOT . '/models/Specialty.php';
    $specModel   = new Specialty();
    $allSpecialties = $specModel->findAll();
    foreach ($allSpecialties as $sp):
    ?>
    <option value="<?= strtolower(e($sp['name'])) ?>">
      <?= e($sp['name']) ?>
    </option>
    <?php endforeach; ?>
  </select>

  <!-- Slot type filter -->
  <select id="wsSlotType" onchange="applyWsFilters()" style="min-width:180px;">
    <option value="">— All Slot Types —</option>
    <option value="regular">Regular</option>
    <option value="no-clinic">No Clinic</option>
    <option value="cut-off">Cut-Off</option>
    <option value="cancel-clinic">Cancel Clinic</option>
    <option value="by-appointment">By Appointment</option>
    <option value="leave">On Leave</option>
  </select>

  <button onclick="clearWsFilters()" class="btn btn-sm btn-outline-secondary">
    <i class="bi bi-x-lg me-1"></i>Clear
  </button>

  <!-- Result count -->
  <span id="wsCount" style="font-size:.78rem;color:var(--text-muted,#888);margin-left:auto;"></span>
</div>

<!-- Legend -->
<div class="ws-legend">
  <strong style="font-size:.75rem;color:var(--text-muted,#6a8a6e);margin-right:4px;">LEGEND:</strong>
  <span class="legend-pill" style="background:#2196F3;color:#fff;border-color:#1565C0;">● IM</span>
  <span class="legend-pill" style="background:#FFC107;color:#000;border-color:#F9A825;">● Surgery</span>
  <span class="legend-pill" style="background:#4CAF50;color:#fff;border-color:#2E7D32;">● PEDIA</span>
  <span class="legend-pill" style="background:#E91E63;color:#fff;border-color:#880E4F;">● OB-GYNE</span>
  <span class="legend-pill" style="background:#9E9E9E;color:#fff;border-color:#757575;">● No Clinic</span>
  <span class="legend-pill" style="background:#FF9800;color:#fff;border-color:#E65100;">● Cut-Off</span>
  <span class="legend-pill" style="background:#FF5722;color:#fff;border-color:#BF360C;">● Cancel Clinic</span>
  <span class="legend-pill" style="background:#00BCD4;color:#fff;border-color:#00838F;">● By Appt</span>
  <span class="legend-pill" style="background:#AA7FFF;color:#fff;border-color:#7C4DFF;">● On Leave</span>
</div>

<?php
$today = date('l');

// Build slot lookup indexed by doctor_id + day
$slotsByDoctor = [];
foreach ($grid as $day => $slots) {
    foreach ($slots as $slot) {
        $did = $slot['doctor_id'] ?? null;
        if ($did) {
            $slotsByDoctor[(int)$did][$day][] = $slot;
        }
    }
}
?>

<!-- Schedule Table -->
<div class="ws-table-wrap">
  <div style="overflow-x:auto;">
    <table class="ws-table" id="wsTable">
      <thead>
        <tr>
          <th class="col-doctor">Doctor</th>
          <?php foreach ($days as $day): ?>
          <th class="<?= $day === $today ? 'col-today' : '' ?>">
            <?= $day ?>
            <?php if ($day === $today): ?>
            <br><span style="background:#FFC107;color:#000;font-size:.6rem;
                             padding:1px 6px;border-radius:8px;font-weight:800;">TODAY</span>
            <?php endif; ?>
          </th>
          <?php endforeach; ?>
        </tr>
      </thead>
      <tbody id="wsBody">
        <?php if (empty($doctors)): ?>
        <tr>
          <td colspan="8" class="ws-empty">
            <i class="bi bi-calendar-x" style="font-size:2.5rem;display:block;margin-bottom:8px;opacity:.3;"></i>
            No doctors found.
          </td>
        </tr>
        <?php else: ?>
        <?php foreach ($doctors as $doctor):
          $doctorId  = (int)$doctor['id'];
          $specialty = $doctor['specialty_name'] ?? '';
          $specLower = strtolower($specialty);
          $hasSlots  = !empty($slotsByDoctor[$doctorId]);
        ?>
        <tr class="ws-doctor-row"
            data-doctor="<?= strtolower(e($doctor['full_name'])) ?>"
            data-specialty="<?= $specLower ?>"
            data-has-slots="<?= $hasSlots ? '1' : '0' ?>">

          <!-- Doctor name cell -->
          <td class="ws-doctor-cell">
            <div class="ws-doctor-name"><?= e($doctor['full_name']) ?></div>
            <div class="ws-doctor-spec"><?= e($specialty) ?></div>
            <a href="<?= url('doctors','schedule') ?>&id=<?= $doctorId ?>"
               class="ws-full-link">
              <i class="bi bi-calendar2-week me-1"></i>Full Schedule
            </a>
          </td>

          <!-- Day columns -->
          <?php foreach ($days as $day):
            $daySlots = $slotsByDoctor[$doctorId][$day] ?? [];
          ?>
          <td class="ws-day-cell <?= $day === $today ? 'today-col' : '' ?>"
              data-day-slots="<?= implode(',', array_map(fn($s) => strtolower($s['slot_type'] ?? 'regular'), $daySlots)) ?>">

            <?php foreach ($daySlots as $slot):
              $slotType = $slot['slot_type'] ?? 'Regular';
              $colors   = DoctorSchedule::getSlotColors($slotType, $specialty);
              $isLight  = ($colors['text'] === '#000000');
              $txtColor = $isLight ? '#333333' : '#ffffff';
              $subColor = $isLight ? '#555555' : 'rgba(255,255,255,.88)';
              $btnBg    = $isLight ? 'rgba(0,0,0,.12)' : 'rgba(255,255,255,.2)';
              $shadow   = $isLight ? 'none' : '0 1px 2px rgba(0,0,0,.3)';
            ?>
            <div class="ws-slot"
                 style="background:<?= $colors['bg'] ?>;
                        border-left-color:<?= $colors['border'] ?>;"
                 data-slot-type="<?= strtolower($slotType) ?>">

              <!-- Label -->
              <div class="ws-slot-label"
                   style="color:<?= $txtColor ?>;text-shadow:<?= $shadow ?>;">
                <?= $colors['label'] ?: e($slotType) ?>
              </div>

              <!-- Time or No-Clinic message -->
              <?php if ($slotType === 'No-Clinic'): ?>
              <div class="ws-slot-no-clinic" style="color:<?= $subColor ?>;">
                <i class="bi bi-slash-circle me-1"></i>No clinic
              </div>
              <?php else: ?>
              <div class="ws-slot-time" style="color:<?= $subColor ?>;text-shadow:<?= $shadow ?>;">
                <i class="bi bi-clock"></i>
                <?= formatTime($slot['start_time']) ?> – <?= formatTime($slot['end_time']) ?>
              </div>
              <?php endif; ?>

              <!-- Actions -->
              <div class="ws-slot-actions">
                <a href="<?= url('doctors','editSchedule') ?>&sid=<?= $slot['schedule_id'] ?>"
                   class="ws-btn"
                   style="background:<?= $btnBg ?>;color:<?= $txtColor ?>;text-shadow:<?= $shadow ?>;">
                  <i class="bi bi-pencil-fill"></i> Edit
                </a>
                <form method="POST" action="<?= url('doctors','deleteSchedule') ?>"
                      class="d-inline"
                      onsubmit="return confirm('Remove this slot?')">
                  <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                  <input type="hidden" name="sid" value="<?= $slot['schedule_id'] ?>">
                  <button type="submit" class="ws-btn"
                          style="background:rgba(220,53,69,.18);color:#dc3545;">
                    <i class="bi bi-trash-fill"></i> Del
                  </button>
                </form>
              </div>
            </div>
            <?php endforeach; ?>

            <!-- Add Slot button always visible -->
            <a href="<?= url('doctors','addSchedule') ?>&id=<?= $doctorId ?>&day=<?= urlencode($day) ?>"
               class="ws-add-btn">
              <i class="bi bi-plus-circle me-1"></i>Add
            </a>

          </td>
          <?php endforeach; ?>
        </tr>
        <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- No results message -->
<div id="wsNoResults" style="display:none;text-align:center;padding:40px;
     color:var(--text-muted,#888);font-size:.9rem;">
  <i class="bi bi-search" style="font-size:2rem;display:block;margin-bottom:8px;opacity:.4;"></i>
  No doctors match your filter.
</div>

</div><!-- end main-content -->
<?php include ROOT . '/includes/footer.php'; ?>

<script>
function applyWsFilters() {
  var search    = (document.getElementById('wsSearch').value || '').toLowerCase().trim();
  var specialty = (document.getElementById('wsSpecialty').value || '').toLowerCase().trim();
  var slotType  = (document.getElementById('wsSlotType').value || '').toLowerCase().trim();

  var rows    = document.querySelectorAll('.ws-doctor-row');
  var visible = 0;

  rows.forEach(function(row) {
    var dName   = (row.getAttribute('data-doctor')    || '').toLowerCase();
    var dSpec   = (row.getAttribute('data-specialty') || '').toLowerCase();

    var matchSearch   = !search   || dName.includes(search);
    var matchSpecialty = !specialty || dSpec.includes(specialty);

    // Slot type filter — check if any day-cell has that slot type
    var matchSlot = true;
    if (slotType) {
      var dayCells = row.querySelectorAll('.ws-day-cell');
      matchSlot = false;
      dayCells.forEach(function(cell) {
        var slots = (cell.getAttribute('data-day-slots') || '');
        if (slots.includes(slotType)) matchSlot = true;
      });
    }

    var show = matchSearch && matchSpecialty && matchSlot;
    row.classList.toggle('ws-row-hidden', !show);
    if (show) visible++;
  });

  // Show/hide no-results
  document.getElementById('wsNoResults').style.display = visible === 0 ? 'block' : 'none';

  // Count label
  document.getElementById('wsCount').textContent =
    visible + ' doctor' + (visible === 1 ? '' : 's') + ' shown';
}

function clearWsFilters() {
  document.getElementById('wsSearch').value    = '';
  document.getElementById('wsSpecialty').value = '';
  document.getElementById('wsSlotType').value  = '';
  applyWsFilters();
}

// Init on load
applyWsFilters();
</script>