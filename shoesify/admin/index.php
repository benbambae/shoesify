<?php
// I start a session to keep track of logged-in state
session_start();
// I need my database connection file to talk to MySQL
require_once '../include/db_connect.php';

try {
    // This is my main query to get all product info in one go
    // I join multiple tables to avoid making separate queries later
    $query = "SELECT p.*, 
                     pg.name as group_name,
                     pi.image_path,
                     GROUP_CONCAT(CONCAT(ps.size, ':', ps.stock)) as size_stocks
              FROM products p 
              LEFT JOIN product_groups pg ON p.product_group_id = pg.id
              LEFT JOIN product_sizes ps ON p.id = ps.product_id
              LEFT JOIN (
                  -- I get just the main product image to show in the list
                  SELECT DISTINCT product_id, image_path 
                  FROM product_images 
                  WHERE angle = 'main' OR angle IS NULL
                  GROUP BY product_id
              ) pi ON p.id = pi.product_id 
              GROUP BY p.id
              ORDER BY p.id DESC";
    
    // Run the query and get all products
    $products = $pdo->query($query)->fetchAll();
    
} catch (PDOException $e) {
    // If the database has issues, show the error and stop
    echo "Database Error: " . $e->getMessage();
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Products - Shoesify Admin</title>
    <!-- My admin styles are in a separate CSS file -->
    <link rel="stylesheet" href="../assets/css/admin.css">

    <style>
        /* I keep product images small in the table */
        .admin-table img {
            max-width: 80px;
            height: auto;
        }
    </style>
        <link rel="icon" href="../assets/img/favicon.ico" type="image/x-icon">
</head>
<body>
    <?php include '../include/admin_header.php'; ?>

    <div class="admin-container">
        <h1>Inventory Management</h1>
        
        <!-- Button to add new products -->
        <div class="actions">
            <a href="edit.php" class="admin-btn">
                <i class="fas fa-plus"></i> Add New Product
            </a>
        </div>

        <!-- Main product table where I show all my inventory -->
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Color</th>
                    <th>Gender</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                <tr data-id="<?= $product['id'] ?>">
                    <td><?= $product['id'] ?></td>
                    <td>
                        <?php if ($product['image_path']): ?>
                            <!-- I show the product image if it exists -->
                            <img src="../<?= htmlspecialchars($product['image_path']) ?>" alt="Product">
                        <?php else: ?>
                            <span>No image</span>
                        <?php endif; ?>
                    </td>
                    <!-- I use htmlspecialchars to prevent XSS attacks -->
                    <td><?= htmlspecialchars($product['product_name']) ?></td>
                    <td><?= htmlspecialchars($product['color']) ?></td>
                    <td><?= htmlspecialchars($product['gender']) ?></td>
                    <td>$<?= number_format($product['price'], 2) ?></td>
                    <td>
                        <?php 
                        // I calculate total stock across all sizes
                        $size_stocks = explode(',', $product['size_stocks']);
                        $total_stock = 0;
                        foreach($size_stocks as $size_stock) {
                            $stock = explode(':', $size_stock)[1];
                            $total_stock += intval($stock);
                        }
                        echo $total_stock . " total<br>";
                        echo "(" . count($size_stocks) . " sizes)";
                        ?>
                    </td>
                    <td class="action-buttons">
                        <!-- Edit button links to the edit page -->
                        <a href="edit.php?id=<?= $product['id'] ?>" class="btn-edit">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <!-- Delete form with confirmation -->
                        <form action="delete_product.php" method="POST" style="display:inline;" 
                              onsubmit="return confirm('Are you sure you want to delete this product?');">
                            <input type="hidden" name="id" value="<?= $product['id'] ?>">
                            <button type="submit" class="btn-delete">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // I add a pointer cursor when hovering over table rows
        const tableRows = document.querySelectorAll('tbody tr');
        tableRows.forEach(row => {
            row.addEventListener('mouseover', () => {
                row.style.cursor = 'pointer';
            });
        });
    });
    </script>
</body>
</html>