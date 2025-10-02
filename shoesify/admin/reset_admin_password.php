<?php
require_once '../include/db_connect.php';

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    // First, let's see what's in the database
    $check = $pdo->query("SELECT * FROM admins WHERE username = 'admin'")->fetch();
    echo "Current admin record:<br>";
    print_r($check);
    echo "<br><br>";

    // Now let's update with a new hashed password
    $username = 'admin';
    $password = 'benjamin';
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Update the password
    $stmt = $pdo->prepare("UPDATE admins SET password = ? WHERE username = ?");
    $stmt->execute([$hashed_password, $username]);

    // Verify the update
    $verify = $pdo->query("SELECT * FROM admins WHERE username = 'admin'")->fetch();
    echo "Updated admin record:<br>";
    print_r($verify);
    echo "<br><br>";

    // Test the password verification
    if (password_verify('benjamin', $verify['password'])) {
        echo "Password verification test: SUCCESS";
    } else {
        echo "Password verification test: FAILED";
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>