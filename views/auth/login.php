<?php
// login view — standalone, no sidebar
?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BMCIS &mdash; Login</title>
  <link rel="icon" type="image/jpeg" href="<?= BASE_URL ?>/assets/images/bmc.jpeg">
  <link rel="shortcut icon" type="image/jpeg" href="<?= BASE_URL ?>/assets/images/bmc.jpeg">
  <link rel="apple-touch-icon" href="<?= BASE_URL ?>/assets/images/bmc.jpeg">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
      --green-dark:  #1A592D;
      --green-mid:   #2a7a42;
      --green-light: #4CAF50;
      --gold:        #c9a84c;
    }
    html, body {
      height: 100%; overflow: hidden;
      font-family: 'Plus Jakarta Sans', sans-serif;
    }

    /* ══════════════════════════════════
       BACKGROUND — always present
       ══════════════════════════════════ */
    .bg-photo {
      position: fixed; inset: 0; z-index: 0;
      background: url('<?= BASE_URL ?>/assets/images/bmc_drone_shot.webp') center/cover no-repeat;
      animation: slowZoom 30s ease-in-out infinite alternate;
    }
    @keyframes slowZoom {
      from { transform: scale(1.00); }
      to   { transform: scale(1.08); }
    }
    .bg-overlay {
      position: fixed; inset: 0; z-index: 1;
      background: linear-gradient(135deg,
        rgba(0,0,0,.70) 0%,
        rgba(10,40,18,.62) 50%,
        rgba(0,0,0,.75) 100%
      );
    }

    /* ══════════════════════════════════
       INTRO SCREEN
       ══════════════════════════════════ */
    #intro {
      position: fixed; inset: 0; z-index: 100;
      display: flex; flex-direction: column;
      align-items: center; justify-content: center;
      pointer-events: none;
    }
    /* Intro exits with a fade+scale */
    #intro.exit {
      animation: introExit .9s cubic-bezier(.4,0,.2,1) forwards;
    }
    @keyframes introExit {
      from { opacity: 1; transform: scale(1); }
      to   { opacity: 0; transform: scale(1.04); }
    }

    /* Logo ring */
    .intro-logo-wrap {
      position: relative;
      margin-bottom: 2rem;
      opacity: 0;
      animation: fadeUp .7s cubic-bezier(0.16,1,0.3,1) .2s forwards;
    }
    @keyframes fadeUp {
      from { opacity:0; transform:translateY(22px); }
      to   { opacity:1; transform:translateY(0); }
    }
    .intro-logo-ring {
      width: 110px; height: 110px;
      border-radius: 50%;
      border: 2px solid rgba(255,255,255,.12);
      display: flex; align-items: center; justify-content: center;
      position: relative;
    }
    /* Spinning arc */
    .intro-logo-ring::before {
      content: '';
      position: absolute; inset: -5px;
      border-radius: 50%;
      border: 2.5px solid transparent;
      border-top-color: var(--gold);
      border-right-color: var(--gold);
      animation: spinArc 1.8s linear infinite;
    }
    @keyframes spinArc {
      to { transform: rotate(360deg); }
    }
    .intro-logo-ring img {
      width: 82px; height: 82px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid rgba(255,255,255,.2);
    }

    /* Gold divider line that draws itself */
    .intro-line {
      width: 0; height: 1.5px;
      background: linear-gradient(90deg, transparent, var(--gold), transparent);
      margin: 0 auto 1.6rem;
      animation: drawLine .8s cubic-bezier(0.16,1,0.3,1) .85s forwards;
    }
    @keyframes drawLine {
      from { width: 0; opacity: 0; }
      to   { width: 260px; opacity: 1; }
    }

    /* Main title — letter by letter stagger via clip */
    .intro-title {
      font-family: 'Playfair Display', Georgia, serif;
      font-size: clamp(1.6rem, 4vw, 2.7rem);
      font-weight: 700;
      color: #fff;
      text-align: center;
      line-height: 1.25;
      letter-spacing: -.01em;
      overflow: hidden;
      opacity: 0;
      animation: fadeUp .8s cubic-bezier(0.16,1,0.3,1) .5s forwards;
    }
    .intro-title .word {
      display: inline-block;
      overflow: hidden;
      margin: 0 3px;
    }
    .intro-title .word span {
      display: inline-block;
      animation: wordIn .7s cubic-bezier(0.16,1,0.3,1) both;
    }
    /* Each word gets a slightly later delay — set via JS */

    .intro-subtitle {
      font-size: .78rem;
      font-weight: 600;
      letter-spacing: .22em;
      text-transform: uppercase;
      color: var(--gold);
      text-align: center;
      opacity: 0;
      animation: fadeUp .7s cubic-bezier(0.16,1,0.3,1) .75s forwards;
      margin-bottom: 1.6rem;
    }

    /* Animated dots loader */
    .intro-dots {
      display: flex; gap: 7px; align-items: center;
      opacity: 0;
      animation: fadeUp .5s .4s forwards;
    }
    .intro-dot {
      width: 7px; height: 7px; border-radius: 50%;
      background: rgba(255,255,255,.35);
      animation: dotPulse 1.4s ease-in-out infinite;
    }
    .intro-dot:nth-child(1) { animation-delay: 0s; }
    .intro-dot:nth-child(2) { animation-delay: .2s; }
    .intro-dot:nth-child(3) { animation-delay: .4s; }
    @keyframes dotPulse {
      0%, 80%, 100% { transform: scale(1);   background: rgba(255,255,255,.3); }
      40%           { transform: scale(1.4); background: var(--gold); }
    }

    /* Progress bar */
    .intro-progress {
      position: absolute;
      bottom: 0; left: 0;
      height: 3px;
      width: 0%;
      background: linear-gradient(90deg, var(--green-light), var(--gold));
      border-radius: 0 3px 3px 0;
      animation: progressFill 2.8s cubic-bezier(.4,0,.6,1) .3s forwards;
    }
    @keyframes progressFill {
      from { width: 0%; }
      to   { width: 100%; }
    }

    /* ══════════════════════════════════
       LOGIN PANEL — starts invisible
       ══════════════════════════════════ */
    .login-wrapper {
      position: relative; z-index: 10;
      min-height: 100vh;
      display: flex; align-items: center; justify-content: center;
      padding: 1.5rem;
      opacity: 0; pointer-events: none;
      transition: opacity .7s ease;
    }
    .login-wrapper.visible {
      opacity: 1; pointer-events: all;
    }

    .login-panel {
      display: flex; width: 100%; max-width: 820px; min-height: 500px;
      border-radius: 20px; overflow: hidden;
      box-shadow: 0 40px 100px rgba(0,0,0,.65), 0 0 0 1px rgba(255,255,255,.08);
      transform: translateY(24px) scale(.98);
      transition: transform .7s cubic-bezier(0.16,1,0.3,1);
    }
    .login-wrapper.visible .login-panel {
      transform: translateY(0) scale(1);
    }

    /* Left brand */
    .brand-side {
      flex: 1;
      background: linear-gradient(160deg, rgba(26,89,45,.94) 0%, rgba(8,35,15,.98) 100%);
      padding: 3rem 2.5rem;
      display: flex; flex-direction: column; justify-content: space-between;
      position: relative; overflow: hidden;
    }
    .brand-side::before {
      content: ''; position: absolute;
      width: 300px; height: 300px; border-radius: 50%;
      border: 1px solid rgba(255,255,255,.04);
      top: -100px; left: -100px;
    }
    .brand-side::after {
      content: ''; position: absolute;
      width: 220px; height: 220px; border-radius: 50%;
      border: 1px solid rgba(201,168,76,.10);
      bottom: -70px; right: -70px;
    }
    .brand-logo {
      width: 66px; height: 66px; border-radius: 16px;
      object-fit: cover; border: 2px solid rgba(255,255,255,.18);
      box-shadow: 0 8px 24px rgba(0,0,0,.35); margin-bottom: 1.3rem; display: block;
    }
    .brand-sub { font-size: .7rem; font-weight: 600; letter-spacing: .18em; text-transform: uppercase; color: var(--gold); margin-bottom: .9rem; }
    .gold-line { width: 34px; height: 2px; background: var(--gold); border-radius: 2px; margin-bottom: .9rem; }
    .brand-title {
      font-family: 'Playfair Display', serif;
      font-size: 1.65rem; font-weight: 700; color: #fff; line-height: 1.22; margin-bottom: 1.1rem;
    }
    .brand-desc { font-size: .82rem; color: rgba(255,255,255,.48); line-height: 1.75; }
    .brand-footer { font-size: .68rem; color: rgba(255,255,255,.26); letter-spacing: .04em; }

    /* Right form */
    .form-side {
      width: 370px; flex-shrink: 0;
      background: rgba(255,255,255,.97);
      padding: 3rem 2.4rem;
      display: flex; flex-direction: column; justify-content: center;
    }
    .form-heading { font-family: 'Playfair Display', serif; font-size: 1.5rem; font-weight: 700; color: #111; margin-bottom: .25rem; }
    .form-subheading { font-size: .8rem; color: #999; margin-bottom: 2rem; }

    .field-label { display: block; font-size: .71rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: #555; margin-bottom: .4rem; }
    .field-wrap { position: relative; margin-bottom: 1.2rem; }
    .field-icon { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); color: #bbb; font-size: .9rem; pointer-events: none; }
    .field-input {
      width: 100%; padding: .72rem 1rem .72rem 2.5rem;
      border: 1.5px solid #e8e8e8; border-radius: 10px;
      font-family: 'Plus Jakarta Sans', sans-serif; font-size: .88rem; color: #222;
      background: #f9f9f9; outline: none;
      transition: border-color .2s, box-shadow .2s, background .2s;
    }
    .field-input:focus { border-color: var(--green-mid); background: #fff; box-shadow: 0 0 0 3px rgba(26,89,45,.09); }
    .eye-btn {
      position: absolute; right: 11px; top: 50%; transform: translateY(-50%);
      background: none; border: none; color: #ccc; cursor: pointer; font-size: .95rem; padding: 3px;
      transition: color .2s;
    }
    .eye-btn:hover { color: var(--green-mid); }

    .btn-login {
      width: 100%; padding: .82rem;
      background: linear-gradient(135deg, var(--green-dark), var(--green-mid));
      color: #fff; border: none; border-radius: 10px;
      font-family: 'Plus Jakarta Sans', sans-serif; font-size: .92rem; font-weight: 700;
      cursor: pointer; box-shadow: 0 4px 18px rgba(26,89,45,.35);
      display: flex; align-items: center; justify-content: center; gap: .5rem;
      margin-top: .4rem; transition: transform .15s, box-shadow .15s;
    }
    .btn-login:hover { transform: translateY(-1px); box-shadow: 0 7px 24px rgba(26,89,45,.45); }
    .btn-login:active { transform: translateY(0); }
    .btn-login:disabled { background: #ccc; box-shadow: none; cursor: not-allowed; transform: none; }

    .alert-box {
      border-radius: 9px; font-size: .8rem; padding: .65rem .85rem;
      margin-bottom: 1.1rem; display: flex; align-items: flex-start; gap: .55rem; line-height: 1.5;
    }
    .alert-danger  { background: #fff2f2; border: 1px solid #fecaca; color: #c0392b; }
    .alert-warning { background: #fffbeb; border: 1px solid #fde68a; color: #92610a; }
    #countdown { font-weight: 700; font-variant-numeric: tabular-nums; }

    @media (max-width: 600px) {
      .brand-side { display: none; }
      .form-side  { width: 100%; border-radius: 20px; }
      .login-panel { max-width: 400px; }
    }

    /* ══════════════════════════════════
       LOGIN SUCCESS OVERLAY — v2
       ══════════════════════════════════ */
    #successOverlay {
      position: fixed; inset: 0; z-index: 200;
      display: flex; flex-direction: column;
      align-items: center; justify-content: center;
      background: transparent;
      pointer-events: none;
      opacity: 0;
      transition: opacity .4s cubic-bezier(.4,0,.2,1);
    }
    #successOverlay::after {
      content: '';
      position: absolute; inset: 0; z-index: -1;
      background: radial-gradient(ellipse at center,
        rgba(10,42,20,.97) 0%,
        rgba(4,16,8,.99) 100%
      );
      opacity: 0;
      transition: opacity .5s ease;
    }
    #successOverlay.active {
      pointer-events: all;
      opacity: 1;
    }
    #successOverlay.active::after { opacity: 1; }

    /* Particle shimmer bg */
    #successOverlay::before {
      content: '';
      position: absolute; inset: 0; z-index: -1;
      background:
        radial-gradient(circle at 25% 75%, rgba(76,175,80,.07) 0%, transparent 55%),
        radial-gradient(circle at 75% 25%, rgba(201,168,76,.05) 0%, transparent 55%);
      animation: overlayGlow 4s ease-in-out infinite alternate;
      opacity: 0;
      transition: opacity .6s ease .2s;
    }
    #successOverlay.active::before { opacity: 1; }
    @keyframes overlayGlow {
      from { opacity: .5; transform: scale(1); }
      to   { opacity: 1; transform: scale(1.05); }
    }

    /* Checkmark circle */
    .success-circle {
      width: 100px; height: 100px; border-radius: 50%;
      background: linear-gradient(135deg, #1A592D 0%, #2e7d32 50%, #4CAF50 100%);
      display: flex; align-items: center; justify-content: center;
      box-shadow: 0 0 0 0 rgba(76,175,80,.5), 0 16px 48px rgba(26,89,45,.6);
      opacity: 0; transform: scale(.35) rotate(-20deg);
      transition: opacity .5s cubic-bezier(0.16,1,0.3,1) .2s,
                  transform .65s cubic-bezier(0.16,1,0.3,1) .2s;
      margin-bottom: 1.8rem;
      position: relative; z-index: 1;
    }
    #successOverlay.active .success-circle {
      opacity: 1; transform: scale(1) rotate(0deg);
      animation: circlePulse 2s ease-in-out .9s infinite;
    }
    @keyframes circlePulse {
      0%   { box-shadow: 0 0 0 0 rgba(76,175,80,.5), 0 16px 48px rgba(26,89,45,.6); }
      70%  { box-shadow: 0 0 0 22px rgba(76,175,80,0), 0 16px 48px rgba(26,89,45,.6); }
      100% { box-shadow: 0 0 0 0 rgba(76,175,80,0), 0 16px 48px rgba(26,89,45,.6); }
    }
    .success-circle i {
      font-size: 3rem; color: #fff;
      opacity: 0; transform: scale(.4) rotate(-30deg);
      transition: opacity .4s ease .62s, transform .55s cubic-bezier(0.16,1,0.3,1) .62s;
      text-shadow: 0 2px 8px rgba(0,0,0,.2);
    }
    #successOverlay.active .success-circle i {
      opacity: 1; transform: scale(1) rotate(0deg);
    }

    /* Greeting — time of day */
    .success-greeting {
      font-size: .78rem; font-weight: 700;
      letter-spacing: .24em; text-transform: uppercase;
      color: var(--gold);
      opacity: 0; transform: translateY(14px);
      transition: opacity .55s ease .46s, transform .6s cubic-bezier(0.16,1,0.3,1) .46s;
      margin-bottom: .4rem; text-align: center;
      position: relative; z-index: 1;
    }
    #successOverlay.active .success-greeting {
      opacity: 1; transform: translateY(0);
    }

    /* Welcome name — biggest, most impactful */
    .success-title {
      font-family: 'Playfair Display', serif;
      font-size: 2.1rem; font-weight: 700; color: #fff;
      opacity: 0; transform: translateY(20px);
      transition: opacity .55s ease .54s, transform .6s cubic-bezier(0.16,1,0.3,1) .54s;
      margin-bottom: .6rem; text-align: center;
      position: relative; z-index: 1;
      line-height: 1.2;
      text-shadow: 0 3px 24px rgba(0,0,0,.45);
    }
    #successOverlay.active .success-title {
      opacity: 1; transform: translateY(0);
    }

    /* Sub text */
    .success-sub {
      font-size: .85rem; font-weight: 500;
      color: rgba(255,255,255,.45); letter-spacing: .06em;
      opacity: 0; transform: translateY(12px);
      transition: opacity .5s ease .72s, transform .55s cubic-bezier(0.16,1,0.3,1) .72s;
      margin-bottom: 2.25rem; text-align: center;
      position: relative; z-index: 1;
    }
    #successOverlay.active .success-sub {
      opacity: 1; transform: translateY(0);
    }

    /* Animated progress bar */
    .success-bar-wrap {
      width: 240px; height: 3px;
      background: rgba(255,255,255,.1); border-radius: 3px; overflow: hidden;
      opacity: 0;
      transition: opacity .3s ease .82s;
      position: relative; z-index: 1;
    }
    #successOverlay.active .success-bar-wrap { opacity: 1; }
    .success-bar {
      height: 100%; width: 0%;
      background: linear-gradient(90deg,
        var(--green-light) 0%,
        var(--gold) 50%,
        var(--green-light) 100%
      );
      background-size: 300% 100%;
      border-radius: 3px;
      transition: width 2s cubic-bezier(.4,0,.2,1) .95s;
      animation: barShimmer 2.5s linear .95s infinite;
    }
    @keyframes barShimmer {
      from { background-position: 300% 0; }
      to   { background-position: -300% 0; }
    }
    #successOverlay.active .success-bar { width: 100%; }

    /* Btn loading state */
    .btn-login.loading {
      pointer-events: none;
      background: linear-gradient(135deg, #145228, #1e6b35);
      box-shadow: none;
    }
    .btn-login.loading .btn-text { opacity: 0; }
    .btn-login .btn-spinner {
      display: none; width: 18px; height: 18px;
      border: 2.5px solid rgba(255,255,255,.3);
      border-top-color: #fff; border-radius: 50%;
      animation: spin .7s linear infinite;
      position: absolute;
    }
    @keyframes spin { to { transform: rotate(360deg); } }
    .btn-login.loading .btn-spinner { display: block; }
  </style>
</head>
<body>

<!-- Background (always visible) -->
<div class="bg-photo"></div>
<div class="bg-overlay"></div>

<!-- ══ INTRO ANIMATION ══ -->
<div id="intro">
  <!-- Spinning logo -->
  <div class="intro-logo-wrap">
    <div class="intro-logo-ring">
      <img src="<?= BASE_URL ?>/assets/images/bmc.jpeg" alt="BMC">
    </div>
  </div>

  <!-- Subtitle -->
  <div class="intro-subtitle">Est. Bicutan, Taguig City</div>

  <!-- Main title -->
  <div class="intro-title" id="introTitle">
    Bicutan Medical Center<br>Information System
  </div>

  <br>

  <!-- Gold line -->
  <div class="intro-line"></div>

  <!-- Dots loader -->
  <div class="intro-dots">
    <div class="intro-dot"></div>
    <div class="intro-dot"></div>
    <div class="intro-dot"></div>
  </div>

  <!-- Progress bar at bottom -->
  <div class="intro-progress"></div>
</div>

<!-- ══ SUCCESS OVERLAY ══ -->
<div id="successOverlay">
  <div class="success-circle">
    <i class="bi bi-check-lg"></i>
  </div>
  <div class="success-greeting" id="successGreeting"></div>
  <div class="success-title" id="successTitle">Welcome back!</div>
  <div class="success-sub">Redirecting to dashboard…</div>
  <div class="success-bar-wrap">
    <div class="success-bar" id="successBar"></div>
  </div>
</div>

<!-- ══ LOGIN FORM ══ -->
<div class="login-wrapper" id="loginWrapper">
  <div class="login-panel">

    <!-- Left branding -->
    <div class="brand-side">
      <div>
        <img src="<?= BASE_URL ?>/assets/images/bmc.jpeg" alt="BMC" class="brand-logo">
        <div class="brand-sub">Information System</div>
        <div class="gold-line"></div>
        <div class="brand-title">Bicutan<br>Medical Center</div>
        <p class="brand-desc mt-2">
          A trusted healthcare institution serving the community of
          Bicutan and surrounding areas with compassionate, quality medical care.
        </p>
      </div>
      <div class="brand-footer">
        &copy; <?= date('Y') ?> Bicutan Medical Center &mdash; BMCIS v1.0
      </div>
    </div>

    <!-- Right form -->
    <div class="form-side">
      <div class="form-heading">Welcome back</div>
      <div class="form-subheading">Sign in to your account to continue</div>

      <?php if ($isLocked): ?>
      <div class="alert-box alert-danger">
        <i class="bi bi-shield-lock-fill" style="font-size:1rem;margin-top:1px;flex-shrink:0;"></i>
        <div>
          <strong>Account temporarily locked.</strong><br>
          Try again in <strong id="countdown"><?= e($this->formatCountdown($secondsLeft)) ?></strong>.
        </div>
      </div>
      <?php elseif ($error): ?>
      <div class="alert-box alert-danger">
        <i class="bi bi-exclamation-triangle-fill" style="flex-shrink:0;margin-top:1px;"></i>
        <span><?= e($error) ?></span>
      </div>
      <?php endif; ?>

      <?php if (!$isLocked): ?>
        <?php if ($attemptsLeft <= 3 && $attemptsLeft > 0): ?>
        <div class="alert-box alert-warning">
          <i class="bi bi-exclamation-circle-fill" style="flex-shrink:0;margin-top:1px;"></i>
          <span>
            <strong><?= (int)$attemptsLeft ?></strong>
            attempt<?= $attemptsLeft === 1 ? '' : 's' ?> remaining before lockout.
          </span>
        </div>
        <?php endif; ?>

        <form method="POST" action="<?= BASE_URL ?>/login.php" novalidate>
          <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
          <div>
            <label class="field-label">Username</label>
            <div class="field-wrap">
              <i class="bi bi-person-fill field-icon"></i>
              <input type="text" name="username" class="field-input"
                     placeholder="Enter your username"
                     value="<?= e($_POST['username'] ?? '') ?>"
                     required autocomplete="username">
            </div>
          </div>
          <div>
            <label class="field-label">Password</label>
            <div class="field-wrap">
              <i class="bi bi-lock-fill field-icon"></i>
              <input type="password" name="password" id="passwordInput"
                     class="field-input" placeholder="Enter your password"
                     required autocomplete="current-password"
                     style="padding-right:2.6rem;">
              <button type="button" class="eye-btn" onclick="togglePassword()" tabindex="-1">
                <i class="bi bi-eye" id="eyeIcon"></i>
              </button>
            </div>
          </div>
          <button type="submit" class="btn-login" id="signInBtn" style="position:relative;">
            <div class="btn-spinner"></div>
            <span class="btn-text" style="display:flex;align-items:center;gap:.5rem;">
              <i class="bi bi-box-arrow-in-right"></i>LOGIN
            </span>
          </button>
        </form>

      <?php else: ?>
        <button class="btn-login" disabled>
          <i class="bi bi-lock-fill"></i>Login Disabled
        </button>
      <?php endif; ?>

    </div>
  </div>
</div>

<script>var BASE_URL = '<?= BASE_URL ?>';</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// ── Intro → Login transition ────────────────────────────────
(function () {
  var intro   = document.getElementById('intro');
  var wrapper = document.getElementById('loginWrapper');
  setTimeout(function () {
    intro.classList.add('exit');
    setTimeout(function () {
      intro.style.display = 'none';
      document.body.style.overflow = 'auto';
      wrapper.classList.add('visible');
      var uField = document.querySelector('input[name="username"]');
      if (uField) uField.focus();
    }, 850);
  }, 3200);
})();

// ── Sign In: loading state + fetch real name + success overlay ──
(function () {
  var form    = document.querySelector('form[method="POST"]');
  var btn     = document.getElementById('signInBtn');
  var overlay = document.getElementById('successOverlay');
  var titleEl = document.getElementById('successTitle');
  var greetEl = document.getElementById('successGreeting');

  if (!form || !btn || !overlay) return;

  function getGreeting() {
    var h = new Date().getHours();
    if (h >= 5  && h < 12) return 'Good Morning';
    if (h >= 12 && h < 18) return 'Good Afternoon';
    if (h >= 18 && h < 22) return 'Good Evening';
    return 'Good Night';
  }

  function toTitleCase(str) {
    if (!str) return str;
    return str.replace(/\b\w/g, function(c){ return c.toUpperCase(); });
  }

  function showSuccess(displayName) {
    if (greetEl) greetEl.textContent = getGreeting();
    if (titleEl) titleEl.textContent = 'Welcome Back, ' + toTitleCase(displayName) + '!';
    setTimeout(function () {
      overlay.classList.add('active');
      setTimeout(function () { form.submit(); }, 2600);
    }, 250);
  }

  form.addEventListener('submit', function (e) {
    var usernameVal = (form.querySelector('input[name="username"]') || {}).value || '';
    var passwordVal = (form.querySelector('input[name="password"]') || {}).value || '';
    if (!usernameVal.trim() || !passwordVal.trim()) return;

    e.preventDefault();
    btn.classList.add('loading');

    // POST to login.php with ajax_get_name flag — no CSRF needed for this lookup
    var fd = new FormData();
    fd.append('ajax_get_name', '1');
    fd.append('username', usernameVal.trim());

    fetch(BASE_URL + '/login.php', { method: 'POST', body: fd })
      .then(function(r) { return r.ok ? r.json() : null; })
      .then(function(data) {
        var name = (data && data.full_name) ? data.full_name : usernameVal.trim();
        showSuccess(name);
      })
      .catch(function() { showSuccess(usernameVal.trim()); });
  });
})();

// ── Password toggle ─────────────────────────────────────────
function togglePassword() {
  var input = document.getElementById('passwordInput');
  var icon  = document.getElementById('eyeIcon');
  if (!input) return;
  if (input.type === 'password') {
    input.type = 'text';  icon.className = 'bi bi-eye-slash';
  } else {
    input.type = 'password'; icon.className = 'bi bi-eye';
  }
}

// ── Lockout countdown ───────────────────────────────────────
(function () {
  var el = document.getElementById('countdown');
  if (!el) return;
  var seconds = <?= (int)($secondsLeft ?? 0) ?>;
  if (seconds <= 0) return;
  var iv = setInterval(function () {
    seconds--;
    if (seconds <= 0) { clearInterval(iv); window.location.reload(); return; }
    var m = Math.floor(seconds / 60), s = seconds % 60;
    el.textContent = m > 0 ? m + 'm ' + (s > 0 ? s + 's' : '') : s + 's';
  }, 1000);
})();
</script>
</body>
</html>