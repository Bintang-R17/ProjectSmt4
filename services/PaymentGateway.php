<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../autoload/autoloads.php';

use Midtrans\Config;
use Midtrans\Snap;

class PembayaranService {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;

        // Konfigurasi Midtrans
        Config::$serverKey = 'Mid-server-6mmCJOsOOikIb3j6n9YndTYA';
        Config::$isProduction = false;
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    public function buatTransaksiMidtrans($hasil_id) {
        // Ambil data hasil pemeriksaan
        $stmt = $this->conn->prepare("SELECT * FROM hasil_pemeriksaan WHERE id = ?");
        $stmt->bind_param("i", $hasil_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();

        $nominal = 100000;
        $order_id = 'ORDER-' . time();

        // Buat parameter Snap termasuk callback
        $params = [
            'transaction_details' => [
                'order_id' => $order_id,
                'gross_amount' => $nominal
            ],
            'customer_details' => [
                'first_name' => 'Pasien',
                'email' => 'dummy@example.com'
            ],
            'callbacks' => [
                'finish' => 'http://localhost/projectSmt4/view/petugas/transaksi-berhasil.php',
                'unfinish' => 'http://localhost/projectSmt4/view/petugas/transaksi-batal.php',
                'error' => 'http://localhost/projectSmt4/view/petugas/transaksi-error.php'
            ]
        ];

        // Ambil Snap Token dari Midtrans
        $snapToken = Snap::getSnapToken($params);

        // Simpan pembayaran ke database dengan status awal "pending"
        $petugas_id = 9; // ganti dengan $_SESSION['id'] jika pakai session
        $metode = 'Transfer Bank';
        $status = 'paid';
        
        $stmtInsert = $this->conn->prepare("
            INSERT INTO pembayaran 
            (hasil_pemeriksaan_id, petugas_id, order_id, nominal, metode_pembayaran, status) 
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmtInsert->bind_param("iisiss", $hasil_id, $petugas_id, $order_id, $nominal, $metode, $status);
        $stmtInsert->execute();
        $stmtInsert->close();

        return $snapToken;
    }
}
