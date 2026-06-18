<?php if (!defined('ROOT')) { http_response_code(403); exit; } ?>
<?php include ROOT . '/includes/header.php'; ?>
<?php include ROOT . '/includes/sidebar.php'; ?>
<div class="main-content">
<script>var BASE_URL='<?= BASE_URL ?>';</script>

<style>
/* ── Doctors Page Styles ──────────────────────────────────── */

/* Search & Filter bar */
.doc-filters {
  background: var(--surface, #fff);
  border: 1px solid var(--border, #e0e7e3);
  border-radius: 12px;
  padding: 14px 18px;
  margin-bottom: 18px;
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
  align-items: center;
}
[data-theme="dark"] .doc-filters {
  background: #1a2e22;
  border-color: #2e4535;
}

.doc-search-wrap {
  position: relative;
  flex: 1;
  min-width: 200px;
}
.doc-search-wrap i {
  position: absolute;
  left: 11px;
  top: 50%;
  transform: translateY(-50%);
  color: #1A592D;
  font-size: .9rem;
  pointer-events: none;
}
[data-theme="dark"] .doc-search-wrap i { color: #69f0ae; }

.doc-search-input {
  width: 100%;
  padding: 8px 12px 8px 34px;
  border: 1.5px solid var(--border, #d0d0d0);
  border-radius: 8px;
  font-size: .85rem;
  background: var(--surface-2, #f8f9fa);
  color: var(--text-primary, #1a2e1f);
  outline: none;
  transition: border-color .2s, box-shadow .2s;
}
[data-theme="dark"] .doc-search-input {
  background: #162018;
  color: #e8f5e9;
  border-color: #2e4535;
}
.doc-search-input:focus {
  border-color: #1A592D;
  box-shadow: 0 0 0 3px rgba(26,89,45,.12);
}
[data-theme="dark"] .doc-search-input:focus {
  border-color: #4CAF50;
  box-shadow: 0 0 0 3px rgba(76,175,80,.15);
}
.doc-search-input::placeholder { color: #a0b5a6; }
[data-theme="dark"] .doc-search-input::placeholder { color: #4a6a52; }

.doc-spec-select {
  padding: 8px 14px;
  border: 1.5px solid var(--border, #d0d0d0);
  border-radius: 8px;
  font-size: .85rem;
  background: var(--surface-2, #f8f9fa);
  color: var(--text-primary, #1a2e1f);
  min-width: 180px;
  outline: none;
  cursor: pointer;
  transition: border-color .2s;
}
[data-theme="dark"] .doc-spec-select {
  background: #162018;
  color: #e8f5e9;
  border-color: #2e4535;
}
.doc-spec-select:focus {
  border-color: #1A592D;
  box-shadow: 0 0 0 3px rgba(26,89,45,.12);
}

/* Table container */
.doc-table-wrap {
  background: var(--surface, #fff);
  border: 1px solid var(--border, #e0e7e3);
  border-radius: 14px;
  overflow: hidden;
}
[data-theme="dark"] .doc-table-wrap {
  background: #1a2e22;
  border-color: #2e4535;
}

/* Table */
.doc-table {
  width: 100%;
  border-collapse: collapse;
}
.doc-table thead tr {
  background: #1A592D;
}
.doc-table thead th {
  padding: 12px 14px;
  font-size: .72rem;
  font-weight: 800;
  letter-spacing: .07em;
  text-transform: uppercase;
  color: #fff;
  white-space: nowrap;
  border: none;
}
.doc-table tbody tr {
  border-bottom: 1px solid var(--border, #e8f0ea);
  transition: background .12s;
}
[data-theme="dark"] .doc-table tbody tr {
  border-bottom-color: #243828;
}
.doc-table tbody tr:last-child { border-bottom: none; }
.doc-table tbody tr:hover {
  background: rgba(26,89,45,.03);
}
[data-theme="dark"] .doc-table tbody tr:hover {
  background: rgba(76,175,80,.06);
}
.doc-table tbody td {
  padding: 13px 14px;
  font-size: .85rem;
  color: var(--text-primary, #1a2e1f);
  vertical-align: middle;
}
[data-theme="dark"] .doc-table tbody td {
  color: #d4e8d8;
}

/* Doctor name */
.doc-fullname {
  font-weight: 700;
  font-size: .88rem;
  color: var(--text-primary, #1a2e1f);
}
[data-theme="dark"] .doc-fullname { color: #e8f5e9; }

/* Subspecialty badge — dark mode visible */
.doc-subspec-badge {
  display: inline-block;
  padding: 2px 10px;
  border-radius: 6px;
  font-size: .74rem;
  font-weight: 600;
  background: rgba(26,89,45,.08);
  color: #1A592D;
  border: 1px solid rgba(26,89,45,.2);
  white-space: nowrap;
}
[data-theme="dark"] .doc-subspec-badge {
  background: rgba(76,175,80,.15);
  color: #a5d6a7;
  border-color: rgba(76,175,80,.3);
}

/* Room badge */
.doc-room-badge {
  display: inline-block;
  padding: 2px 10px;
  border-radius: 6px;
  font-size: .74rem;
  font-weight: 700;
  background: rgba(33,150,243,.1);
  color: #1565C0;
  border: 1px solid rgba(33,150,243,.25);
}
[data-theme="dark"] .doc-room-badge {
  background: rgba(33,150,243,.18);
  color: #90caf9;
  border-color: rgba(33,150,243,.35);
}

/* Email / phone text */
.doc-email, .doc-phone {
  font-size: .8rem;
  color: var(--text-muted, #6a8a6e);
}
[data-theme="dark"] .doc-email, [data-theme="dark"] .doc-phone {
  color: #6a9a72;
}

/* Row number */
.doc-num {
  color: var(--text-muted, #a0b5a6);
  font-size: .78rem;
  font-weight: 600;
  text-align: center;
  width: 40px;
}

/* Empty state */
.doc-empty {
  text-align: center;
  padding: 60px 20px;
  color: var(--text-muted, #888);
}
.doc-empty i {
  font-size: 3rem;
  display: block;
  margin-bottom: 12px;
  opacity: .25;
}

/* Active filter pill */
.active-filter-pill {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 3px 12px;
  border-radius: 20px;
  font-size: .78rem;
  font-weight: 700;
  color: #fff;
  background: #1A592D;
}
[data-theme="dark"] .active-filter-pill { background: #2e5c36; }

/* Result count */
.doc-count-badge {
  font-size: .75rem;
  font-weight: 700;
  color: var(--text-muted, #6a8a6e);
  background: var(--surface-2, #f0f4f1);
  border: 1px solid var(--border, #dde8e0);
  padding: 3px 10px;
  border-radius: 20px;
}
[data-theme="dark"] .doc-count-badge {
  background: #162018;
  color: #6a9a72;
  border-color: #2e4535;
}
</style>

<?php if ($flash = getFlash()): ?>
<div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show">
  <?= e($flash['message']) ?>
  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="page-header">
  <div>
    <h1 class="page-title"><i class="bi bi-person-badge-fill me-2"></i>Doctors</h1>
    <p class="page-subtitle">Manage hospital doctors and availability</p>
  </div>
  <div class="d-flex gap-2">
    <a href="<?= url('doctors','weeklySchedule') ?>" class="btn btn-outline-info">
      <i class="bi bi-calendar3-week-fill me-1"></i>Weekly Schedule
    </a>
    <a href="<?= url('doctors','add') ?>" class="btn btn-primary">
      <i class="bi bi-plus-circle me-1"></i>Add Doctor
    </a>
  </div>
</div>

<!-- Filter Bar -->
<div class="doc-filters">
  <i class="bi bi-funnel-fill" style="color:#1A592D;font-size:1rem;flex-shrink:0;"></i>

  <!-- Live search -->
  <div class="doc-search-wrap">
    <i class="bi bi-search"></i>
    <input type="text" id="docSearch" class="doc-search-input"
           placeholder="Search by name, email, phone..."
           oninput="applyDocFilters()">
  </div>

  <!-- Specialty filter -->
  <select id="docSpecialty" class="doc-spec-select" onchange="applyDocFilters()">
    <option value="">— All Specialties —</option>
    <?php foreach ($specialties as $sp): ?>
    <option value="<?= strtolower(e($sp['name'])) ?>"
            data-color="<?= e($sp['color']) ?>"
      <?= ($selectedSpecialty ?? 0) == $sp['id'] ? 'selected' : '' ?>>
      <?= e($sp['name']) ?>
    </option>
    <?php endforeach; ?>
  </select>

  <!-- Slot Type filter -->
  <select id="docSlotType" class="doc-spec-select" onchange="applyDocFilters()" style="min-width:175px;">
    <option value="">— All Slot Types —</option>
    <option value="regular">Regular Clinic</option>
    <option value="by-appointment">By Appointment</option>
    <option value="no-clinic">No Clinic</option>
    <option value="cut-off">Cut-Off</option>
    <option value="cancel-clinic">Cancel Clinic</option>
    <option value="leave">Doctor on Leave</option>
  </select>

  <!-- Clear button -->
  <button onclick="clearDocFilters()" class="btn btn-sm btn-outline-secondary">
    <i class="bi bi-x-lg me-1"></i>Clear
  </button>

  <!-- Count -->
  <span id="docCount" class="doc-count-badge ms-auto"></span>
</div>

<!-- Active filter pills -->
<?php if (!empty($selectedSpecialty)): ?>
<?php $activeSp = null; foreach ($specialties as $sp) { if ($sp['id'] == $selectedSpecialty) { $activeSp = $sp; break; } } ?>
<?php if ($activeSp): ?>
<div class="mb-3 d-flex align-items-center gap-2">
  <span class="text-muted small">Filtering by:</span>
  <span class="spec-badge" style="background:<?= e($activeSp['color']) ?>">
    <?= e($activeSp['name']) ?>
  </span>
  <span class="text-muted small">(<?= count($doctors) ?> doctor<?= count($doctors) === 1 ? '' : 's' ?>)</span>
  <a href="<?= url('doctors') ?>" class="btn btn-sm btn-outline-secondary py-0 px-2"
     style="font-size:.72rem;">
    <i class="bi bi-x-lg"></i> Clear
  </a>
</div>
<?php endif; ?>
<?php endif; ?>

<!-- Table -->
<div class="doc-table-wrap">
  <table class="doc-table" id="docTable">
    <thead>
      <tr>
        <th class="doc-num">#</th>
        <th>Full Name</th>
        <th>Specialty</th>
        <th>Subspecialty</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Room</th>
        <th>Status</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody id="docTableBody">
      <?php if (empty($doctors)): ?>
      <tr>
        <td colspan="9">
          <div class="doc-empty">
            <i class="bi bi-person-x-fill"></i>
            No doctors found.
          </div>
        </td>
      </tr>
      <?php else: ?>
      <?php foreach ($doctors as $i => $d):
        $doctorSlotTypes = $todaySlotsByDoctor[$d['id']] ?? [];
        $slotTypesAttr   = strtolower(implode(' ', $doctorSlotTypes));
      ?>
      <tr class="doc-row"
          data-name="<?= strtolower(e($d['full_name'])) ?>"
          data-email="<?= strtolower(e($d['email'] ?? '')) ?>"
          data-phone="<?= e($d['phone'] ?? '') ?>"
          data-specialty="<?= strtolower(e($d['specialty_name'] ?? '')) ?>"
          data-status="<?= strtolower(e($d['status'])) ?>"
          data-slot-types="<?= e($slotTypesAttr) ?>">

        <td class="doc-num"><?= $i + 1 ?></td>

        <td>
          <div class="doc-fullname"><?= e($d['full_name']) ?></div>
        </td>

        <td>
          <?php
            $spColors = DoctorSchedule::getSlotColors('Regular', $d['specialty_name'] ?? '');
            $spBg     = $spColors['bg'];
            $spTxt    = $spColors['text'];  // already '#ffffff' or '#000000'
            $spLabel  = $d['specialty_name'] ?? '—';
          ?>
          <span class="spec-badge" style="background:<?= $spBg ?>;color:<?= $spTxt ?>;border-color:rgba(0,0,0,.15);">
            <?= e($spLabel) ?>
          </span>
        </td>

        <td>
          <?php if (!empty($d['subspecialty'])): ?>
          <span class="doc-subspec-badge"><?= e($d['subspecialty']) ?></span>
          <?php else: ?>
          <span style="color:var(--text-muted,#a0b5a6);font-size:.8rem;">—</span>
          <?php endif; ?>
        </td>

        <td class="doc-email"><?= e($d['email'] ?? '—') ?></td>
        <td class="doc-phone"><?= e($d['phone'] ?? '—') ?></td>

        <td>
          <?php if (!empty($d['room_number'])): ?>
          <span class="doc-room-badge">
            <i class="bi bi-door-closed-fill me-1" style="font-size:.65rem;"></i>Rm <?= e($d['room_number']) ?>
          </span>
          <?php else: ?>
          <span style="color:var(--text-muted,#a0b5a6);font-size:.8rem;">—</span>
          <?php endif; ?>
        </td>

        <td><?= statusBadge($d['status']) ?></td>

        <td>
          <div class="d-flex gap-1 flex-wrap">
            <a href="<?= url('doctors','schedule') ?>&id=<?= $d['id'] ?>"
               class="btn btn-sm btn-outline-info" title="View Schedule">
              <i class="bi bi-calendar-week-fill"></i>
            </a>
            <a href="<?= url('doctors','hmo') ?>&id=<?= $d['id'] ?>"
               class="btn btn-sm btn-outline-success" title="HMO Accreditations">
              <i class="bi bi-shield-check"></i>
            </a>
            <a href="<?= url('doctors','edit') ?>&id=<?= $d['id'] ?>"
               class="btn btn-sm btn-outline-primary" title="Edit">
              <i class="bi bi-pencil-fill"></i>
            </a>
            <?php if (isAdmin()): ?>
            <form id="del-doc-<?= $d['id'] ?>" method="POST"
                  action="<?= url('doctors','delete') ?>" class="d-inline">
              <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
              <input type="hidden" name="id" value="<?= $d['id'] ?>">
              <button type="button" class="btn btn-sm btn-outline-danger" title="Delete"
                      onclick="confirmDelete('del-doc-<?= $d['id'] ?>','<?= e(addslashes($d['full_name'])) ?>')">
                <i class="bi bi-trash-fill"></i>
              </button>
            </form>
            <?php endif; ?>
          </div>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>

  <!-- No results -->
  <div id="docNoResults" style="display:none;text-align:center;padding:48px;
       color:var(--text-muted,#888);">
    <i class="bi bi-search" style="font-size:2.5rem;display:block;margin-bottom:10px;opacity:.3;"></i>
    No doctors match your search or filter.
  </div>
</div>

<?php include ROOT . '/includes/footer.php'; ?>

<script>
function applyDocFilters() {
  var search   = (document.getElementById('docSearch').value    || '').toLowerCase().trim();
  var spec     = (document.getElementById('docSpecialty').value || '').toLowerCase().trim();
  var slotType = (document.getElementById('docSlotType').value  || '').toLowerCase().trim();

  var rows    = document.querySelectorAll('.doc-row');
  var visible = 0;

  rows.forEach(function(row) {
    var name      = row.getAttribute('data-name')       || '';
    var email     = row.getAttribute('data-email')      || '';
    var phone     = row.getAttribute('data-phone')      || '';
    var dSpec     = row.getAttribute('data-specialty')  || '';
    var dSlots    = row.getAttribute('data-slot-types') || '';

    var matchSearch   = !search   || name.includes(search) || email.includes(search) || phone.includes(search);
    var matchSpec     = !spec     || dSpec.includes(spec);
    var matchSlotType = !slotType || dSlots.includes(slotType);

    var show = matchSearch && matchSpec && matchSlotType;
    row.style.display = show ? '' : 'none';
    if (show) visible++;
  });

  var countEl = document.getElementById('docCount');
  if (countEl) countEl.textContent = visible + ' doctor' + (visible === 1 ? '' : 's');

  var noRes = document.getElementById('docNoResults');
  if (noRes) noRes.style.display = visible === 0 ? 'block' : 'none';
}

function clearDocFilters() {
  document.getElementById('docSearch').value    = '';
  document.getElementById('docSpecialty').value = '';
  document.getElementById('docSlotType').value  = '';
  applyDocFilters();
}

// Init count on load
applyDocFilters();
</script>