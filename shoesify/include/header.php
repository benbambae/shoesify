<?php 
session_start(); 

// Database connection
$conn = mysqli_connect("localhost", "root", "", "shoesify");

// Get cart count if user is logged in
$cart_count = 0;
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $count_query = "SELECT SUM(quantity) as total FROM cart WHERE user_id = $user_id";
    $count_result = mysqli_query($conn, $count_query);
    $count_row = mysqli_fetch_assoc($count_result);
    $cart_count = $count_row['total'] ?? 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shoesify</title>
    <link rel="stylesheet" href="./assets/css/header.css">
    <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
    <style>
        .back-button {
            padding: 8px 15px;
            background: #f8f8f8;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 16px;
        }
        .back-button:hover {
            background: #eee;
        }
        .header {
            display: grid;
            grid-template-columns: auto 1fr auto;
            align-items: center;
            gap: 20px;
            padding: 15px 30px;
        }
        .nav-menu {
            display: flex;
            justify-content: center;
            gap: 30px;
            align-items: center;
        }
        
    </style>
</head>
<body>
    <header class="header">
        <button onclick="history.back()" class="back-button">← Back</button>
        
        <nav class="nav-menu">
            <a href="../shoesify/index.php" class="nav-link">Home</a>
            <a href="../shoesify/index.php" class="logo">SHOESIFY</a>
            <div class="dropdown">
                <a href="#" class="nav-link">Categories</a>
                <div class="dropdown-content">
                    <a href="../shoesify/product_listing.php?gender=Men">Men's Shoes</a>
                    <a href="../shoesify/product_listing.php?gender=Women">Women's Shoes</a>
                </div>
            </div>
        </nav>

        <div class="user-section">
            <?php if(isset($_SESSION['user_id'])): ?>
                <div class="dropdown">
                    <a href="../shoesify/profile.php" class="nav-link">
                        <?php echo htmlspecialchars($_SESSION['username'] ?? 'User'); ?>
                    </a>
                    <div class="dropdown-content">
                        <a href="../shoesify/orders.php">My Orders</a>
                        <a href="../shoesify/logout.php">Logout</a>
                    </div>
                </div>
            <?php else: ?>
                <div class="auth-buttons">
                    <a href="./login.php" class="auth-link login-link">Login</a>
                    <a href="./register.php" class="auth-link register-link">Register</a>
                </div>
            <?php endif; ?>
            
            <a href="../shoesify/cart.php" class="nav-link cart-icon">
                🛒
                <span class="cart-count"><?php echo $cart_count; ?></span>
            </a>
        </div>
    </header>
