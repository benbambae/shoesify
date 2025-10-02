<?php
// I start my session and connect to the database for this sales dashboard
session_start();
require_once '../include/db_connect.php';

try {
    // I get overall sales statistics from completed orders only
    // Why did I exclude pending/cancelled orders from stats?
    // To show actual revenue, not potential revenue
    $stats_query = "SELECT 
        COUNT(DISTINCT o.id) as total_orders,
        SUM(o.total_amount) as total_revenue, 
        COUNT(DISTINCT o.user_id) as unique_customers,
        AVG(o.total_amount) as average_order_value
    FROM orders o
    WHERE o.status IN ('Order Confirmed', 'Shipped', 'Delivered')";
    
    $stats = $pdo->query($stats_query)->fetch();

    // I fetch the 10 most recent orders to show latest activity
    // Why use LEFT JOIN instead of INNER JOIN?
    // To show orders even if they don't have items yet
    $orders_query = "SELECT o.*, 
        u.username,
        COUNT(oi.id) as items_count
    FROM orders o
    LEFT JOIN users u ON o.user_id = u.id
    LEFT JOIN order_items oi ON o.id = oi.order_id
    GROUP BY o.id
    ORDER BY o.order_date DESC
    LIMIT 10";
    
    $recent_orders = $pdo->query($orders_query)->fetchAll();

    // I get the top selling products sorted by quantity and revenue
    // Why do I GROUP BY product id?
    // To combine all orders of the same product
    $top_products_query = "SELECT 
        p.product_name,
        p.color,
        COUNT(oi.id) as times_ordered,
        SUM(oi.quantity) as total_quantity,
        SUM(oi.quantity * oi.price) as total_revenue
    FROM products p
    JOIN order_items oi ON p.id = oi.product_id
    JOIN orders o ON oi.order_id = o.id
    WHERE o.status IN ('Order Confirmed', 'Shipped', 'Delivered')
    GROUP BY p.id
    ORDER BY total_quantity DESC, total_revenue DESC
    LIMIT 10";
    
    $top_products = $pdo->query($top_products_query)->fetchAll();

} catch (Exception $e) {
    // I log any errors but show a user-friendly message
    error_log("Sales dashboard error: " . $e->getMessage());
    $error = "Error loading sales data.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sales Dashboard - Shoesify Admin</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <style>
        /* I use CSS Grid for responsive layout of stat cards */
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        /* I style my stat cards to be visually appealing */
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }

        /* I make the numbers stand out in my stat cards */
        .stat-card .value {
            font-size: 2em;
            font-weight: bold;
            color: #2c3e50;
            margin: 10px 0;
        }

        /* I style the labels to be subtle */
        .stat-card .label {
            color: #7f8c8d;
            font-size: 0.9em;
        }

        /* I use icons to make the stats more visually appealing */
        .stat-card i {
            font-size: 2em;
            color: #3498db;
            margin-bottom: 10px;
        }

        /* I style my sections consistently */
        .orders-section, .products-section {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }

        /* I create a flexible header for my sections */
        .section-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f0f0;
        }

        /* I style my status badges to be color-coded */
        .status-badge {
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 0.8em;
            font-weight: bold;
        }

        /* I use different colors for different order statuses */
        .status-pending { background: #fff3cd; color: #856404; }
        .status-confirmed { background: #d4edda; color: #155724; }
        .status-shipped { background: #cce5ff; color: #004085; }
        .status-delivered { background: #d1e7dd; color: #0f5132; }
        .status-cancelled { background: #f8d7da; color: #721c24; }

        /* I style my tables consistently */
        .top-products-table {
            width: 100%;
            border-collapse: collapse;
        }

        .top-products-table th,
        .top-products-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #f0f0f0;
        }

        .top-products-table th {
            background: #f8f9fa;
            font-weight: 600;
        }

        .recent-orders-table {
            width: 100%;
            border-collapse: collapse;
        }

        .recent-orders-table th,
        .recent-orders-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #f0f0f0;
        }

        /* I add hover effect to make tables more interactive */
        .recent-orders-table tr:hover {
            background: #f8f9fa;
        }

        /* I style my buttons consistently */
        .view-all-btn {
            display: inline-block;
            padding: 8px 15px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 0.9em;
        }

        .view-all-btn:hover {
            background: #2980b9;
        }
    </style>
</head>
<body>
    <?php include '../include/admin_header.php'; ?>

    <div class="admin-container">
        <h1><i class="fas fa-chart-line"></i> Sales Dashboard</h1>

        <!-- I display my key statistics in a grid -->
        <div class="dashboard-grid">
            <div class="stat-card">
                <i class="fas fa-shopping-cart"></i>
                <div class="value"><?= number_format($stats['total_orders']) ?></div>
                <div class="label">Total Orders</div>
            </div>
            <div class="stat-card">
                <i class="fas fa-dollar-sign"></i>
                <div class="value">$<?= number_format($stats['total_revenue'], 2) ?></div>
                <div class="label">Total Revenue</div>
            </div>
            <div class="stat-card">
                <i class="fas fa-users"></i>
                <div class="value"><?= number_format($stats['unique_customers']) ?></div>
                <div class="label">Unique Customers</div>
            </div>
            <div class="stat-card">
                <i class="fas fa-receipt"></i>
                <div class="value">$<?= number_format($stats['average_order_value'], 2) ?></div>
                <div class="label">Average Order Value</div>
            </div>
        </div>

        <!-- I show recent orders for quick access -->
        <div class="orders-section">
            <div class="section-title">
                <h2><i class="fas fa-clock"></i> Recent Orders</h2>
                <a href="orders.php" class="view-all-btn">View All Orders</a>
            </div>
            <table class="recent-orders-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recent_orders as $order): ?>
                    <tr>
                        <td>#<?= $order['id'] ?></td>
                        <td><?= htmlspecialchars($order['username']) ?></td>
                        <td><?= $order['items_count'] ?> items</td>
                        <td>$<?= number_format($order['total_amount'], 2) ?></td>
                        <td>
                            <span class="status-badge status-<?= strtolower(str_replace(' ', '-', $order['status'])) ?>">
                                <?= $order['status'] ?>
                            </span>
                        </td>
                        <td><?= date('M d, Y', strtotime($order['order_date'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- I display top selling products for business insights -->
        <div class="products-section">
            <div class="section-title">
                <h2><i class="fas fa-star"></i> Top Selling Products</h2>
                <a href="index.php" class="view-all-btn">View All Products</a>
            </div>
            <table class="top-products-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Times Ordered</th>
                        <th>Total Quantity</th>
                        <th>Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($top_products as $product): ?>
                    <tr>
                        <td>
                            <?= htmlspecialchars($product['product_name']) ?>
                            (<?= htmlspecialchars($product['color']) ?>)
                        </td>
                        <td><?= $product['times_ordered'] ?></td>
                        <td><?= $product['total_quantity'] ?></td>
                        <td>$<?= number_format($product['total_revenue'], 2) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        // I'll add interactive features here later
    </script>
</body>
</html>