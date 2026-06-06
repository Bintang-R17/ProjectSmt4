<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';

/**
 * AI API Service Class
 */
class GroqAIService {
    private $apiKey;
    private $apiUrl;
    
    public function __construct() {
        $this->apiKey = app_groq_api_key();
        $this->apiUrl = 'https://api.groq.com/openai/v1/chat/completions';
    }
    
    public function analyzeLabResults($analysisData, $conversationHistory = []) {
        $messages = $this->buildMessages($conversationHistory);
        
        $userMessage = $this->buildLabAnalysisMessage($analysisData);
        $messages[] = ["role" => "user", "content" => $userMessage];
        
        $payload = [
            "model" => "llama3-8b-8192", // Model yang lebih stabil
            "messages" => $messages,
            "temperature" => 0.7,
            "max_tokens" => 1500,
            "top_p" => 0.9
        ];
        
        return $this->makeApiCall($payload);
    }
    
    private function buildLabAnalysisMessage($analysisData) {
        $userMessage = $analysisData['user_message'] ?? '';
        $parametersData = $analysisData['parameters_data'] ?? [];
        $patientInfo = $analysisData['patient_info'] ?? [];
        
        $message = "=== ANALISIS HASIL LABORATORIUM ===\n\n";
        
        // Informasi Pasien
        if (!empty($patientInfo)) {
            $message .= "INFORMASI PASIEN:\n";
            $message .= "- Nama: " . ($patientInfo['nama'] ?? 'Tidak tersedia') . "\n";
            $message .= "- NIK: " . ($patientInfo['nik'] ?? 'Tidak tersedia') . "\n";
            $message .= "- Umur: " . ($patientInfo['umur'] ?? 'Tidak tersedia') . " tahun\n";
            $message .= "- Jenis Pemeriksaan: " . ($patientInfo['jenis_pemeriksaan'] ?? 'Tidak tersedia') . "\n";
            $message .= "- Tanggal Pemeriksaan: " . ($patientInfo['tanggal_pemeriksaan'] ?? 'Tidak tersedia') . "\n";
            
            if (!empty($patientInfo['catatan_lab'])) {
                $message .= "- Catatan Lab: " . $patientInfo['catatan_lab'] . "\n";
            }
            $message .= "\n";
        }
        
        // Data Parameter Lab
        if (!empty($parametersData)) {
            $message .= "HASIL PARAMETER LABORATORIUM:\n";
            
            foreach ($parametersData as $param) {
                $message .= "• " . ($param['nama_parameter'] ?? 'Parameter tidak diketahui');
                $message .= ": " . ($param['nilai'] ?? 'Tidak tersedia');
                $message .= " " . ($param['satuan'] ?? '');
                
                // Nilai normal
                if (!empty($param['nilai_min']) && !empty($param['nilai_max'])) {
                    $message .= " (Normal: " . $param['nilai_min'] . " - " . $param['nilai_max'] . ")";
                }
                
                // Status
                if (!empty($param['status'])) {
                    $message .= " [Status: " . $param['status'] . "]";
                }
                
                $message .= "\n";
            }
            $message .= "\n";
        }
        
        // Pesan tambahan dari user
        if (!empty($userMessage)) {
            $message .= "KELUHAN/PERTANYAAN TAMBAHAN:\n";
            $message .= $userMessage . "\n\n";
        }
        
        // Instruksi analisis
        $message .= "INSTRUKSI ANALISIS:\n";
        $message .= "Berikan analisis medis profesional dalam bahasa Indonesia yang mencakup:\n";
        $message .= "1. Interpretasi setiap parameter yang abnormal\n";
        $message .= "2. Kemungkinan kondisi medis berdasarkan hasil sinkronan smartwatch\n";
        $message .= "3. Rekomendasi tindakan medis selanjutnya\n";
        $message .= "4. Saran gaya hidup dan dietary yang relevan\n";
        $message .= "5. Pentingnya konsultasi dengan dokter spesialis\n";
        $message .= "\nFormat jawaban dengan struktur yang jelas dan mudah dipahami.";
        
        return $message;
    }
    
    private function buildMessages($conversationHistory) {
        $messages = [
            [
                "role" => "system", 
                "content" => "Anda adalah asisten medis AI yang profesional dan berpengalaman. Berikan analisis hasil sinkronan smartwatch dengan pendekatan medis yang akurat namun mudah dipahami. 

PRINSIP ANALISIS:
- Interpretasi setiap parameter sinkronan berdasarkan nilai normal
- Identifikasi pola abnormal dan kemungkinan kondisi medis
- Berikan rekomendasi medis yang tepat dan relevan
- Saran gaya hidup dan dietary yang sesuai
- Selalu tekankan pentingnya konsultasi dokter

PENTING: 
- Jangan memberikan diagnosis pasti
- Gunakan bahasa yang mudah dipahami
- Berikan penjelasan edukatif
- Selalu rekomendasikan follow-up medis
- Format jawaban dengan struktur yang jelas"
            ]
        ];
        
        foreach ($conversationHistory as $msg) {
            $messages[] = $msg;
        }
        
        return $messages;
    }
    
