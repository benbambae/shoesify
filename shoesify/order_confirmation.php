<?php
// order_confirmation.php
session_start();
require_once 'include/db_connect.php';
require './vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if (!isset($_SESSION['last_order_id'])) {
    header("Location: index.php");
    exit();
}

$order_id = $_SESSION['last_order_id'];
$user_id = $_SESSION['user_id'];

// Generate a unique confirmation token that will be included in the confirmation email link
// This token ensures that only users with the valid confirmation link can confirm their order
// The token is passed as a URL parameter and verified when confirming the order
$confirmation_token = bin2hex(random_bytes(32));

try {
    // Save confirmation token to database
    $token_stmt = $pdo->prepare("
        UPDATE orders 
        SET confirmation_token = ? 
        WHERE id = ? AND user_id = ?
    ");
    $token_stmt->execute([$confirmation_token, $order_id, $user_id]);

    // Get user email
    $email_stmt = $pdo->prepare("SELECT email FROM users WHERE id = ?");
    $email_stmt->execute([$user_id]);
    $user_email = $email_stmt->fetchColumn();

    // Get order details
    $stmt = $pdo->prepare("
        SELECT o.*, oi.*, p.product_name, p.color,
        (SELECT image_path FROM product_images WHERE product_id = p.id AND angle = 'main' LIMIT 1) as image
        FROM orders o
        JOIN order_items oi ON o.id = oi.order_id
        JOIN products p ON oi.product_id = p.id
        WHERE o.id = ?
    ");
    $stmt->execute([$order_id]);
    $order_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Calculate total
    $total = 0;
    foreach($order_items as $item) {
        $total += $item['price'] * $item['quantity'];
    }

    // Send confirmation email
    $mail = new PHPMailer(true);
    
    try {
        // SMTP Configuration
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'shoesifyie4727@gmail.com';
        $mail->Password = 'wfcehcmwnkkiwurr';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Email Content
        $mail->setFrom('shoesifyie4727@gmail.com', 'Shoesify');
        $mail->addAddress($user_email);
        $mail->isHTML(true);
        
        $mail->Subject = 'Order Confirmation - Order #' . $order_id;
        
        // Build email body with confirmation and edit links
        $base_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https://" : "http://") . $_SERVER['HTTP_HOST'];
        $confirm_url = $base_url . "/ie4727/shoesify/confirm_order.php?order_id=" . $order_id . "&token=" . $confirmation_token;
        $edit_url = $base_url . "/ie4727/shoesify/edit_order.php?order_id=" . $order_id . "&token=" . $confirmation_token;

        $email_body = "
        <html>
        <head>
            <style>
                .button {
                    display: inline-block;
                    padding: 10px 20px;
                    margin: 10px 5px;
                    border-radius: 5px;
                    text-decoration: none;
                    font-weight: bold;
                }
                .confirm-btn {
                    background-color: #4CAF50;
                    color: white;
                }
                .edit-btn {
                    background-color: #2196F3;
                    color: white;
                }
                .order-item {
                    margin-bottom: 15px;
                    padding: 10px;
                    border-bottom: 1px solid #eee;
                }
            </style>
        </head>
        <body>
            <h2>Thank you for your order!</h2>
            <p>Order #" . $order_id . "</p>
            
            <h3>Order Summary:</h3>";
        
        foreach($order_items as $item) {
            $email_body .= "
            <div class='order-item'>
                <p><strong>" . htmlspecialchars($item['product_name']) . "</strong> - " . htmlspecialchars($item['color']) . "</p>
                <p>Size: " . $item['size'] . "</p>
                <p>Quantity: " . $item['quantity'] . "</p>
                <p>Price: $" . number_format($item['price'] * $item['quantity'], 2) . "</p>
            </div>";
        }
        
        $email_body .= "
            <p><strong>Total: $" . number_format($total, 2) . "</strong></p>
            
            <div style='margin: 30px 0; text-align: center;'>
                <a href='" . $confirm_url . "' class='button confirm-btn'>Confirm Order</a>
                <a href='" . $edit_url . "' class='button edit-btn'>Edit Order</a>
            </div>
            
            <p>Please review your order details and click 'Confirm Order' to proceed with your purchase, or 'Edit Order' to make changes.</p>
        </body>
        </html>";
        
        $mail->Body = $email_body;
        $mail->send();

    } catch (Exception $e) {
        error_log("Email sending failed: " . $e->getMessage());
    }
    
} catch (Exception $e) {
    error_log("Order confirmation error: " . $e->getMessage());
    $error = "Error retrieving order details.";
}

// Clear the order ID from session after displaying
unset($_SESSION['last_order_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Confirmation - Shoesify</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/order_confirmation.css">
</head>
<body>
    <?php include 'include/header.php'; ?>

    <div class="confirmation-container">
        <div class="order-header">
            <h1>Thank You for Your Order!</h1>
            <p>Order #<?php echo $order_id; ?></p>
            <p>A confirmation email has been sent to your email address.</p>
        </div>

        <div class="order-details">
            <h2>Order Summary</h2>
            <div class="item-list">
                <?php foreach($order_items as $item): ?>
                <div class="item">
                    <img src="<?php echo htmlspecialchars($item['image']); ?>" 
                         alt="<?php echo htmlspecialchars($item['product_name']); ?>">
                    <div>
                        <h3><?php echo htmlspecialchars($item['product_name']); ?></h3>
                        <p>Size: <?php echo $item['size']; ?></p>
                        <p>Quantity: <?php echo $item['quantity']; ?></p>
                        <p>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="total">
                Total: $<?php echo number_format($total, 2); ?>
            </div>
        </div>

        <a href="index.php" class="continue-shopping">Continue Shopping</a>
    </div>

    <?php include 'include/footer.php'; ?>
</body>
</html>