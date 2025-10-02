<?php
session_start();
require_once '../include/db_connect.php';

// I enable error reporting to help debug any issues
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    // I get all the form data that was submitted
    // The id will be null for new products, or the product id for updates
    $id = isset($_POST['id']) ? (int)$_POST['id'] : null;
    $product_name = $_POST['product_name'];
    $product_group_id = $_POST['product_group_id']; 
    $color = $_POST['color'];
    $gender = $_POST['gender'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    //These might be empty if no sizes were selected
    $sizes = $_POST['sizes'] ?? [];
    $stock = $_POST['stock'] ?? [];

    // I use a transaction so if anything fails, all changes are rolled back
    // This keeps my database consistent
    $pdo->beginTransaction();

    if ($id) {
        // If I have an id, I'm updating an existing product
        $stmt = $pdo->prepare("UPDATE products SET 
            product_name = ?, 
            product_group_id = ?,
            color = ?,
            gender = ?,
            price = ?,
            description = ?
            WHERE id = ?");
        
        $stmt->execute([$product_name, $product_group_id, $color, $gender, $price, $description, $id]);
    } else {
        // No id means this is a new product
        $stmt = $pdo->prepare("INSERT INTO products 
            (product_name, product_group_id, color, gender, price, description) 
            VALUES (?, ?, ?, ?, ?, ?)");
        
        $stmt->execute([$product_name, $product_group_id, $color, $gender, $price, $description]);
        // I get the id of the product I just created
        $id = $pdo->lastInsertId();
    }

    // I handle the product image if one was uploaded
    if (!empty($_FILES['image']['name'])) {
        // I create the uploads directory if it doesn't exist
        $upload_dir = '../uploads/products/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        // I generate a unique filename to avoid conflicts
        $file_extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $new_filename = uniqid() . '.' . $file_extension;
        $upload_path = $upload_dir . $new_filename;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
            // I delete the old image if there was one
            $stmt = $pdo->prepare("SELECT image_path FROM product_images WHERE product_id = ? AND angle = 'main'");
            $stmt->execute([$id]);
            $old_image = $stmt->fetchColumn();
            
            if ($old_image && file_exists('../' . $old_image)) {
                unlink('../' . $old_image);
            }

            // I store the path to the new image in the database
            $relative_path = 'uploads/products/' . $new_filename;
            $stmt = $pdo->prepare("INSERT INTO product_images (product_id, image_path, angle) 
                                 VALUES (?, ?, 'main')
                                 ON DUPLICATE KEY UPDATE image_path = ?");
            $stmt->execute([$id, $relative_path, $relative_path]);
        }
    }

    // Now I handle the sizes and stock levels
    // First I remove all existing sizes for this product
    $stmt = $pdo->prepare("DELETE FROM product_sizes WHERE product_id = ?");
    $stmt->execute([$id]);

    // Then I add the new sizes and their stock levels
    $stmt = $pdo->prepare("INSERT INTO product_sizes (product_id, size, stock) VALUES (?, ?, ?)");
    foreach ($sizes as $size) {
        // If no stock specified, I default to 10 units
        $stock_amount = $stock[$size] ?? 10;
        $stmt->execute([$id, $size, $stock_amount]);
    }

    // If everything worked, I save all the changes
    $pdo->commit();

    // I send the user back to the product list
    header('Location: index.php');
    exit;

} catch (Exception $e) {
    // If anything went wrong, I undo all changes
    $pdo->rollBack();
    echo "Error: " . $e->getMessage();
}
?>
