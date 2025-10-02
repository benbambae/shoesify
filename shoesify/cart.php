<?php
# Enable error reporting for debugging during development
# Why enable error reporting? Because it helps in identifying issues during development.
ini_set('display_errors', 1);
error_reporting(E_ALL);

# Start output buffering to prevent header issues
# Why buffer? Allows sending headers after output has started, which is useful for redirecting users.
ob_start();

require_once 'include/db_connect.php';
require_once 'include/header.php';

# Redirect to login if user not authenticated
# Why check session? Prevent unauthorized cart access, ensuring only logged-in users can access their cart.
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

# Handle POST requests for cart updates (quantity changes and removals)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cart_id = isset($_POST['cart_id']) ? (int)$_POST['cart_id'] : 0;
    $action = $_POST['action'] ?? '';
    
    if ($cart_id > 0) {
        try {
            # Use transaction to ensure data consistency
            # Why transaction? To make sure all database operations are completed successfully or none at all.
            $pdo->beginTransaction();
            
            if ($action === 'remove') {
                # Delete cart item with prepared statement for security
                # Why prepared statement? To prevent SQL injection attacks.
                $stmt = $pdo->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
                $stmt->execute([$cart_id, $_SESSION['user_id']]);
            } else {
                # Update item quantity if stock available
                $new_quantity = (int)($_POST['quantity'] ?? 1);
                if ($new_quantity > 0) {
                    # Check available stock before updating
                    # Why check stock? Prevent overselling and ensure we have enough stock to fulfill the order.
                    $stmt = $pdo->prepare("
                        SELECT ps.stock 
                        FROM cart c
                        JOIN product_sizes ps ON ps.product_id = c.product_id AND ps.size = c.size
                        WHERE c.id = ?
                    ");
                    $stmt->execute([$cart_id]);
                    $available_stock = $stmt->fetchColumn();

                    if ($available_stock >= $new_quantity) {
                        $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?");
                        $stmt->execute([$new_quantity, $cart_id, $_SESSION['user_id']]);
                    }
                }
            }
            
            $pdo->commit();
            
        } catch (Exception $e) {
            # Rollback on error to maintain data integrity
            # Why rollback? To undo any changes made during the transaction if an error occurs.
            $pdo->rollBack();
            error_log("Cart error: " . $e->getMessage());
        }
    }
    
    # Prevent form resubmission using POST-Redirect-GET pattern
    # Why PRG pattern? To avoid duplicate form submissions when the user refreshes the page.
    header('Location: cart.php');
    exit();
}

# Fetch cart items with product details using JOIN
# Why JOIN? Get all related data in a single query for efficiency and to reduce the number of database calls.
$stmt = $pdo->prepare("
    SELECT c.*, p.product_name, p.price, p.id as product_id,
           (SELECT image_path FROM product_images WHERE product_id = p.id AND angle = 'main' LIMIT 1) as image_path,
           ps.stock as available_stock
    FROM cart c
    JOIN products p ON c.product_id = p.id
    JOIN product_sizes ps ON ps.product_id = p.id AND ps.size = c.size
    WHERE c.user_id = ?
");
$stmt->execute([$_SESSION['user_id']]);
$cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - Shoesify</title>
    <link rel="stylesheet" href="./assets/css/cart.css">
</head>
<body>

<div class="container">
    <h1>Shopping Cart</h1>
    
    <?php if (empty($cart_items)): ?>
        <!-- Show empty cart message if no items -->
        <div class="empty-cart">
            <p>Your cart is empty</p>
            <a href="index.php" class="checkout-btn">Continue Shopping</a>
        </div>
    <?php else: ?>
        <!-- Display cart items with update/remove functionality -->
        <div class="cart-items">
            <?php foreach ($cart_items as $item): ?>
                <div class="cart-item">
                    <img src="<?php echo htmlspecialchars($item['image_path']); ?>" 
                         alt="<?php echo htmlspecialchars($item['product_name']); ?>">
                    
                    <div class="item-details">
                        <h3><?php echo htmlspecialchars($item['product_name']); ?></h3>
                        <p>Size: <?php echo $item['size']; ?></p>
                        <p>Price: $<?php echo number_format($item['price'], 2); ?></p>
                        
                        <!-- Quantity update form with stock limit -->
                        <form method="POST" class="update-form">
                            <input type="hidden" name="cart_id" value="<?php echo $item['id']; ?>">
                            <label for="quantity-<?php echo $item['id']; ?>">Quantity:</label>
                            <select name="quantity" id="quantity-<?php echo $item['id']; ?>" onchange="this.form.submit()">
                                <?php for ($i = 1; $i <= min(10, $item['available_stock']); $i++): ?>
                                    <option value="<?php echo $i; ?>" <?php echo ($i == $item['quantity']) ? 'selected' : ''; ?>>
                                        <?php echo $i; ?>
                                    </option>
                                <?php endfor; ?>
                            </select>
                        </form>
                        
                        <p class="subtotal">Subtotal: $<?php echo number_format($item['price'] * $item['quantity'], 2); ?></p>
                        <?php $total += $item['price'] * $item['quantity']; ?>
                        
                        <!-- Remove item form with confirmation -->
                        <form method="POST" class="remove-form" onsubmit="return confirm('Are you sure you want to remove this item?');">
                            <input type="hidden" name="cart_id" value="<?php echo $item['id']; ?>">
                            <input type="hidden" name="action" value="remove">
                            <button type="submit" class="remove-btn">Remove</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Order summary with total and checkout button -->
        <div class="cart-summary">
            <h2>Order Summary</h2>
            <p class="total">Total: $<?php echo number_format($total, 2); ?></p>
            <a href="checkout.php" class="checkout-btn">Proceed to Checkout</a>
        </div>
    <?php endif; ?>
</div>

<?php 
require_once 'include/footer.php';
ob_end_flush();
?>
</body>
</html>