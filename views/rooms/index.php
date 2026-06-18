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

<style>
/* ── Page Header ────────────────────────────────────────── */
.rooms-page-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 16px;
  margin-bottom: 24px;
  padding: 20px 24px;
  background: linear-gradient(135deg, #1A592D 0%, #2e7d32 60%, #1565C0 100%);
  border-radius: 16px;
  box-shadow: 0 4px 24px rgba(26,89,45,.25);
}
[data-theme="dark"] .rooms-page-header {
  background: linear-gradient(135deg, #0d3318 0%, #1b5e20 60%, #0d47a1 100%);
}
.rooms-header-left { display: flex; align-items: center; gap: 16px; }
.rooms-header-icon {
  width: 52px; height: 52px;
  background: rgba(255,255,255,.18);
  border: 2px solid rgba(255,255,255,.3);
  border-radius: 14px;
  display: flex; align-items: center; justify-content: center;
  font-size: 1.5rem; color: #fff; flex-shrink: 0;
}
.rooms-header-title {
  font-size: 1.55rem; font-weight: 900; color: #fff;
  margin: 0; line-height: 1.2; letter-spacing: -.02em;
}
.rooms-header-sub {
  font-size: .8rem; color: rgba(255,255,255,.78);
  margin: 4px 0 0 0; font-weight: 500;
}
.rooms-manage-btn {
  display: inline-flex; align-items: center; gap: 6px;
  padding: 9px 18px;
  background: rgba(255,255,255,.15);
  border: 1.5px solid rgba(255,255,255,.4);
  border-radius: 10px; color: #fff;
  font-size: .82rem; font-weight: 700;
  text-decoration: none;
  transition: background .15s, transform .15s;
  white-space: nowrap;
}
.rooms-manage-btn:hover { background: rgba(255,255,255,.28); color: #fff; transform: translateY(-1px); }

/* ── Stats Row ──────────────────────────────────────────── */
.rooms-stats-row {
  display: grid; grid-template-columns: repeat(4, 1fr);
  gap: 14px; margin-bottom: 20px;
}
@media (max-width: 768px) {
  .rooms-stats-row { grid-template-columns: repeat(2, 1fr); }
  .rooms-page-header { flex-direction: column; align-items: flex-start; }
}
.rooms-stat-card {
  background: var(--surface, #fff);
  border: 2px solid var(--scl);
  border-radius: 14px; padding: 16px 18px;
  display: flex; align-items: center; gap: 14px;
  box-shadow: 0 2px 10px rgba(0,0,0,.06);
  transition: transform .15s, box-shadow .15s;
  position: relative; overflow: hidden;
}
.rooms-stat-card::after {
  content: ''; position: absolute;
  top: -18px; right: -18px; width: 70px; height: 70px;
  border-radius: 50%; background: var(--scl); opacity: .5; pointer-events: none;
}
.rooms-stat-card:hover { transform: translateY(-3px); box-shadow: 0 6px 22px rgba(0,0,0,.11); }
[data-theme="dark"] .rooms-stat-card { background: #1a2e22; border-color: rgba(255,255,255,.08); }
[data-theme="dark"] .rooms-stat-card::after { opacity: .08; }
.rooms-stat-icon {
  width: 46px; height: 46px; border-radius: 12px;
  background: var(--scl); color: var(--sc);
  display: flex; align-items: center; justify-content: center;
  font-size: 1.25rem; flex-shrink: 0;
}
[data-theme="dark"] .rooms-stat-icon { background: rgba(255,255,255,.08); color: #fff; }
.rooms-stat-value {
  font-size: 2rem; font-weight: 900; color: var(--sc);
  line-height: 1; letter-spacing: -.03em;
}
[data-theme="dark"] .rooms-stat-value { color: #fff; }
.rooms-stat-label {
  font-size: .72rem; font-weight: 700; color: var(--sc);
  opacity: .7; text-transform: uppercase; letter-spacing: .06em; margin-top: 3px;
}
[data-theme="dark"] .rooms-stat-label { color: rgba(255,255,255,.6); }

/* ── Room Card ──────────────────────────────────────────── */
.room-map-card {
  border-radius: 14px;
  overflow: hidden;
  border: 2px solid #1565C0;
  background: #fff;
  display: flex;
  flex-direction: column;
  height: 100%;
  transition: box-shadow .15s, transform .15s;
}
.room-map-card:hover {
  box-shadow: 0 6px 28px rgba(0,0,0,.14);
  transform: translateY(-2px);
}
[data-theme="dark"] .room-map-card {
  background: #0d1f35;
  border-color: #1e88e5;
}

/* Card header — solid blue, always visible */
.room-map-head {
  background: #1565C0;
  padding: 10px 14px;
  display: flex;
  align-items: center;
  justify-content: space-between;
}
[data-theme="dark"] .room-map-head { background: #0d47a1; }

.room-map-number {
  font-size: 1.35rem;
  font-weight: 900;
  color: #ffffff;
  line-height: 1;
  letter-spacing: -.01em;
}
.room-map-type-badge {
  font-size: .6rem;
  font-weight: 800;
  background: rgba(255,255,255,.22);
  color: #fff;
  padding: 2px 9px;
  border-radius: 10px;
  letter-spacing: .06em;
  border: 1px solid rgba(255,255,255,.35);
}
.room-map-status-pill {
  font-size: .68rem;
  font-weight: 800;
  padding: 3px 10px;
  border-radius: 12px;
  border: 1.5px solid rgba(255,255,255,.4);
  color: #fff;
  background: rgba(255,255,255,.18);
  white-space: nowrap;
}

/* Secretary strip — improved visibility */
.room-map-sec {
  background: #dceefb;
  border-bottom: 1.5px solid #b3d4f5;
  padding: 8px 14px;
  display: flex;
  align-items: flex-start;
  gap: 10px;
}
[data-theme="dark"] .room-map-sec {
  background: rgba(30,100,200,.14);
  border-bottom-color: rgba(30,136,229,.22);
}
.room-map-sec i { color: #1565C0; font-size: .95rem; flex-shrink: 0; margin-top: 1px; }
[data-theme="dark"] .room-map-sec i { color: #90caf9; }
.room-map-sec-name {
  font-weight: 800;
  font-size: .88rem;
  color: #0D47A1;
  line-height: 1.2;
}
[data-theme="dark"] .room-map-sec-name { color: #90caf9; }
.room-map-sec-phone {
  font-size: .8rem;
  font-weight: 700;
  color: #1565C0;
  margin-top: 2px;
  display: flex;
  align-items: center;
}
[data-theme="dark"] .room-map-sec-phone { color: #64b5f6; }

/* Schedule list — scrollable */
.room-map-schedule {
  padding: 10px 10px 6px;
  flex: 1;
  overflow-y: auto;
  max-height: 310px;
}
.room-map-schedule::-webkit-scrollbar { width: 4px; }
.room-map-schedule::-webkit-scrollbar-track { background: transparent; }
.room-map-schedule::-webkit-scrollbar-thumb { background: rgba(21,101,192,.18); border-radius: 4px; }
[data-theme="dark"] .room-map-schedule::-webkit-scrollbar-thumb { background: rgba(255,255,255,.12); }

/* Doctor row — improved contrast for light & dark themes */
.room-doc-row {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 10px 12px 10px 13px;
  border-radius: 9px;
  margin-bottom: 7px;
  font-size: .78rem;
  /* slightly stronger surface in light mode for better contrast */
  background: #f3f9f6;
  border: 1px solid rgba(0,0,0,.06);
  transition: background .12s, transform .1s, box-shadow .12s;
  box-shadow: 0 1px 0 rgba(21,101,192,.03);
  color: var(--text-primary, #0d3b2a);
}
.room-doc-row:hover {
  background: #e9f5ee;
  transform: translateX(1px);
  box-shadow: 0 6px 16px rgba(0,0,0,.06);
}
/* Dark theme: increase alpha so rows stand out against the dark card */
[data-theme="dark"] .room-doc-row {
  background: rgba(255,255,255,.08);
  border-color: rgba(255,255,255,.14);
  box-shadow: 0 1px 0 rgba(255,255,255,.02) inset;
}
[data-theme="dark"] .room-doc-row:hover {
  background: rgba(255,255,255,.12);
  transform: translateX(1px);
}
[data-theme="dark"] .room-doc-row .room-doc-name  { color: #eaf7ee !important; }
[data-theme="dark"] .room-doc-row .room-doc-spec  { color: #b7d7bf !important; }
[data-theme="dark"] .room-doc-row .room-doc-time  { color: #8fb79b !important; }
.room-doc-row:last-child { margin-bottom: 0; }

.room-doc-name {
  font-weight: 800;
  font-size: .9rem;
  line-height: 1.25;
  letter-spacing: -.01em;
}
.room-doc-spec {
  font-size: .78rem;
  font-weight: 600;
  opacity: .85;
  line-height: 1.3;
}
.room-doc-time {
  font-size: .78rem;
  font-weight: 700;
  display: flex;
  align-items: center;
  gap: 4px;
  margin-top: 2px;
  white-space: nowrap;
}
.room-doc-slot-pill {
  font-size: .7rem;
  font-weight: 800;
  padding: 4px 11px;
  border-radius: 20px;
  background: rgba(0,0,0,.15);
  border: 1px solid rgba(255,255,255,.3);
  white-space: nowrap;
  align-self: flex-start;
  letter-spacing: .03em;
}

.room-map-empty {
  padding: 10px 12px;
  font-size: .78rem;
  color: var(--text-muted, #9e9e9e);
  font-style: italic;
  text-align: center;
}

/* Assign footer */
.room-map-foot {
  padding: 8px 10px;
  border-top: 1px solid var(--border, #e0e7e3);
}
[data-theme="dark"] .room-map-foot { border-top-color: #1e3a28; }

/* ── Doctor Search Bar ──────────────────────────────────── */
.rooms-search-wrap {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-bottom: 18px;
  position: relative;
}
.rooms-search-icon {
  position: absolute;
  left: 14px;
  top: 50%;
  transform: translateY(-50%);
  color: #1565C0;
  font-size: 1rem;
  pointer-events: none;
  z-index: 2;
}
[data-theme="dark"] .rooms-search-icon { color: #90caf9; }
.rooms-search-input {
  flex: 1;
  padding: 10px 16px 10px 40px;
  border: 2px solid #c8d8f0;
  border-radius: 12px;
  font-size: .92rem;
  font-weight: 600;
  background: var(--surface, #fff);
  color: var(--text-primary, #1a1a1a);
  outline: none;
  transition: border-color .15s, box-shadow .15s;
  box-shadow: 0 2px 8px rgba(21,101,192,.07);
}
.rooms-search-input:focus {
  border-color: #1565C0;
  box-shadow: 0 0 0 3px rgba(21,101,192,.13);
}
.rooms-search-input::placeholder { color: #90a4ae; font-weight: 500; }
[data-theme="dark"] .rooms-search-input {
  background: #0d1f35;
  border-color: rgba(255,255,255,.13);
  color: #e3f2fd;
}
[data-theme="dark"] .rooms-search-input:focus { border-color: #1e88e5; }
.rooms-search-clear {
  display: none;
  position: absolute;
  right: 110px;
  top: 50%;
  transform: translateY(-50%);
  background: none;
  border: none;
  color: #90a4ae;
  font-size: 1.05rem;
  cursor: pointer;
  padding: 4px 6px;
  border-radius: 6px;
  transition: color .12s, background .12s;
  z-index: 2;
}
.rooms-search-clear:hover { color: #e53935; background: rgba(229,57,53,.08); }
.rooms-search-count {
  font-size: .78rem;
  font-weight: 700;
  color: #fff;
  background: #1565C0;
  border-radius: 20px;
  padding: 4px 12px;
  white-space: nowrap;
  min-width: 88px;
  text-align: center;
  transition: background .15s;
}
.rooms-search-count.no-results { background: #e53935; }
[data-theme="dark"] .rooms-search-count { background: #1e88e5; }
.rooms-floor-section { transition: opacity .2s; }
.rooms-floor-section.hidden-by-search { display: none; }
.room-card-wrapper { transition: opacity .15s; }
.room-card-wrapper.hidden-by-search { display: none !important; }
.room-doc-row.search-highlight {
  background: #fff8d1 !important;
  border-left-width: 4px !important;
}
[data-theme="dark"] .room-doc-row.search-highlight { background: rgba(255,236,64,.18) !important; }

/* ── Legend ──────────────────────────────────────────────── */
/* Legend */
.rooms-legend {
  display: flex;
  flex-wrap: wrap;
  gap: 8px 18px;
  margin-bottom: 18px;
  padding: 12px 18px;
  background: var(--surface, #fff);
  border: 1.5px solid var(--border, #e0e7e3);
  border-radius: 10px;
  font-size: .78rem;
  font-weight: 700;
  align-items: center;
}
[data-theme="dark"] .rooms-legend {
  background: #1a2e22;
  border-color: #2e4535;
}
.legend-item { display: flex; align-items: center; gap: 7px; color: var(--text-primary); font-weight: 600; }
[data-theme="dark"] .legend-item { color: #d4e8d8; }
.legend-color { width: 14px; height: 14px; border-radius: 4px; flex-shrink: 0; }
.legend-label {
  font-size: .68rem; font-weight: 900; letter-spacing: .12em;
  text-transform: uppercase; color: var(--text-muted);
  padding: 2px 12px 2px 4px;
  border-right: 2px solid var(--border);
  margin-right: 4px;
  flex-shrink: 0;
}
[data-theme="dark"] .legend-label { color: #6a9a72; border-right-color: #2e4535; }
</style>

<!-- Page Header -->
<div class="rooms-page-header">
  <div class="rooms-header-left">
    <div class="rooms-header-icon"><i class="bi bi-building-fill"></i></div>
    <div>
      <h1 class="rooms-header-title">Clinic Rooms</h1>
      <p class="rooms-header-sub">
        <i class="bi bi-layers me-1"></i>3rd Floor Clinic
      </p>
    </div>
  </div>
  <!-- Live Clock + Date block -->
  <div style="display:flex;flex-direction:column;align-items:flex-end;gap:4px;margin-left:auto;margin-right:16px;">
    <div style="display:flex;align-items:center;gap:7px;">
      <i class="bi bi-clock-fill" style="font-size:1.1rem;color:rgba(255,255,255,.85);"></i>
      <span id="roomsLiveClock"
            style="font-size:1.6rem;font-weight:900;color:#fff;
                   letter-spacing:.04em;font-variant-numeric:tabular-nums;min-width:120px;
                   text-shadow:0 1px 6px rgba(0,0,0,.25);">
        --:--:-- --
      </span>
    </div>
    <span id="roomsLiveDate"
          style="font-size:.95rem;font-weight:700;color:rgba(255,255,255,.92);
                 background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.3);
                 padding:3px 12px;border-radius:20px;letter-spacing:.03em;">
      &nbsp;
    </span>
  </div>
  <a href="<?= url('rooms','manage') ?>" class="rooms-manage-btn">
    <i class="bi bi-gear-fill me-1"></i>Manage Rooms
  </a>
</div>

<!-- Stats Row -->
<div class="rooms-stats-row">
  <div class="rooms-stat-card" style="--sc:#1A592D;--scl:#e8f5e9;--scd:#145228;">
    <div class="rooms-stat-icon"><i class="bi bi-building-fill"></i></div>
    <div class="rooms-stat-body">
      <div class="rooms-stat-value"><?= (int)$stats['total'] ?></div>
      <div class="rooms-stat-label">Total Rooms</div>
    </div>
  </div>
  <div class="rooms-stat-card" style="--sc:#1565C0;--scl:#e3f2fd;--scd:#0d47a1;">
    <div class="rooms-stat-icon"><i class="bi bi-door-open-fill"></i></div>
    <div class="rooms-stat-body">
      <div class="rooms-stat-value"><?= (int)$stats['available'] ?></div>
      <div class="rooms-stat-label">Available</div>
    </div>
  </div>
  <div class="rooms-stat-card" style="--sc:#E65100;--scl:#fff3e0;--scd:#bf360c;">
    <div class="rooms-stat-icon"><i class="bi bi-person-check-fill"></i></div>
    <div class="rooms-stat-body">
      <div class="rooms-stat-value"><?= (int)$stats['occupied'] ?></div>
      <div class="rooms-stat-label">Occupied Today</div>
    </div>
  </div>
  <div class="rooms-stat-card" style="--sc:#b71c1c;--scl:#fce4ec;--scd:#7f0000;">
    <div class="rooms-stat-icon"><i class="bi bi-x-circle-fill"></i></div>
    <div class="rooms-stat-body">
      <div class="rooms-stat-value"><?= (int)$stats['cancelled'] ?></div>
      <div class="rooms-stat-label">Cancelled</div>
    </div>
  </div>
</div>

<!-- Color Legend -->
<div class="rooms-legend" aria-label="Clinic color legend">
  <span class="legend-label">LEGEND:</span>
  <div class="legend-item"><span class="legend-color" style="background:#F9A825;border:1px solid #F57F17;"></span> Surgery / ENT / Optha</div>
  <div class="legend-item"><span class="legend-color" style="background:#2E7D32;border:1px solid #1b5e20;"></span> Pediatrics</div>
  <div class="legend-item"><span class="legend-color" style="background:#1565C0;border:1px solid #0D47A1;"></span> Internal Medicine</div>
  <div class="legend-item"><span class="legend-color" style="background:#880E4F;border:1px solid #560027;"></span> OB-Gyne</div>
  <div class="legend-item"><span class="legend-color" style="background:#E65100;border:1px solid #BF360C;"></span> Cut Off</div>
  <div class="legend-item"><span class="legend-color" style="background:#C62828;border:1px solid #7f0000;"></span> Cancel Clinic</div>
  <div class="legend-item"><span class="legend-color" style="background:#F8BBD0;border:1px solid #F06292;"></span> By Appointment</div>
  <div class="legend-item"><span class="legend-color" style="background:#757575;border:1px solid #424242;"></span> No Clinic</div>
  <div class="legend-item"><span class="legend-color" style="background:#6A1B9A;border:1px solid #4a148c;"></span> Leave Doctor</div>
</div>

<!-- Doctor Search Bar -->
<div class="rooms-search-wrap">
  <i class="bi bi-search rooms-search-icon"></i>
  <input
    type="text"
    id="doctorSearchInput"
    class="rooms-search-input"
    placeholder="Search by doctor name, specialty, or room number…"
    autocomplete="off"
    spellcheck="false"
  >
  <button type="button" id="doctorSearchClear" class="rooms-search-clear" title="Clear search">
    <i class="bi bi-x-circle-fill"></i>
  </button>
  <span id="doctorSearchCount" class="rooms-search-count">All Rooms</span>
</div>

<!-- Room Map by Floor -->
<?php if (empty($byFloor)): ?>
<div class="card">
  <div class="card-body text-center py-5 text-muted">
    <i class="bi bi-building" style="font-size:2rem;"></i>
    <p class="mt-2 mb-0">No active rooms found. <a href="<?= url('rooms','manage') ?>">Add rooms</a> to get started.</p>
  </div>
</div>
<?php else: ?>
<?php foreach ($byFloor as $floor => $floorRooms): ?>
<div class="mb-4 rooms-floor-section" data-floor="<?= (int)$floor ?>">
  <h5 class="fw-bold mb-3" style="color:var(--text-primary,#1A592D);">
    <i class="bi bi-layers me-2"></i>Floor <?= (int)$floor ?>
  </h5>
  <div class="row g-3">
    <?php foreach ($floorRooms as $room):
      $schedules   = $todaySchedule[$room['room_number']] ?? [];
      $isCancelled = false;
      foreach ($schedules as $s) {
        if ($s['slot_type'] === 'Cancel-Clinic') { $isCancelled = true; break; }
      }
      $activeSlots = array_filter($schedules, fn($s) => !in_array($s['slot_type'], ['No-Clinic','Leave','Cancel-Clinic']));

      if ($isCancelled)         { $statusText = 'Cancelled'; $statusBg = 'rgba(229,57,53,.4)'; }
      elseif (!empty($activeSlots)) { $statusText = 'Occupied';  $statusBg = 'rgba(230,81,0,.4)'; }
      else                          { $statusText = 'Available'; $statusBg = 'rgba(46,125,50,.4)'; }
    ?>
    <?php
      // Build searchable text for this room card
      $searchDoctors = [];
      foreach ($schedules as $s) {
        $searchDoctors[] = strtolower($s['doctor_name'] ?? '');
        $searchDoctors[] = strtolower($s['specialty_name'] ?? '');
      }
      $searchAttr = htmlspecialchars(
        'room ' . strtolower($room['room_number']) . ' ' .
        strtolower($room['secretary_name'] ?? '') . ' ' .
        implode(' ', $searchDoctors),
        ENT_QUOTES
      );
    ?>
    <div class="col-12 col-sm-6 col-lg-4 room-card-wrapper" data-search="<?= $searchAttr ?>">
      <div class="room-map-card">

        <!-- Header — solid blue, always visible -->
        <div class="room-map-head">
          <div class="d-flex align-items-center gap-8" style="gap:8px;">
            <span class="room-map-number">Room <?= e($room['room_number']) ?></span>
            <span class="room-map-type-badge">Clinic</span>
          </div>
          <span class="room-map-status-pill" style="background:<?= $statusBg ?>;">
            <?= $statusText ?>
          </span>
        </div>

        <!-- Secretary — improved visibility -->
        <?php if (!empty($room['secretary_name'])): ?>
        <div class="room-map-sec">
          <i class="bi bi-person-badge-fill"></i>
          <div style="min-width:0;flex:1;">
            <div class="room-map-sec-name"><?= e($room['secretary_name']) ?></div>
            <?php if (!empty($room['secretary_contact'])): ?>
            <div class="room-map-sec-phone">
              <i class="bi bi-telephone-fill" style="font-size:.68rem;margin-right:3px;"></i><?= e($room['secretary_contact']) ?>
            </div>
            <?php endif; ?>
          </div>
        </div>
        <?php endif; ?>

        <!-- Schedule list — scrollable, compact, soft-tinted rows -->
        <div class="room-map-schedule">
          <?php if (!empty($activeSlots)): ?>
            <?php foreach ($activeSlots as $slot):
              $st   = $slot['slot_type'] ?? 'Regular';
              $spec = strtolower($slot['specialty_name'] ?? '');

              // ── Single source of truth: getSlotColors ──────────────
              $colors  = DoctorSchedule::getSlotColors($st, $slot['specialty_name'] ?? '');
              $pillBg  = $colors['bg'];
              $pillTxt = $colors['text'];   // '#ffffff' or '#1a0a00' or '#880E4F'
              $border  = $colors['border'];

              // Row text colors (row has white/surface bg, so use specialty color as accent)
              // Yellow group (GS/Optha/ENT/Urology) → dark brown text
              if ($pillTxt === '#1a0a00') {
                $nameTxt = '#5d3b00'; $subTxt = '#795548';
              }
              // By-Appointment (light pink bg on white row) → dark pink
              elseif ($st === 'By-Appointment') {
                $nameTxt = '#880E4F'; $subTxt = '#ad1457';
              }
              // All other dark-bg pills → use the pill color as the row text accent
              else {
                $nameTxt = $pillBg; $subTxt = $border;
              }

              $pillLabel = $colors['label'] ?: strtoupper(substr($slot['specialty_name'] ?? 'REG', 0, 4));
            ?>
            <div class="room-doc-row" style="border-left:3.5px solid <?= $border ?>;">
              <div style="flex:1;min-width:0;">
                <div class="room-doc-name" style="color:<?= $nameTxt ?>;"><?= e($slot['doctor_name'] ?? 'TBA') ?></div>
                <?php if (!empty($slot['specialty_name'])): ?>
                <div class="room-doc-spec" style="color:<?= $subTxt ?>;"><?= e($slot['specialty_name']) ?></div>
                <?php endif; ?>
                <div class="room-doc-time" style="color:<?= $subTxt ?>;">
                  <i class="bi bi-clock" style="font-size:.6rem;"></i>
                  <?= e(date('g:i A', strtotime($slot['start_time']))) ?> –
                  <?= e(date('g:i A', strtotime($slot['end_time']))) ?>
                </div>
                <?php if (!empty($slot['description'])): ?>
                <div class="room-doc-desc" style="color:<?= $subTxt ?>;margin-top:3px;font-size:.72rem;font-style:italic;line-height:1.35;word-break:break-word;">
                  <i class="bi bi-info-circle" style="font-size:.65rem;margin-right:2px;"></i><?= e($slot['description']) ?>
                </div>
                <?php endif; ?>
              </div>
              <span class="room-doc-slot-pill" style="background:<?= $pillBg ?>;color:<?= $pillTxt ?>;border-color:transparent;">
                <?= $pillLabel ?>
              </span>
            </div>
            <?php endforeach; ?>
          <?php elseif ($isCancelled): ?>
            <div class="room-map-empty" style="color:#e53935;">
              <i class="bi bi-x-circle me-1"></i>Clinic cancelled today
            </div>
          <?php else: ?>
            <div class="room-map-empty">
              <i class="bi bi-calendar-x me-1"></i>No clinic scheduled today
            </div>
          <?php endif; ?>
        </div>

        <!-- Assign / Unassign Doctor -->
        <?php if (isAdmin()): ?>
        <div class="room-map-foot">
          <?php if (!empty($room['doctor_id'])): ?>
          <form method="POST" action="<?= url('rooms','unassign') ?>" class="d-inline">
            <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
            <input type="hidden" name="room_id" value="<?= $room['room_id'] ?>">
            <button type="submit" class="btn btn-sm btn-outline-danger w-100"
                    onclick="return confirm('Clear doctor from Room <?= e(addslashes($room['room_number'])) ?>?')">
              <i class="bi bi-person-dash me-1"></i>Unassign Doctor
            </button>
          </form>
          <?php else: ?>
          <form method="POST" action="<?= url('rooms','assign') ?>" class="d-flex gap-2">
            <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
            <input type="hidden" name="room_id" value="<?= $room['room_id'] ?>">
            <select name="doctor_id" class="form-select form-select-sm" required>
              <option value="">Assign doctor…</option>
              <?php foreach ($doctors as $doc): ?>
              <option value="<?= $doc['id'] ?>"><?= e($doc['full_name']) ?></option>
              <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-sm btn-outline-success">
              <i class="bi bi-person-plus"></i>
            </button>
          </form>
          <?php endif; ?>
        </div>
        <?php endif; ?>

      </div>
    </div>
    <?php endforeach; ?>
  </div>
</div>
<?php endforeach; ?>
<?php endif; ?>

<script>
(function() {
  var _dayNames   = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];
  var _monthNames = ['January','February','March','April','May','June',
                     'July','August','September','October','November','December'];
  var _monthShort = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
  var _dayShort   = ['Sun','Mon','Tue','Wed','Thu','Fri','Sat'];

  function updateRoomsClock() {
    var now  = new Date();
    var h    = now.getHours(), m = now.getMinutes(), s = now.getSeconds();
    var ampm = h >= 12 ? 'PM' : 'AM';
    h = h % 12 || 12;

    var clockEl = document.getElementById('roomsLiveClock');
    if (clockEl) clockEl.textContent =
      String(h).padStart(2,'0') + ':' +
      String(m).padStart(2,'0') + ':' +
      String(s).padStart(2,'0') + ' ' + ampm;

    var dateEl = document.getElementById('roomsLiveDate');
    if (dateEl) dateEl.textContent =
      _dayNames[now.getDay()] + ', ' +
      _monthNames[now.getMonth()] + ' ' +
      now.getDate() + ', ' + now.getFullYear();
  }
  updateRoomsClock();
  setInterval(updateRoomsClock, 1000);
})();

/* ── Doctor Search Logic ──────────────────────────────────── */
(function () {
  var input     = document.getElementById('doctorSearchInput');
  var clearBtn  = document.getElementById('doctorSearchClear');
  var countBadge= document.getElementById('doctorSearchCount');
  var allCards  = document.querySelectorAll('.room-card-wrapper');
  var allFloors = document.querySelectorAll('.rooms-floor-section');
  var totalRooms= allCards.length;

  function runSearch() {
    var q = input.value.trim().toLowerCase();

    // Toggle clear button visibility
    clearBtn.style.display = q.length ? 'block' : 'none';

    // Remove previous highlights
    document.querySelectorAll('.room-doc-row.search-highlight')
      .forEach(function(el){ el.classList.remove('search-highlight'); });

    if (!q) {
      allCards.forEach(function(card){ card.classList.remove('hidden-by-search'); });
      allFloors.forEach(function(sec){ sec.classList.remove('hidden-by-search'); });
      countBadge.textContent = 'All Rooms';
      countBadge.classList.remove('no-results');
      return;
    }

    var visibleCount = 0;

    allCards.forEach(function(card) {
      var haystack = (card.dataset.search || '').toLowerCase();
      var match    = haystack.indexOf(q) !== -1;

      if (match) {
        card.classList.remove('hidden-by-search');
        visibleCount++;

        // Highlight doctor rows that contain the query
        card.querySelectorAll('.room-doc-row').forEach(function(row) {
          var rowText = row.textContent.toLowerCase();
          if (rowText.indexOf(q) !== -1) {
            row.classList.add('search-highlight');
          }
        });
      } else {
        card.classList.add('hidden-by-search');
      }
    });

    // Hide floor sections that have no visible cards
    allFloors.forEach(function(sec) {
      var hasVisible = sec.querySelector('.room-card-wrapper:not(.hidden-by-search)');
      sec.classList.toggle('hidden-by-search', !hasVisible);
    });

    countBadge.textContent = visibleCount + ' of ' + totalRooms + ' room' + (totalRooms !== 1 ? 's' : '');
    countBadge.classList.toggle('no-results', visibleCount === 0);
  }

  input.addEventListener('input', runSearch);

  clearBtn.addEventListener('click', function () {
    input.value = '';
    input.focus();
    runSearch();
  });

  // Keyboard shortcut: "/" focuses search bar (only when not in an input)
  document.addEventListener('keydown', function(e) {
    if (e.key === '/' && document.activeElement.tagName !== 'INPUT' &&
        document.activeElement.tagName !== 'SELECT' &&
        document.activeElement.tagName !== 'TEXTAREA') {
      e.preventDefault();
      input.focus();
      input.select();
    }
    // Escape clears and blurs
    if (e.key === 'Escape' && document.activeElement === input) {
      input.value = '';
      runSearch();
      input.blur();
    }
  });
})();
</script>

<?php include ROOT . '/includes/footer.php'; ?>