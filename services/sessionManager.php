<?php
class SessionManagers {
    private $sessionKey = 'medical_ai_conversation';
    
    public function __construct() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }
    
    public function getConversation() {
        return $_SESSION[$this->sessionKey] ?? [];
    }
    
    public function addToConversation($userMessage, $aiResponse) {
        if (!isset($_SESSION[$this->sessionKey])) {
            $_SESSION[$this->sessionKey] = [];
        }
        
        $_SESSION[$this->sessionKey][] = [
            'user' => $userMessage,
            'ai' => $aiResponse,
            'timestamp' => time()
        ];
        
        // Batasi history maksimal 10 percakapan
        if (count($_SESSION[$this->sessionKey]) > 10) {
            array_shift($_SESSION[$this->sessionKey]);
        }
    }
    
    public function clearConversation() {
        unset($_SESSION[$this->sessionKey]);
    }
}

/**
 * Groq AI Service Class
 * Placeholder untuk service AI
 */

?>