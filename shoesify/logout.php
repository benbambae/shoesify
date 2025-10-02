<?php
session_start();

// Clear all session variables
$_SESSION = array();

// Destroy the session cookie
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
}

// Destroy the session
session_destroy();

// Redirect to home page
header('Location: index.php');
exit;
?>

<style>
.logout-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    display: none;
    justify-content: center;
    align-items: center;
    z-index: 1000;
}

.logout-message {
    background: white;
    padding: 20px;
    border-radius: 8px;
    text-align: center;
}
</style>

<div id="logoutOverlay" class="logout-overlay">
    <div class="logout-message">
        Logging out... Redirecting to homepage
    </div>
</div>

<script src="assets/js/logout.js"></script>