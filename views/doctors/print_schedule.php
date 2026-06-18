<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Weekly Schedule — <?= date('M d, Y') ?></title>
  <link rel="icon" type="image/jpeg" href="<?= BASE_URL ?>/assets/images/bmc.jpeg">
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: Arial, sans-serif;
      font-size: 11px;
      color: #000;
      background: #fff;
      padding: 15px;
    }

    /* Header */
    .print-header {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      border-bottom: 3px solid #1A592D;
      padding-bottom: 10px;
      margin-bottom: 14px;
    }
    .print-logo { display: flex; align-items: center; gap: 10px; }
    .print-logo img {
      width: 52px; height: 52px;
      border-radius: 50%; object-fit: cover;
      border: 2px solid #1A592D;
    }
    .print-title { font-size: 18px; font-weight: 800; color: #1A592D; }
    .print-sub   { font-size: 10px; color: #666; margin-top: 2px; }
    .print-meta  { text-align: right; font-size: 10px; color: #666; }
    .print-meta strong { font-size: 12px; color: #1A592D; }

    /* Legend */
    .legend {
      display: flex;
      flex-wrap: wrap;
      gap: 6px;
      margin-bottom: 12px;
      padding: 7px 10px;
      background: #f9f9f9;
      border: 1px solid #e0e0e0;
      border-radius: 6px;
    }
    .legend-label { font-weight: 700; font-size: 10px; color: #555; align-self: center; }
    .legend-pill {
      padding: 2px 10px;
      border-radius: 20px;
      font-size: 9px;
      font-weight: 800;
      letter-spacing: .04em;
    }

    /* Table */
    table {
      width: 100%;
      border-collapse: collapse;
      table-layout: fixed;
    }
    thead tr {
      background: #1A592D;
      color: #fff;
    }
    thead th {
      padding: 8px 6px;
      font-size: 10px;
      font-weight: 800;
      letter-spacing: .06em;
      text-transform: uppercase;
      text-align: center;
      border: 1px solid #145224;
    }
    thead th.col-doctor { text-align: left; width: 150px; }

    tbody tr { border-bottom: 1px solid #e8e8e8; }
    tbody tr:nth-child(even) { background: #fafafa; }
    tbody td {
      padding: 7px 5px;
      vertical-align: top;
      border: 1px solid #e0e0e0;
      font-size: 10px;
    }
    .doctor-col { background: #f5faf5; min-width: 150px; }
    .doctor-name { font-weight: 800; font-size: 11px; color: #1a2e1f; margin-bottom: 2px; }
    .doctor-spec { font-size: 9px; color: #888; }

    /* Today highlight */
    .today-col { background: rgba(26,89,45,.06); }
    .today-head { background: #145224 !important; }

    /* Slot card */
    .slot {
      border-radius: 4px;
      padding: 4px 6px;
      margin-bottom: 3px;
      border-left: 3px solid transparent;
      font-size: 9.5px;
    }
    .slot:last-child { margin-bottom: 0; }
    .slot-label { font-weight: 800; letter-spacing: .04em; margin-bottom: 1px; }
    .slot-time  { color: inherit; opacity: .85; }

    /* Empty slot */
    .slot-empty {
      color: #bbb;
      font-style: italic;
      font-size: 9px;
      text-align: center;
      padding: 6px 0;
    }

    /* Footer */
    .print-footer {
      margin-top: 14px;
      padding-top: 8px;
      border-top: 1px solid #ddd;
      display: flex;
      justify-content: space-between;
      font-size: 9px;
      color: #888;
    }

    /* No-print controls */
    .no-print {
      margin-bottom: 12px;
      display: flex;
      gap: 8px;
    }
    .btn-print {
      padding: 8px 20px;
      background: #1A592D;
      color: #fff;
      border: none;
      border-radius: 8px;
      font-size: 13px;
      font-weight: 700;
      cursor: pointer;
    }
    .btn-back {
      padding: 8px 16px;
      background: #f0f0f0;
      color: #333;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 13px;
      cursor: pointer;
      text-decoration: none;
    }

    @media print {
      .no-print { display: none !important; }
      body { padding: 8px; }
      @page { margin: 10mm; size: landscape; }
    }
  </style>
</head>
<body>

<!-- Print Controls -->
<div class="no-print">
  <button class="btn-print" onclick="window.print()">
    🖨️ Print Schedule
  </button>
  <a href="<?= url('doctors','weeklySchedule') ?>" class="btn-back">
    ← Back
  </a>
  <a href="<?= url('today') ?>" class="btn-back">
    📅 Today's View
  </a>
</div>

<!-- Header -->
<div class="print-header">
  <div class="print-logo">
    <img src="<?= BASE_URL ?>/assets/images/bmc.jpeg" alt="BMC">
    <div>
      <div class="print-title">Bicutan Medical Center</div>
      <div class="print-sub">3rd Floor Clinic — Weekly Schedule</div>
    </div>
  </div>
  <div class="print-meta">
    <strong>Week of <?= date('F d, Y') ?></strong><br>
    Printed: <?= date('M d, Y h:i A') ?><br>
    By: <?= e($_SESSION['fullname'] ?? 'Staff') ?>
  </div>
</div>

<!-- Legend -->
<div class="legend">
  <span class="legend-label">LEGEND:</span>
  <span class="legend-pill" style="background:#2196F3;color:#fff;">IM</span>
  <span class="legend-pill" style="background:#FFC107;color:#000;">GS</span>
  <span class="legend-pill" style="background:#4CAF50;color:#fff;">PEDIA</span>
  <span class="legend-pill" style="background:#E91E63;color:#fff;">OB-GYNE</span>
  <span class="legend-pill" style="background:#9E9E9E;color:#fff;">NO-CLINIC</span>
  <span class="legend-pill" style="background:#FF9800;color:#fff;">CUT-OFF</span>
  <span class="legend-pill" style="background:#607D8B;color:#fff;">Other</span>
</div>

<?php $today = date('l'); ?>

<!-- Schedule Table -->
<table>
  <thead>
    <tr>
      <th class="col-doctor">Doctor</th>
      <?php foreach ($days as $day): ?>
      <th class="<?= $day === $today ? 'today-head' : '' ?>">
        <?= strtoupper(substr($day, 0, 3)) ?>
        <?php if ($day === $today): ?> ★<?php endif; ?>
      </th>
      <?php endforeach; ?>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($doctors as $doctor):
      $doctorId  = (int)$doctor['id'];
      $specialty = $doctor['specialty_name'] ?? '';
    ?>
    <tr>
      <td class="doctor-col">
        <div class="doctor-name"><?= e($doctor['full_name']) ?></div>
        <div class="doctor-spec"><?= e($specialty) ?></div>
        <?php if (!empty($doctor['room_number'])): ?>
        <div style="font-size:9px;color:#1565C0;font-weight:700;margin-top:2px;">
          Rm <?= e($doctor['room_number']) ?>
        </div>
        <?php endif; ?>
      </td>
      <?php foreach ($days as $day):
        $daySlots = $slotsByDoctor[$doctorId][$day] ?? [];
      ?>
      <td class="<?= $day === $today ? 'today-col' : '' ?>">
        <?php if (empty($daySlots)): ?>
        <div class="slot-empty">—</div>
        <?php else: ?>
        <?php foreach ($daySlots as $slot):
          $slotType = $slot['slot_type'] ?? 'Regular';
          $colors   = DoctorSchedule::getSlotColors($slotType, $specialty);
          $isLight  = ($colors['text'] === '#000000');
          $txtColor = $isLight ? '#333' : '#fff';
        ?>
        <div class="slot"
             style="background:<?= $colors['bg'] ?>;
                    border-left-color:<?= $colors['border'] ?>;">
          <div class="slot-label" style="color:<?= $isLight ? $colors['border'] : $colors['border'] ?>;">
            <?= $colors['label'] ?: e($slotType) ?>
          </div>
          <?php if ($slotType !== 'No-Clinic'): ?>
          <div class="slot-time" style="color:<?= $isLight ? '#555' : $colors['border'] ?>;">
            <?= date('g:i A', strtotime($slot['start_time'])) ?>
            –
            <?= date('g:i A', strtotime($slot['end_time'])) ?>
          </div>
          <?php endif; ?>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>
      </td>
      <?php endforeach; ?>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<!-- Footer -->
<div class="print-footer">
  <span>Bicutan Medical Center Information System — BMCIS</span>
  <span>Generated: <?= date('F d, Y h:i A') ?></span>
</div>

</body>
</html>