<?php
require_once __DIR__ . '/../autoload/autoloads.php';

class SmartwatchSync {
    private $conn;
    private $table_lab = "hasil_lab";
    private $table_param = "parameter_pemeriksaan";
    private $table_detail = "hasil_parameter";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getSmartwatchJenisId() {
        $query = "SELECT id FROM jenis_pemeriksaan WHERE nama = 'Smartwatch' LIMIT 1";
        $result = $this->conn->query($query);
        return $result && $result->num_rows ? $result->fetch_assoc()['id'] : null;
    }

    public function getParameterByJenis($jenis_id) {
        $query = "SELECT id, nama_parameter, satuan, nilai_min, nilai_max FROM parameter_pemeriksaan WHERE jenis_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $jenis_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function insertHasilLab($pasien_id, $user_id, $jenis_id) {
        $tanggal = date('Y-m-d');
        $catatan = 'Data otomatis dari smartwatch';
        $query = "INSERT INTO {$this->table_lab} (pasien_id, tanggal, catatan, jenis_id, user_id) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("issii", $pasien_id, $tanggal, $catatan, $jenis_id, $user_id);
        if ($stmt->execute()) {
            return $this->conn->insert_id;
        }
        return null;
    }

    public function insertDetailParameter($hasil_lab_id, $parameter_id, $nilai) {
        $query = "INSERT INTO {$this->table_detail} (hasil_lab_id, parameter_id, nilai) VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("iis", $hasil_lab_id, $parameter_id, $nilai);
        return $stmt->execute();
    }

    public function getByPasienId($pasien_id) {
        $query = "SELECT hl.*, jp.nama AS jenis_pemeriksaan 
                  FROM hasil_lab hl
                  JOIN jenis_pemeriksaan jp ON hl.jenis_id = jp.id
                  WHERE hl.pasien_id = ?
                  ORDER BY hl.tanggal DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $pasien_id);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function getDetailSmartwatchByPasienId($pasien_id, $limit = 10, $offset = 0) {
    $query = "
        SELECT 
            hl.id AS hasil_lab_id,
            hl.tanggal,
            hl.catatan,
            jp.nama AS jenis_pemeriksaan,
            COUNT(hp.id) as jumlah_parameter
        FROM hasil_lab hl
        JOIN jenis_pemeriksaan jp ON hl.jenis_id = jp.id
        LEFT JOIN hasil_parameter hp ON hl.id = hp.hasil_lab_id
        WHERE hl.pasien_id = ?
        GROUP BY hl.id, hl.tanggal, hl.catatan, jp.nama
        ORDER BY hl.tanggal DESC
        LIMIT ? OFFSET ?
    ";

    $stmt = $this->conn->prepare($query);
    $stmt->bind_param("iii", $pasien_id, $limit, $offset); // 3 parameter, semua integer
    $stmt->execute();
    return $stmt->get_result();
}

}
