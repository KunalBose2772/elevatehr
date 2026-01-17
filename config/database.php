<?php
/**
 * Database Configuration
 * Elevate HR Consultancy LLP
 */

// Determine Environment
$isLocal = true;
$whitelist = ['127.0.0.1', '::1', 'localhost'];

// Robust detection: If HTTP_HOST is set and NOT in whitelist, potentially Live.
// BUT, if the file path contains 'xampp', it's definitely local.
if (stripos(__DIR__, 'xampp') !== false) {
    $isLocal = true;
} elseif (isset($_SERVER['HTTP_HOST']) && !in_array($_SERVER['HTTP_HOST'], $whitelist)) {
    $isLocal = false;
}

if ($isLocal) {
    // Local Configuration
    define('DB_HOST', 'localhost');
    define('DB_USER', 'root');
    define('DB_PASS', '');
    define('DB_NAME', 'elevate_hr');
} else {
    // Live Configuration
    define('DB_HOST', 'localhost'); // Typically 'localhost' for cPanel/Shared hosting
    define('DB_USER', 'u523255408_elevate_hr');
    define('DB_PASS', 'KunalGW@1411');
    define('DB_NAME', 'u523255408_elevate_hr');
}

// Database connection class
class Database {
    private static $instance = null;
    private $connection;
    
    private function __construct() {
        try {
            $this->connection = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
            
            if ($this->connection->connect_error) {
                // Determine error message based on environment to avoid leaking sensitive info on Live
                $errorMsg = (defined('DB_HOST') && (DB_HOST === 'localhost' || $GLOBALS['isLocal'])) 
                    ? "Connection failed: " . $this->connection->connect_error 
                    : "Database Service Unavailable";
                    
                throw new Exception($errorMsg);
            }
            
            // Set charset to utf8mb4
            $this->connection->set_charset("utf8mb4");
            
        } catch (Exception $e) {
             // In production, log this instead of dying with output
             global $isLocal;
             $isAjax = (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') || 
                       (isset($_POST['source']) && ($_POST['source'] === 'ajax' || $_POST['source'] === 'popup'));

             if ($isAjax) {
                 header('Content-Type: application/json');
                 echo json_encode([
                     'status' => 'error', 
                     'message' => 'Database connection failed. Please try again later.'
                 ]);
                 exit;
             }

             if ($isLocal || (defined('DB_USER') && DB_USER === 'root')) {
                 die("Database connection error: " . $e->getMessage());
             } else {
                 error_log("Database connection error: " . $e->getMessage());
                 die("We are currently experiencing technical difficulties. Please check back later.");
             }
        }
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }
    
    public function getConnection() {
        return $this->connection;
    }
    
    // Prevent cloning
    private function __clone() {}
    
    // Prevent unserialization
    public function __wakeup() {
        throw new Exception("Cannot unserialize singleton");
    }
}

// Helper function to get database connection
if (!function_exists('getDB')) {
    function getDB() {
        return Database::getInstance()->getConnection();
    }
}
