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

}
?>