    private function makeApiCall($payload) {
        $ch = curl_init($this->apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Content-Type: application/json",
            "Authorization: Bearer " . $this->apiKey
        ]);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 60);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 30);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);

        curl_close($ch);

        if ($error) {
            throw new Exception('CURL Error: ' . $error);
        }

        if ($httpCode !== 200) {
            throw new Exception('API Error: HTTP ' . $httpCode . ' - ' . $response);
        }
        
        $decodedResponse = json_decode($response, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new Exception('JSON decode error: ' . json_last_error_msg());
        }
        
        return $decodedResponse;
    }
}

/**
 * Session Manager Class
 */
class SessionManager {
    public function __construct() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }
    
    public function getConversation() {
        return $_SESSION['conversation'] ?? [];
    }
    
    public function addToConversation($userMessage, $aiResponse) {
        if (!isset($_SESSION['conversation'])) {
            $_SESSION['conversation'] = [];
        }
        
        $_SESSION['conversation'][] = ["role" => "user", "content" => $userMessage];
        $_SESSION['conversation'][] = ["role" => "assistant", "content" => $aiResponse];
        
        // Batasi history conversation
        $_SESSION['conversation'] = array_slice($_SESSION['conversation'], -20);
    }
    
    public function clearConversation() {
        unset($_SESSION['conversation']);
    }
}

/**
 * Lab Results Data Access Object
 */
class LabResultsDAO {
    private $conn;
    
    public function __construct($connection) {
        $this->conn = $connection;
    }
    
    public function getLabResultById($hasil_lab_id) {
        $sql = "
        SELECT 
            pp.nama_parameter,
            pp.satuan,
            hp.nilai,
            pp.jenis_id,
            jp.nama AS nama_jenis,
            pp.nilai_min,
            pp.nilai_max,
            CASE 
                WHEN pp.nilai_min IS NULL OR pp.nilai_max IS NULL THEN 'Normal'
                WHEN CAST(hp.nilai AS DECIMAL(10,2)) < pp.nilai_min THEN 'Rendah'
                WHEN CAST(hp.nilai AS DECIMAL(10,2)) > pp.nilai_max THEN 'Tinggi'
                ELSE 'Normal'
            END as status
        FROM hasil_parameter hp
        JOIN parameter_pemeriksaan pp ON hp.parameter_id = pp.id
        JOIN jenis_pemeriksaan jp ON pp.jenis_id = jp.id
        WHERE hp.hasil_lab_id = ?
        ORDER BY jp.nama, pp.nama_parameter
        ";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            throw new Exception("Prepare failed: " . $this->conn->error);
        }

        $stmt->bind_param("i", $hasil_lab_id);
        if (!$stmt->execute()) {
            throw new Exception("Execute failed: " . $stmt->error);
        }

        $result = $stmt->get_result();
        if (!$result) {
            throw new Exception("Get result failed: " . $stmt->error);
        }
        
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        
        $stmt->close();
        return $data;
    }
    
    public function getPatientInfo($hasil_lab_id) {
        $sql = "
        SELECT 
            p.nama AS nama_pasien,
            p.nik,
            p.alamat,
            p.tanggal_lahir,
            hl.tanggal,
            hl.catatan,
            jp.nama AS jenis_pemeriksaan,
            TIMESTAMPDIFF(YEAR, p.tanggal_lahir, CURDATE()) AS umur
        FROM hasil_lab hl
        JOIN pasien p ON hl.pasien_id = p.id
        JOIN jenis_pemeriksaan jp ON hl.jenis_id = jp.id
        WHERE hl.id = ?
        ";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            throw new Exception("Prepare failed: " . $this->conn->error);
        }

        $stmt->bind_param("i", $hasil_lab_id);
        if (!$stmt->execute()) {
            throw new Exception("Execute failed: " . $stmt->error);
        }

        $result = $stmt->get_result();
        if (!$result) {
            throw new Exception("Get result failed: " . $stmt->error);
        }
        
        $data = $result->fetch_assoc();
        $stmt->close();
        
        return $data;
    }
}

/**
 * Medical Analysis Controller
 */
class MedicalAnalysisController {
    private $aiService;
    private $sessionManager;
    private $labResultsDAO;
    
    public function __construct() {
        $this->aiService = new GroqAIService();
        $this->sessionManager = new SessionManager();
        
        // Initialize database connection
        $this->initDatabase();
    }
    
    private function initDatabase() {
        try {
            // Pastikan path database config sesuai
            if (file_exists('config/database.php')) {
                require_once 'config/database.php';
            } else {
                // Fallback connection
                $host = 'localhost';
                $username = 'root';
                $password = '';
                $database = 'lab_db';
                
                $conn = new mysqli($host, $username, $password, $database);
                if ($conn->connect_error) {
                    throw new Exception("Database connection failed: " . $conn->connect_error);
                }
                
                $this->labResultsDAO = new LabResultsDAO($conn);
                return;
            }
            
            $db = new \Database();
            $conn = $db->getConnection();
            
            if (!$conn instanceof mysqli) {
                throw new Exception("Database connection is not established.");
            }
            
            $this->labResultsDAO = new LabResultsDAO($conn);
            
        } catch (Exception $e) {
            error_log("Database initialization failed: " . $e->getMessage());
            throw new Exception("Database connection failed");
        }
    }
    
