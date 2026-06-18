<?php if (!defined('ROOT')) { http_response_code(403); exit; } ?>
<?php include ROOT . '/includes/header.php'; ?>
<?php include ROOT . '/includes/sidebar.php'; ?>
<div class="main-content">
<script>var BASE_URL='<?= BASE_URL ?>';</script>

<?php
$contacts = [
    ['dept' => 'Accounting',                  'number' => ' 0998-965-9164'],
    ['dept' => 'Admitting / Info',             'number' => '0939-910-9974'],
    ['dept' => 'Admin / Ancillary / Marketing','number' => '0998-571-6387'],
    ['dept' => 'Billing',                      'number' => '0998-986-4790'],
    ['dept' => 'Cashier',                      'number' => '0998-983-6746'],
    ['dept' => 'Chief Nurse',                  'number' => '0998-972-1705'],
    ['dept' => 'Dietary',                      'number' => '0928-521-6062'],
    ['dept' => 'Emergency Room',               'number' => '0998-560-9451'],
    ['dept' => 'GNU Nurse Station 1',          'number' => '0998-541-5334'],
    ['dept' => 'GNU Nurse Station 2',          'number' => '0998-975-0542'],
    ['dept' => 'Heart Station',                'number' => '0998-541-4369'],
    ['dept' => 'HRD',                          'number' => '0917-127-6627'],
    ['dept' => 'HMO',                          'number' => '0998-864-9317'],
    ['dept' => 'ICC',                          'number' => '0998-579-5088'],
    ['dept' => 'ICU',                          'number' => '0920-974-8030'],
    ['dept' => 'Keyman',                       'number' => '0947-444-1304'],
    ['dept' => 'Laboratory',                   'number' => '0920-984-5439'],
    ['dept' => 'Medical Division Office',      'number' => '0998-571-9554'],
    ['dept' => 'Medical Records',              'number' => '0995-124-6162'],
    ['dept' => 'NICU',                         'number' => '0939-910-0437'],
    ['dept' => 'Nurse Supervisor on Duty',     'number' => '0947-893-7931'],
    ['dept' => 'OPD',                          'number' => '0998-571-9554'],
    ['dept' => 'Operating & Delivery Room',    'number' => '0918-959-5496'],
    ['dept' => 'Pharmacy',                     'number' => '0998-547-8493'],
    ['dept' => 'Pulmonary',                    'number' => '0998-868-3282'],
    ['dept' => 'QM',                           'number' => '0998-961-5938'],
    ['dept' => 'Radiology',                    'number' => '0998-537-4958'],
    ['dept' => 'Rehab',                        'number' => '0998-566-9572'],
];
?>

<div class="page-header">
  <div>
    <h1 class="page-title"><i class="bi bi-telephone-fill me-2"></i>Department Contact Numbers</h1>
    <p class="page-subtitle">Bicutan Medical Center — Internal Directory</p>
  </div>
</div>

<style>
.contact-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
  gap: 12px;
}
.contact-card {
  background: var(--surface, #fff);
  border: 1.5px solid var(--border, #e0e7e3);
  border-radius: 12px;
  padding: 14px 18px;
  display: flex;
  align-items: center;
  gap: 14px;
  transition: box-shadow .15s, transform .15s;
}
.contact-card:hover {
  box-shadow: 0 4px 18px rgba(0,0,0,.1);
  transform: translateY(-2px);
}
[data-theme="dark"] .contact-card {
  background: #1a2e22;
  border-color: #2e4535;
}
.contact-icon {
  width: 42px;
  height: 42px;
  border-radius: 10px;
  background: linear-gradient(135deg, #1A592D, #2e7d32);
  color: #fff;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.1rem;
  flex-shrink: 0;
}
.contact-dept {
  font-weight: 700;
  font-size: .88rem;
  color: var(--text-primary, #1a2e1f);
  line-height: 1.3;
}
[data-theme="dark"] .contact-dept { color: #e8f5e9; }
.contact-number {
  font-size: .82rem;
  font-weight: 600;
  color: #1A592D;
  margin-top: 2px;
}
[data-theme="dark"] .contact-number { color: #81c784; }
.contact-no-number {
  font-size: .78rem;
  color: var(--text-muted, #9e9e9e);
  font-style: italic;
}
.contact-search-bar {
  max-width: 380px;
}
</style>

<!-- Search -->
<div class="d-flex align-items-center gap-3 mb-4">
  <div class="input-group contact-search-bar">
    <span class="input-group-text"><i class="bi bi-search"></i></span>
    <input type="text" id="contactSearch" class="form-control"
           placeholder="Search department...">
  </div>
  <span class="text-muted small" id="contactCount">
    Showing <?= count($contacts) ?> departments
  </span>
</div>

<div class="contact-grid" id="contactGrid">
  <?php foreach ($contacts as $c): ?>
  <div class="contact-card" data-dept="<?= strtolower(e($c['dept'])) ?>">
    <div class="contact-icon">
      <i class="bi bi-telephone-fill"></i>
    </div>
    <div>
      <div class="contact-dept"><?= e($c['dept']) ?></div>
      <?php if (!empty($c['number'])): ?>
      <div class="contact-number">
        <i class="bi bi-phone me-1" style="font-size:.72rem;"></i><?= e($c['number']) ?>
      </div>
      <?php else: ?>
      <div class="contact-no-number">No number on file</div>
      <?php endif; ?>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<script>
document.getElementById('contactSearch').addEventListener('input', function() {
  var q     = this.value.toLowerCase().trim();
  var cards = document.querySelectorAll('#contactGrid .contact-card');
  var shown = 0;
  cards.forEach(function(card) {
    var match = card.getAttribute('data-dept').includes(q);
    card.style.display = match ? '' : 'none';
    if (match) shown++;
  });
  document.getElementById('contactCount').textContent = 'Showing ' + shown + ' departments';
});
</script>

</div>
<?php include ROOT . '/includes/footer.php'; ?>