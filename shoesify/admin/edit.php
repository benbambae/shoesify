<?php
// Enable full error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session and connect to database
session_start();
require_once '../include/db_connect.php';

// Generate standardized image paths based on product details
function generateImagePath($product_name, $color, $gender, $angle = 'main') {
    // Determine gender path - men or female folder
    $gender_path = strtolower($gender) === 'men' ? 'men' : 'female';

    // Format product name and color for URL-friendly paths
    $formatted_product_name = strtolower(str_replace(' ', '_', $product_name));
    $formatted_color = strtolower($color);
    
    // Return path with or without angle suffix
    if ($angle === 'main') {
        return "assets/img/{$gender_path}/{$formatted_product_name}-{$formatted_color}.jpg";
    } else {
        return "assets/img/{$gender_path}/{$formatted_product_name}-{$formatted_color}-angle{$angle}.jpg";
    }
}

try {
    // Determine if editing existing product or adding new one
    $product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    $product = [];
    $existing_sizes = [];
    $product_images = [];   
    
    if ($product_id > 0) {
        // Fetch existing product details including group name and main image
        $query = "SELECT p.*,
                     pg.name as group_name,
                     pi.image_path
              FROM products p
              LEFT JOIN product_groups pg ON p.product_group_id = pg.id
              LEFT JOIN product_images pi ON p.id = pi.product_id
              WHERE p.id = ? AND (pi.angle = 'main' OR pi.angle IS NULL)
              GROUP BY p.id";

        $stmt = $pdo->prepare($query);
        $stmt->execute([$product_id]);
        $product = $stmt->fetch();

        // Get current sizes and stock levels
        $sizes_query = "SELECT size, stock FROM product_sizes WHERE product_id = ?";
        $sizes_stmt = $pdo->prepare($sizes_query);
        $sizes_stmt->execute([$product_id]);
        $existing_sizes = $sizes_stmt->fetchAll(PDO::FETCH_KEY_PAIR);

        // Get all angle images
        $images_query = "SELECT * FROM product_images WHERE product_id = ? ORDER BY angle";
        $images_stmt = $pdo->prepare($images_query);
        $images_stmt->execute([$product_id]);
        $product_images = $images_stmt->fetchAll();
    }
    
    // Handle form submission for create/update
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $pdo->beginTransaction();
        
        try {
            // Get form data
            $product_name = trim($_POST['product_name']);
            $color = trim($_POST['color']);
            $gender = $_POST['gender'];
            $price = $_POST['price'];
            $description = $_POST['description'];
            $product_group_id = $_POST['product_group_id'];
            
            // Update existing or insert new product
            if ($product_id) {
                $stmt = $pdo->prepare("UPDATE products SET product_name=?, color=?, gender=?, price=?, description=?, product_group_id=? WHERE id=?");
                $stmt->execute([$product_name, $color, $gender, $price, $description, $product_group_id, $product_id]);
            } else {
                $stmt = $pdo->prepare("INSERT INTO products (product_name, color, gender, price, description, product_group_id) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$product_name, $color, $gender, $price, $description, $product_group_id]);
                $product_id = $pdo->lastInsertId();
            }
            
            // Handle main product image upload
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                // Security check - only allow specific image types
                $allowed_types = ['image/jpeg', 'image/png'];
                if (!in_array($_FILES['image']['type'], $allowed_types)) {
                    throw new Exception("Invalid file type. Only JPG and PNG are allowed.");
                }
                
                // Generate paths and create upload directory if needed
                $image_path = generateImagePath($product_name, $color, $gender);
                $upload_dir = dirname(__DIR__) . '/' . dirname($image_path);
                
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }
                
                // Move uploaded file and update database
                $full_path = dirname(__DIR__) . '/' . $image_path;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $full_path)) {
                    // Check if main image exists and update/insert accordingly
                    $check_stmt = $pdo->prepare("SELECT id FROM product_images WHERE product_id = ? AND angle = 'main'");
                    $check_stmt->execute([$product_id]);
                    
                    if ($check_stmt->fetch()) {
                        $stmt = $pdo->prepare("UPDATE product_images SET image_path = ? WHERE product_id = ? AND angle = 'main'");
                        $stmt->execute([$image_path, $product_id]);
                    } else {
                        $stmt = $pdo->prepare("INSERT INTO product_images (product_id, image_path, angle) VALUES (?, ?, 'main')");
                        $stmt->execute([$product_id, $image_path]);
                    }
                }
                
                // Handle additional angle images
                if (isset($_FILES['angle_images'])) {
                    foreach ($_FILES['angle_images']['tmp_name'] as $key => $tmp_name) {
                        if ($_FILES['angle_images']['error'][$key] === UPLOAD_ERR_OK) {
                            $angle = $key + 1;
                            $angle_path = generateImagePath($product_name, $color, $gender, $angle);
                            $full_angle_path = dirname(__DIR__) . '/' . $angle_path;
                            
                            if (move_uploaded_file($tmp_name, $full_angle_path)) {
                                $stmt = $pdo->prepare(" 
                                    INSERT INTO product_images (product_id, image_path, angle)  
                                    VALUES (?, ?, ?)
                                ");
                                $stmt->execute([$product_id, $angle_path, (string)$angle]);
                            }
                        }
                    }
                }
            }
            
            // Update sizes and stock levels
            if (isset($_POST['sizes'])) {
                // Remove old sizes first
                $delete_stmt = $pdo->prepare("DELETE FROM product_sizes WHERE product_id = ?");
                $delete_stmt->execute([$product_id]);
                
                // Add new sizes and stock levels
                foreach ($_POST['sizes'] as $size) {
                    $stock = $_POST['stock'][$size] ?? 0;
                    $stmt = $pdo->prepare("INSERT INTO product_sizes (product_id, size, stock) VALUES (?, ?, ?)");
                    $stmt->execute([$product_id, $size, $stock]);
                }
            }
            
            // Commit transaction and redirect
            $pdo->commit();
            $_SESSION['success_message'] = "Product " . ($product_id ? "updated" : "created") . " successfully!";
            header("Location: index.php");
            exit;
            
        } catch (Exception $e) {
            // Rollback on error
            $pdo->rollBack();
            $_SESSION['error_message'] = "Error saving product: " . $e->getMessage();
        }
    }
    
} catch (PDOException $e) {
    $_SESSION['error_message'] = "Database error occurred. Please try again.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $product_id ? 'Edit' : 'Add' ?> Product - Shoesify Admin</title> 
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="../assets/css/edit.css">
    <style>
        /* Grid layout for size selection */
        .size-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 15px;
            margin-top: 10px;
        }

        /* Individual size selection box styling */
        .size-item {
            display: flex;
            flex-direction: column;
            gap: 5px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            background: #f9f9f9;
        }

        .size-item label {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .size-item input[type="number"] {
            width: 80px;
            padding: 5px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .size-item input[type="checkbox"] {
            margin: 0;
        }

        /* Image preview and gallery styling */
        .image-preview {
            max-width: 200px;
            margin: 10px 0;
            display: none;
        }

        .existing-images {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }

        .angle-image {
            position: relative;
            border: 1px solid #ddd;
            padding: 5px;
            border-radius: 4px;
        }

        .angle-image img {
            width: 100%;
            height: auto;
            border-radius: 2px;
        }

        .angle-image span {
            display: block;
            text-align: center;
            margin-top: 5px;
            font-size: 0.9em;
            color: #666;
        }
        
        /* Alert message styling */
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
            transition: opacity 0.5s;
        }
        
        .alert-success {
            background-color: #d4edda;
            border-color: #c3e6cb;
            color: #155724;
        }
        
        .alert-danger {
            background-color: #f8d7da;
            border-color: #f5c6cb;
            color: #721c24;
        }
    </style>
</head>
<body>
    <?php include '../include/admin_header.php'; ?>

    <div class="admin-container">
        <h1>
            <i class="fas fa-<?= $product_id ? 'edit' : 'plus' ?>"></i>
            <?= $product_id ? 'Edit' : 'Add' ?> Product
        </h1>

        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success">
                <?= htmlspecialchars($_SESSION['success_message']) ?>
                <?php unset($_SESSION['success_message']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($_SESSION['error_message']) ?>
                <?php unset($_SESSION['error_message']); ?>
            </div>
        <?php endif; ?>

        <div class="form-container">
            <form action="" method="POST" enctype="multipart/form-data" id="productForm">
                <?php if ($product_id): ?>
                    <input type="hidden" name="id" value="<?= $product_id ?>">
                <?php endif; ?>

                <div class="form-group">
                    <label>Product Name</label>
                    <input type="text" name="product_name" required 
                           value="<?= htmlspecialchars($product['product_name'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label>Product Group</label>
                    <select name="product_group_id" required>
                        <?php
                        $groups = $pdo->query("SELECT * FROM product_groups ORDER BY name")->fetchAll();
                        foreach ($groups as $group) {
                            $selected = ($product['product_group_id'] ?? '') == $group['id'] ? 'selected' : '';
                            echo "<option value='{$group['id']}' {$selected}>{$group['name']}</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Color</label>
                    <input type="text" name="color" required
                           value="<?= htmlspecialchars($product['color'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label>Gender</label>
                    <select name="gender" required>
                        <?php
                        $genders = ['Men', 'Women', 'Unisex'];
                        foreach ($genders as $gender) {
                            $selected = ($product['gender'] ?? '') == $gender ? 'selected' : '';
                            echo "<option value='$gender' $selected>$gender</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Price ($)</label>
                    <input type="number" name="price" step="0.01" required
                           value="<?= $product['price'] ?? '' ?>">
                </div>

                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
                </div>

                <div class="form-group">
                    <label>Sizes and Stock</label>
                    <div class="size-grid">
                        <?php
                        $sizes = ($product['gender'] ?? 'Men') === 'Men' ? range(40, 46) : range(38, 44);
                        
                        foreach ($sizes as $size):
                            $current_stock = $existing_sizes[$size] ?? 10;
                        ?>
                            <div class="size-item">
                                <label>
                                    <input type="checkbox" name="sizes[]" value="<?= $size ?>"
                                           <?= isset($existing_sizes[$size]) || !$product_id ? 'checked' : '' ?>>
                                    Size <?= $size ?>
                                </label>
                                <input type="number" name="stock[<?= $size ?>]" 
                                       value="<?= $current_stock ?>"
                                       min="0" placeholder="Stock">
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="form-group">
                    <label>Main Image</label>
                    <?php if (isset($product['image_path'])): ?>
                        <div>
                            <img src="../<?= htmlspecialchars($product['image_path']) ?>" 
                                 alt="Current image" class="product-image">
                        </div>
                    <?php endif; ?>
                    <input type="file" name="image" id="imageInput" accept="image/*" <?= $product_id ? '' : 'required' ?>>
                    <img id="imagePreview" class="image-preview" alt="Image preview">
                    
                    <label>Additional Angle Images (optional)</label>
                    <input type="file" name="angle_images[]" multiple accept="image/*">
                    
                    <?php if (!empty($product_images)): ?>
                        <div class="existing-images">
                            <?php foreach ($product_images as $image): ?>
                                <?php if ($image['angle'] !== 'main'): ?>
                                    <div class="angle-image">
                                        <img src="../<?= htmlspecialchars($image['image_path']) ?>" 
                                             alt="Angle <?= htmlspecialchars($image['angle']) ?>">
                                        <span>Angle <?= htmlspecialchars($image['angle']) ?></span>
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <button type="submit" class="admin-btn">
                        <i class="fas fa-save"></i>
                        <?= $product_id ? 'Update' : 'Save' ?> Product
                    </button>
                    <a href="index.php" class="admin-btn">
                        <i class="fas fa-times"></i>
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
    // Update size options when gender changes
    document.querySelector('select[name="gender"]').addEventListener('change', function() {
        const sizeGrid = document.querySelector('.size-grid');
        const gender = this.value;
        
        sizeGrid.innerHTML = '';
        
        const sizes = gender === 'Men' ? Array.from({length: 7}, (_, i) => i + 40) 
                                     : Array.from({length: 7}, (_, i) => i + 38);
        
        sizes.forEach(size => {
            const div = document.createElement('div');
            div.className = 'size-item';
            div.innerHTML = `
                <label>
                    <input type="checkbox" name="sizes[]" value="${size}" checked>
                    Size ${size}
                </label>
                <input type="number" name="stock[${size}]" 
                       value="10" min="0" placeholder="Stock">
            `;
            sizeGrid.appendChild(div);
        });

        updateImagePathPreview();
    });

    // Generate standardized image path based on form inputs
    function generateImagePath() {
        const productName = document.querySelector('input[name="product_name"]').value;
        const color = document.querySelector('input[name="color"]').value;
        const gender = document.querySelector('select[name="gender"]').value;
        
        if (!productName || !color || !gender) return '';
        
        const formattedProductName = productName.toLowerCase().replace(/\s+/g, '_');
        const formattedColor = color.toLowerCase();
        const genderPath = gender.toLowerCase() === 'men' ? 'men' : 'female';
        
        return `assets/img/${genderPath}/${formattedProductName}-${formattedColor}.jpg`;
    }

    // Show preview of where image will be saved
    function updateImagePathPreview() {
        const imagePath = generateImagePath();
        
        let pathPreview = document.getElementById('imagePathPreview');
        if (!pathPreview) {
            pathPreview = document.createElement('div');
            pathPreview.id = 'imagePathPreview';
            pathPreview.style.marginTop = '10px';
            pathPreview.style.fontSize = '0.9em';
            pathPreview.style.color = '#666';
            document.querySelector('.form-group:has(#imageInput)').appendChild(pathPreview);
        }
        
        if (imagePath) {
            pathPreview.textContent = `Image will be saved as: ${imagePath}`;
        } else {
            pathPreview.textContent = '';
        }
    }

    // Update image path preview when relevant fields change
    document.querySelector('input[name="product_name"]').addEventListener('input', updateImagePathPreview);
    document.querySelector('input[name="color"]').addEventListener('input', updateImagePathPreview);
    document.querySelector('select[name="gender"]').addEventListener('change', updateImagePathPreview);

    // Show preview of selected image
    document.getElementById('imageInput').addEventListener('change', function(e) {
        const preview = document.getElementById('imagePreview');
        const file = e.target.files[0];
        
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            }
            reader.readAsDataURL(file);
        }
    });

    // Form validation and image path handling
    document.getElementById('productForm').addEventListener('submit', function(e) {
        const imageInput = document.getElementById('imageInput');
        if (!<?= $product_id ?> && !imageInput.files[0]) {
            e.preventDefault();
            alert('Please select an image for the product');
        }
        
        const imagePath = generateImagePath();
        if (imagePath) {
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'generated_image_path';
            hiddenInput.value = imagePath;
            this.appendChild(hiddenInput);
        }
    });

    // Auto-hide alerts after 5 seconds
    document.addEventListener('DOMContentLoaded', function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            setTimeout(function() {
                alert.style.opacity = '0';
                alert.style.transition = 'opacity 0.5s';
                setTimeout(function() {
                    alert.style.display = 'none';
                }, 500);
            }, 5000);
        });
    });
    </script>
</body>
</html>