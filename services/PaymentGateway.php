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
        $q = $this->conn->query("SELECT * FROM hasil_pemeriksaan WHERE id = $hasil_id");
        $row = $q->fetch_assoc();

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
        $this->conn->query("
            INSERT INTO pembayaran 
            (hasil_pemeriksaan_id, petugas_id, order_id, nominal, metode_pembayaran, status) 
            VALUES 
            ($hasil_id, $petugas_id, '$order_id', $nominal, 'Transfer Bank', 'paid')
        ");

        return $snapToken;
    }
}
