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

<?php
/**
 * Map HMO id (from DB) → logo filename inside assets/images/hmo/
 * Using IDs is 100% reliable — no string matching issues.
 * IDs match your hims_db exactly.
 */
$hmoLogoMap = [
    1  => 'maxicare.png',       // Maxicare
    2  => 'intellicare.jpeg',   // Intellicare
    3  => 'avega.png',          // AVEGA
    4  => 'medicard.png',       // MediCard
    5  => 'valucare.png',       // ValuCare
    6  => 'PhilBritish.png',    // PhilBritish Insurance
    7  => 'Forticare.jpeg',     // FORTICARE
    8  => 'Flexicare.png',      // Flexicare
    9  => 'BenLife.png',        // BenLife
    10 => 'PhilCare.png',       // PhilCare
    11 => 'AmaPhil.png',        // AMAPHIL
    12 => '1Coophealth.png',    // 1COOPHealth
    13 => 'SunLife.png',        // Sun Life GREPA Financial
    14 => 'Pacific_Cross.png',  // Pacific Cross International
    15 => 'AsianCare.png',      // AsianCare Health Systems
    16 => 'Cocolife.png',       // COCOLIFE
    17 => 'Lacson.png',         // Lacson & Lacson Insurance
    18 => 'Generali.png',       // GENERALI
    19 => 'MedAsia.png',        // MedAsia Philippines
    20 => 'Wellcare.png',       // WellCare Health Maintenance
    21 => 'HPPI.png',           // HPPI / Hive Health
    22 => 'Kaiser.png',         // KAISER International
    23 => 'Carewell.png',       // Carewell Health Systems
    24 => 'Icare.png',          // iCare
];

/**
 * Given an HMO row, return the logo <img> tag or fall back to empty string.
 * Uses hmo ID — 100% reliable, no string matching.
 */
function hmoLogoTag(array $hmo, array $logoMap, string $baseUrl): string {
    $id   = (int)($hmo['id'] ?? 0);
    $file = $logoMap[$id] ?? null;

    if ($file) {
        return '<img src="' . $baseUrl . '/assets/images/hmo/' . e($file) . '"
                     alt="' . e($hmo['name']) . '"
                     class="hmo-card__logo-img"
                     onerror="this.style.display=\'none\';this.nextElementSibling.style.display=\'flex\';">';
    }
    return '';
}
?>

<!-- Page Header -->
<div class="page-header">
  <div>
    <h1 class="page-title">
      <i class="bi bi-shield-fill-check me-2" style="color:var(--primary);"></i>HMO Accreditations
    </h1>
    <p class="page-subtitle">
      <?= e($doctor['full_name']) ?> &mdash;
      <span class="spec-badge ms-1" style="background:<?= e($doctor['specialty_color'] ?? '#4CAF50') ?>">
        <?= e($doctor['specialty_name'] ?? '') ?>
      </span>
    </p>
  </div>
  <div class="d-flex gap-2">
    <a href="<?= url('doctors', 'schedule') ?>&id=<?= $doctor['id'] ?>" class="btn btn-outline-secondary">
      <i class="bi bi-calendar2-week-fill me-1"></i>Schedule
    </a>
    <a href="<?= url('doctors') ?>" class="btn btn-outline-secondary">
      <i class="bi bi-arrow-left me-1"></i>Back
    </a>
  </div>
</div>

<!-- Stats Bar -->
<div class="hmo-stats-bar mb-4">
  <div class="hmo-stat-item">
    <div class="hmo-stat-value" id="accreditedCount"><?= $accreditedCount ?></div>
    <div class="hmo-stat-label">Accredited HMOs</div>
  </div>
  <div class="hmo-stat-divider"></div>
  <div class="hmo-stat-item">
    <div class="hmo-stat-value"><?= count($hmos) ?></div>
    <div class="hmo-stat-label">Total HMOs</div>
  </div>
  <div class="hmo-stat-divider"></div>
  <div class="hmo-stat-item">
    <div class="hmo-stat-value" style="color:<?= $accreditedCount > 0 ? 'var(--accent)' : 'var(--text-muted)' ?>;">
      <?= count($hmos) > 0 ? round(($accreditedCount / count($hmos)) * 100) : 0 ?>%
    </div>
    <div class="hmo-stat-label">Coverage</div>
  </div>
  <div class="hmo-stat-divider"></div>
  <div class="hmo-stat-progress flex-grow-1">
    <div class="d-flex justify-content-between mb-1">
      <span style="font-size:.75rem;font-weight:600;color:var(--text-muted);">Accreditation Progress</span>
      <span style="font-size:.75rem;font-weight:700;color:var(--primary);" id="progressLabel">
        <?= $accreditedCount ?> / <?= count($hmos) ?>
      </span>
    </div>
    <div class="hmo-progress-track">
      <div class="hmo-progress-fill" id="progressFill"
           style="width:<?= count($hmos) > 0 ? round(($accreditedCount / count($hmos)) * 100) : 0 ?>%">
      </div>
    </div>
  </div>
