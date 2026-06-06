<?php
// Enable error reporting untuk debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';

// Ensure no output before JSON response
ob_start();

try {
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
        
        public function analyzeLabResults($userMessage, $conversationHistory = []) {
            try {
                $messages = $this->buildMessages($conversationHistory);
                $messages[] = ["role" => "user", "content" => $userMessage];
                
                $payload = [
                    "model" => "llama3-8b-8192", // Model yang lebih stabil
                    "messages" => $messages,
                    "temperature" => 0.3, // Turunkan temperature untuk respons yang lebih konsisten
                    "max_tokens" => 1500,
                    "stream" => false
                ];
                
                return $this->makeApiCall($payload);
            } catch (Exception $e) {
                error_log("GroqAIService Error: " . $e->getMessage());
                throw $e;
            }
        }
        
        private function buildMessages($conversationHistory) {
            $messages = [
                ["role" => "system", "content" => "Anda adalah dokter spesialis yang berpengalaman dalam menganalisis hasil pemeriksaan medis. Berikan analisis profesional dalam bahasa Indonesia yang mudah dipahami.

INSTRUKSI ANALISIS:
1. Analisis setiap parameter yang abnormal (Tinggi/Rendah)
2. Jelaskan kemungkinan penyebab atau kondisi medis
3. Berikan rekomendasi tindakan medis yang diperlukan
4. Saran pencegahan dan gaya hidup
5. Tanda bahaya yang perlu diwaspadai

FORMAT RESPONSE:
Gunakan format yang terstruktur dengan heading yang jelas.
Selalu akhiri dengan disclaimer medis.

DISCLAIMER: Analisis ini hanya untuk referensi. Konsultasikan dengan dokter untuk diagnosis dan pengobatan yang tepat."]
            ];
            
            // Batasi history untuk menghindari token limit
            $recentHistory = array_slice($conversationHistory, -10);
            foreach ($recentHistory as $msg) {
                $messages[] = $msg;
            }
            
            return $messages;
        }
        
        private function makeApiCall($payload) {
            $ch = curl_init($this->apiUrl);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => json_encode($payload),
                CURLOPT_HTTPHEADER => [
                    "Content-Type: application/json",
                    "Authorization: Bearer " . $this->apiKey
                ],
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_SSL_VERIFYHOST => false,
                CURLOPT_TIMEOUT => 30,
                CURLOPT_CONNECTTIMEOUT => 10,
                CURLOPT_USERAGENT => 'Medical-Analysis-System/1.0'
            ]);

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlError = curl_error($ch);

            curl_close($ch);

            if ($curlError) {
                throw new Exception('CURL Error: ' . $curlError);
            }

            if ($httpCode !== 200) {
                $errorMsg = "API Error: HTTP $httpCode";
                if ($response) {
                    $errorMsg .= " - Response: " . substr($response, 0, 500);
                }
                throw new Exception($errorMsg);
            }

            $decodedResponse = json_decode($response, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new Exception('Invalid JSON response: ' . json_last_error_msg());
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
            
            // Batasi history conversation (keep last 20 messages)
            $_SESSION['conversation'] = array_slice($_SESSION['conversation'], -20);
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
            try {
                $sql = "
                SELECT 
                    pp.nama_parameter,
                    pp.satuan,
                    hp.nilai,
                    pp.jenis_id,
                    jp.nama AS nama_jenis,
                    pp.nilai_min,
                    pp.nilai_max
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
            } catch (Exception $e) {
                error_log("LabResultsDAO Error: " . $e->getMessage());
                throw $e;
            }
        }
    }

    /**
     * Medical Analysis Controller - FIXED VERSION
     */
    class MedicalAnalysisController {
        private $aiService;
        private $sessionManager;
        private $labResultsDAO;
        
        public function __construct() {
            try {
                $this->aiService = new GroqAIService();
                $this->sessionManager = new SessionManager();
                
                // Initialize database connection with better error handling
                $this->initializeDatabase();
                
            } catch (Exception $e) {
                error_log("Controller initialization error: " . $e->getMessage());
                throw $e;
            }
        }
        
        private function initializeDatabase() {
            try {
                // Try different possible paths for database config
                $possiblePaths = [
                    __DIR__ . '/config/Database.php',
                    __DIR__ . '/../config/Database.php',
                    __DIR__ . '/../../config/Database.php',
                    'config/Database.php',
                    '../config/Database.php'
                ];
                
                $configLoaded = false;
                foreach ($possiblePaths as $path) {
                    if (file_exists($path)) {
                        require_once $path;
                        $configLoaded = true;
                        error_log("Database config loaded from: " . $path);
                        break;
                    }
                }
                
                if (!$configLoaded) {
                    throw new Exception("Database config file not found in any expected location");
                }
                
                if (!class_exists('Database')) {
                    throw new Exception("Database class not found after including config");
                }
                
                $db = new \Database();
                $conn = $db->getConnection();
                
                if (!$conn) {
                    throw new Exception("Database connection failed");
                }
                
                if (!($conn instanceof mysqli)) {
                    throw new Exception("Invalid database connection type");
                }
                
                // Test connection
                if ($conn->connect_error) {
                    throw new Exception("Database connection error: " . $conn->connect_error);
                }
                
                $this->labResultsDAO = new LabResultsDAO($conn);
                
            } catch (Exception $e) {
                error_log("Database initialization error: " . $e->getMessage());
                throw $e;
            }
        }
        
        public function handleApiRequest() {
            try {
                // Clear any previous output
                ob_clean();
                header('Content-Type: application/json; charset=utf-8');
                
                // Validate HTTP method
                if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                    throw new Exception('Only POST method allowed');
                }
                
                // Get and validate input
                $rawInput = file_get_contents("php://input");
                error_log("Raw input received: " . substr($rawInput, 0, 200) . "...");
                
                if (empty($rawInput)) {
                    throw new Exception('No input data received');
                }
                
                $input = json_decode($rawInput, true);
                if (json_last_error() !== JSON_ERROR_NONE) {
                    throw new Exception('Invalid JSON input: ' . json_last_error_msg());
                }
                
                // Extract and validate required data
                $userMessage = $input['message'] ?? '';
                $hasil_lab_id = $input['hasil_lab_id'] ?? null;
                $parametersData = $input['parameters_data'] ?? [];
                $patientInfo = $input['patient_info'] ?? [];

                if (empty($userMessage)) {
                    throw new Exception('Message is required and cannot be empty');
                }
                
                if (!$hasil_lab_id) {
                    error_log("Warning: hasil_lab_id not provided");
                }
                
                error_log("Processing request - Lab ID: " . $hasil_lab_id . ", Message length: " . strlen($userMessage));
                
                // Get conversation history
                $conversationHistory = $this->sessionManager->getConversation();
                
                // Call AI service
                $responseData = $this->aiService->analyzeLabResults($userMessage, $conversationHistory);
                
                // Validate AI response
                if (!isset($responseData['choices'][0]['message']['content'])) {
                    error_log("Invalid AI response structure: " . json_encode($responseData));
                    throw new Exception('Invalid response from AI service');
                }
                
                $aiResponse = $responseData['choices'][0]['message']['content'];
                
                if (empty($aiResponse)) {
                    throw new Exception('Empty response from AI service');
                }
                
                // Save to session
                $this->sessionManager->addToConversation($userMessage, $aiResponse);
                
                // Send success response
                $this->sendSuccessResponse($aiResponse, [
                    'hasil_lab_id' => $hasil_lab_id,
                    'parameters_count' => count($parametersData),
                    'tokens_used' => $responseData['usage']['total_tokens'] ?? 'unknown'
                ]);
                
            } catch (Exception $e) {
                error_log("API Request Error: " . $e->getMessage());
                error_log("Stack trace: " . $e->getTraceAsString());
                $this->sendErrorResponse($e->getMessage());
            }
        }
        
        private function sendSuccessResponse($content, $additionalData = []) {
            $response = [
                'success' => true,
                'content' => $content,
                'response' => $content,
                'timestamp' => date('Y-m-d H:i:s')
            ];
            
            $response = array_merge($response, $additionalData);
            
            echo json_encode($response, JSON_UNESCAPED_UNICODE);
            exit;
        }
        
        private function sendErrorResponse($message, $additionalData = null) {
            $response = [
                'success' => false,
                'error' => $message,
                'timestamp' => date('Y-m-d H:i:s')
            ];
            
            if ($additionalData) {
                $response['details'] = $additionalData;
            }
            
            http_response_code(500);
            echo json_encode($response, JSON_UNESCAPED_UNICODE);
            exit;
        }
    }

    // MAIN EXECUTION
    error_log("analisis_ai.php accessed - Method: " . $_SERVER['REQUEST_METHOD']);
    
    $controller = new MedicalAnalysisController();
    
    // Handle different request types
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $controller->handleApiRequest();
    } else {
        // Handle GET requests if needed
        ob_clean();
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'error' => 'Only POST requests are supported for AI analysis'
        ]);
        exit;
    }
    
} catch (Exception $e) {
    // Final error handler
    error_log("Fatal error in analisis_ai.php: " . $e->getMessage());
    error_log("Stack trace: " . $e->getTraceAsString());
    
    ob_clean();
    header('Content-Type: application/json');
    http_response_code(500);
    
    echo json_encode([
        'success' => false,
        'error' => 'Internal server error: ' . $e->getMessage(),
        'timestamp' => date('Y-m-d H:i:s')
    ], JSON_UNESCAPED_UNICODE);
    exit;
}
?>