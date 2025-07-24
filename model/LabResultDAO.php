    <?php

/**
 * Lab Results Data Access Object - Versi yang Sudah Diperbaiki
 * Mengelola akses data hasil laboratorium sesuai struktur tabel
 */
class LabResultsDAO {
    private $conn;
    
    public function __construct($connection) {
        $this->conn = $connection;
    }
    
    /**
     * Mengambil hasil lab berdasarkan ID
     */
    public function getLabResultById($hasil_lab_id) {
        $sql = "
        SELECT 
            pp.nama_parameter,
            pp.satuan,
            hp.nilai,
            pp.jenis_id,
            jp.nama AS nama_jenis,
            pp.nilai_min,
            pp.nilai_max
        FROM hasil_parameter hp
        JOIN parameter_pemeriksaan pp ON hp.parameter_id = pp.id
        JOIN jenis_pemeriksaan jp ON pp.jenis_id = jp.id
        WHERE hp.hasil_lab_id = ?
        ORDER BY jp.nama, pp.nama_parameter
        ";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            throw new Exception("Prepare failed: " . $this->conn->error);
        }

        $stmt->bind_param("i", $hasil_lab_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        
        $stmt->close();
        return $data;
    }

    public function getLabResultsByPasienId($pasien_id, $limit = 10, $offset = 0) {
        $sql = "
            SELECT 
                hl.id,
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

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            throw new Exception("Prepare failed: " . $this->conn->error);
        }

        $stmt->bind_param("iii", $pasien_id, $limit, $offset);
        if (!$stmt->execute()) {
            throw new Exception("Execute failed: " . $stmt->error);
        }

        $result = $stmt->get_result();
        if (!$result) {
            throw new Exception("Get result failed: " . $stmt->error);
        }

        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }

        $stmt->close();
        return $data;
    }
    
    /**
     * Mengambil informasi hasil lab lengkap dengan data pasien
     * DIUBAH: Menghilangkan join dengan users karena tidak ada user_id di tabel
     */
    public function getLabResultInfo($hasil_lab_id) {
        $sql = "
            SELECT 
                hl.id AS hasil_lab_id, 
                hl.tanggal, 
                hl.catatan, 
                jp.nama AS jenis_pemeriksaan,
                p.nama AS nama_pasien,  # Diubah dari u.nama_lengkap
                p.nik, 
                p.alamat, 
                p.tanggal_lahir
            FROM hasil_lab hl
            JOIN jenis_pemeriksaan jp ON hl.jenis_id = jp.id
            JOIN pasien p ON hl.pasien_id = p.id  # Diubah dari LEFT JOIN
            WHERE hl.id = ?
        ";
        
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            throw new Exception("Prepare failed: " . $this->conn->error);
        }
        
        $stmt->bind_param("i", $hasil_lab_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = $result->fetch_assoc();
        $stmt->close();
        
        return $data;
    }

    /**
     * Mengambil parameter lab dengan status (normal/tinggi/rendah)
     * (Tidak banyak perubahan karena tidak terkait langsung dengan masalah)
     */
    public function getLabParameters($hasil_lab_id) {
        $sql = "
            SELECT 
                pp.nama_parameter, 
                pp.satuan, 
                hp.nilai, 
                pp.jenis_id, 
                jp.nama AS nama_jenis,
                pp.nilai_min, 
                pp.nilai_max
            FROM hasil_parameter hp
            JOIN parameter_pemeriksaan pp ON hp.parameter_id = pp.id
            JOIN jenis_pemeriksaan jp ON pp.jenis_id = jp.id
            WHERE hp.hasil_lab_id = ?
            ORDER BY jp.nama, pp.nama_parameter
        ";
        
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            throw new Exception("Prepare failed: " . $this->conn->error);
        }
        
        $stmt->bind_param("i", $hasil_lab_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $parameters = [];
        while ($row = $result->fetch_assoc()) {
            $nilai = floatval($row['nilai']);
            $min = isset($row['nilai_min']) ? floatval($row['nilai_min']) : null;
            $max = isset($row['nilai_max']) ? floatval($row['nilai_max']) : null;

            $status = 'Normal';
            $statusClass = 'success';
            if (!is_null($min) && $nilai < $min) {
                $status = 'Rendah';
                $statusClass = 'warning';
            } elseif (!is_null($max) && $nilai > $max) {
                $status = 'Tinggi';
                $statusClass = 'danger';
            }

            $parameters[] = array_merge($row, [
                'status' => $status,
                'status_class' => $statusClass,
                'nilai_numeric' => $nilai
            ]);
        }

        $stmt->close();
        return $parameters;
    }

    /**
     * Mengambil semua hasil lab dengan parameter untuk pasien tertentu
     * DIUBAH: Menggunakan pasien_id bukan user_id
     */
    public function getAllLabResultsWithParameters($pasien_id) {
        $sql = "SELECT 
            hl.id AS hasil_lab_id,
            hl.tanggal,
            hl.catatan,
            jp.nama AS jenis_pemeriksaan,
            
            pp.nama_parameter,
            pp.satuan,
            hp.nilai,
            pp.nilai_min,
            pp.nilai_max,

            p.nama AS nama_pasien,  # Diubah dari u.nama_lengkap
            p.nik,
            p.alamat,
            p.tanggal_lahir

        FROM hasil_lab hl
        JOIN jenis_pemeriksaan jp ON hl.jenis_id = jp.id
        JOIN hasil_parameter hp ON hl.id = hp.hasil_lab_id
        JOIN parameter_pemeriksaan pp ON hp.parameter_id = pp.id
        JOIN pasien p ON hl.pasien_id = p.id  # Diubah dari users

        WHERE hl.pasien_id = ?  # Diubah dari user_id
        ORDER BY hl.tanggal DESC, hasil_lab_id, pp.nama_parameter";
        
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            throw new Exception("Prepare failed: " . $this->conn->error);
        }
        
        $stmt->bind_param("i", $pasien_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        
        $stmt->close();
        return $data;
    }

    /**
     * Menyimpan hasil lab baru
     * DIUBAH: Menghilangkan user_id karena tidak ada di tabel
     */
    public function saveLabResult($labData) {
        $sql = "INSERT INTO hasil_lab (pasien_id, jenis_id, tanggal, catatan) VALUES (?, ?, ?, ?)";
        
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            throw new Exception("Prepare failed: " . $this->conn->error);
        }
        
        $stmt->bind_param("iiss", 
            $labData['pasien_id'], 
            $labData['jenis_id'], 
            $labData['tanggal'], 
            $labData['catatan']
        );
        
        $stmt->execute();
        $insert_id = $this->conn->insert_id;
        $stmt->close();
        return $insert_id;
    }

    /**
     * Validasi akses ke hasil lab
     * DIUBAH: Menghilangkan validasi user_id karena tidak relevan
     * (Jika perlu validasi, bisa disesuaikan dengan kebutuhan)
     */
    public function validateAccess($hasil_lab_id, $pasien_id) {
        $sql = "SELECT id FROM hasil_lab WHERE id = ? AND pasien_id = ?";
        
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            return false;
        }
        
        $stmt->bind_param("ii", $hasil_lab_id, $pasien_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $hasAccess = $result->num_rows > 0;
        $stmt->close();
        
        return $hasAccess;
    }

    // Method lainnya tetap sama seperti sebelumnya...
}