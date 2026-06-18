<?php
// ============================================================
// HIMS — Front Controller
// ============================================================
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

requireLogin();

$page   = preg_replace('/[^a-z_]/', '', strtolower($_GET['page']   ?? 'dashboard'));
$action = preg_replace('/[^a-zA-Z_]/', '', $_GET['action'] ?? 'index');

$routes = [
    'dashboard'   => ['controller' => 'DashboardController',  'file' => 'controllers/DashboardController.php'],
    'doctors'     => ['controller' => 'DoctorController',     'file' => 'controllers/DoctorController.php'],
    'today'       => ['controller' => 'DoctorController',     'file' => 'controllers/DoctorController.php'],
    'specialties' => ['controller' => 'SpecialtyController',  'file' => 'controllers/SpecialtyController.php'],
    'logs'        => ['controller' => 'LogController',        'file' => 'controllers/LogController.php'],
    'users'       => ['controller' => 'UserController',       'file' => 'controllers/UserController.php'],
    'rooms'       => ['controller' => 'RoomController',       'file' => 'controllers/RoomController.php'],
    'contacts'    => ['controller' => 'ContactController',    'file' => 'controllers/ContactController.php'],
];

if (!isset($routes[$page])) {
    $page = 'dashboard';
}

require_once ROOT . '/' . $routes[$page]['file'];
$controllerClass = $routes[$page]['controller'];
$controller      = new $controllerClass();

// Special action overrides per page
if ($page === 'today') {
    $action = 'todayClinic';
}

$allowedActions = [
    'index', 'add', 'edit', 'delete',
    'toggleStatus', 'assign', 'unassign',
    'quickToggleStatus', 'printSchedule', 'bulkSchedule', 'todayClinic',
    'schedule', 'addSchedule', 'editSchedule', 'deleteSchedule', 'weeklySchedule',
    'hmo', 'toggleHmo',
    'manage',
];

if (!in_array($action, $allowedActions)) {
    $action = 'index';
}

if (!method_exists($controller, $action)) {
    $action = 'index';
}

$controller->$action();