<?php
// This is my product deletion script. I need to be careful with this one since it permanently removes products!

// First, get my database connection
require_once '../include/db_connect.php';

// I only want this to run when someone submits the delete form with a product ID
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    // Convert the ID to an integer for safety
    $product_id = (int)$_POST['id'];
    $error_message = '';
    $success = false;
    
    try {
        // Start a transaction - this way if anything fails, no data gets deleted
        // It's like an "all or nothing" approach
        $pdo->beginTransaction();
        
        // I delete things in a specific order to maintain database integrity
        // First, remove all images associated with this product
        $delete_images = $pdo->prepare("DELETE FROM product_images WHERE product_id = ?");
        $delete_images->execute([$product_id]);
        
        // Then remove all size options for this product
        $delete_sizes = $pdo->prepare("DELETE FROM product_sizes WHERE product_id = ?");
        $delete_sizes->execute([$product_id]);
        
        // Before deleting the product, I check if it's been ordered by anyone
        // I don't want to delete products that are in order history
        $check_orders = $pdo->prepare("SELECT COUNT(*) FROM order_items WHERE product_id = ?");
        $check_orders->execute([$product_id]);
        $has_orders = $check_orders->fetchColumn() > 0;
        
        if ($has_orders) {
            // If someone has ordered this product, I stop the deletion
            // Better to mark it as inactive than delete order history
            throw new Exception("Cannot delete product as it exists in orders. Consider marking it as inactive instead.");
        }
        
        // If we get here, it's safe to delete the actual product
        $delete_product = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $delete_product->execute([$product_id]);
        
        // Everything worked! Make the changes permanent
        $pdo->commit();
        $success = true;
        
    } catch (Exception $e) {
        // If anything went wrong, undo all the changes
        $pdo->rollBack();
        $error_message = $e->getMessage();
    }
    
    // Send the user back to the product list with a status message
    if ($success) {
        header('Location: index.php?status=deleted');
        exit();
    } else {
        header('Location: index.php?status=error&message=' . urlencode($error_message));
        exit();
    }
} else {
    // If someone tries to access this page directly without submitting the form,
    // send them back to the product list
    header('Location: index.php?status=invalid');
    exit();
}
?>