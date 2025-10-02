<?php
// I need my database connection to work with the admins table
require_once '../include/db_connect.php';

// Here I store the default admin details in an array
// This makes it easy to change values in one place if needed
$admin = [
    'username' => 'admin',
    'password' => 'benjamin', // Plain text password that will be hashed
    'email' => 'admin@shoesify.com',
    'name' => 'Admin User'
];

try {
    // I never store plain text passwords in my database
    // password_hash() creates a secure one-way hash that can't be reversed
    $hashed_password = password_hash($admin['password'], PASSWORD_DEFAULT);
    
    // First I check if this admin username already exists
    // Using prepared statements to prevent SQL injection
    $stmt = $pdo->prepare("SELECT id FROM admins WHERE username = ?");
    $stmt->execute([$admin['username']]);
    
    if ($stmt->fetch()) {
        // If admin exists, I just update their password
        // This is useful if I need to reset an admin's password
        $stmt = $pdo->prepare("UPDATE admins SET password = ? WHERE username = ?");
        $stmt->execute([$hashed_password, $admin['username']]);
        echo "Admin password updated successfully!";
    } else {
        // If admin doesn't exist, I create a new admin account
        // The ? placeholders are filled safely by PDO
        $stmt = $pdo->prepare("INSERT INTO admins (username, password, email, name) 
                             VALUES (?, ?, ?, ?)");
        $stmt->execute([
            $admin['username'],
            $hashed_password,
            $admin['email'],
            $admin['name']
        ]);
        echo "Admin user created successfully!";
    }
    
    // I display the hash just to verify it worked
    // In production, I wouldn't show this
    echo "<br>Hashed password: " . $hashed_password;
    
} catch (PDOException $e) {
    // If anything goes wrong with the database, I show the error
    echo "Error: " . $e->getMessage();
}
?>