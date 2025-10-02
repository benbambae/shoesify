<?php
// /Applications/XAMPP/xamppfiles/htdocs/ie4727/shoesify/include/admin_header.php

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: ./admin_login.php');
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="../assets/css/admin_header.css">
    <link rel="icon" href="../assets/img/favicon.ico" type="image/x-icon">
</head>
<body>
    <header class="admin-header">
        <nav class="admin-nav">
            <div class="logo">
                Shoesify Admin
            </div>
            <div class="admin-menu">
                <a href="index.php">Inventory</a>
                <a href="sales.php">Sales</a>
                <a href="feedback.php">Feedback</a>
            </div>
            <div class="admin-user">
                <span>Welcome, <?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin') ?></span>
                <a href="../logout.php">Logout</a>
            </div>
        </nav>
    </header>
</body>
</html>