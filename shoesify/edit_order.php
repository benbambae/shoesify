<?php
require_once 'include/db_connect.php';
include 'include/header.php';

if (!isset($_GET['order_id']) || !isset($_GET['token'])) {
    header("Location: index.php");
    exit();
}

$order_id = $_GET['order_id'];
$token = $_GET['token'];

try {
    // Verify token and get order details with product images
    $stmt = $pdo->prepare("
        SELECT o.*, oi.id as item_id, oi.quantity, oi.price as item_price, 
               p.product_name, p.color, p.id as product_id,
               (SELECT image_path FROM product_images WHERE product_id = p.id LIMIT 1) as image,
               a.address_line1, a.address_line2, a.city, a.state, a.postal_code, a.country
        FROM orders o
        JOIN order_items oi ON o.id = oi.order_id
        JOIN products p ON oi.product_id = p.id
        LEFT JOIN addresses a ON o.shipping_address_id = a.id
        WHERE o.id = ? AND o.confirmation_token = ? AND o.status = 'Pending'
    ");
    $stmt->execute([$order_id, $token]);
    $order_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($order_items)) {
        throw new Exception("Order not found or already confirmed.");
    }

    // Handle form submission for order updates
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        try {
            $pdo->beginTransaction();

            // Update shipping address if provided
            if (isset($_POST['update_address'])) {
                $stmt = $pdo->prepare("
                    UPDATE addresses 
                    SET address_line1 = ?, address_line2 = ?, city = ?, 
                        state = ?, postal_code = ?, country = ?
                    WHERE id = (SELECT shipping_address_id FROM orders WHERE id = ?)
                ");
                $stmt->execute([
                    $_POST['address_line1'],
                    $_POST['address_line2'] ?? '',
                    $_POST['city'],
                    $_POST['state'],
                    $_POST['postal_code'],
                    $_POST['country'],
                    $order_id
                ]);
            }

            // Update quantities or remove items
            foreach ($_POST['quantities'] as $item_id => $quantity) {
                if ($quantity > 0) {
                    $stmt = $pdo->prepare("
                        UPDATE order_items 
                        SET quantity = ? 
                        WHERE id = ? AND order_id = ?
                    ");
                    $stmt->execute([$quantity, $item_id, $order_id]);
                } else {
                    $stmt = $pdo->prepare("
                        DELETE FROM order_items 
                        WHERE id = ? AND order_id = ?
                    ");
                    $stmt->execute([$item_id, $order_id]);
                }
            }

            $pdo->commit();
            $success = "Order updated successfully!";

            // Refresh order details
            $stmt = $pdo->prepare("
                SELECT o.*, oi.id as item_id, oi.quantity, oi.price as item_price, 
                       p.product_name, p.color, p.id as product_id,
                       (SELECT image_path FROM product_images WHERE product_id = p.id LIMIT 1) as image,
                       a.address_line1, a.address_line2, a.city, a.state, a.postal_code, a.country
                FROM orders o
                JOIN order_items oi ON o.id = oi.order_id
                JOIN products p ON oi.product_id = p.id
                LEFT JOIN addresses a ON o.shipping_address_id = a.id
                WHERE o.id = ? AND o.confirmation_token = ?
            ");
            $stmt->execute([$order_id, $token]);
            $order_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "Error updating order: " . $e->getMessage();
        }
    }

} catch (Exception $e) {
    $error = $e->getMessage();
}

// Calculate total
$total = 0;
foreach ($order_items as $item) {
    $total += $item['item_price'] * $item['quantity'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Order #<?php echo $order_id; ?> - Shoesify</title>
    <link rel="stylesheet" href="assets/css/edit_order.css">
</head>
<body>
    <div class="edit-container">
        <h1 class="page-title">Edit Order #<?php echo $order_id; ?></h1>

        <?php if (isset($success)): ?>
            <div class="message success"><?php echo $success; ?></div>
        <?php endif; ?>

        <?php if (isset($error)): ?>
            <div class="message error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="order-items">
                <div class="items-section">
                    <h2>Order Items</h2>
                    <?php foreach ($order_items as $item): ?>
                        <div class="item-card">
                            <img src="<?php echo htmlspecialchars($item['image']); ?>" 
                                 alt="<?php echo htmlspecialchars($item['product_name']); ?>" 
                                 class="item-image">
                            
                            <div class="item-details">
                                <div class="item-name">
                                    <?php echo htmlspecialchars($item['product_name']); ?>
                                </div>
                                <div class="item-meta">
                                    Color: <?php echo htmlspecialchars($item['color']); ?><br>
                                    Price: $<?php echo number_format($item['item_price'], 2); ?>
                                </div>
                                <div class="quantity-control">
                                    <label>Quantity:</label>
                                    <input type="number" 
                                           name="quantities[<?php echo $item['item_id']; ?>]" 
                                           value="<?php echo $item['quantity']; ?>" 
                                           min="0" 
                                           class="quantity-input">
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="address-section">
                    <h2>Shipping Address</h2>
                    <input type="hidden" name="update_address" value="1">
                    
                    <div class="form-group">
                        <label for="address_line1">Street Address</label>
                        <input type="text" 
                               id="address_line1" 
                               name="address_line1" 
                               value="<?php echo htmlspecialchars($order_items[0]['address_line1'] ?? ''); ?>" 
                               required>
                    </div>

                    <div class="form-group">
                        <label for="address_line2">Address Line 2 (Optional)</label>
                        <input type="text" 
                               id="address_line2" 
                               name="address_line2" 
                               value="<?php echo htmlspecialchars($order_items[0]['address_line2'] ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label for="city">City</label>
                        <input type="text" 
                               id="city" 
                               name="city" 
                               value="<?php echo htmlspecialchars($order_items[0]['city'] ?? ''); ?>" 
                               required>
                    </div>

                    <div class="form-group">
                        <label for="state">State</label>
                        <input type="text" 
                               id="state" 
                               name="state" 
                               value="<?php echo htmlspecialchars($order_items[0]['state'] ?? ''); ?>" 
                               required>
                    </div>

                    <div class="form-group">
                        <label for="postal_code">Postal Code</label>
                        <input type="text" 
                               id="postal_code" 
                               name="postal_code" 
                               value="<?php echo htmlspecialchars($order_items[0]['postal_code'] ?? ''); ?>" 
                               required>
                    </div>

                    <div class="form-group">
                        <label for="country">Country</label>
                        <input type="text" 
                               id="country" 
                               name="country" 
                               value="<?php echo htmlspecialchars($order_items[0]['country'] ?? ''); ?>" 
                               required>
                    </div>
                </div>
            </div>

            <div class="total-section">
                Total: $<?php echo number_format($total, 2); ?>
            </div>

            <div class="button-group">
                <button type="submit" class="btn btn-update">Update Order</button>
                <a href="confirm_order.php?order_id=<?php echo $order_id; ?>&token=<?php echo $token; ?>" 
                   class="btn btn-confirm">Confirm Order</a>
            </div>
        </form>
    </div>

    <?php include 'include/footer.php'; ?>
</body>
</html>