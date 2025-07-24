<?php
include_once __DIR__. '/../autoload/autoloads.php';
class RiwayatController {
    private $model;
    
    public function __construct($db) {
        $this->model = new JadwalKonsultasi($db);
    }
    
    public function tampilkanRiwayat($id_user) {
        $hasil = $this->model->getRiwayatByPasien($id_user);
        $get_result = $hasil['data'];
        $nama_lengkap = $hasil['nama_lengkap'];
        $data = $get_result; // supaya file view bisa akses $data
        $nama_pasien = $nama_lengkap; // ini juga perlu

        require __DIR__ .  '/../view/pasien/riwayat-penjadwalan.php';
    }
}
?>
