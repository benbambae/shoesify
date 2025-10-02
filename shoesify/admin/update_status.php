<?php
session_start();
require_once '../include/db_connect.php';

// Handle POST requests to update order status
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = $_POST['order_id'] ?? null;
    $new_status = $_POST['status'] ?? null;
    
    if ($order_id && $new_status) {
        try {
            $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
            $stmt->execute([$new_status, $order_id]);
            
            header('Location: update_status.php?order_id=' . $order_id . '&success=1');
            exit;
        } catch (Exception $e) {
            error_log("Status update error: " . $e->getMessage());
            header('Location: update_status.php?order_id=' . $order_id . '&error=1');
            exit;
        }
    } else {
        header('Location: update_status.php?order_id=' . $order_id . '&error=2');
        exit;
    }
}

// Get order ID from URL and validate it exists
$order_id = $_GET['order_id'] ?? null;

// Redirect to orders page if no order ID provided
if (!$order_id) {
    header('Location: orders.php');
    exit;
}

try {
    // Fetch order details
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
    $stmt->execute([$order_id]);
    $order = $stmt->fetch();

    // Redirect if order not found
    if (!$order) {
        header('Location: orders.php');
        exit;
    }
} catch (Exception $e) {
    error_log("Order fetch error: " . $e->getMessage());
    header('Location: orders.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Order Status - Shoesify Admin</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <style>
        .status-update-container {
            max-width: 600px;
            margin: 50px auto;
            padding: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .order-info {
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #f0f0f0;
        }

        .status-options {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }

        .status-option {
            padding: 15px;
            border: 2px solid #ddd;
            border-radius: 8px;
            cursor: pointer;
            text-align: center;
            transition: all 0.3s;
        }

        .status-option:hover {
            border-color: #3498db;
            background: #f8f9fa;
        }

        .status-option.selected {
            border-color: #3498db;
            background: #ebf5ff;
        }

        .status-option i {
            font-size: 1.5em;
            margin-bottom: 10px;
            color: #3498db;
        }

        .update-btn {
            display: block;
            width: 100%;
            padding: 15px;
            margin-top: 30px;
            background: #3498db;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1.1em;
            transition: background 0.3s;
        }

        .update-btn:hover {
            background: #2980b9;
        }

        .update-btn:disabled {
            background: #bdc3c7;
            cursor: not-allowed;
        }

        .alert {
            padding: 15px;
            margin: 20px 0;
            border-radius: 8px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
    <?php include '../include/admin_header.php'; ?>

    <div class="status-update-container">
        <h1>Update Order Status</h1>
        
        <div class="order-info">
            <h3>Order #<?php echo htmlspecialchars($order['id']); ?></h3>
            <p>Current Status: <span class="status-badge status-<?php echo strtolower(str_replace(' ', '-', $order['status'])); ?>"><?php echo htmlspecialchars($order['status']); ?></span></p>
        </div>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">Status updated successfully!</div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-error">
                <?php 
                    if ($_GET['error'] == 1) echo "Database error occurred";
                    if ($_GET['error'] == 2) echo "Missing required fields";
                ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="update_status.php">
            <input type="hidden" name="order_id" value="<?php echo htmlspecialchars($order_id); ?>">
            
            <div class="status-options">
                <?php
                $statuses = ['Pending', 'Order Confirmed', 'Shipped', 'Delivered', 'Cancelled'];
                foreach ($statuses as $status):
                ?>
                    <div class="status-option <?php if($order['status'] === $status) echo 'selected'; ?>" onclick="selectStatus(this, '<?php echo $status; ?>')">
                        <i class="fas fa-<?php 
                            echo match($status) {
                                'Pending' => 'clock',
                                'Order Confirmed' => 'check',
                                'Shipped' => 'shipping-fast',
                                'Delivered' => 'box-open',
                                'Cancelled' => 'ban',
                                default => 'circle'
                            };
                        ?>"></i>
                        <div><?php echo htmlspecialchars($status); ?></div>
                    </div>
                <?php endforeach; ?>
            </div>

            <input type="hidden" name="status" id="selectedStatus" value="<?php echo htmlspecialchars($order['status']); ?>">
            <button type="submit" id="updateBtn" class="update-btn">Update Status</button>
        </form>
    </div>

    <script>
        function selectStatus(element, status) {
            // Remove selected class from all options
            document.querySelectorAll('.status-option').forEach(opt => {
                opt.classList.remove('selected');
            });
            
            // Add selected class to clicked option
            element.classList.add('selected');
            
            // Update hidden input value
            document.getElementById('selectedStatus').value = status;
            
            // Enable submit button
            document.getElementById('updateBtn').disabled = false;
        }
    </script>
</body>
</html>
