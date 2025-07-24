<?php 

require_once __DIR__ . '/../autoload/autoloads.php';
class PetugasController {
    public function registerPetugas() {
        require __DIR__ . '/../view/admin/create/petugas.php';
        }

        public function registerProcess() {
        startSession();

        $user_id = $_SESSION['register_user_id'] ?? null;

    if (!$user_id) {
        echo "Session user tidak ditemukan.";
        exit;
    }

    // Ambil data dari form
    $kontak = $_POST['kontak'] ?? '';

    // Koneksi database
    $database = new Database();
    $db = $database->getConnection();

    // Buat objek model petugas
    $petugas = new Petugas($db);
    $petugas->user_id = $user_id;
    $petugas->kontak = $kontak;
    // $petugas->alamat = $alamat; // jika field ini juga ada di tabel dan model
    
    // Simpan ke database
    if ($petugas->create()) {
        header('Location: index.php?page=dashboard-admin');
        exit;
    } else {
        echo "Gagal menyimpan data petugas.";
    }
}
    public function formTambahPasien() {
        require __DIR__ . '/../view/petugas/tambah-pasien.php';
    }

    public function simpanPasienBaru() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = $_POST['username'];
        $password = $_POST['password'];
        $nama_lengkap = $_POST['nama'];
        $nik = $_POST['nik'];
        $alamat = $_POST['alamat'];
        $tanggal_lahir = $_POST['tanggal_lahir'];
        $jenis_kelamin = $_POST['jenis_kelamin'];
        $agama = $_POST['agama'];
        $status_perkawinan = $_POST['status_perkawinan'];

        // 1. Simpan ke tabel users
        $user = new User();
        $user->username = $username;
        $user->password = $password;
        $user->nama_lengkap = $nama_lengkap;
        $user->role = 'pasien';

        if ($user->create()) {
            $user_id = $user->id;

            // 2. Simpan ke tabel pasien
            $pasien = new Pasien(null);
            $pasien->user_id = $user_id;
            $pasien->nik = $nik;
            $pasien->alamat = $alamat;
            $pasien->tanggal_lahir = $tanggal_lahir;
            $pasien->nama = $nama_lengkap;
            $pasien->jenis_kelamin = $jenis_kelamin;
            $pasien->agama = $agama;
            $pasien->status_perkawinan = $status_perkawinan;

            if ($pasien->create()) {
                echo "<script>alert('Pasien berhasil ditambahkan!'); window.location.href='index.php?page=pasien-list';</script>";
                return;
            } else {
                echo "Gagal menyimpan data pasien.";
            }
        } else {
            echo "Gagal menyimpan data user.";
        }
    }
}


    public function listPasien() {
        $db = new Database();
        $conn = $db->getConnection();
        
        $pasienModel = new Pasien($db);
        $data_pasien = $pasienModel->readAll();

        include __DIR__ . '/../view/petugas/list-pasien.php'; // arahkan ke view list
    }

    public function formRequestKonsultasi($id_pasien) {
        $db = new Database();
        $dokterModel = new Dokter($db);
        $pasienModel = new Pasien($db);

        $dokterList = $dokterModel->readAll();
        $pasien = $pasienModel->readOne($id_pasien);

        include __DIR__ . '/../view/petugas/form-req-jadwal.php';
    }

    public function simpanRequestKonsultasi() {
        $db = new Database();
        $konsultasiModel = new Konsultasi($db);

        $id_pasien = $_POST['id_pasien'];
        $id_dokter = $_POST['id_dokter'];

        $konsultasiModel->requestJadwal($id_pasien, $id_dokter); // Simpan status "menunggu"

        $_SESSION['success'] = "Permintaan konsultasi berhasil dikirim.";
        header("Location: index.php?page=list-konsultasi");
}
    
}
?>