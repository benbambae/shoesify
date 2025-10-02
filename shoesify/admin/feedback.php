<?php
// Start session for admin check
session_start();
// Get database connection
require_once '../include/db_connect.php';

try {
    // Get all feedback messages ordered by newest first
    $query = "SELECT * FROM contact_messages ORDER BY submitted_at DESC";
    $messages = $pdo->query($query)->fetchAll();
} catch (PDOException $e) {
    echo "Database Error: " . $e->getMessage();
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customer Feedback - Shoesify Admin</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <style>
        .message-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            padding: 20px;
        }
        
        .message-card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .message-header {
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
            margin-bottom: 10px;
        }
        
        .message-date {
            color: #666;
            font-size: 0.9em;
        }
        
        .message-content {
            color: #333;
            line-height: 1.5;
        }
        
        .message-subject {
            font-weight: bold;
            color: #2c3e50;
            margin: 10px 0;
        }
        
        .status-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 0.8em;
            margin-left: 10px;
        }
        
        .status-new { background: #e74c3c; color: white; }
        .status-read { background: #3498db; color: white; }
        .status-replied { background: #2ecc71; color: white; }
    </style>
</head>
<body>
    <?php include '../include/admin_header.php'; ?>

    <div class="admin-container">
        <h1>Customer Feedback Messages</h1>
        
        <div class="message-grid">
            <?php foreach ($messages as $message): ?>
                <div class="message-card">
                    <div class="message-header">
                        <strong>From:</strong> <?= htmlspecialchars($message['name']) ?>
                        <span class="status-badge status-<?= $message['status'] ?>">
                            <?= ucfirst($message['status']) ?>
                        </span>
                    </div>
                    
                    <div class="message-date">
                        <?= date('F j, Y g:i A', strtotime($message['submitted_at'])) ?>
                    </div>
                    
                    <div class="message-subject">
                        <?= htmlspecialchars($message['subject']) ?>
                    </div>
                    
                    <div class="message-content">
                        <?= nl2br(htmlspecialchars($message['message'])) ?>
                    </div>
                    
                    <div style="margin-top: 10px;">
                        <strong>Contact:</strong> 
                        <a href="mailto:<?= htmlspecialchars($message['email']) ?>">
                            <?= htmlspecialchars($message['email']) ?>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>
