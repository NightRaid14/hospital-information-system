<?php
require_once ROOT . '/models/Doctor.php';
require_once ROOT . '/models/ActivityLog.php';
require_once ROOT . '/models/Room.php';

class DashboardController {
    private Doctor      $doctorModel;
    private ActivityLog $logModel;
    private Room        $roomModel;

    public function __construct() {
        $this->doctorModel = new Doctor();
        $this->logModel    = new ActivityLog();
        $this->roomModel   = new Room();
    }

    public function index(): void {
        requireLogin();

        $roomStats = $this->roomModel->countByStatus();

        $stats = [
            'total_doctors'  => $this->doctorModel->countAll(),
            'avail_doctors'  => $this->doctorModel->countAvailable(),
            'total_rooms'    => (int)($roomStats['total']       ?? 0),
            'avail_rooms'    => (int)($roomStats['available']   ?? 0),
            'maintenance'    => (int)($roomStats['maintenance'] ?? 0),
        ];

        $recentLogs = $this->logModel->getRecent(10);

        require ROOT . '/views/dashboard/index.php';
    }
}