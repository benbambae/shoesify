<?php
// confirm_order.php
require_once 'include/db_connect.php';
include 'include/header.php';

$message = null;
$error = null;

if (isset($_GET['order_id']) && isset($_GET['token'])) {
    $order_id = $_GET['order_id'];
    $token = $_GET['token'];
    
    try {
        // Start transaction
        $pdo->beginTransaction();
        
        // Verify order exists and is pending
        $check_stmt = $pdo->prepare("
            SELECT o.status, o.confirmation_token, oi.product_id, oi.size, oi.quantity
            FROM orders o
            JOIN order_items oi ON o.id = oi.order_id
            WHERE o.id = ?
        ");
        $check_stmt->execute([$order_id]);
        $order_items = $check_stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if ($order_items && $order_items[0]['confirmation_token'] === $token) {
            if ($order_items[0]['status'] === 'Pending') {
                // Flag to track if all stock updates are successful
                $stock_update_success = true;
                
                // Update stock for each order item
                foreach ($order_items as $item) {
                    // Check current stock
                    $stock_stmt = $pdo->prepare("
                        SELECT stock 
                        FROM product_sizes 
                        WHERE product_id = ? AND size = ?
                    ");
                    $stock_stmt->execute([$item['product_id'], $item['size']]);
                    $current_stock = $stock_stmt->fetchColumn();
                    
                    if ($current_stock >= $item['quantity']) {
                        // Update stock
                        $update_stmt = $pdo->prepare("
                            UPDATE product_sizes 
                            SET stock = stock - ? 
                            WHERE product_id = ? AND size = ?
                        ");
                        $update_result = $update_stmt->execute([
                            $item['quantity'],
                            $item['product_id'],
                            $item['size']
                        ]);
                        
                        if (!$update_result) {
                            $stock_update_success = false;
                            break;
                        }
                    } else {
                        $stock_update_success = false;
                        break;
                    }
                }
                
                if ($stock_update_success) {
                    // Update order status
                    $stmt = $pdo->prepare("
                        UPDATE orders 
                        SET status = 'Order Confirmed'
                        WHERE id = ? AND confirmation_token = ?
                    ");
                    $stmt->execute([$order_id, $token]);
                    
                    if ($stmt->rowCount() > 0) {
                        // Commit transaction
                        $pdo->commit();
                        
                        $message = "Order #$order_id has been successfully confirmed!";
                        
                        // Send confirmation email
                        try {
                            $email_stmt = $pdo->prepare("
                                SELECT u.email 
                                FROM orders o
                                JOIN users u ON o.user_id = u.id
                                WHERE o.id = ?
                            ");
                            $email_stmt->execute([$order_id]);
                            $user_email = $email_stmt->fetchColumn();

                            if ($user_email) {
                                // Email sending code here
                            }
                        } catch (Exception $e) {
                            error_log("Error sending confirmation email: " . $e->getMessage());
                        }
                    } else {
                        $pdo->rollBack();
                        $error = "Unable to confirm order. Please try again.";
                    }
                } else {
                    $pdo->rollBack();
                    $error = "Unable to process order due to insufficient stock. Please contact support.";
                }
            } else {
                $error = "This order has already been " . strtolower($order_items[0]['status']) . ".";
            }
        } else {
            $error = "Invalid confirmation link. Token does not match.";
        }
    } catch (Exception $e) {
        $pdo->rollBack();
        error_log("Order confirmation error: " . $e->getMessage());
        $error = "An error occurred while confirming your order. Please contact support at support@shoesify.com or call us at 1-800-SHOESIFY.";
    }
} else {
    $error = "Invalid confirmation link.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Confirmation - Shoesify</title>
    <link rel="stylesheet" href="assets/css/confirm_order.css">
</head>
<body>
    <div class="confirmation-container">
        <?php if (isset($message)): ?>
            <div class="confirmation-icon success-icon">✓</div>
            <div class="message-box success">
                <h2>Thank You!</h2>
                <?php echo $message; ?>
            </div>
            <p>You will receive an email confirmation shortly.</p>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="confirmation-icon error-icon">✗</div>
            <div class="message-box error">
                <h2>Oops!</h2>
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <div class="button-container">
            <a href="orders.php" class="button">View My Orders</a>
        </div>
    </div>
    
    <?php include 'include/footer.php'; ?>
</body>
</html>