<?php
$pg = $_GET['page'] ?? 'dashboard';
function navItem(string $icon, string $label, string $page, string $current): string {
    $active = ($page === $current) ? ' active' : '';
    return sprintf(
        '<li class="nav-item"><a class="nav-link%s" href="%s"><i class="bi %s"></i><span>%s</span></a></li>',
        $active, url($page), $icon, $label
    );
}
?>
<nav id="sidebar" class="sidebar">
  <!-- Brand -->
  <div class="sidebar-brand">
    <img src="<?= BASE_URL ?>/assets/images/bmc.jpeg" alt="BMC">
    <p class="brand-text">Bicutan Medical Center</p>
    <span class="brand-sub">Information System</span>
  </div>

  <!-- Nav -->
  <div class="px-2 pt-1 flex-grow-1">
    <div class="nav-section">Main</div>
    <ul class="nav flex-column">
      <?= navItem('bi-speedometer2',      'Dashboard',       'dashboard', $pg) ?>
      <?= navItem('bi-calendar-check-fill','Today\'s Clinic', 'today',     $pg) ?>
      <?= navItem('bi-person-badge-fill', 'Doctors',         'doctors',   $pg) ?>
    </ul>

    <div class="nav-section">Tools</div>
    <ul class="nav flex-column">
      <?= navItem('bi-building',         'Rooms',         'rooms',       $pg) ?>
      <?= navItem('bi-telephone-fill',   'Contacts',      'contacts',    $pg) ?>
    </ul>

    <?php if (isAdmin()): ?>
    <div class="nav-section">Admin</div>
    <ul class="nav flex-column">
      <?= navItem('bi-people-fill',  'User Accounts', 'users', $pg) ?>
      <?= navItem('bi-journal-text', 'Activity Log',  'logs',  $pg) ?>
    </ul>
    <?php endif; ?>
  </div>

  <!-- Dark mode toggle + user footer -->
  <div class="sidebar-footer">
    <div class="theme-toggle" onclick="toggleTheme()" id="themeToggleBtn">
      <div class="theme-toggle-label">
        <i class="bi bi-moon-stars-fill" id="themeIcon" style="font-size:.85rem;"></i>
        <span id="themeLabel">Dark Mode</span>
      </div>
      <label class="toggle-switch" onclick="event.stopPropagation()">
        <input type="checkbox" id="themeCheckbox" onchange="toggleTheme()">
        <div class="toggle-track"></div>
      </label>
    </div>
    <div class="d-flex align-items-center gap-2 mt-2 mb-2">
      <div class="avatar-circle">
        <?= strtoupper(substr($_SESSION['fullname'] ?? 'U', 0, 1)) ?>
      </div>
      <div class="small lh-sm overflow-hidden">
        <div class="fw-semibold text-white text-truncate" style="max-width:145px;font-size:.83rem;">
          <?= e($_SESSION['fullname'] ?? '') ?>
        </div>
        <div style="font-size:.68rem;color:rgba(255,255,255,.45);">
          <?= e(ucfirst($_SESSION['role'] ?? '')) ?>
        </div>
      </div>
    </div>
    <a href="<?= BASE_URL ?>/logout.php" class="btn btn-sm btn-outline-light w-100">
      <i class="bi bi-box-arrow-right me-1"></i>Logout
    </a>
  </div>
</nav>

<script>
document.querySelectorAll('.sidebar .nav-link').forEach(function(link) {
  link.addEventListener('click', function(e) {
    var old = this.querySelector('.nav-ripple');
    if (old) old.remove();
    var ripple = document.createElement('span');
    ripple.className = 'nav-ripple';
    var rect = this.getBoundingClientRect();
    var size = Math.max(rect.width, rect.height) * 1.4;
    ripple.style.cssText =
      'position:absolute;border-radius:50%;pointer-events:none;' +
      'width:' + size + 'px;height:' + size + 'px;' +
      'left:' + (e.clientX - rect.left - size/2) + 'px;' +
      'top:'  + (e.clientY - rect.top  - size/2) + 'px;' +
      'background:rgba(76,175,80,.28);transform:scale(0);opacity:1;' +
      'animation:navRipple .55s cubic-bezier(.4,0,.2,1) forwards;';
    this.appendChild(ripple);
    ripple.addEventListener('animationend', function() { ripple.remove(); });
  });
});
function applyTheme(theme) {
  document.documentElement.setAttribute('data-theme', theme);
  localStorage.setItem('bmcis_theme', theme);
  var isDark = theme === 'dark';
  var checkbox = document.getElementById('themeCheckbox');
  var icon     = document.getElementById('themeIcon');
  var label    = document.getElementById('themeLabel');
  if (checkbox) checkbox.checked = isDark;
  if (icon)  icon.className  = isDark ? 'bi bi-sun-fill' : 'bi bi-moon-stars-fill';
  if (label) label.textContent = isDark ? 'Light Mode' : 'Dark Mode';
}
function toggleTheme() {
  var current = document.documentElement.getAttribute('data-theme') || 'light';
  applyTheme(current === 'dark' ? 'light' : 'dark');
}
(function() {
  var saved = localStorage.getItem('bmcis_theme') || 'light';
  applyTheme(saved);
})();
</script>