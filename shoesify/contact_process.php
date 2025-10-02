<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/include/db_connect.php';

if (!isset($pdo)) {
    header("Location: contact.php?status=error&message=" . urlencode("Database connection not established"));
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        // Validate required fields
        $required_fields = ['name', 'email', 'subject', 'message'];
        $missing_fields = [];
        
        foreach ($required_fields as $field) {
            if (empty($_POST[$field])) {
                $missing_fields[] = $field;
            }
        }
        
        if (!empty($missing_fields)) {
            throw new Exception("All fields are required");
        }

        // Validate email
        if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Invalid email format");
        }

        // Validate message length
        if (strlen($_POST['message']) < 10) {
            throw new Exception("Message must be at least 10 characters long");
        }

        // Begin transaction
        $pdo->beginTransaction();

        $stmt = $pdo->prepare("
            INSERT INTO contact_messages 
                (name, email, subject, message, submitted_at) 
            VALUES 
                (:name, :email, :subject, :message, NOW())
        ");

        $stmt->execute([
            ':name' => trim($_POST['name']),
            ':email' => trim($_POST['email']),
            ':subject' => trim($_POST['subject']),
            ':message' => trim($_POST['message'])
        ]);

        $pdo->commit();

        // Optional: Send email notification
        $to = "admin@shoesify.com";
        $subject = "New Contact Form Submission";
        $message = "Name: {$_POST['name']}\n";
        $message .= "Email: {$_POST['email']}\n";
        $message .= "Subject: {$_POST['subject']}\n";
        $message .= "Message: {$_POST['message']}";
        
        @mail($to, $subject, $message);

        header("Location: contact.php?status=success");
        exit();

    } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log("Database error: " . $e->getMessage());
        header("Location: contact.php?status=error&message=" . urlencode("We're having technical difficulties. Please try again later."));
        exit();
        
    } catch (Exception $e) {
        error_log("Form error: " . $e->getMessage());
        header("Location: contact.php?status=error&message=" . urlencode($e->getMessage()));
        exit();
    }
} else {
    header("Location: contact.php");
    exit();
}
?>