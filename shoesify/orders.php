<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once 'include/db_connect.php';
include 'include/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

try {
    $user_id = $_SESSION['user_id'];
    
    // Fetch all orders with their items
    $stmt = $pdo->prepare("
        SELECT 
            o.id as order_id,
            o.order_date,
            o.status,
            o.total_amount,
            a.address_line1,
            a.city,
            a.state,
            a.postal_code,
            a.country
        FROM orders o
        LEFT JOIN addresses a ON o.shipping_address_id = a.id
        WHERE o.user_id = ?
        ORDER BY o.order_date DESC
    ");
    $stmt->execute([$user_id]);
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Fetch order items for each order
    $orders_with_items = [];
    foreach ($orders as $order) {
        $stmt = $pdo->prepare("
            SELECT 
                oi.*,
                p.product_name,
                p.color,
                (SELECT image_path FROM product_images WHERE product_id = p.id LIMIT 1) as image
            FROM order_items oi
            JOIN products p ON oi.product_id = p.id
            WHERE oi.order_id = ?
        ");
        $stmt->execute([$order['order_id']]);
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $order['items'] = $items;
        $orders_with_items[] = $order;
    }
} catch (Exception $e) {
    $error = "Error retrieving orders: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - Shoesify</title>
    <link rel="stylesheet" href="assets/css/orders.css">
</head>
<body>
    <div class="orders-container">
        <h1 class="page-title">My Orders</h1>

        <?php if (isset($error)): ?>
            <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if (empty($orders_with_items)): ?>
            <div class="empty-orders">
                <h2>No orders yet</h2>
                <p>When you place an order, it will appear here.</p>
                <a href="index.php" class="btn-continue">Start Shopping</a>
            </div>
        <?php else: ?>
            <?php foreach ($orders_with_items as $order): ?>
                <div class="order-card">
                    <div class="order-header">
                        <span class="order-number">Order #<?php echo $order['order_id']; ?></span>
                        <span class="order-date">
                            <?php echo date('F j, Y', strtotime($order['order_date'])); ?>
                        </span>
                        <span class="order-status status-<?php echo strtolower($order['status']); ?>">
                            <?php echo $order['status']; ?>
                        </span>
                    </div>

                    <div class="order-items">
                        <?php foreach ($order['items'] as $item): ?>
                            <div class="item">
                                <img src="<?php echo htmlspecialchars($item['image']); ?>" 
                                     alt="<?php echo htmlspecialchars($item['product_name']); ?>"
                                     class="item-image">
                                <div class="item-details">
                                    <div class="item-name">
                                        <?php echo htmlspecialchars($item['product_name']); ?>
                                    </div>
                                    <div class="item-meta">
                                        Color: <?php echo htmlspecialchars($item['color']); ?> |
                                        Size: <?php echo $item['size']; ?> |
                                        Quantity: <?php echo $item['quantity']; ?>
                                    </div>
                                </div>
                                <div class="item-price">
                                    $<?php echo number_format($item['price'] * $item['quantity'], 2); ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="order-footer">
                        <div class="shipping-address">
                            <strong>Shipping Address:</strong><br>
                            <?php echo htmlspecialchars($order['address_line1']); ?><br>
                            <?php echo htmlspecialchars($order['city']); ?>, 
                            <?php echo htmlspecialchars($order['state']); ?> 
                            <?php echo htmlspecialchars($order['postal_code']); ?><br>
                            <?php echo htmlspecialchars($order['country']); ?>
                        </div>
                        <div class="order-total">
                            Total: $<?php echo number_format($order['total_amount'], 2); ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <?php include 'include/footer.php'; ?>
</body>
</html>