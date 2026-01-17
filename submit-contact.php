<?php
/**
 * Handle Contact Form Submission
 */
require_once 'config/config.php';
require_once 'includes/helpers.php';

// Suppress errors for clean AJAX output
error_reporting(0);
ini_set('display_errors', 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = getDB();
    
    // Sanitize input
    $name = sanitize($_POST['name'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $subject = sanitize($_POST['subject'] ?? 'General Inquiry');
    $message = sanitize($_POST['message'] ?? '');
    
    // Basic validation
    if (empty($name) || empty($email) || empty($message)) {
        if ((isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') || (isset($_POST['source']) && $_POST['source'] === 'ajax')) {
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'message' => 'Please fill all required fields.']);
            exit;
        }
        die("Please fill all required fields.");
    }
    
    // Check if contact_submissions table exists
    $checkTable = $db->query("SHOW TABLES LIKE 'contact_submissions'");
    if ($checkTable->num_rows == 0) {
        $createTable = "CREATE TABLE contact_submissions (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) NOT NULL,
            phone VARCHAR(20),
            subject VARCHAR(100),
            message TEXT,
            is_read TINYINT(1) DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        $db->query($createTable);
    }
    
    // Insert into DB
    $stmt = $db->prepare("INSERT INTO contact_submissions (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $email, $phone, $subject, $message);
    
    
    if ($stmt->execute()) {
        // Send email notification
        require_once 'includes/email-helpers.php';
        $emailData = [
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'subject' => $subject,
            'message' => $message
        ];
        sendContactFormEmail($emailData);
        
        // Handle AJAX Response
        if ((isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') || (isset($_POST['source']) && $_POST['source'] === 'ajax')) {
            header('Content-Type: application/json');
            echo json_encode(['status' => 'success', 'message' => 'Message sent successfully!']);
            exit;
        }

        // Redirect back with success
        header("Location: " . SITE_URL . "/contact?success=1");
        exit;
    } else {
        if ((isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') || (isset($_POST['source']) && $_POST['source'] === 'ajax')) {
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'message' => $db->error]);
            exit;
        }
        die("Error submitting form: " . $db->error);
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
    
    redirect('contact');
}
