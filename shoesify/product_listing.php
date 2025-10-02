<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once 'include/db_connect.php';
include 'include/header.php';

// Use PDO instead of mysqli for consistency and better error handling
try {
    // Get filter parameters
    $gender = isset($_GET['gender']) ? $_GET['gender'] : 'Men';
    $group = isset($_GET['group']) ? $_GET['group'] : null;
    $min_price = isset($_GET['min_price']) ? (float)$_GET['min_price'] : 0;
    $max_price = isset($_GET['max_price']) ? (float)$_GET['max_price'] : 1000;
    $color = isset($_GET['color']) ? $_GET['color'] : null;
    $size = isset($_GET['size']) ? (int)$_GET['size'] : null;
    $category = isset($_GET['category']) ? $_GET['category'] : null;

    // Build the query with filters
    $query = "
        SELECT DISTINCT p.*, pg.name as group_name, 
            (SELECT image_path FROM product_images pi 
             WHERE pi.product_id = p.id AND pi.angle = 'main' LIMIT 1) as main_image
        FROM products p
        JOIN product_groups pg ON p.product_group_id = pg.id 
        LEFT JOIN product_sizes ps ON p.id = ps.product_id
        WHERE p.gender = ?
        AND p.price BETWEEN ? AND ?
    ";
    $params = [$gender, $min_price, $max_price];

    // Add product group filter if specified
    if ($group) {
        $query .= " AND pg.name = ?";
        $params[] = $group;
    }

    if ($color) {
        $query .= " AND p.color = ?";
        $params[] = $color;
    }
    if ($size) {
        $query .= " AND ps.size = ? AND ps.stock > 0";
        $params[] = $size;
    }
    if ($category) {
        $query .= " AND pg.name LIKE ?";
        $params[] = "%$category%";
    }

    $query .= " ORDER BY p.product_group_id";

    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Get all available colors for filter
    $colors_stmt = $pdo->prepare("SELECT DISTINCT color FROM products WHERE gender = ?");
    $colors_stmt->execute([$gender]);
    $available_colors = $colors_stmt->fetchAll(PDO::FETCH_COLUMN);

    // Get all available categories for filter
    $categories_stmt = $pdo->prepare("
        SELECT DISTINCT pg.name 
        FROM product_groups pg
        JOIN products p ON p.product_group_id = pg.id
        WHERE p.gender = ?
    ");
    $categories_stmt->execute([$gender]);
    $available_categories = $categories_stmt->fetchAll(PDO::FETCH_COLUMN);

    // Define size ranges based on gender
    $size_range = ($gender === 'Men') ? range(40, 46) : range(38, 44);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Listing - <?php echo htmlspecialchars($gender); ?><?php echo $group ? ' - ' . htmlspecialchars($group) : ''; ?></title>
    <link rel="stylesheet" href="assets/css/product_listing.css">
    <style>
        .container { 
            display: flex;
            gap: 20px;
            padding: 20px;
        }
        .filters {
            width: 250px;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .filters h2 {
            margin-bottom: 15px;
            color: #333;
        }
        .filter-section {
            margin-bottom: 20px;
        }
        .filter-section h3 {
            margin-bottom: 10px;
            color: #555;
        }
        .price-inputs {
            display: flex;
            gap: 10px;
            margin-bottom: 10px;
        }
        .price-inputs input {
            width: 80px;
            padding: 5px;
        }
        .filter-options {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .filter-options label {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .apply-filters {
            width: 100%;
            padding: 10px;
            background: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 15px;
        }
        .apply-filters:hover {
            background: #45a049;
        }
        .clear-filters {
            width: 100%;
            padding: 10px;
            background: #f44336;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 10px;
        }
        .clear-filters:hover {
            background: #d32f2f;
        }
        .product-grid {
            flex: 1;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }
        .category-nav {
            display: flex;
            justify-content: center;
            gap: 15px;
            padding: 20px 0;
            background: #f8f8f8;
            margin-bottom: 20px;
        }
        .category-btn {
            padding: 10px 20px;
            background: white;
            border: 1px solid #ddd;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .category-btn:hover {
            background: #eee;
        }
        .category-btn.active {
            background: #4CAF50;
            color: white;
            border-color: #4CAF50;
        }
    </style>
</head>
<body>
    <div class="category-nav">
        <button type="button" 
                class="category-btn <?php echo (!$category) ? 'active' : ''; ?>"
                onclick="selectCategory('')">
            All
        </button>
        <?php foreach ($available_categories as $available_category): ?>
            <button type="button" 
                    class="category-btn <?php echo ($category === $available_category) ? 'active' : ''; ?>"
                    onclick="selectCategory('<?php echo htmlspecialchars($available_category); ?>')">
                <?php echo htmlspecialchars($available_category); ?>
            </button>
        <?php endforeach; ?>
    </div>

    <div class="container">
        <div class="filters">
            <h2>Filters</h2>
            <form id="filter-form" method="GET">
                <input type="hidden" name="gender" value="<?php echo htmlspecialchars($gender); ?>">
                <?php if ($group): ?>
                    <input type="hidden" name="group" value="<?php echo htmlspecialchars($group); ?>">
                <?php endif; ?>
                <input type="hidden" name="category" id="selected-category" value="<?php echo htmlspecialchars($category ?? ''); ?>">
                
                <div class="filter-section">
                    <h3>Price Range</h3>
                    <div class="price-inputs">
                        <input type="number" name="min_price" placeholder="Min" value="<?php echo $min_price; ?>">
                        <input type="number" name="max_price" placeholder="Max" value="<?php echo $max_price; ?>">
                    </div>
                </div>

                <div class="filter-section">
                    <h3>Color</h3>
                    <div class="filter-options">
                        <?php foreach ($available_colors as $available_color): ?>
                            <label>
                                <input type="radio" name="color" value="<?php echo htmlspecialchars($available_color); ?>"
                                    <?php echo ($color === $available_color) ? 'checked' : ''; ?>>
                                <?php echo htmlspecialchars($available_color); ?>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="filter-section">
                    <h3>Size</h3>
                    <div class="filter-options">
                        <?php foreach ($size_range as $available_size): ?>
                            <label>
                                <input type="radio" name="size" value="<?php echo $available_size; ?>"
                                    <?php echo ($size === $available_size) ? 'checked' : ''; ?>>
                                <?php echo $available_size; ?>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <button type="submit" class="apply-filters">Apply Filters</button>
                <button type="button" class="clear-filters" onclick="clearFilters()">Clear Filters</button>
            </form>
        </div>

        <div class="product-grid">
            <?php foreach ($products as $product): ?>
                <div class="product-card">
                    <a href="product_details.php?id=<?php echo $product['id']; ?>">
                        <?php if ($product['main_image']): ?>
                            <img src="<?php echo htmlspecialchars($product['main_image']); ?>" 
                                 alt="<?php echo htmlspecialchars($product['product_name']); ?>">
                        <?php endif; ?>
                        
                        <h3><?php echo htmlspecialchars($product['product_name']); ?></h3>
                    </a>
                    
                    <div class="product-details">
                        <p>Color: <?php echo htmlspecialchars($product['color']); ?></p>
                        <p><?php echo htmlspecialchars($product['description']); ?></p>
                        <p class="price">$<?php echo number_format($product['price'], 2); ?></p>
                        
                        <?php
                        // Get available sizes using prepared statement
                        $sizes_stmt = $pdo->prepare("
                            SELECT size, stock FROM product_sizes 
                            WHERE product_id = ? AND stock > 0
                            ORDER BY size
                        ");
                        $sizes_stmt->execute([$product['id']]);
                        $sizes = $sizes_stmt->fetchAll(PDO::FETCH_ASSOC);
                        ?>
                        
                        <form class="add-to-cart-form">
                            <select class="size-select" required>
                                <option value="">Select Size</option>
                                <?php foreach ($sizes as $size): ?>
                                    <option value="<?php echo $size['size']; ?>">
                                        <?php echo $size['size']; ?> (<?php echo $size['stock']; ?> left)
                                    </option>
                                <?php endforeach; ?>
                            </select>

                            <select class="quantity-select" required>
                                <?php for($i = 1; $i <= 10; $i++): ?>
                                    <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                                <?php endfor; ?>
                            </select>

                            <button type="button" 
                                    class="add-to-cart-btn"
                                    onclick="addToCart(<?php echo $product['id']; ?>, 
                                                     this.parentElement.querySelector('.size-select').value,
                                                     this.parentElement.querySelector('.quantity-select').value)">
                                Add to Cart
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <script>
        function selectCategory(category) {
            document.querySelectorAll('.category-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            event.target.classList.add('active');
            document.getElementById('selected-category').value = category;
            document.getElementById('filter-form').submit();
        }

        function clearFilters() {
            // Keep only the gender parameter
            window.location.href = '?gender=<?php echo htmlspecialchars($gender); ?>';
        }

        // Function to update stock display after successful order
        function updateStockDisplay(productId, size, quantity) {
            const sizeSelect = document.querySelector(`[data-product-id="${productId}"] .size-select`);
            if (sizeSelect) {
                const option = sizeSelect.querySelector(`option[value="${size}"]`);
                if (option) {
                    const currentStock = parseInt(option.textContent.match(/\d+/)[0]);
                    const newStock = currentStock - quantity;
                    option.textContent = `${size} (${newStock} left)`;
                    
                    // Remove option if stock is 0
                    if (newStock <= 0) {
                        option.remove();
                    }
                }
            }
        }
        /**
         * Adds a product to the shopping cart
         * Uses a hidden iframe approach to submit the form asynchronously without page reload
         * 
         * @param {number} productId - The ID of the product to add
         * @param {number} size - The selected shoe size
         * @param {number} quantity - The quantity to add to cart
         * @returns {void}
         */
        function addToCart(productId, size, quantity) {
            // Validate that a size was selected
            if (!size) {
                alert('Please select a size');
                return;
            }

            // Create a hidden iframe that will be used as the form target
            // This allows us to handle the response without a page reload
            const iframe = document.createElement('iframe');
            iframe.style.display = 'none';
            document.body.appendChild(iframe);

            // Create a form element that will be submitted to product_details.php
            // The form targets our hidden iframe
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = 'product_details.php';
            form.target = 'submitFrame'; // Target the iframe
            iframe.name = 'submitFrame';

            // Define the data that needs to be sent to the server
            const fields = {
                'product_id': productId,
                'size': size,
                'quantity': quantity,
                'action': 'add_to_cart' // Tells server what action to perform
            };

            // Create hidden input fields for each piece of data
            // These will be submitted with the form
            for (const [name, value] of Object.entries(fields)) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = name;
                input.value = value;
                form.appendChild(input);
            }

            // Set up handler for when the iframe loads (i.e., when we get response)
            iframe.onload = function() {
                try {
                    // Get the response HTML from the iframe
                    const response = iframe.contentWindow.document.body.innerHTML;
                    
                    if (response.includes('success')) {
                        // If successful, update the cart count in the header
                        const cartCountElement = document.querySelector('.cart-count');
                        const countMatch = response.match(/count:(\d+)/);
                        if (cartCountElement && countMatch) {
                            cartCountElement.textContent = countMatch[1];
                        }
                        
                        // Update the stock display for this product
                        updateStockDisplay(productId, size, parseInt(quantity));
                        
                        alert('Product added to cart successfully!');
                    } else {
                        alert('Error adding product to cart');
                    }
                } catch (error) {
                    // If we can't read the response properly, show a more ambiguous message
                    console.error('Error:', error);
                    alert('Your item may have been added to the cart. Please check your cart to confirm.');
                }
                
                // Clean up by removing the iframe
                document.body.removeChild(iframe);
            };

            // Add the form to the page, submit it, then remove it
            document.body.appendChild(form);
            form.submit();
            document.body.removeChild(form);
        }

</script>

</body>
</html>

<?php
} catch (Exception $e) {
    error_log("Product listing error: " . $e->getMessage());
    echo "An error occurred while loading products. Please try again later.";
}

include 'include/footer.php';
?>