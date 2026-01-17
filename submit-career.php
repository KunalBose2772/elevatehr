<?php
/**
 * Handle Career Form Submission
 */
require_once 'config/config.php';
require_once 'includes/helpers.php';

// Suppress errors for clean AJAX output
error_reporting(0);
ini_set('display_errors', 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = getDB();
    
    // Debug logging
    function debug_log($msg) {
        file_put_contents('submission_debug.log', date('[Y-m-d H:i:s] ') . $msg . PHP_EOL, FILE_APPEND);
    }
    
    debug_log("Submission received. Source: " . ($_POST['source'] ?? 'not set'));
    // Sanitize input
    $first_name = sanitize($_POST['first_name'] ?? '');
    $last_name = sanitize($_POST['last_name'] ?? '');
    $single_name = sanitize($_POST['name'] ?? '');
    
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    
    $full_name = $single_name ?: ($first_name . ' ' . $last_name);
    
    // Handle File Upload
    $resumePath = '';
    if (isset($_FILES['resume']) && $_FILES['resume']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/resumes/';
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        $fileInfo = pathinfo($_FILES['resume']['name']);
        $ext = strtolower($fileInfo['extension']);
        $allowed = ['pdf', 'doc', 'docx'];
        
        if (in_array($ext, $allowed)) {
            $newFileName = uniqid('resume_') . '.' . $ext;
            $destPath = $uploadDir . $newFileName;
            
            if (move_uploaded_file($_FILES['resume']['tmp_name'], $destPath)) {
                // Store only 'resumes/filename.pdf' without 'uploads/' prefix
                // The upload() helper will add UPLOADS_PATH
                $resumePath = 'resumes/' . $newFileName;
            }
        }
    }
    
    debug_log("File upload handled. Path: " . $resumePath);
    
    // Check/Create Table
    $checkTable = $db->query("SHOW TABLES LIKE 'applications'");
    if ($checkTable->num_rows == 0) {
        $createTable = "CREATE TABLE applications (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) NOT NULL,
            phone VARCHAR(20),
            resume_path VARCHAR(255),
            status ENUM('new', 'reviewed', 'shortlisted', 'rejected') DEFAULT 'new',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        $db->query($createTable);
    }
    
    // Insert
    $stmt = $db->prepare("INSERT INTO applications (name, email, phone, resume_path) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $full_name, $email, $phone, $resumePath);
    
    
    if ($stmt->execute()) {
        debug_log("DB insert success. ID: " . $db->insert_id);
        // Send email notification
        require_once 'includes/email-helpers.php';
        $emailData = [
            'name' => $full_name,
            'email' => $email,
            'phone' => $phone,
            'resume_path' => $resumePath
        ];
        debug_log("Starting email send to: " . SITE_EMAIL);
        $emailResult = sendCareerApplicationEmail($emailData);
        debug_log("Email send finished. Result: " . ($emailResult ? 'Success' : 'Failed'));
        
        // Check if Ajax
        $isAjax = (isset($_POST['source']) && ($_POST['source'] === 'ajax' || $_POST['source'] === 'popup')) || 
                  (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest');

        if ($isAjax) {
            header('Content-Type: application/json');
            echo json_encode(['status' => 'success', 'message' => 'Application submitted successfully!']);
            exit;
        }

        header("Location: " . SITE_URL . "/?success=career");
        exit;
    } else {
        $isAjax = (isset($_POST['source']) && ($_POST['source'] === 'ajax' || $_POST['source'] === 'popup')) || 
                  (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest');

        if ($isAjax) {
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'message' => $db->error]);
            exit;
        }
        die("Error: " . $db->error);
    }
} else {
    // Check if Ajax
    $isAjax = (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') || 
              (isset($_GET['source']) && $_GET['source'] === 'ajax');

    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
        exit;
    }
    
    header("Location: " . SITE_URL);
    exit;
}
