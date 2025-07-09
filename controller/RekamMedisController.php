<?php
require_once __DIR__ . '/../autoload/autoloads.php';

class RekamMedisController {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function rekamMedisPasien() {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'pasien') {
            echo "Akses ditolak.";
            exit;
        }
        
        $user_id = $_SESSION['user_id'];
        require_once __DIR__ . '/../model/jadwalKonsultasi.php';
        $jadwalModel = new JadwalKonsultasi($this->conn);
        $rekamMedis = $jadwalModel->getRekamMedisByUser($user_id);
        
        require __DIR__ . '/../view/pasien/rekam-medis.php';
    }

    public function listHasilLabSaya() {
    $db = new Database();
    $conn = $db->getConnection();

    $user_id = $_SESSION['user_id'] ?? null;
    if (!$user_id) {
        echo "User belum login.";
        return;
    }

    $labDAO = new LabResultsDAO($conn);
    $labData = $labDAO->getAllLabResultsWithParameters($user_id);

    require __DIR__ . '/../view/pasien/hasil-lab.php';
}


}

?>
