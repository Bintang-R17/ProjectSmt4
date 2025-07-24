<?php
require_once __DIR__ . '/../autoload/autoloads.php';
require_once __DIR__ . '/../model/LabResultDAO.php';

class HasilLabController {
    private $conn;
    private $labResultDAO;

    public function __construct($conn) {
        $this->conn = $conn;
        $this->labResultDAO = new LabResultsDAO($conn);
    }

    public function detailHasilLab($hasil_lab_id) {
    $db = (new Database())->getConnection();
    $model = new LabResultsDAO($db);

    try {
        $detail = $model->getLabResultById($hasil_lab_id);
        include __DIR__ . '/../view/pasien/detail-hasil-lab.php';
    } catch (Exception $e) {
        echo "Terjadi kesalahan: " . $e->getMessage();
    }
}

// Menampilkan form input hasil lab
    public function showInputForm() {
        $db = (new Database())->getConnection();
        // Ambil data pasien
        $pasien = $db->query("SELECT u.id, u.nama_lengkap FROM users u JOIN pasien p ON u.id = p.user_id")->fetch_all(MYSQLI_ASSOC);
        // Ambil data jenis pemeriksaan
        $jenis = $db->query("SELECT id, nama FROM jenis_pemeriksaan")->fetch_all(MYSQLI_ASSOC);
        include __DIR__ . '/../view/petugas/form-input-hasil-lab.php';
    }

    // Proses simpan hasil lab dan parameter
    public function storeLabResult() {
        $db = (new Database())->getConnection();
        $labResultDAO = new LabResultsDAO($db);
        try {
            $labData = [
                'user_id' => $_POST['user_id'],
                'jenis_id' => $_POST['jenis_id'],
                'tanggal' => $_POST['tanggal'],
                'catatan' => $_POST['catatan'] ?? ''
            ];
            $hasil_lab_id = $labResultDAO->saveLabResult($labData);
            // Parameter format: parameter_id[] dan nilai[]
            $parameters = [];
            if (!empty($_POST['parameter_id']) && !empty($_POST['nilai'])) {
                foreach ($_POST['parameter_id'] as $idx => $pid) {
                    $parameters[] = [
                        'parameter_id' => $pid,
                        'nilai' => $_POST['nilai'][$idx]
                    ];
                }
            }
            $labResultDAO->saveLabParameters($hasil_lab_id, $parameters);
            header('Location: /view/petugas/list-hasil-lab.php?success=1');
            exit;
        } catch (Exception $e) {
            echo "Terjadi kesalahan: " . $e->getMessage();
        }
    }

    public function listHasilLabPasien() {
    // Cek apakah user sudah login
    if (!isset($_SESSION['user_id'])) {
        header('Location: index.php?page=login');
        exit;
    }
    echo $_SESSION['user_id'];
    $user_id = $_SESSION['user_id'];
    $db = (new Database())->getConnection();
    $model = new LabResultsDAO($db);

    try {
        $hasilList = $model->getLabResultsByUserId($user_id); // Menggunakan fungsi paginasi default
        include __DIR__ . '/../view/pasien/list-hasil-lab.php';
    } catch (Exception $e) {
        echo "Terjadi kesalahan: " . $e->getMessage();
    }
}


}
?>
