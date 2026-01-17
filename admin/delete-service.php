<?php
/**
 * Delete Service Script
 */
require_once '../config/config.php';
require_once '../includes/helpers.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    
    if ($id > 0) {
        $db = getDB();
        $stmt = $db->prepare("DELETE FROM services WHERE id = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            setFlashMessage("Service deleted successfully.", "success");
        } else {
            setFlashMessage("Failed to delete service.", "error");
        }
    }
}

redirect('services.php');
?>
