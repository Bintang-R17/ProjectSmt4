<?php

include_once __DIR__ . '/autoload/autoloads.php';

startSession();
$db = new Database();
$conn = $db->getConnection();
$page = $_GET['page'] ?? 'login'; // default login

switch ($page) {

    // AUTH //
    case 'login':
        $auth = new AuthController();
        $auth->loginForm();
        break;

    case 'logout':
        $auth = new AuthController();
        $auth->logout();
        break;
    
    case 'login-process':
        $auth = new AuthController();
        $auth->loginProcess();
        break;
    
        // REGISTER //
    case 'register-process':
        $user = new UserController();
        $user->registerProcess();
        break;
    
    case 'registerD-process':
        $user = new DokterController();
        $user->registerProcess();
        break;    

    case 'registerP-process':
        $user = new PetugasController();
        $user->registerProcess();
        break;

    case 'registerPasien-process':
        $user = new PasienController();
        $user->registerProcess();
        break;
    

    // DASHBOARD //
    case 'dashboard-admin';
        checkRole('admin');
        require 'view/admin/dashboard.php';
        break;

    case 'dashboard-dokter':
        checkRole('dokter');
        $db = (new Database())->getConnection();
        $dokterModel = new Dokter($db);
        require 'view/dokter/dashboard.php';
        break;

    case 'dashboard-petugas':
        checkRole('petugas');
        require 'view/petugas/dashboard.php';
        break;

    case 'dashboard-pasien':
        checkRole('pasien');
        require 'view/pasien/dashboard.php';
        break;

    // USER MANAGEMENT // 
    case 'delete-user';
        $user = new UserController();
        $user->deleteUser();
        break;

    case 'edit-user';
        $user = new UserController();
        $user->showUser();
        break;

    case 'update-user';
        checkRole('admin'); 
        $user = new UserController();
        $user->updateUser();
        break;
 
    case 'create-user':
        checkRole('admin');
        require 'view/admin/create/index.php';
        break;
    
    case 'manage-user':
        $user = new UserController();
        $user->manageUser();
        break;
    
    // DOKTER //
    case 'list-pasien':
        $controller = new DokterController();
        $controller->listPasien();
        break;
        
    case 'analyze-lab':
        $controller = new MedicalAnalysisController();
        $controller->handleApiRequest();
        break;

    case 'manage-pasien';
        $dokter = new DokterController();
        $dokter->listPasien();
        break;

    case 'detail-pasien':
        $controller = new RekamMedisController($conn);
        $controller->hasilLabPasienByIdDokter($_GET['id']); // id = pasien_id
        break;
    
    case 'detail-hasil-lab':
        $controller = new MedicalAnalysisController();
        $controller->showDetail($_GET['id']); // id = hasil_lab_id
        break;

    case 'list-jadwal':
        $controller = new JadwalController();
        $controller->listJadwal();
        break;

    case 'manage-jadwal':
        $controller = new JadwalController();
        $controller->index();
        break;

    case 'request-jadwal':
        $controller = new DokterController();
        $controller->tampilFormRequest();
        break;
    
    case 'periksa':
        $controller = new JadwalController();
        $controller->formPemeriksaan();
        break;

    case 'simpan-pemeriksaan':
        $controller = new JadwalController();
        $controller->simpanPemeriksaan();
        break;

    case 'rekam-medis-pasien':
        $controller = new JadwalController();
        $controller->rekamMedisPasien($_GET['id']); // id = pasien_id
        break;

    case 'rekam-medis':
        $controller = new JadwalController();
        $controller->rekamMedisPasien($_SESSION['pasien_id']); // id = pasien_id
        break;

    case 'form-rujukan':
        $controller = new RujukanController();
        $controller->createForm();
        break;

    case 'rujukan-proses':
        $controller = new RujukanController();
        $controller->store();
        break;

    case 'daftar-rujukan':
        checkRole('petugas'); 
        $controller = new RujukanController();
        $controller->listRujukanPetugas();
        break;
    
    case 'tambah-pasien':
        $controller = new PetugasController();
        $controller->formTambahPasien();
        break;

    case 'proses-tambah-pasien':
        $controller = new PetugasController();
        $controller->simpanPasienBaru();
        break;
    
    case 'list-pasien-petugas':
        $controller = new PetugasController();
        $controller->listPasien();
        break;
    
    case 'form-request-konsultasi':
        $controller = new PetugasController();
        $controller->formRequestKonsultasi($_GET['id_pasien']);
        break;

    case 'simpan-request-konsultasi':
        $controller = new PetugasController();
        $controller->simpanRequestKonsultasi();
        break;
    
    case 'simpan-request':
        $controller = new JadwalController();
        $controller->mintaKonsultasi();
        break;
    
     case 'form-buat-jadwal':
        $controller = new JadwalController();
        $controller->formBuatJadwal();
        break;

    case 'buat-jadwal':
        $controller = new JadwalController();
        $controller->simpanJadwalLangsung();
        break;

    case 'list-jadwal-petugas':
        $controller = new JadwalController();
        $controller->listJadwalPetugas();
        break;

    case 'rekam-medis-petugas':
        $controller = new JadwalController();
        $controller->rekamMedisPetugas(pasien_id: $_GET['id']); 
        break;

    case 'bayar':
        $controller = new PaymentController($conn);
        $controller->BuatTransaksi($_GET['jadwal_id']);
        break;
    
    case 'pasien-rekam-medis':
        $controller = new RekamMedisController($conn);
        $controller->rekamMedisPasien();
        break;
    
    case 'hasil-lab-pasien':
        $controller = new SmartwatchSyncController();
        $controller->index();
        break;
    
    case 'input-hasil-lab':
        $controller = new HasilLabController($conn);
        $controller->showInputForm();
        break;

    // case 'data-smartwatch':
    //     $controller = new SmartwatchSyncController();
    //     $controller->sync();
    //     break;

    case 'proses-sync-smartwatch':
        $controller = new SmartwatchSyncController();
        $controller->processSyncByPasienId($_GET['id']);
        break;

    case 'proses-smartwatch':
        $controller = new SmartwatchSyncController();
        $controller->processSyncByPasien($_GET['id']);
        break;
    
    case 'hasil-lab':
        $controller = new RekamMedisController($conn);
        $controller->hasilLabPasienByIdPetugas($_GET['id']); 
        break;

    case 'upload-ocr':
        $controller = new OcrController();
        $controller->showUploadForm();
        break;

    case 'process-ocr':
        $controller = new OcrController();
        $controller->processUpload();
        break;

    case 'list-hasil-lab':
        $controller = new RekamMedisController($conn);
        $controller->listHasilLabSaya();
        break;

    case 'lihat-jadwal':
        $controller = new JadwalController();
        $controller->jadwalPasien();
        break;

    case 'riwayat-penjadwalan':
        $controller = new RiwayatController($conn);
        $controller->tampilkanRiwayat($_SESSION['user_id']);
        break;
    
    default:
        echo "404 - Halaman tidak ditemukan.";
        break;
}
?>
