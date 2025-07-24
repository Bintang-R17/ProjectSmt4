<?php
require_once __DIR__ . '/../autoload/autoloads.php';

class RekamMedisController {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function rekamMedisPasien() {
        if (!isset($_SESSION['pasien_id']) || $_SESSION['role'] !== 'pasien') {
            echo "Akses ditolak.";
            exit;
        }
        
        $pasien_id = $_SESSION['pasien_id'];
        require_once __DIR__ . '/../model/rekamMedis.php';
        $hasilPemeriksaan = new HasilPemeriksaan($this->conn);
        $rekamMedis = $hasilPemeriksaan->getByPasienId($pasien_id);
        
        require __DIR__ . '/../view/pasien/rekam-medis.php';
    }

    public function hasilLabPasienByIdPetugas() {
        if (!isset($_GET['id'])) {
            echo "ID pasien tidak ditemukan.";
            return;
        }

        $pasien_id = $_GET['id'];
        $db = (new Database())->getConnection();
        $model = new LabResultsDAO($db);

        try {
            // Ganti pemanggilan fungsi model
            $data = $model->getAllLabResultsWithParameters($pasien_id);

            include __DIR__ . '/../view/petugas/list-hasil-lab.php';
        } catch (Exception $e) {
            echo "Terjadi kesalahan: " . $e->getMessage();
        }
    }



    public function hasilLabPasienByIdDokter($user_id) {
        $db = (new Database())->getConnection();
        $labModel = new LabResultsDAO($db); 
        $pasien = new Pasien($db); 
        $pasien_id = $pasien->getByUserId(user_id:$user_id);
        $hasil_lab = $labModel->getLabResultsByPasienId($pasien_id);

        require __DIR__ . '/../view/dokter/detail-pasien.php';
    }

    public function listHasilLabSaya() {
        if (!isset($_SESSION['pasien_id'])) {
            header("Location: index.php?page=login");
            exit;
        }

        $pasien_id = $_SESSION['pasien_id'];
        $db = (new Database())->getConnection();
        $model = new LabResultsDAO($db);

        try {
            $data = $model->getAllLabResultsWithParameters($pasien_id);
            include __DIR__ . '/../view/pasien/hasil-lab.php';
        } catch (Exception $e) {
            echo "Terjadi kesalahan: " . $e->getMessage();
        }
    }


}

?>
