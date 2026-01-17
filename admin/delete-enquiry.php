<?php
/**
 * Delete Enquiry Script
 */
require_once '../config/config.php';
require_once '../includes/helpers.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $type = isset($_POST['type']) ? sanitize($_POST['type']) : 'general';
    
    if ($id > 0) {
        $db = getDB();
        
        if ($type === 'career') {
            // Check for file to delete properly? Ideally yes, but skipping file cleanup for now to avoid complexity of path resolution. db only.
            $stmt = $db->prepare("DELETE FROM applications WHERE id = ?");
        } else {
            $stmt = $db->prepare("DELETE FROM contact_submissions WHERE id = ?");
        }

        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            setFlashMessage("Record deleted successfully.", "success");
        } else {
            setFlashMessage("Failed to delete record.", "error");
        }
    }
}

redirect('enquiries.php');
?>
