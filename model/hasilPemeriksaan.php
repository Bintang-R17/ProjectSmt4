<?php 

class HasilPemeriksaan {
    private $conn;
    private $table = "hasil_pemeriksaan";

    public $id;
    public $id_rekam_medis;
    public $hasil;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getByPasienId($pasien_id) {
    $query = "
        SELECT h.*, 
               DATE(k.tanggal) AS tanggal,
               TIME(k.jam) AS jam,
               u.nama_lengkap AS nama_pasien,
               p.id AS pasien_id
        FROM hasil_pemeriksaan h
        JOIN jadwal_konsultasi k ON h.konsultasi_id = k.id
        JOIN pasien p ON k.id_pasien = p.id
        JOIN users u ON p.user_id = u.id
        WHERE p.id = ?
        ORDER BY k.tanggal DESC
    ";
    $stmt = $this->conn->prepare($query);
    $stmt->bind_param("i", $pasien_id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}

    public function getByPasienAndJenis($pasien_id, $jenis_id) {
        $query = "SELECT h.*, jp.nama AS jenis_pemeriksaan
                FROM hasil_lab h
                JOIN jenis_pemeriksaan jp ON jp.id = h.jenis_id
                WHERE h.pasien_id = ? AND h.jenis_id = ?
                ORDER BY h.tanggal DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ii", $pasien_id, $jenis_id);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function insertHasilLab($pasien_id, $jenis_id, $tanggal, $catatan) {
        $query = "INSERT INTO hasil_lab (pasien_id, jenis_id, tanggal, catatan) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("iiss", $pasien_id, $jenis_id, $tanggal, $catatan);
        if ($stmt->execute()) {
            return $this->conn->insert_id;
        }
        return false;
    }

    public function insertHasilLabParameter($hasil_lab_id, $parameter_id, $nilai) {
        $query = "INSERT INTO hasil_parameter (hasil_lab_id, parameter_id, nilai) VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("iid", $hasil_lab_id, $parameter_id, $nilai);
        return $stmt->execute();
    }


    // Ambil satu hasil berdasarkan id (untuk form rujukan)
    public function getById($id) {
        $query = "SELECT * FROM hasil_pemeriksaan WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

}