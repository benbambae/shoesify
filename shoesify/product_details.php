<?php
include 'include/header.php';
require_once 'include/db_connect.php';

// Handle add to cart
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }

    $user_id = $_SESSION['user_id'];
    $product_id = $_POST['product_id'];
    $size = $_POST['size'];
    $quantity = $_POST['quantity'];
    $action = $_POST['action'];

    try {
        // Check stock availability
        $stock_stmt = $pdo->prepare("SELECT stock FROM product_sizes WHERE product_id = ? AND size = ?");
        $stock_stmt->execute([$product_id, $size]);
        $stock_row = $stock_stmt->fetch(PDO::FETCH_ASSOC);

        if ($stock_row && $stock_row['stock'] >= $quantity) {
            // Check if item already in cart
            $cart_stmt = $pdo->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ? AND size = ?");
            $cart_stmt->execute([$user_id, $product_id, $size]);
            $cart_row = $cart_stmt->fetch(PDO::FETCH_ASSOC);

            if ($cart_row) {
                // Update existing cart item
                $new_quantity = $cart_row['quantity'] + $quantity;
                if ($new_quantity <= $stock_row['stock']) {
                    $update_stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
                    $update_stmt->execute([$new_quantity, $cart_row['id']]);
                }
            } else {
                // Add new cart item
                $insert_stmt = $pdo->prepare("INSERT INTO cart (user_id, product_id, size, quantity) VALUES (?, ?, ?, ?)");
                $insert_stmt->execute([$user_id, $product_id, $size, $quantity]);
            }

            if ($action === 'buy_now') {
                header('Location: cart.php');
            } else {
                $_SESSION['message'] = 'Item successfully added to your cart!';
                header('Location: ' . $_SERVER['PHP_SELF'] . '?id=' . $product_id);
            }
            exit;
        } else {
            $_SESSION['error'] = 'Not enough stock available';
            header('Location: ' . $_SERVER['PHP_SELF'] . '?id=' . $product_id);
            exit;
        }
    } catch (PDOException $e) {
        error_log("Cart error: " . $e->getMessage());
        $_SESSION['error'] = 'Error processing request';
        header('Location: ' . $_SERVER['PHP_SELF'] . '?id=' . $product_id);
        exit;
    }
}

try {
    // Get product details
    $product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

    $stmt = $pdo->prepare("SELECT p.*, 
        (SELECT image_path FROM product_images WHERE product_id = p.id AND angle = 'main' LIMIT 1) as main_image
        FROM products p WHERE p.id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    // Get sizes
    $sizes_stmt = $pdo->prepare("SELECT size, stock FROM product_sizes WHERE product_id = ? ORDER BY size");
    $sizes_stmt->execute([$product_id]);
    $sizes = $sizes_stmt->fetchAll(PDO::FETCH_ASSOC);

    // Get additional images
    $images_stmt = $pdo->prepare("SELECT image_path FROM product_images WHERE product_id = ? AND angle != 'main'");
    $images_stmt->execute([$product_id]);
    $images = $images_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<link rel="stylesheet" href="assets/css/product_details.css">

<div class="product-container">
    <div class="product-images">
        <div class="main-image">
            <img id="mainImage" src="<?php echo htmlspecialchars($product['main_image']); ?>" 
                 alt="<?php echo htmlspecialchars($product['product_name']); ?>">
        </div>
        <div class="thumbnail-images">
            <?php foreach ($images as $image): ?>
                <img src="<?php echo htmlspecialchars($image['image_path']); ?>" 
                     onclick="document.getElementById('mainImage').src=this.src" 
                     alt="Product angle view">
            <?php endforeach; ?>
        </div>
    </div>

    <div class="product-details">
        <h1><?php echo htmlspecialchars($product['product_name']); ?></h1>
        <p class="price">$<?php echo number_format($product['price'], 2); ?></p>
        <p class="description"><?php echo htmlspecialchars($product['description']); ?></p>
        
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
            <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
            
            <div class="size-selector">
                <label for="size">Select Size:</label>
                <select name="size" id="size" required>
                    <option value="">Choose a size</option>
                    <?php foreach ($sizes as $size): ?>
                        <option value="<?php echo $size['size']; ?>" 
                                <?php echo ($size['stock'] <= 0) ? 'disabled' : ''; ?>>
                            <?php echo $size['size']; ?> 
                            <?php echo ($size['stock'] <= 0) ? '(Out of Stock)' : ''; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="quantity-selector">
                <label for="quantity">Quantity:</label>
                <select name="quantity" id="quantity" required>
                    <?php for ($i = 1; $i <= 10; $i++): ?>
                        <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="action-buttons">
                <button type="submit" name="action" value="add_to_cart" class="btn add-to-cart">Add to Cart</button>
                <button type="submit" name="action" value="buy_now" class="btn buy-now">Buy Now</button>
            </div>
        </form>

        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-success" style="margin-top: 20px; padding: 15px; background-color: #dff0d8; border: 1px solid #d6e9c6; border-radius: 4px; color: #3c763d; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-check-circle" style="margin-right: 10px; font-size: 1.2em;"></i>
                <?php echo $_SESSION['message']; unset($_SESSION['message']); ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
} catch (PDOException $e) {
    error_log("Product details error: " . $e->getMessage());
    echo "An error occurred while loading the product. Please try again later.";
}

include 'include/footer.php';
?>