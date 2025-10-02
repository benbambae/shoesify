<?php
// logout.php
session_start();
require_once '../include/db_connect.php';

try {
    // Log the logout if we have admin info
    if (isset($_SESSION['admin_id'])) {
        $log_stmt = $pdo->prepare("INSERT INTO admin_logs (admin_id, action, ip_address) VALUES (?, 'logout', ?)");
        $log_stmt->execute([$_SESSION['admin_id'], $_SERVER['REMOTE_ADDR']]);
        
        error_log("Admin ID " . $_SESSION['admin_id'] . " logged out successfully");
    }

    // Unset all session variables
    $_SESSION = array();

    // Destroy the session cookie
    if (isset($_COOKIE[session_name()])) {
        setcookie(session_name(), '', time() - 3600, '/');
    }

    // Destroy the session
    session_destroy();

    // Redirect to login page with a logout message
    header('Location: ../admin_login.php?logout=success');
    exit();
    
} catch (Exception $e) {
    error_log("Logout error: " . $e->getMessage());
    // Still redirect to login even if logging fails
    header('Location: ../admin_login.php');
    exit();
}
?>