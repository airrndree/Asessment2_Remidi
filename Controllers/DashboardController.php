<?php

class DashboardController {
    private $laporanModel;

    public function __construct() {
        $this->laporanModel = new LaporanModel();
    }

    public function index() {
        $user_id = $_SESSION['user']['id'];

        $totalLaporan  = $this->laporanModel->countByUser($user_id);
        $totalRingan   = $this->laporanModel->countByUserAndStatus($user_id, 'Ringan');
        $totalSedang   = $this->laporanModel->countByUserAndStatus($user_id, 'Sedang');
        $totalBerat    = $this->laporanModel->countByUserAndStatus($user_id, 'Berat');
        $laporanTerbaru = $this->laporanModel->getLatestByUser($user_id, 5);

        require_once __DIR__ . '/../Views/dashboard/index.php';
    }
}
