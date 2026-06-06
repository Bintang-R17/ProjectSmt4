<?php

require_once __DIR__ . '/../autoload/autoloads.php';
require_once __DIR__ . '/../model/GroqAIService.php';
require_once __DIR__ . '/../model/sessionManager.php';
require_once __DIR__ . '/../model/LabResultDAO.php';

class MedicalAnalysisController {
    private $aiService;
    private $sessionManager;
    private $labResultsDAO;
    
    public function __construct() {
        $this->aiService = new \GroqAIService();
        $this->sessionManager = new \SessionManager();
        
        // Initialize database connection
        $db = new \Database();
        $conn = $db->getConnection();
        
        if (!$conn instanceof mysqli) {
            throw new Exception("Database connection is not established.");
        }
        
        $this->labResultsDAO = new \LabResultsDAO($conn);
    }
    
    /**
     * Handle API request untuk analisis AI
     */
    public function handleApiRequest() {
        header('Content-Type: application/json');
        
        try {
            // Ambil input dari request
            $rawInput = file_get_contents("php://input");
            error_log("Raw input: " . $rawInput);
            
            $input = json_decode($rawInput, true);
            
            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new Exception('Invalid JSON input: ' . json_last_error_msg());
            }
            
            // Validasi input
            $userMessage = $input['message'] ?? '';
            $hasil_lab_id = $input['hasil_lab_id'] ?? null;
            $parametersData = $input['parameters_data'] ?? [];
            $patientInfo = $input['patient_info'] ?? [];
            
            // Log data yang diterima
            error_log("Received data - hasil_lab_id: " . $hasil_lab_id);
            error_log("Parameters count: " . count($parametersData));
            error_log("Patient info: " . json_encode($patientInfo));
            
            // Validasi hasil_lab_id
            if (!$hasil_lab_id) {
                throw new Exception('hasil_lab_id tidak ditemukan');
            }
            
            // Ambil data lab dari database jika parameters kosong
            if (empty($parametersData)) {
                $parametersData = $this->labResultsDAO->getLabParameters($hasil_lab_id);
                error_log("Retrieved parameters from DB: " . count($parametersData));
            }
            
            // Ambil info pasien dari database jika kosong
            if (empty($patientInfo)) {
                $patientInfo = $this->labResultsDAO->getLabResultInfo($hasil_lab_id);
                error_log("Retrieved patient info from DB: " . json_encode($patientInfo));
            }
            
            // Validasi data yang diperlukan
            if (empty($parametersData)) {
                throw new Exception('Data parameter lab tidak ditemukan');
            }
            
            // Siapkan data untuk AI analysis
            $analysisData = [
                'user_message' => $userMessage,
                'patient_info' => $patientInfo,
                'parameters_data' => $parametersData,
                'hasil_lab_id' => $hasil_lab_id
            ];
            
            // Ambil conversation history
            $conversationHistory = $this->sessionManager->getConversation();
            
            // Panggil AI service
            $responseData = $this->aiService->analyzeLabResults($analysisData, $conversationHistory);
            
            if (isset($responseData['choices'][0]['message']['content'])) {
                $aiResponse = $responseData['choices'][0]['message']['content'];
                
                // Simpan ke conversation history
                $this->sessionManager->addToConversation($userMessage, $aiResponse);
                
                // Return response
                echo json_encode([
                    'success' => true,
                    'content' => $aiResponse,
                    'response' => $aiResponse,
                    'timestamp' => date('Y-m-d H:i:s')
                ]);
            } else {
                throw new Exception('Respons AI tidak valid');
            }
            
        } catch (Exception $e) {
            error_log("Error in MedicalAnalysisController: " . $e->getMessage());
            error_log("Stack trace: " . $e->getTraceAsString());
            
            echo json_encode([
                'success' => false,
                'error' => $e->getMessage(),
                'timestamp' => date('Y-m-d H:i:s')
            ]);
        }
    }

    /**
     * Menampilkan halaman detail hasil lab
     * 
     * @param int $hasil_lab_id ID hasil lab
     */
    public function showDetail($hasil_lab_id) {
        if (!$hasil_lab_id) {
            die("ID hasil lab tidak ditemukan.");
        }

        try {
            // Ambil data pasien dan info lab
            $pasienData = $this->labResultsDAO->getLabResultInfo($hasil_lab_id);
            if (!$pasienData) {
                die("Data hasil lab tidak ditemukan.");
            }
            
            // Ambil data parameter lab
            $parametersData = $this->labResultsDAO->getLabParameters($hasil_lab_id);
            
            // Hitung umur pasien jika ada tanggal lahir
            $umur = null;
            if (!empty($pasienData['tanggal_lahir'])) {
                $tanggalLahir = new DateTime($pasienData['tanggal_lahir']);
                $today = new DateTime();
                $umur = $today->diff($tanggalLahir)->y;
            }
            
            // Load view
            require __DIR__ . '/../view/dokter/detail-hasil-lab.php';
            
        } catch (Exception $e) {
            error_log("Error in showDetail: " . $e->getMessage());
            die("Terjadi kesalahan: " . $e->getMessage());
        }
    }

    /**
     * Mengambil data hasil lab (untuk API atau internal use)
     * 
     * @param int $hasil_lab_id ID hasil lab
     * @return array Data hasil lab
     * @throws Exception Jika terjadi kesalahan
     */
    public function getLabResults($hasil_lab_id = null) {
        try {
            $hasil_lab_id = $hasil_lab_id ?? $_GET['id'] ?? null;
            
            if (!$hasil_lab_id) {
                throw new Exception('ID hasil lab tidak ditemukan');
            }
            
            return $this->labResultsDAO->getLabResultById($hasil_lab_id);
            
        } catch (Exception $e) {
            error_log("Error in getLabResults: " . $e->getMessage());
            throw $e;
        }
    }
    
    /**
     * Mengambil data parameter lab untuk API
     * 
     * @param int $hasil_lab_id ID hasil lab
     * @return array Data parameter lab
     */
    public function getLabParameters($hasil_lab_id) {
        try {
            if (!$hasil_lab_id) {
                throw new Exception('ID hasil lab tidak ditemukan');
            }
            
            return $this->labResultsDAO->getLabParameters($hasil_lab_id);
            
        } catch (Exception $e) {
            error_log("Error in getLabParameters: " . $e->getMessage());
            throw $e;
        }
    }
    
    /**
     * Mengambil info pasien untuk API
     * 
     * @param int $hasil_lab_id ID hasil lab
     * @return array Data pasien
     */
    public function getPatientInfo($hasil_lab_id) {
        try {
            if (!$hasil_lab_id) {
                throw new Exception('ID hasil lab tidak ditemukan');
            }
            
            return $this->labResultsDAO->getLabResultInfo($hasil_lab_id);
            
        } catch (Exception $e) {
            error_log("Error in getPatientInfo: " . $e->getMessage());
            throw $e;
        }
    }
}

?>