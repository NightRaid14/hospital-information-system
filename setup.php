<?php
// ============================================================
// HIMS Setup — Run this ONCE to create the admin account.
// Delete or rename this file after running!
// ============================================================
define('ROOT',     __DIR__);
define('BASE_URL', '/');
require_once ROOT . '/config/database.php';
require_once ROOT . '/config/helpers.php';

$done    = [];
$errors  = [];

try {
    $db = Database::getInstance()->getConnection();

    // Create admin if not exists
    $check = $db->prepare("SELECT COUNT(*) FROM users WHERE username = 'admin'");
    $check->execute();
    if ((int)$check->fetchColumn() === 0) {
        $hash = password_hash('admin123', PASSWORD_DEFAULT);
        $stmt = $db->prepare(
            "INSERT INTO users (username, password, full_name, role, status) VALUES (?,?,?,?,?)"
        );
        $stmt->execute(['admin', $hash, 'System Administrator', 'admin', 'active']);
        $done[] = 'Admin user created. Login: admin / admin123';
    } else {
        $done[] = 'Admin user already exists.';
    }

    // Create staff if not exists
    $check2 = $db->prepare("SELECT COUNT(*) FROM users WHERE username = 'staff1'");
    $check2->execute();
    if ((int)$check2->fetchColumn() === 0) {
        $hash2 = password_hash('staff123', PASSWORD_DEFAULT);
        $stmt2 = $db->prepare(
            "INSERT INTO users (username, password, full_name, role, status) VALUES (?,?,?,?,?)"
        );
        $stmt2->execute(['staff1', $hash2, 'Maria Santos', 'staff', 'active']);
        $done[] = 'Staff user created. Login: staff1 / staff123';
    }

} catch (Exception $e) {
    $errors[] = 'Error: ' . $e->getMessage();
}
?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>HIMS Setup</title>
  <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container py-5" style="max-width:600px">
  <div class="card shadow-sm">
    <div class="card-header bg-success text-white">
      <h5 class="mb-0"><i class="bi bi-hospital-fill"></i> HIMS Setup</h5>
    </div>
    <div class="card-body">
      <?php foreach ($done as $msg): ?>
        <div class="alert alert-success"><?= htmlspecialchars($msg) ?></div>
      <?php endforeach; ?>
      <?php foreach ($errors as $msg): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($msg) ?></div>
      <?php endforeach; ?>
      <?php if (empty($errors)): ?>
      <div class="alert alert-warning mt-3">
        <strong>Important:</strong> Delete or rename <code>setup.php</code> after setup.
      </div>
      <a href="login.php" class="btn btn-success">Go to Login &rarr;</a>
      <?php endif; ?>
    </div>
  </div>
</div>
</body>
</html>
