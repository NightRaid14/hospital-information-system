<?php
session_start();
define('ROOT',     __DIR__);
define('BASE_URL', rtrim(
    (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http')
    . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost')
    . dirname($_SERVER['SCRIPT_NAME'] ?? '/'),
    '/'
));
require_once ROOT . '/config/database.php';
require_once ROOT . '/config/helpers.php';

if (!empty($_SESSION['user_id'])) {
    redirect(BASE_URL . '/index.php');
}

// AJAX: get first name by username (for login animation)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajax_get_name'])) {
    require_once ROOT . '/controllers/AuthController.php';
    $ctrl = new AuthController();
    $ctrl->getFullName();
    exit;
}

require_once ROOT . '/controllers/AuthController.php';
$ctrl = new AuthController();
$ctrl->login();