    <?php

    class JadwalKonsultasi
    {
        private $conn;
        private $table = 'jadwal_konsultasi';

        public $id;
        public $id_dokter;
        public $pasien_id;
        public $waktu;
        public $status;

        public function __construct($db)
        {
            $this->conn = $db;
        }

        public function create()
        {
            $query = "INSERT INTO " . $this->table . " 
                    SET dokter_id = :dokter_id, pasien_id = :pasien_id, waktu = :waktu, status = :status";

            $stmt = $this->conn->prepare($query);

            $stmt->bindParam(':dokter_id', $this->id_dokter);
            $stmt->bindParam(':pasien_id', $this->pasien_id);
            $stmt->bindParam(':waktu', $this->waktu);
            $stmt->bindParam(':status', $this->status);

            return $stmt->execute();
        }

        public function readAll()
        {
            $query = "SELECT * FROM " . $this->table;
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt;
        }

        public function readOne($id) {
            $query = "SELECT * FROM jadwal_konsultasi WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            return $result->fetch_assoc(); 
        }


        public function update()
        {
            $query = "UPDATE " . $this->table . " 
                    SET dokter_id = :dokter_id, pasien_id = :pasien_id, waktu = :waktu, status = :status 
                    WHERE id = :id";

            $stmt = $this->conn->prepare($query);

            $stmt->bindParam(':id', $this->id);
            $stmt->bindParam(':dokter_id', $this->id_dokter);
            $stmt->bindParam(':pasien_id', $this->pasien_id);
            $stmt->bindParam(':waktu', $this->waktu);
            $stmt->bindParam(':status', $this->status);

            return $stmt->execute();
        }

        public function delete()
        {
            $query = "DELETE FROM " . $this->table . " WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $this->id);
            return $stmt->execute();
        }

        // Get jadwal by dokter
        public function getByDokter($dokter_id)
        {
            $query = "SELECT * FROM " . $this->table . " WHERE dokter_id = :dokter_id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':dokter_id', $dokter_id);
            $stmt->execute();
            return $stmt;
        }

        // Get jadwal by pasien
        public function getByPasien($pasien_id)
        {
            $query = "SELECT * FROM " . $this->table . " WHERE pasien_id = :pasien_id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':pasien_id', $pasien_id);
            $stmt->execute();
            return $stmt;
        }

        public function getJadwal() {
        $stmt = $this->conn->prepare("SELECT * FROM jadwal_konsultasi WHERE id_dokter = ?");
        $stmt->bind_param("i", $this->id_dokter);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
            public function buatJadwal($id_dokter, $id_pasien, $nama_pasien, $tanggal, $jam) {
        $stmt = $this->conn->prepare("INSERT INTO jadwal_konsultasi (id_dokter, id_pasien, nama_pasien, tanggal, jam) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("iisss", $id_dokter, $id_pasien, $nama_pasien, $tanggal, $jam);
        $stmt->execute();
    }

    public function getRekamMedis() {
    $query = "
        SELECT 
            jk.id AS id_jadwal,
            jk.tanggal,
            jk.jam,
            u.nama_lengkap AS nama_pasien,
            hp.keluhan,
            hp.diagnosa,
            hp.tindakan,
            hp.obat,
            hp.dosis
        FROM hasil_pemeriksaan hp
        JOIN jadwal_konsultasi jk ON hp.konsultasi_id = jk.id
        JOIN pasien p ON jk.id_pasien = p.id
        JOIN users u ON p.user_id = u.id
        WHERE jk.status = 'selesai'
        ORDER BY jk.tanggal DESC, jk.jam DESC
    ";

    $stmt = $this->conn->prepare($query);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}

    public function getRekamMedisByUser($user_id) {
        $query = "
            SELECT 
                jk.id AS id_jadwal,
                jk.tanggal,
                jk.jam,
                u.nama_lengkap AS nama_pasien,
                hp.keluhan,
                hp.diagnosa,
                hp.tindakan,
                hp.obat,
                hp.dosis
            FROM hasil_pemeriksaan hp
            JOIN jadwal_konsultasi jk ON hp.konsultasi_id = jk.id
            JOIN pasien p ON jk.id_pasien = p.id
            JOIN users u ON p.user_id = u.id
            WHERE jk.status = 'selesai' AND u.id = ?
            ORDER BY jk.tanggal DESC, jk.jam DESC
        ";

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getHariKosong($id_dokter) {
        $result = mysqli_query($this->conn, "SELECT hari FROM hari_kosong WHERE id_dokter = $id_dokter");
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }
    public function getAllJadwalForPetugas() {
        $query = "
            SELECT jk.*, 
                u_dokter.nama_lengkap AS nama_dokter, 
                d.spesialisasi,
                u_pasien.nama_lengkap AS nama_pasien
            FROM jadwal_konsultasi jk
            JOIN dokter d ON jk.id_dokter = d.id
            JOIN users u_dokter ON d.user_id = u_dokter.id
            JOIN pasien p ON jk.id_pasien = p.id
            JOIN users u_pasien ON p.user_id = u_pasien.id
            ORDER BY jk.tanggal DESC, jk.jam DESC
        ";

        $result = $this->conn->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function readAllWithPembayaran() {
        $query = "
            SELECT 
                jk.id AS jadwal_id,
                u_pasien.nama_lengkap AS nama_pasien,
                u_dokter.nama_lengkap AS nama_dokter,
                d.spesialisasi,
                jk.tanggal,
                jk.jam,
                jk.status,
                pb.status AS status_pembayaran,
                pb.metode_pembayaran,
                pb.nominal
            FROM jadwal_konsultasi jk
            JOIN pasien p ON jk.id_pasien = p.id
            JOIN users u_pasien ON p.user_id = u_pasien.id
            JOIN dokter d ON jk.id_dokter = d.id
            JOIN users u_dokter ON d.user_id = u_dokter.id
            LEFT JOIN hasil_pemeriksaan hp ON hp.konsultasi_id = jk.id
            LEFT JOIN pembayaran pb ON pb.hasil_pemeriksaan_id = hp.id
            ORDER BY jk.tanggal DESC
        ";

        $result = $this->conn->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    public function getByPasienId($pasien_id) {
        $query = "
            SELECT jk.*, d.spesialisasi, u.nama_lengkap AS nama_dokter
            FROM jadwal_konsultasi jk
            JOIN dokter d ON jk.id_dokter = d.id
            JOIN users u ON d.user_id = u.id
            WHERE jk.id_pasien = ?
            ORDER BY jk.tanggal DESC, jk.jam DESC
        ";

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $pasien_id);
        $stmt->execute();

        return $stmt->get_result();
    }

    public function getRiwayatByPasien($id_user) {
    // Ambil id_pasien berdasarkan id_user
    $sqlPasien = "SELECT p.id AS id_pasien, u.nama_lengkap 
              FROM pasien p
              JOIN users u ON p.user_id = u.id
              WHERE u.id = ?";
    $stmtPasien = $this->conn->prepare($sqlPasien);
    $stmtPasien->bind_param("s", $id_user);
    $stmtPasien->execute();
    $resultPasien = $stmtPasien->get_result();
    $rowPasien = $resultPasien->fetch_assoc();

    if (!$rowPasien) {
        return ['data' => [], 'nama_lengkap' => '']; // Solusi error undefined key
    }

    $id_pasien = $rowPasien['id_pasien'];
    $nama_lengkap = $rowPasien['nama_lengkap'];

    // Ambil riwayat konsultasi + nama dokter
    $sql = "SELECT jk.tanggal, jk.status, u_dokter.nama_lengkap AS nama_dokter, u_pasien.nama_lengkap AS nama_pasien
        FROM jadwal_konsultasi jk
        LEFT JOIN dokter d ON jk.id_dokter = d.id
        LEFT JOIN users u_dokter ON d.user_id = u_dokter.id
        LEFT JOIN pasien p ON jk.id_pasien = p.id
        LEFT JOIN users u_pasien ON p.user_id = u_pasien.id
        WHERE jk.id_pasien = ?
        ORDER BY jk.tanggal DESC";


    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("s", $id_pasien);
    $stmt->execute();
    $result = $stmt->get_result();

    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }

    return [
        'data' => $data,
        'nama_lengkap' => $nama_lengkap
    ];
}

}
?>