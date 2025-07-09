<?php 
require_once __DIR__ . '/../autoload/autoloads.php';
require_once __DIR__ . '/../services/PaymentGateway.php';
class PaymentController {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function BuatTransaksi($jadwal_id) {
    header('Content-Type: application/json');
    try {
        // 1. Ambil hasil_pemeriksaan.id dari jadwal_id
        $stmt = $this->conn->query("
            SELECT hp.id FROM hasil_pemeriksaan hp
            JOIN jadwal_konsultasi jk ON hp.konsultasi_id = jk.id
            WHERE jk.id = $jadwal_id
        ");

        if (!$stmt || $stmt->num_rows === 0) {
            throw new Exception("Data hasil pemeriksaan tidak ditemukan.");
        }

        $row = $stmt->fetch_assoc();
        $hasil_id = $row['id'];

        // 2. Lanjutkan buat transaksi
        $service = new PembayaranService($this->conn);
        $token = $service->buatTransaksiMidtrans($hasil_id);
        echo json_encode(['token' => $token]);

    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => $e->getMessage()]);
    }
    exit;
}


}
