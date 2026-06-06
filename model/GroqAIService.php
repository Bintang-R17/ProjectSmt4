<?php
// model/GroqAIService.php - PERBAIKAN
require_once __DIR__ . '/../config/app.php';

class GroqAIService {
    private $apiKey;
    private $apiUrl;
    
    public function __construct() {
        $this->apiKey = app_groq_api_key();
        $this->apiUrl = 'https://api.groq.com/openai/v1/chat/completions';
    }
    
    // PERBAIKAN: Ubah method untuk menerima data lengkap
    public function analyzeLabResults($analysisData, $conversationHistory = []) {
        $messages = $this->buildMessages($conversationHistory);
        
        // PERBAIKAN: Build comprehensive user message dengan data lab
        $userMessage = $this->buildUserMessage($analysisData);
        $messages[] = ["role" => "user", "content" => $userMessage];
        
        $payload = [
            "model" => "meta-llama/llama-4-scout-17b-16e-instruct",
            "messages" => $messages,
            "temperature" => 0.7,
            "max_tokens" => 1000
        ];
        
        return $this->makeApiCall($payload);
    }
    
    // PERBAIKAN: Method baru untuk build user message dengan data lengkap
    private function buildUserMessage($analysisData) {
        $userMessage = $analysisData['user_message'] ?? '';
        $patientInfo = $analysisData['patient_info'] ?? [];
        $parametersData = $analysisData['parameters_data'] ?? [];
        
        $message = "ANALISIS HASIL LABORATORIUM\n\n";
        
        // Informasi Pasien
        $message .= "INFORMASI PASIEN:\n";
        $message .= "Nama: " . ($patientInfo['nama_pasien'] ?? 'Tidak tersedia') . "\n";
        $message .= "Umur: " . ($patientInfo['umur'] ?? 'Tidak tersedia') . "\n";
        $message .= "Jenis Pemeriksaan: " . ($patientInfo['jenis_pemeriksaan'] ?? 'Tidak tersedia') . "\n";
        $message .= "Tanggal Pemeriksaan: " . ($patientInfo['tanggal'] ?? 'Tidak tersedia') . "\n";
        
        if (!empty($patientInfo['catatan'])) {
            $message .= "Catatan Lab: " . $patientInfo['catatan'] . "\n";
        }
        
        $message .= "\nHASIL LABORATORIUM:\n";
        
        // Parameter Lab
        if (!empty($parametersData)) {
            foreach ($parametersData as $param) {
                $message .= "- " . $param['nama_parameter'] . ": " . $param['nilai'] . " " . $param['satuan'];
                
                if (!empty($param['nilai_min']) && !empty($param['nilai_max'])) {
                    $message .= " (Normal: " . $param['nilai_min'] . "-" . $param['nilai_max'] . ")";
                }
                
                $message .= " [Status: " . $param['status'] . "]\n";
            }
        }
        
        // User message tambahan
        if (!empty($userMessage)) {
            $message .= "\nPERTANYAAN/KELUHAN TAMBAHAN:\n";
            $message .= $userMessage . "\n";
        }
        
        $message .= "\nMohon berikan analisis medis profesional untuk hasil sinkronisasi di atas.";
        
        return $message;
    }
    
    private function buildMessages($conversationHistory) {
        $messages = [
            ["role" => "system", "content" => "Kamu adalah asisten medis cerdas. Berdasarkan hasil sinkronisasi smartwatch yang diberikan, berikan analisis kemungkinan kondisi pasien dan saran tindakan medis awal. 

INSTRUKSI ANALISIS:
1. Analisis setiap parameter hasil dan statusnya (Normal/Rendah/Tinggi)
2. Berikan interpretasi medis untuk setiap parameter abnormal
3. Identifikasi kemungkinan kondisi medis berdasarkan pola hasil sinkronisasi smartwatch
4. Berikan rekomendasi tindakan medis dan follow-up
5. Berikan saran lifestyle dan dietary jika relevan
6. Tekankan pentingnya konsultasi dengan dokter

PENTING: Jangan memberikan diagnosis pasti, hanya analisis dan saran profesional. Selalu rekomendasikan konsultasi langsung dengan dokter untuk diagnosis dan pengobatan yang tepat."]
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
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        
        if (curl_errno($ch)) {
            $error = curl_error($ch);
            curl_close($ch);
            throw new Exception('CURL Error: ' . $error);
        }
        
        curl_close($ch);
        
        if ($httpCode !== 200) {
            throw new Exception('API Error: HTTP ' . $httpCode . ' - ' . $response);
        }
        
        return json_decode($response, true);
    }
}