    public function handleApiRequest() {
        // Set proper headers
        header('Content-Type: application/json');
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type');
        
        // Handle preflight requests
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            exit(0);
        }
        
        try {
            $rawInput = file_get_contents("php://input");
            error_log("Raw input received: " . $rawInput);
            
            if (empty($rawInput)) {
                throw new Exception('No input data received');
            }
            
            $input = json_decode($rawInput, true);
            
            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new Exception('Invalid JSON input: ' . json_last_error_msg());
            }
            
            // Validate required fields
            $hasil_lab_id = $input['hasil_lab_id'] ?? null;
            if (!$hasil_lab_id) {
                throw new Exception('hasil_lab_id is required');
            }
            
            $userMessage = $input['message'] ?? '';
            $parametersData = $input['parameters_data'] ?? [];
            $patientInfo = $input['patient_info'] ?? [];
            
            // Get data from database if not provided
            if (empty($parametersData)) {
                $parametersData = $this->labResultsDAO->getLabResultById($hasil_lab_id);
            }
            
            if (empty($patientInfo)) {
                $patientInfo = $this->labResultsDAO->getPatientInfo($hasil_lab_id);
            }
            
            // Prepare analysis data
            $analysisData = [
                'user_message' => $userMessage,
                'patient_info' => $patientInfo,
                'parameters_data' => $parametersData,
                'hasil_lab_id' => $hasil_lab_id
            ];
            
            error_log("Analysis data prepared: " . json_encode($analysisData));
            
            $conversationHistory = $this->sessionManager->getConversation();
            
            // Call AI service
            $responseData = $this->aiService->analyzeLabResults($analysisData, $conversationHistory);
            
            if (isset($responseData['choices'][0]['message']['content'])) {
                $aiResponse = $responseData['choices'][0]['message']['content'];
                
                // Save to session
                $this->sessionManager->addToConversation($userMessage, $aiResponse);
                
                // Return success response
                echo json_encode([
                    'success' => true,
                    'response' => $aiResponse,
                    'timestamp' => date('Y-m-d H:i:s'),
                    'debug_info' => [
                        'hasil_lab_id' => $hasil_lab_id,
                        'parameters_count' => count($parametersData),
                        'has_patient_info' => !empty($patientInfo)
                    ]
                ]);
            } else {
                throw new Exception('Invalid AI response format');
            }
            
        } catch (Exception $e) {
            error_log("Error in MedicalAnalysisController: " . $e->getMessage());
            error_log("Stack trace: " . $e->getTraceAsString());
            
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'error' => $e->getMessage(),
                'timestamp' => date('Y-m-d H:i:s')
            ]);
        }
    }
    
    public function getLabResults($hasil_lab_id = null) {
        try {
            $hasil_lab_id = $hasil_lab_id ?? $_GET['id'] ?? null;
            
            if (!$hasil_lab_id) {
                throw new Exception('hasil_lab_id is required');
            }
            
            return $this->labResultsDAO->getLabResultById($hasil_lab_id);
            
        } catch (Exception $e) {
            error_log("Error getting lab results: " . $e->getMessage());
            throw $e;
        }
    }
    
    public function getPatientInfo($hasil_lab_id = null) {
        try {
            $hasil_lab_id = $hasil_lab_id ?? $_GET['id'] ?? null;
            
            if (!$hasil_lab_id) {
                throw new Exception('hasil_lab_id is required');
            }
            
            return $this->labResultsDAO->getPatientInfo($hasil_lab_id);
            
        } catch (Exception $e) {
            error_log("Error getting patient info: " . $e->getMessage());
            throw $e;
        }
    }
}

// Main execution
try {
    $controller = new MedicalAnalysisController();
    
    // Handle different request types
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $controller->handleApiRequest();
        exit;
    }
    
    // Handle GET requests
    if (isset($_GET['action'])) {
        header('Content-Type: application/json');
        
        switch ($_GET['action']) {
            case 'get_lab_results':
                $results = $controller->getLabResults();
                echo json_encode([
                    'success' => true,
                    'data' => $results
                ]);
                break;
                
            case 'get_patient_info':
                $results = $controller->getPatientInfo();
                echo json_encode([
                    'success' => true,
                    'data' => $results
                ]);
                break;
                
            default:
                echo json_encode([
                    'success' => false,
                    'error' => 'Invalid action'
                ]);
                break;
        }
        exit;
    }
    
} catch (Exception $e) {
    error_log("Fatal error in analisis-ai.php: " . $e->getMessage());
    
    header('Content-Type: application/json');
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Internal server error: ' . $e->getMessage()
    ]);
}
?>