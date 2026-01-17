<?php
/**
 * Logout Script
 * Elevate HR Consultancy LLP
 */

require_once '../config/config.php';
require_once '../includes/helpers.php';

// Check if user is logged in
if (isLoggedIn()) {
    // Unset all session variables
    $_SESSION = array();
    
    // Destroy the session cookie
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    
    // Destroy the session
    session_destroy();
}

// Redirect to login page
redirect(ADMIN_PATH . '/login.php');
exit;
?>