</div>

<!-- Filter + Search Bar -->
<div class="hmo-toolbar mb-4">
  <div class="search-box" style="max-width:320px;">
    <i class="bi bi-search"></i>
    <input type="text" id="hmoSearch" class="form-control" placeholder="Search HMO providers...">
  </div>
  <div class="d-flex gap-2">
    <button class="hmo-filter-btn active" data-filter="all">All <span class="hmo-filter-count"><?= count($hmos) ?></span></button>
    <button class="hmo-filter-btn" data-filter="accredited">Accredited <span class="hmo-filter-count" id="filterAccCount"><?= $accreditedCount ?></span></button>
    <button class="hmo-filter-btn" data-filter="none">Not Accredited <span class="hmo-filter-count"><?= count($hmos) - $accreditedCount ?></span></button>
  </div>
</div>

<!-- HMO Cards Grid -->
<div class="hmo-grid" id="hmoGrid">
  <?php foreach ($hmos as $hmo):
    $acc      = (bool)$hmo['accredited'];
    $color    = $hmo['color'];
    $short    = trim($hmo['short_name'] ?? $hmo['name']);
    $initials = implode('', array_map(fn($w) => strtoupper($w[0]),
                  array_slice(preg_split('/[\s\/&]+/', $short), 0, 2)));
    $logoTag  = hmoLogoTag($hmo, $hmoLogoMap, BASE_URL);
  ?>
  <div class="hmo-card <?= $acc ? 'hmo-card--accredited' : 'hmo-card--none' ?>"
       data-hmo-id="<?= $hmo['id'] ?>"
       data-accredited="<?= $acc ? '1' : '0' ?>"
       data-name="<?= e(strtolower($hmo['name'])) ?>"
       style="--hmo-color: <?= $color ?>;">

    <?php if ($acc): ?>
    <div class="hmo-card__glow"></div>
    <?php endif; ?>

    <div class="hmo-card__inner">

      <!-- Logo area: real image + initials fallback -->
      <div class="hmo-card__logo <?= $acc ? 'hmo-card__logo--active' : '' ?>">
        <?php if ($logoTag): ?>
          <?= $logoTag ?>
          <!-- Fallback initials (hidden by default, shown if img fails to load) -->
          <span class="hmo-card__initials" style="display:none;"><?= $initials ?></span>
        <?php else: ?>
          <!-- No logo mapped — show initials -->
          <span class="hmo-card__initials"><?= $initials ?></span>
        <?php endif; ?>

        <?php if ($acc): ?>
        <div class="hmo-card__check">
          <i class="bi bi-check-lg"></i>
        </div>
        <?php endif; ?>
      </div>

      <!-- Name -->
      <div class="hmo-card__name"><?= e($hmo['name']) ?></div>

      <!-- Status chip -->
      <div class="hmo-card__status <?= $acc ? 'hmo-card__status--yes' : 'hmo-card__status--no' ?>">
        <?php if ($acc): ?>
        <i class="bi bi-shield-fill-check me-1"></i>Accredited
        <?php else: ?>
        <i class="bi bi-shield-slash me-1"></i>Not Accredited
        <?php endif; ?>
      </div>

      <!-- Toggle button — all logged-in users -->
      <button class="hmo-toggle-btn <?= $acc ? 'hmo-toggle-btn--remove' : 'hmo-toggle-btn--add' ?>"
              data-doctor-id="<?= $doctor['id'] ?>"
              data-hmo-id="<?= $hmo['id'] ?>"
              data-csrf="<?= csrfToken() ?>"
              title="<?= $acc ? 'Remove accreditation' : 'Add accreditation' ?>">
        <i class="bi <?= $acc ? 'bi-x-circle-fill' : 'bi-plus-circle-fill' ?>"></i>
        <span><?= $acc ? 'Remove' : 'Add' ?></span>
      </button>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<div id="hmoEmpty" class="hmo-empty" style="display:none;">
  <i class="bi bi-search"></i>
  <p>No HMOs match your search.</p>
