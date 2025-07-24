<?php
require_once __DIR__ . '/../autoload/autoloads.php';

class SmartwatchSyncController {

    public function index() {
        startSession();

        if (!isset($_SESSION['user_id'])) {
            echo "Akses ditolak. Silakan login.";
            exit;
        }

        $db = (new Database())->getConnection();

        $pasienModel = new Pasien($db);
        $pasien = $pasienModel->getByUserId($_SESSION['user_id']);
        if (!$pasien) {
            echo "Pasien tidak ditemukan.";
            exit;
        }

        $model = new LabResultsDAO($db);

        try {
            $data = $model->getAllLabResultsWithParameters($pasien['id']);
            include __DIR__ . '/../view/pasien/smartwatch.php';
        } catch (Exception $e) {
            echo "Terjadi kesalahan: " . $e->getMessage();
            exit;
        }
    }

    public function processSync() {
        startSession();

        if (!isset($_SESSION['user_id'])) {
            echo "User belum login.";
            exit;
        }

        $db = (new Database())->getConnection();
        $pasienModel = new Pasien($db);
        $sync = new SmartwatchSync($db);

        $user_id = $_SESSION['user_id'];
        $pasien = $pasienModel->getByUserId($user_id);
        if (!$pasien) {
            echo "Pasien tidak ditemukan.";
            exit;
        }

        $jenis_id = $sync->getSmartwatchJenisId();
        if (!$jenis_id) {
            echo "Jenis pemeriksaan Smartwatch belum tersedia.";
            exit;
        }

        $parameters = $sync->getParameterByJenis($jenis_id);
        $hasil_lab_id = $sync->insertHasilLab($pasien['id'], $user_id, $jenis_id);
        if (!$hasil_lab_id) {
            echo "Gagal membuat hasil lab.";
            exit;
        }

        foreach ($parameters as $param) {
            $min = floatval($param['nilai_min']);
            $max = floatval($param['nilai_max']);
            $random_value = rand($min * 100, $max * 100) / 100;
            $sync->insertDetailParameter($hasil_lab_id, $param['id'], $random_value);
        }

        $_SESSION['success'] = "Data dari smartwatch berhasil disinkronkan!";
        header("Location: index.php?page=smartwatch");
        exit;
    }

    public function processSyncByPasienId($pasien_id) {
    // Validasi awal ID pasien
        if (empty($pasien_id) || !is_numeric($pasien_id)) {
            echo "ID pasien tidak valid.";
            return;
        }

        $db = (new Database())->getConnection();
        $pasienModel = new Pasien($db);
        $hasilModel = new HasilPemeriksaan($db);
        $syncHelper = new SmartwatchSync($db);

        // Ambil data pasien
        $pasien = $pasienModel->getById($pasien_id);
        if (!$pasien || !isset($pasien['id'])) {
            echo "Pasien tidak ditemukan.";
            return;
        }

        // Ambil jenis pemeriksaan Smartwatch
        $jenis_id = $syncHelper->getSmartwatchJenisId();
        if (!$jenis_id) {
            echo "Jenis pemeriksaan 'Smartwatch' tidak ditemukan.";
            return;
        }

        // Ambil parameter terkait jenis Smartwatch
        $parameters = $syncHelper->getParameterByJenis($jenis_id);
        if (empty($parameters)) {
            echo "Tidak ada parameter untuk jenis 'Smartwatch'.";
            return;
        }

        // Simpan hasil lab utama
        $hasil_id = $hasilModel->insertHasilLab($pasien['id'], $jenis_id, date('Y-m-d'), 'Sinkronisasi otomatis');
        if (!$hasil_id) {
            echo "Gagal menyimpan data hasil lab utama.";
            return;
        }

        // Loop tiap parameter
        foreach ($parameters as $param) {
            $paramId = $param['id'] ?? null;
            $min = floatval($param['nilai_min'] ?? 0);
            $max = floatval($param['nilai_max'] ?? 0);
            $range = $max - $min;

            // Validasi parameter
            if (!$paramId || $min <= 0 || $max <= 0 || $min >= $max) {
                // Log untuk debugging (bisa diganti file log di produksi)
                error_log("Parameter tidak valid: ID={$paramId}, Min={$min}, Max={$max}");
                continue;
            }

            // 70% kemungkinan nilai normal, 30% abnormal
            $isNormal = rand(1, 100) <= 70;

            if ($isNormal) {
                $nilai = mt_rand((int)($min * 100), (int)($max * 100)) / 100;
            } else {
                $isLow = rand(0, 1) === 0;
                if ($isLow) {
                    $lowMin = max(0, $min - $range);
                    $lowMax = $min - 0.01;

                    $nilai = ($lowMin < $lowMax)
                        ? mt_rand((int)($lowMin * 100), (int)($lowMax * 100)) / 100
                        : $min - 0.01;
                } else {
                    $highMin = $max + 0.01;
                    $highMax = $max + $range;

                    $nilai = ($highMin < $highMax)
                        ? mt_rand((int)($highMin * 100), (int)($highMax * 100)) / 100
                        : $max + 0.01;
                }
            }

            // Simpan hasil parameter
            $result = $hasilModel->insertHasilLabParameter($hasil_id, $paramId, $nilai);
            if (!$result) {
                error_log("Gagal menyimpan parameter ID: $paramId untuk hasil ID: $hasil_id");
                continue;
            }
        }

        // Redirect ke halaman hasil
        $_SESSION['success'] = "Data smartwatch berhasil disinkronkan.";
        header("Location: index.php?page=hasil-lab&id=" . $pasien_id);
        exit;
    }


