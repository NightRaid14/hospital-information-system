// ============================================================
// Bicutan Medical Center Information System (BMCIS) JavaScript
// ============================================================

'use strict';

// ── Live Search for tables ──────────────────────────────────
document.addEventListener('DOMContentLoaded', function () {
  var searchInput = document.getElementById('tableSearch');
  if (searchInput) {
    searchInput.addEventListener('input', function () {
      var q    = this.value.toLowerCase();
      var rows = document.querySelectorAll('#dataTable tbody tr');
      rows.forEach(function (row) {
        var text = row.textContent.toLowerCase();
        row.style.display = text.includes(q) ? '' : 'none';
      });
    });
  }
});

// ── Confirm Delete ──────────────────────────────────────────
function confirmDelete(formId, itemName) {
  if (confirm('Are you sure you want to delete ' + (itemName || 'this record') + '?\nThis action cannot be undone.')) {
    document.getElementById(formId).submit();
  }
}