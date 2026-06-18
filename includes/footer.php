<?php // footer.php — closes main content, outputs JS ?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<!-- Custom JS -->
<script src="<?= BASE_URL ?>/assets/js/app.js"></script>
<?php if (isset($extraJs)) echo $extraJs; ?>

<script>
/* ══════════════════════════════════════════════════════════
   BADGE COLOR ENFORCER — Fixes Activity Log action badges
   in dark mode. Runs immediately, after DOM ready, and on
   every theme toggle.
   ══════════════════════════════════════════════════════════ */
(function() {
  var styleMap = {
    'LOGIN':              '#90caf9:#0d2a4a:#1565c0',
    'LOGOUT':             '#f48fb1:#3a0d1e:#880e4f',
    'DISCHARGE':          '#ce93d8:#2a0d3a:#6a1b9a',
    'ADD_ADMISSION':      '#a5d6a7:#0d2a1a:#1b5e20',
    'EDIT_ADMISSION':     '#fff176:#2a1f00:#f9a825',
    'DELETE_ADMISSION':   '#ef9a9a:#3a0d0d:#c62828',
    'ADD_PATIENT':        '#80deea:#003a3a:#00695c',
    'EDIT_PATIENT':       '#fff176:#2a1f00:#f9a825',
    'DELETE_PATIENT':     '#ef9a9a:#3a0d0d:#c62828',
    'ADD_DOCTOR':         '#c5cae9:#0d0d3a:#3949ab',
    'EDIT_DOCTOR':        '#fff176:#2a1f00:#f9a825',
    'DELETE_DOCTOR':      '#ef9a9a:#3a0d0d:#c62828',
    'ADD_SCHEDULE':       '#e1bee7:#2a0d3a:#6a1b9a',
    'EDIT_SCHEDULE':      '#fff176:#2a1f00:#f9a825',
    'DELETE_SCHEDULE':    '#ef9a9a:#3a0d0d:#c62828',
    'CHANGE_PASSWORD':    '#f48fb1:#3a0d1e:#880e4f',
    'TOGGLE_USER_STATUS': '#ffcc80:#2a1500:#bf360c',
    'ADD_ROOM':           '#a5d6a7:#0d2a1a:#1b5e20',
    'EDIT_ROOM':          '#fff176:#2a1f00:#f9a825',
    'TOGGLE_ROOM':        '#ffcc80:#2a1500:#bf360c',
  };
  var defaultStyle = '#81c784:#1a3a22:#2d6a3f';

  function applyBadges() {
    var isDark = document.documentElement.getAttribute('data-theme') === 'dark';
    var all = document.querySelectorAll('.log-badge, [class*="log-badge"]');

    all.forEach(function(el) {
      /* Get action from text content — most reliable method */
      var txt = (el.textContent || el.innerText || '').trim().toUpperCase().replace(/\s+/g, '_');
      var style = styleMap[txt] || defaultStyle;
      var parts = style.split(':');
      var fg = parts[0], bg = parts[1], br = parts[2];

      if (isDark) {
        el.style.setProperty('color',           fg,                    'important');
        el.style.setProperty('background',      bg,                    'important');
        el.style.setProperty('background-color',bg,                    'important');
        el.style.setProperty('border',          '1px solid ' + br,     'important');
        el.style.setProperty('padding',         '3px 10px',            'important');
        el.style.setProperty('border-radius',   '6px',                 'important');
        el.style.setProperty('font-size',       '.68rem',              'important');
        el.style.setProperty('font-weight',     '800',                 'important');
        el.style.setProperty('display',         'inline-block',        'important');
        el.style.setProperty('white-space',     'nowrap',              'important');
        el.style.setProperty('letter-spacing',  '.04em',               'important');
        el.style.setProperty('text-transform',  'uppercase',           'important');
      } else {
        /* Light mode: clear inline dark overrides */
        ['color','background','background-color','border'].forEach(function(p) {
          el.style.removeProperty(p);
        });
      }
    });
  }

  /* 1. Run immediately */
  applyBadges();

  /* 2. Run when DOM is ready */
  document.addEventListener('DOMContentLoaded', function() {
    applyBadges();
    /* 3. Run again after a short delay in case of dynamic rendering */
    setTimeout(applyBadges, 100);
    setTimeout(applyBadges, 500);
  });

  /* 4. Re-run on theme toggle */
  var observer = new MutationObserver(function() {
    applyBadges();
    setTimeout(applyBadges, 50);
  });
  observer.observe(document.documentElement, {
    attributes: true,
    attributeFilter: ['data-theme']
  });
})();
</script>
<script>
/* ══════════════════════════════════════════════════════════
   SPEC-BADGE TINTER v2
   Uses getComputedStyle to reliably read the browser-parsed
   color (works regardless of how inline style is written).
   Saves the accent color in data-spec-color for fast re-runs.

   Light mode: soft tinted bg  + darkened text  (readable on white)
   Dark  mode: stronger tint   + lightened text (readable on dark)
   ══════════════════════════════════════════════════════════ */
