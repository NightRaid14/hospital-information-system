<?php include ROOT . '/includes/header.php'; ?>
<?php include ROOT . '/includes/sidebar.php'; ?>

<style>
/* ── Dashboard Page ───────────────────────────────────────── */
.dash-quick-btn {
  display: inline-flex;
  align-items: center;
  gap: 7px;
  padding: 9px 18px;
  border-radius: 10px;
  font-size: .85rem;
  font-weight: 600;
  text-decoration: none;
  border: 1.5px solid transparent;
  transition: all .18s;
}
.dash-quick-btn:hover { transform: translateY(-1px); text-decoration: none; }

.dash-quick-btn.green {
  background: rgba(26,89,45,.08);
  color: #1A592D;
  border-color: rgba(26,89,45,.2);
}
[data-theme="dark"] .dash-quick-btn.green {
  background: rgba(76,175,80,.12);
  color: #69f0ae;
  border-color: rgba(76,175,80,.25);
}
.dash-quick-btn.green:hover {
  background: rgba(26,89,45,.15);
  color: #1A592D;
  border-color: #1A592D;
}
[data-theme="dark"] .dash-quick-btn.green:hover {
  background: rgba(76,175,80,.2);
  color: #69f0ae;
}

.dash-quick-btn.blue {
  background: rgba(33,150,243,.08);
  color: #1565C0;
  border-color: rgba(33,150,243,.2);
}
[data-theme="dark"] .dash-quick-btn.blue {
  background: rgba(33,150,243,.12);
  color: #90caf9;
  border-color: rgba(33,150,243,.25);
}
.dash-quick-btn.blue:hover {
  background: rgba(33,150,243,.15);
  color: #1565C0;
}
[data-theme="dark"] .dash-quick-btn.blue:hover { color: #90caf9; }

.dash-quick-btn.teal {
  background: rgba(0,150,136,.08);
  color: #00695C;
  border-color: rgba(0,150,136,.2);
}
[data-theme="dark"] .dash-quick-btn.teal {
  background: rgba(0,230,118,.1);
  color: #69f0ae;
  border-color: rgba(0,230,118,.2);
}

.dash-quick-btn.purple {
  background: rgba(156,39,176,.08);
  color: #6A1B9A;
  border-color: rgba(156,39,176,.2);
}
[data-theme="dark"] .dash-quick-btn.purple {
  background: rgba(206,147,216,.1);
  color: #ce93d8;
  border-color: rgba(206,147,216,.2);
}

/* Log item */
.log-item {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 9px 16px;
  border-bottom: 1px solid var(--border, #e8f0ea);
  font-size: .82rem;
}
[data-theme="dark"] .log-item { border-bottom-color: #243828; }
.log-item:last-child { border-bottom: none; }
.log-item:hover { background: rgba(26,89,45,.02); }
[data-theme="dark"] .log-item:hover { background: rgba(76,175,80,.04); }

/* Legend pill */
.legend-chip {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  padding: 4px 12px;
  border-radius: 20px;
  font-size: .75rem;
  font-weight: 700;
  letter-spacing: .03em;
  border: 1.5px solid transparent;
}
</style>

<div style="flex:1;display:flex;flex-direction:column;min-width:0;">

<!-- Topbar -->
<div class="topbar">
  <div class="topbar-title">
    <i class="bi bi-speedometer2"></i>
    <span>Dashboard</span>
    <span style="color:var(--text-muted);margin:0 .35rem;">›</span>
    <span style="color:var(--text-muted);">Overview</span>
  </div>
  <div class="topbar-actions">
    <div style="display:flex;align-items:center;gap:.6rem;">
      <i class="bi bi-clock-fill" style="font-size:1.2rem;color:var(--primary);opacity:.8;"></i>
      <div id="liveClock"
           style="font-size:1.35rem;font-weight:800;color:var(--text-primary);
                  letter-spacing:.04em;font-variant-numeric:tabular-nums;min-width:110px;">
        --:--:-- --
      </div>
    </div>
    <div id="liveDate"
         style="font-size:.95rem;font-weight:700;color:var(--text-primary);
                padding:.4rem .9rem;background:var(--surface-2);
                border-radius:8px;border:1px solid var(--border);letter-spacing:.02em;">
      &nbsp;
    </div>
  </div>
</div>

<div class="main-content">
<script>var BASE_URL='<?= BASE_URL ?>';</script>

<?php $flash = getFlash(); if ($flash): ?>
<div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show mb-3">
  <?= e($flash['message']) ?>
  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<!-- Page Header -->
<div class="page-header">
  <div>
    <h1 class="page-title"><i class="bi bi-speedometer2 me-2"></i>Dashboard</h1>
    <p class="page-subtitle">
      <span id="liveSubtitleDate"></span> &mdash; Welcome back,
      <strong style="color:var(--primary);"><?= e($_SESSION['fullname'] ?? 'User') ?></strong>
    </p>
  </div>
</div>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
  <div class="col-6 col-md-4">
    <div class="stat-card stat-green">
      <div class="stat-value"><?= $stats['total_doctors'] ?></div>
      <div class="stat-label">Total Doctors</div>
      <i class="bi bi-person-badge-fill stat-icon"></i>
    </div>
  </div>
  <div class="col-6 col-md-4">
    <div class="stat-card stat-teal">
      <div class="stat-value"><?= $stats['avail_doctors'] ?></div>
      <div class="stat-label">Available Doctors</div>
      <i class="bi bi-check-circle-fill stat-icon"></i>
    </div>
  </div>
  <div class="col-6 col-md-4">
    <div class="stat-card stat-blue">
      <div class="stat-value"><?= $stats['total_rooms'] ?></div>
      <div class="stat-label">Clinic Rooms</div>
      <i class="bi bi-building stat-icon"></i>
    </div>
  </div>
  <div class="col-6 col-md-6">
    <div class="stat-card stat-green">
      <div class="stat-value"><?= $stats['avail_rooms'] ?></div>
      <div class="stat-label">Available Rooms</div>
      <i class="bi bi-door-open-fill stat-icon"></i>
    </div>
  </div>
  <div class="col-6 col-md-6">
    <div class="stat-card stat-red">
      <div class="stat-value"><?= ($stats['total_rooms'] - $stats['avail_rooms']) ?></div>
      <div class="stat-label">Occupied Rooms</div>
      <i class="bi bi-person-fill stat-icon"></i>
    </div>
  </div>
</div>

<!-- Quick Actions + Legend Row -->
<div class="row g-3 mb-4">

  <!-- Quick Actions -->
  <div class="col-md-6">
    <div class="card h-100">
      <div class="card-header">
        <i class="bi bi-lightning-fill me-2" style="color:#FFC107;"></i>Quick Actions
      </div>
      <div class="card-body d-flex flex-wrap gap-2 align-items-start p-3">
        <a href="<?= url('doctors') ?>" class="dash-quick-btn green">
          <i class="bi bi-person-badge-fill"></i>Doctors
        </a>
        <a href="<?= url('doctors','weeklySchedule') ?>" class="dash-quick-btn blue">
          <i class="bi bi-grid-3x3-gap-fill"></i>Weekly Schedule
        </a>
        <a href="<?= url('rooms') ?>" class="dash-quick-btn teal">
          <i class="bi bi-building"></i>Room Map
        </a>
        <a href="<?= url('specialties') ?>" class="dash-quick-btn purple">
          <i class="bi bi-heart-pulse-fill"></i>Specialties
        </a>
      </div>
    </div>
  </div>

  <!-- Schedule Color Legend -->
  <div class="col-md-6">
    <div class="card h-100">
      <div class="card-header">
        <i class="bi bi-palette-fill me-2" style="color:#E91E63;"></i>Schedule Color Legend
      </div>
      <div class="card-body d-flex flex-wrap gap-2 align-items-center p-3">
        <span class="legend-chip" style="background:#2196F3;color:#fff;border-color:#1565C0;">
          IM
        </span>
        <span class="legend-chip" style="background:#FFC107;color:#000;border-color:#F9A825;">
          GS
        </span>
        <span class="legend-chip" style="background:#4CAF50;color:#fff;border-color:#2E7D32;">
          PEDIA
        </span>
        <span class="legend-chip" style="background:#E91E63;color:#fff;border-color:#880E4F;">
          OB-GYNE
        </span>
        <span class="legend-chip" style="background:#9E9E9E;color:#fff;border-color:#757575;">
          NO-CLINIC
        </span>
        <span class="legend-chip" style="background:#FF9800;color:#fff;border-color:#E65100;">
          CUT-OFF
        </span>
      </div>
    </div>
  </div>
</div>

<!-- Activity Log -->
<div class="card" style="max-height:420px;display:flex;flex-direction:column;">
  <div class="card-header d-flex justify-content-between align-items-center" style="flex-shrink:0;">
    <span><i class="bi bi-journal-text me-2"></i>Recent Activity</span>
    <?php if (isAdmin()): ?>
    <a href="<?= url('logs') ?>" class="btn btn-sm btn-outline-primary">View All</a>
    <?php endif; ?>
  </div>
  <div style="overflow-y:auto;flex:1;">
    <?php if (empty($recentLogs)): ?>
    <div style="text-align:center;padding:40px;color:var(--text-muted,#888);">
      <i class="bi bi-journal" style="font-size:2rem;display:block;opacity:.25;margin-bottom:8px;"></i>
      No activity yet.
    </div>
    <?php else: ?>
    <?php foreach ($recentLogs as $log): ?>
    <div class="log-item">
      <div class="d-flex align-items-center gap-2 flex-grow-1 min-width-0">
        <span class="log-badge <?= e(str_replace([' ','-'], '_', strtoupper($log['action']))) ?>">
          <?= e($log['action']) ?>
        </span>
        <span class="text-truncate" style="font-size:.77rem;color:var(--text-muted,#6a8a6e);">
          <?= e($log['description'] ?? '') ?>
        </span>
      </div>
      <span class="text-nowrap" style="font-size:.70rem;color:var(--text-faint,#9aab9e);flex-shrink:0;">
        <?= date('m/d H:i', strtotime($log['created_at'])) ?>
      </span>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>

</div><!-- end main-content -->
</div><!-- end flex column -->
</div><!-- end wrapper -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>var BASE_URL='<?= BASE_URL ?>';</script>
<script src="<?= BASE_URL ?>/assets/js/app.js"></script>
<script>
var _dayNames  = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];
var _monthNames = ['January','February','March','April','May','June',
                   'July','August','September','October','November','December'];
var _monthShort = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
var _dayShort   = ['Sun','Mon','Tue','Wed','Thu','Fri','Sat'];

function updateClock() {
  var now  = new Date();
  var h    = now.getHours(), m = now.getMinutes(), s = now.getSeconds();
  var ampm = h >= 12 ? 'PM' : 'AM';
  h = h % 12 || 12;

  // Clock
  var clockEl = document.getElementById('liveClock');
  if (clockEl) clockEl.textContent =
    String(h).padStart(2,'0') + ':' +
    String(m).padStart(2,'0') + ':' +
    String(s).padStart(2,'0') + ' ' + ampm;

  // Topbar date  e.g. "Sat, Apr 12 2025"
  var dateEl = document.getElementById('liveDate');
  if (dateEl) dateEl.textContent =
    _dayShort[now.getDay()] + ', ' +
    _monthShort[now.getMonth()] + ' ' +
    now.getDate() + ' ' + now.getFullYear();

  // Subtitle date  e.g. "Saturday, April 12, 2025"
  var subEl = document.getElementById('liveSubtitleDate');
  if (subEl) subEl.textContent =
    _dayNames[now.getDay()] + ', ' +
    _monthNames[now.getMonth()] + ' ' +
    now.getDate() + ', ' + now.getFullYear();
}
updateClock();
setInterval(updateClock, 1000);
</script>
</body>
</html>