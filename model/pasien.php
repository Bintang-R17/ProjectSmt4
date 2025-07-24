<?php
// models/Pasien.php
require_once __DIR__ . '/../autoload/autoloads.php';

class Pasien extends User {
    private $table_name = "pasien";

    public $id;
    public $user_id;
    public $nik;
    public  $nama;
    public $jenis_kelamin;
    public $agama;
    public $status_perkawinan;
    public $alamat;
    public $tanggal_lahir;

    public function __construct($db) {
    User::__construct(); // 
    }

    // CREATE
    public function create() {
    $query = "INSERT INTO " . $this->table_name . " 
              SET user_id=?, nik=?, alamat=?, tanggal_lahir=?, nama=?, jenis_kelamin=?, agama=?, status_perkawinan=?";
    
    $stmt = $this->conn->prepare($query);
    $stmt->bind_param("isssssss", 
        $this->user_id, 
        $this->nik, 
        $this->alamat, 
        $this->tanggal_lahir,
        $this->nama,
        $this->jenis_kelamin,
        $this->agama,
        $this->status_perkawinan
    );

    if($stmt->execute()) {
        $this->id = $this->conn->insert_id;
        return true;
    }
    return false;
}


    // READ ALL
    public function readAll() {
        $query = "SELECT p.*, u.username, u.nama_lengkap 
                  FROM " . $this->table_name . " p
                  LEFT JOIN users u ON p.user_id = u.id 
                  ORDER BY p.id DESC";
        $result = $this->conn->query($query);
        return $result;
    }

    // READ ONE
    public function readOne($id = null) {
        $id = $id ?? $this->id;
        $query = "SELECT p.*, u.nama_lengkap FROM pasien p 
                JOIN users u ON p.user_id = u.id 
                WHERE p.id = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc(); // return array
    }

    public function getById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        if (!$stmt) {
            echo "Prepare failed: " . $this->conn->error;
            return null;
        }

        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result->fetch_assoc();
    }


    // UPDATE
    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                  SET nik=?, alamat=?, tanggal_lahir=? 
                  WHERE id=?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("sssi", 
            $this->nik, 
            $this->alamat, 
            $this->tanggal_lahir, 
            $this->id
        );

        return $stmt->execute();
    }

    // DELETE
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $this->id);
        
        return $stmt->execute();
    }

    // GET BY USER ID
    public function getByUserId($user_id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE user_id = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        
        if($row) {
            // Set properti opsional
            $this->id = $row['id'];
            $this->user_id = $row['user_id'];
            $this->nik = $row['nik'];
            $this->alamat = $row['alamat'];
            $this->tanggal_lahir = $row['tanggal_lahir'];
            return $row; // 
        }
        return false;
    }


    // GET BY NIK
    public function getByNik($nik) {
        $query = "SELECT p.*, u.username, u.nama_lengkap 
                  FROM " . $this->table_name . " p
                  LEFT JOIN users u ON p.user_id = u.id 
                  WHERE p.nik = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("s", $nik);
        $stmt->execute();
        
        return $stmt->get_result();
    }

    // SEARCH
    public function search($keyword) {
        $query = "SELECT p.*, u.username, u.nama_lengkap 
                  FROM " . $this->table_name . " p
                  LEFT JOIN users u ON p.user_id = u.id 
                  WHERE p.nik LIKE ? OR u.nama_lengkap LIKE ? OR p.alamat LIKE ?
                  ORDER BY p.id DESC";
        $stmt = $this->conn->prepare($query);
        $search_term = "%{$keyword}%";
        $stmt->bind_param("sss", $search_term, $search_term, $search_term);
        $stmt->execute();
        
        return $stmt->get_result();
    }

    // models/Pasien.php

public function getLabDetailsWithParametersByUserId($user_id) {
    $query = "
        SELECT 
            hl.id AS hasil_lab_id,
            hl.tanggal,
            hl.catatan,
            jp.nama AS jenis_pemeriksaan,
            pp.nama_parameter,
            hp.nilai,
            pp.nilai_min,
            pp.nilai_max,
            pp.satuan
        FROM pasien p
        JOIN hasil_lab hl ON hl.pasien_id = p.id
        JOIN jenis_pemeriksaan jp ON hl.jenis_id = jp.id
        JOIN hasil_parameter hp ON hp.hasil_lab_id = hl.id
        JOIN parameter_pemeriksaan pp ON hp.parameter_id = pp.id
        WHERE p.user_id = ?
        ORDER BY hl.tanggal DESC, hl.id, pp.nama_parameter
    ";

    $stmt = $this->conn->prepare($query);
    if (!$stmt) {
        die("Prepare failed: " . $this->conn->error);
    }

    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $data = $result->fetch_all(MYSQLI_ASSOC);

    // DEBUG LOG
    echo "<h3>DEBUG</h3>";
    echo "<pre>USER ID: $user_id\n";
    print_r($data);
    echo "</pre>";
    exit;

    return $data;
}



}
?>