(function () {

  function parseRgb(str) {
    var m = str.match(/rgba?\(\s*(\d+)\s*,\s*(\d+)\s*,\s*(\d+)/);
    return m ? [+m[1], +m[2], +m[3]] : null;
  }
  function darken(v, f)  { return Math.max(0,   Math.round(v * f)); }
  function lighten(v, f) { return Math.min(255,  Math.round(v + (255 - v) * f)); }
  function luminance(r, g, b) { return (0.299*r + 0.587*g + 0.114*b) / 255; }

  function tintBadges() {
    var isDark = document.documentElement.getAttribute('data-theme') === 'dark';

    document.querySelectorAll('.spec-badge').forEach(function (el) {

      /* ── 1. Resolve accent RGB ── */
      var cached = el.getAttribute('data-spec-color');
      var r, g, b;

      if (cached) {
        var n = parseInt(cached.replace('#',''), 16);
        r = (n >> 16) & 255; g = (n >> 8) & 255; b = n & 255;
      } else {
        /* getComputedStyle reads what the browser parsed from the inline style */
        var computed = window.getComputedStyle(el).backgroundColor;
        var rgb = parseRgb(computed);
        if (!rgb) return;
        r = rgb[0]; g = rgb[1]; b = rgb[2];
        /* Cache as hex — subsequent runs skip getComputedStyle */
        el.setAttribute('data-spec-color',
          '#' + ('0'+r.toString(16)).slice(-2)
              + ('0'+g.toString(16)).slice(-2)
              + ('0'+b.toString(16)).slice(-2));
      }

      /* ── 2. Calculate text & bg colours ── */
      var lum = luminance(r, g, b);
      var bgAlpha, textColor, borderAlpha;

      if (isDark) {
        bgAlpha     = 0.22;
        borderAlpha = 0.55;
        /* Always lighten strongly so text pops on a dark page bg */
        textColor = 'rgb('+lighten(r,0.65)+','+lighten(g,0.65)+','+lighten(b,0.65)+')';
      } else {
        bgAlpha     = 0.12;
        borderAlpha = 0.40;
        /* Darken enough so text is readable on a near-white bg.
           Very light colours (high lum) need extra darkening. */
        var df = lum > 0.65 ? 0.38 : lum > 0.45 ? 0.55 : 0.70;
        textColor = 'rgb('+darken(r,df)+','+darken(g,df)+','+darken(b,df)+')';
      }

      var bgColor     = 'rgba('+r+','+g+','+b+','+bgAlpha+')';
      var borderColor = 'rgba('+r+','+g+','+b+','+borderAlpha+')';

      /* ── 3. Apply — !important beats all cascaded rules ── */
      el.style.setProperty('background',       bgColor,                 'important');
      el.style.setProperty('background-color', bgColor,                 'important');
      el.style.setProperty('color',            textColor,               'important');
      el.style.setProperty('border',           '1px solid '+borderColor,'important');
      el.style.setProperty('text-shadow',      'none',                  'important');
    });
  }

  /* Run after DOM is ready (inline styles parsed by then) */
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function () {
      tintBadges();
      setTimeout(tintBadges, 250);
    });
  } else {
    tintBadges();
    setTimeout(tintBadges, 250);
  }

  /* Re-run on every theme toggle */
  new MutationObserver(tintBadges)
    .observe(document.documentElement, { attributes: true, attributeFilter: ['data-theme'] });

})();
</script>

