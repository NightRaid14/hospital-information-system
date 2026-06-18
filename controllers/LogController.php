<?php
require_once ROOT . '/models/ActivityLog.php';

class LogController {
    private ActivityLog $model;

    public function __construct() {
        $this->model = new ActivityLog();
    }

    public function index(): void {
        requireAdmin();
        $logs = $this->model->getRecent(100);
        require ROOT . '/views/logs/index.php';
    }
}