</div>

</div><!-- end main-content -->

<style>
/* ══════════════════════════════════════════════════════════
   HMO ACCREDITATION PAGE STYLES
   ══════════════════════════════════════════════════════════ */
.hmo-stats-bar { display:flex; align-items:center; gap:1.5rem; background:var(--surface); border:1px solid var(--border); border-radius:var(--radius); padding:1.1rem 1.5rem; box-shadow:var(--shadow-xs); flex-wrap:wrap; }
.hmo-stat-item { text-align:center; min-width:70px; }
.hmo-stat-value { font-size:1.6rem; font-weight:800; color:var(--text); line-height:1; }
.hmo-stat-label { font-size:.68rem; font-weight:600; color:var(--text-muted); margin-top:.2rem; text-transform:uppercase; letter-spacing:.05em; }
.hmo-stat-divider { width:1px; height:40px; background:var(--border); flex-shrink:0; }
.hmo-stat-progress { min-width:200px; }
.hmo-progress-track { height:8px; background:var(--surface-3); border-radius:99px; overflow:hidden; border:1px solid var(--border-light); }
.hmo-progress-fill { height:100%; background:linear-gradient(90deg,var(--primary),var(--accent)); border-radius:99px; transition:width .6s cubic-bezier(.4,0,.2,1); }

.hmo-toolbar { display:flex; align-items:center; justify-content:space-between; gap:1rem; flex-wrap:wrap; }
.hmo-filter-btn { display:inline-flex; align-items:center; gap:.4rem; padding:.38rem .85rem; border-radius:99px; border:1.5px solid var(--border); background:var(--surface); color:var(--text-muted); font-size:.78rem; font-weight:600; cursor:pointer; transition:all var(--t); }
.hmo-filter-btn:hover { border-color:var(--primary); color:var(--primary); background:var(--primary-xlight); }
.hmo-filter-btn.active { background:var(--primary); border-color:var(--primary); color:#fff; }
.hmo-filter-count { background:rgba(255,255,255,.25); border-radius:99px; padding:1px 7px; font-size:.7rem; font-weight:700; }
.hmo-filter-btn:not(.active) .hmo-filter-count { background:var(--surface-3); color:var(--text-mid); }

.hmo-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(175px,1fr)); gap:1rem; }

/* Card */
.hmo-card { position:relative; border-radius:14px; border:1.5px solid var(--border); background:var(--surface); overflow:hidden; transition:transform .22s cubic-bezier(.34,1.56,.64,1),box-shadow .22s ease,border-color .22s ease,opacity .2s ease; cursor:default; }
.hmo-card:hover { transform:translateY(-3px); box-shadow:var(--shadow); }
.hmo-card--accredited { border-color:var(--hmo-color); box-shadow:0 0 0 1px color-mix(in srgb,var(--hmo-color) 30%,transparent),var(--shadow-sm); }
.hmo-card--accredited:hover { box-shadow:0 0 0 1px color-mix(in srgb,var(--hmo-color) 40%,transparent),0 8px 28px color-mix(in srgb,var(--hmo-color) 20%,transparent); transform:translateY(-4px); }
.hmo-card__glow { position:absolute; inset:0; pointer-events:none; background:radial-gradient(ellipse at 50% 0%,color-mix(in srgb,var(--hmo-color) 12%,transparent) 0%,transparent 70%); }
.hmo-card--none { opacity:.72; }
.hmo-card--none:hover { opacity:1; }
.hmo-card.hidden { display:none; }
.hmo-card__inner { display:flex; flex-direction:column; align-items:center; padding:1.3rem 1rem 1rem; gap:.55rem; position:relative; z-index:1; }