    public function processSyncByPasien() {

        if (!isset($_SESSION['user_id'])) {
            echo "User belum login.";
            return;
        }

        $user_id = $_SESSION['user_id'];

        $db = (new Database())->getConnection();
        $pasienModel = new Pasien($db);
        $hasilModel = new HasilPemeriksaan($db);
        $syncHelper = new SmartwatchSync($db);

        // Ambil data pasien berdasarkan user_id
        $pasien = $pasienModel->getByUserId($user_id);
        if (!$pasien) {
            echo "Pasien tidak ditemukan.";
            return;
        }

        $pasien_id = $pasien['id']; // id pasien, bukan user_id

        // Ambil ID jenis pemeriksaan smartwatch
        $jenis_id = $syncHelper->getSmartwatchJenisId();
        if (!$jenis_id) {
            echo "Jenis pemeriksaan 'Smartwatch' tidak ditemukan.";
            return;
        }

        // Ambil parameter berdasarkan jenis pemeriksaan
        $parameters = $syncHelper->getParameterByJenis($jenis_id);
        if (empty($parameters)) {
            echo "Tidak ada parameter untuk jenis 'Smartwatch'.";
            return;
        }

        // Insert hasil lab utama
        $hasil_id = $hasilModel->insertHasilLab($pasien_id, $jenis_id, date('Y-m-d'), 'Sinkronisasi otomatis');
        if (!$hasil_id) {
            echo "Gagal menyimpan hasil lab utama.";
            return;
        }

        // Insert parameter hasil lab
        foreach ($parameters as $param) {
            $min = floatval($param['nilai_min']);
            $max = floatval($param['nilai_max']);
            $range = $max - $min;

            $isNormal = rand(1, 100) <= 70;
            if ($isNormal) {
                $nilai = mt_rand($min * 100, $max * 100) / 100;
            } else {
                $isLow = rand(0, 1) === 0;
                if ($isLow) {
                    $nilai = mt_rand(max(0, ($min - $range)) * 100, ($min - 0.01) * 100) / 100;
                } else {
                    $nilai = mt_rand(($max + 0.01) * 100, ($max + $range) * 100) / 100;
                }
            }

            $hasilModel->insertHasilLabParameter($hasil_id, $param['id'], $nilai);
        }

        $_SESSION['success'] = "Data smartwatch berhasil disinkronkan.";
        header("Location: index.php?page=hasil-lab-pasien");
        exit;
    }


}