<script>
/* ══════════════════════════════════════════════════════════
   SESSION EXPIRY WARNING
   Shows a modal 2 minutes before the 15-minute session timeout.
   ══════════════════════════════════════════════════════════ */
(function () {
  var SESSION_TIMEOUT = <?= (int)(($_ENV['SESSION_TIMEOUT'] ?? 900)) ?> * 1000; // ms
  var WARNING_BEFORE  = 2 * 60 * 1000; // 2 minutes before expiry
  var warningShown    = false;
  var lastActivity    = Date.now();

  // Reset timer on any user interaction
  ['click','keydown','mousemove','scroll','touchstart'].forEach(function(evt) {
    document.addEventListener(evt, function() {
      lastActivity = Date.now();
      warningShown = false;
      // Hide modal if shown and user came back
      var modal = document.getElementById('sessionWarningModal');
      if (modal) {
        var bsModal = bootstrap.Modal.getInstance(modal);
        if (bsModal) bsModal.hide();
      }
    }, { passive: true });
  });

  setInterval(function() {
    var idle = Date.now() - lastActivity;
    var remaining = SESSION_TIMEOUT - idle;

    // Show warning when 2 minutes remain
    if (!warningShown && remaining <= WARNING_BEFORE && remaining > 0) {
      warningShown = true;
      var modal = document.getElementById('sessionWarningModal');
      if (modal) {
        var bsModal = new bootstrap.Modal(modal, { backdrop: 'static', keyboard: false });
        bsModal.show();
      }
    }

    // Auto-logout when expired
    if (remaining <= 0) {
      window.location.href = BASE_URL + '/logout.php';
    }

    // Update countdown in modal
    var countdown = document.getElementById('sessionCountdown');
    if (countdown && remaining > 0) {
      var sec = Math.ceil(remaining / 1000);
      var m = Math.floor(sec / 60);
      var s = sec % 60;
      countdown.textContent = m > 0
        ? m + ':' + (s < 10 ? '0' : '') + s
        : s + 's';
    }
  }, 1000);
})();
</script>

<!-- Session Expiry Warning Modal -->
<div class="modal fade" id="sessionWarningModal" tabindex="-1"
     aria-labelledby="sessionWarningLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" style="max-width:400px;">
    <div class="modal-content border-0 shadow-lg" style="border-radius:16px;overflow:hidden;">
      <div class="modal-header border-0"
           style="background:#f57c00;padding:1rem 1.5rem;">
        <h5 class="modal-title fw-bold mb-0" style="color:#fff;font-size:.95rem;"
            id="sessionWarningLabel">
          <i class="bi bi-clock-fill me-2"></i>Session Expiring Soon
        </h5>
      </div>
      <div class="modal-body px-4 py-3">
        <p style="font-size:.88rem;margin-bottom:6px;">
          Your session will expire in
          <strong id="sessionCountdown" style="color:#f57c00;font-size:1.1rem;">2:00</strong>
          due to inactivity.
        </p>
        <p style="font-size:.82rem;color:var(--text-muted,#888);">
          Click <strong>Stay Logged In</strong> to continue your session.
        </p>
      </div>
      <div class="modal-footer border-0 pt-0" style="padding:0 1.5rem 1.25rem;gap:8px;">
        <button type="button" class="btn btn-success fw-semibold flex-grow-1"
                data-bs-dismiss="modal">
          <i class="bi bi-check-circle-fill me-1"></i>Stay Logged In
        </button>
        <a href="<?= BASE_URL ?>/logout.php" class="btn btn-outline-secondary">
          Logout Now
        </a>
      </div>
    </div>
  </div>
</div>

</body>
</html>