/* Logo box */
.hmo-card__logo {
  width:72px; height:72px; border-radius:14px;
  background:#fff;
  border:2px solid color-mix(in srgb,var(--hmo-color) 30%,transparent);
  display:flex; align-items:center; justify-content:center;
  position:relative;
  overflow:hidden;
  transition:transform .22s cubic-bezier(.34,1.56,.64,1),box-shadow .2s;
  box-shadow:0 2px 8px rgba(0,0,0,.08);
}
.hmo-card:hover .hmo-card__logo { transform:scale(1.07); box-shadow:0 4px 16px rgba(0,0,0,.13); }
.hmo-card__logo--active { border-color:var(--hmo-color); box-shadow:0 0 0 2px color-mix(in srgb,var(--hmo-color) 25%,transparent),0 2px 8px rgba(0,0,0,.08); }

/* Real logo image */
.hmo-card__logo-img {
  width:100%; height:100%;
  object-fit:contain;
  padding:6px;
  border-radius:10px;
  display:block;
}

/* Fallback initials */
.hmo-card__initials { font-size:.9rem; font-weight:800; color:var(--hmo-color); letter-spacing:.02em; line-height:1; }

/* Check badge */
.hmo-card__check { position:absolute; top:-6px; right:-6px; width:20px; height:20px; border-radius:50%; background:var(--hmo-color); color:#fff; font-size:.72rem; display:flex; align-items:center; justify-content:center; box-shadow:0 2px 6px rgba(0,0,0,.3); animation:checkPop .3s cubic-bezier(.34,1.56,.64,1); }
@keyframes checkPop { 0%{transform:scale(0) rotate(-90deg);}100%{transform:scale(1) rotate(0deg);} }

.hmo-card__name { font-size:.78rem; font-weight:700; color:var(--text); text-align:center; line-height:1.3; }
.hmo-card__status { font-size:.66rem; font-weight:700; padding:3px 10px; border-radius:99px; letter-spacing:.03em; white-space:nowrap; }
.hmo-card__status--yes { background:color-mix(in srgb,var(--hmo-color) 15%,transparent); color:var(--hmo-color); border:1px solid color-mix(in srgb,var(--hmo-color) 35%,transparent); }
.hmo-card__status--no  { background:var(--surface-3); color:var(--text-muted); border:1px solid var(--border); }

/* Toggle button */
.hmo-toggle-btn { display:inline-flex; align-items:center; gap:.3rem; padding:.32rem .75rem; border-radius:8px; font-size:.72rem; font-weight:700; border:1.5px solid; cursor:pointer; transition:all .18s ease; margin-top:.25rem; width:100%; justify-content:center; }
.hmo-toggle-btn--add    { background:color-mix(in srgb,var(--hmo-color) 10%,transparent); border-color:color-mix(in srgb,var(--hmo-color) 40%,transparent); color:var(--hmo-color); }
.hmo-toggle-btn--add:hover    { background:var(--hmo-color); color:#fff; transform:scale(1.02); }
.hmo-toggle-btn--remove { background:rgba(220,53,69,.08); border-color:rgba(220,53,69,.3); color:#dc3545; }
.hmo-toggle-btn--remove:hover { background:#dc3545; color:#fff; transform:scale(1.02); }
.hmo-toggle-btn.loading { opacity:.6; pointer-events:none; }

.hmo-empty { text-align:center; padding:4rem 2rem; color:var(--text-muted); }
.hmo-empty i { font-size:3rem; opacity:.25; display:block; margin-bottom:.75rem; }
.hmo-empty p { font-size:.9rem; font-weight:500; }

/* Dark mode: keep logo box white so logos are readable */
[data-theme="dark"] .hmo-card__logo { background:#ffffff; border-color:rgba(255,255,255,.15); }
[data-theme="dark"] .hmo-card__logo--active { border-color:var(--hmo-color); }
[data-theme="dark"] .hmo-card--accredited { background:color-mix(in srgb,var(--hmo-color) 6%,var(--surface)); }

/* Card entrance animation */
.hmo-card { animation:cardIn .3s ease backwards; }
<?php foreach (array_keys($hmos) as $idx): ?>
.hmo-card:nth-child(<?= $idx + 1 ?>) { animation-delay:<?= min($idx * 0.03, 0.5) ?>s; }
<?php endforeach; ?>
@keyframes cardIn { from{opacity:0;transform:translateY(12px) scale(.97);}to{opacity:1;transform:translateY(0) scale(1);} }
.hmo-card--none { animation-name:cardInMuted; }
@keyframes cardInMuted { from{opacity:0;transform:translateY(10px);}to{opacity:.72;transform:translateY(0);} }
</style>

<script>
(function () {
  'use strict';
  var doctorId  = <?= $doctor['id'] ?>;
  var totalHmos = <?= count($hmos) ?>;

  /* ── Search ── */
  var searchInput = document.getElementById('hmoSearch');
  if (searchInput) searchInput.addEventListener('input', filterCards);

  /* ── Filter buttons ── */
  document.querySelectorAll('.hmo-filter-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      document.querySelectorAll('.hmo-filter-btn').forEach(function (b) { b.classList.remove('active'); });
      this.classList.add('active');
      filterCards();
    });
  });

  function filterCards() {
    var q      = searchInput ? searchInput.value.toLowerCase().trim() : '';
    var filter = (document.querySelector('.hmo-filter-btn.active') || {}).dataset.filter || 'all';
    var visible = 0;
    document.querySelectorAll('.hmo-card').forEach(function (card) {
      var name  = card.dataset.name || '';
      var acc   = card.dataset.accredited === '1';
      var show  = (!q || name.indexOf(q) !== -1) &&
                  (filter === 'all' || (filter === 'accredited' && acc) || (filter === 'none' && !acc));
      card.classList.toggle('hidden', !show);
      if (show) visible++;
    });
    document.getElementById('hmoEmpty').style.display = visible === 0 ? 'block' : 'none';
  }

  /* ── Toggle AJAX ── */
  document.querySelectorAll('.hmo-toggle-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var self  = this;
      var card  = self.closest('.hmo-card');
      var hmoId = self.dataset.hmoId;
      var csrf  = self.dataset.csrf;
      self.classList.add('loading');

      fetch(BASE_URL + '/index.php?page=doctors&action=toggleHmo', {
        method: 'POST',
        headers: { 'Content-Type':'application/x-www-form-urlencoded', 'X-Requested-With':'XMLHttpRequest' },
        body: 'csrf_token='+encodeURIComponent(csrf)+'&doctor_id='+encodeURIComponent(doctorId)+'&hmo_id='+encodeURIComponent(hmoId)
      })
      .then(function (r) { return r.json(); })
      .then(function (data) {
        if (!data.success) { self.classList.remove('loading'); return; }
        var now = data.accredited;
        card.dataset.accredited = now ? '1' : '0';

        card.classList.toggle('hmo-card--accredited', now);
        card.classList.toggle('hmo-card--none', !now);

        /* check badge */
        var logo  = card.querySelector('.hmo-card__logo');
        var exist = logo.querySelector('.hmo-card__check');
        if (now && !exist) {
          var ch = document.createElement('div');
          ch.className = 'hmo-card__check';
          ch.innerHTML = '<i class="bi bi-check-lg"></i>';
          logo.appendChild(ch);
          logo.classList.add('hmo-card__logo--active');
        } else if (!now && exist) {
          exist.remove();
          logo.classList.remove('hmo-card__logo--active');
        }

        /* status chip */
        var st = card.querySelector('.hmo-card__status');
        st.className = 'hmo-card__status ' + (now ? 'hmo-card__status--yes' : 'hmo-card__status--no');
        st.innerHTML = now
          ? '<i class="bi bi-shield-fill-check me-1"></i>Accredited'
          : '<i class="bi bi-shield-slash me-1"></i>Not Accredited';

        /* button */
        self.className = 'hmo-toggle-btn ' + (now ? 'hmo-toggle-btn--remove' : 'hmo-toggle-btn--add');
        self.innerHTML = now
          ? '<i class="bi bi-x-circle-fill"></i><span>Remove</span>'
          : '<i class="bi bi-plus-circle-fill"></i><span>Add</span>';
        self.title = now ? 'Remove accreditation' : 'Add accreditation';

        /* counters */
        var cnt = data.count;
        document.getElementById('accreditedCount').textContent = cnt;
        document.getElementById('progressLabel').textContent   = cnt + ' / ' + totalHmos;
        document.getElementById('filterAccCount').textContent  = cnt;
        var pct = totalHmos > 0 ? Math.round((cnt / totalHmos) * 100) : 0;
        document.getElementById('progressFill').style.width = pct + '%';

        filterCards();
      })
      .catch(function () {})
      .finally(function () { self.classList.remove('loading'); });
    });
  });
})();
</script>

<?php include ROOT . '/includes/footer.php'; ?>