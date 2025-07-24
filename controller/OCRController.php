<?php
require_once __DIR__ . '/../autoload/autoloads.php';
class OcrController {
    public function showUploadForm() {
        include __DIR__ . '/../view/petugas/tambah_pasien.php';
    }

    public function processUpload() {
        if (!isset($_FILES['ktp_image'])) {
            die("Gambar tidak ditemukan");
        }

        $ocrModel = new OCR();
        $data = $ocrModel->scanKtp($_FILES['ktp_image']['tmp_name']);
        include __DIR__ . '/../view/petugas/tambah-pasien.php';
    }
}
