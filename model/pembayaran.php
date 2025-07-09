<?php

class Pembayaran
{
    private $conn;
    private $table = "pembayaran";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function create($hasil_pemeriksaan_id, $petugas_id, $order_id, $nominal, $metode = 'QRIS', $status = 'pending')
    {
        $query = "INSERT INTO $this->table (
                    hasil_pemeriksaan_id, petugas_id, order_id, nominal, metode_pembayaran, status
                  ) VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("iisiss", $hasil_pemeriksaan_id, $petugas_id, $order_id, $nominal, $metode, $status);

        return $stmt->execute();
    }

    public function getByOrderId($order_id)
    {
        $query = "SELECT * FROM $this->table WHERE order_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("s", $order_id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    public function updateStatus($order_id, $status)
    {
        $query = "UPDATE $this->table SET status = ? WHERE order_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ss", $status, $order_id);

        return $stmt->execute();
    }

    public function readAll()
    {
        $query = "SELECT * FROM $this->table ORDER BY id DESC";
        $result = $this->conn->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
