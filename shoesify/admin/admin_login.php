<?php
// I need to start a session to keep track of who's logged in
session_start();
// This gets my database connection so I can check login details
require_once '../include/db_connect.php';

// I show a nice message when someone logs out successfully
// The message comes from the logout.php page through the URL
$logout_message = '';
if (isset($_GET['logout']) && $_GET['logout'] === 'success') {
    $logout_message = "You have been successfully logged out.";
}

// If someone's already logged in (their admin ID is in the session)
// I'll just send them straight to the dashboard - no need to login again!
if (isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit();
}

// This is where I handle when someone tries to log in
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get what they typed in the login form
    // The ?? '' means if username isn't set, use an empty string instead
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    // Make sure they actually typed something!
    if (empty($username) || empty($password)) {
        $error = "Please enter both username and password";
    } else {
        try {
            // Look up this username in my database
            // I use prepared statements (the ? mark) to prevent SQL injection - keeping things secure!
            $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
            $stmt->execute([$username]);
            $admin = $stmt->fetch();
            
            // Check if we found the admin AND their password matches
            // password_verify is a secure way to check passwords
            if ($admin && password_verify($password, $admin['password'])) {
                // Woohoo! They logged in successfully
                // Save their info in the session so we remember they're logged in
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_name'] = $admin['name'];
                
                // I like to keep track of when admins log in for security
                // This helps me see if someone's trying to break in
                $stmt = $pdo->prepare("INSERT INTO admin_logs (admin_id, action, ip_address) VALUES (?, 'login', ?)");
                $stmt->execute([$admin['id'], $_SERVER['REMOTE_ADDR']]);
                
                // Now I can send them to the admin dashboard
                header('Location: index.php');
                exit();
            } else {
                // Oops! Wrong username or password
                $error = "Invalid username or password";
            }
        } catch (PDOException $e) {
            // Something went wrong with the database
            // I don't show the actual error to users for security
            $error = "Login failed. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Shoesify</title>
    <link rel="stylesheet" href="../assets/css/admin_login.css">
    <style>
        /* I made this login form look nice and modern */
        /* The container keeps everything centered and neat */
        .admin-login-container {
            max-width: 400px;
            margin: 50px auto;
            padding: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }

        /* Each form field gets some breathing room */
        .form-group {
            margin-bottom: 20px;
        }

        /* Make the labels easy to read */
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
        }

        /* Style the input boxes to look clean */
        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }

        /* Add a nice green highlight when someone clicks an input */
        .form-group input:focus {
            border-color: #4CAF50;
            outline: none;
            box-shadow: 0 0 5px rgba(76,175,80,0.2);
        }

        /* Make the login button stand out with our brand color */
        .login-btn {
            width: 100%;
            padding: 12px;
            background: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        /* Darken the button a bit when hovering */
        .login-btn:hover {
            background: #45a049;
        }

        /* Style success messages in a calming green */
        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
        }

        /* Style error messages in a gentle red */
        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
        }

        /* Style the "back to site" link */
        .back-to-site {
            text-align: center;
            margin-top: 20px;
        }

        .back-to-site a {
            color: #666;
            text-decoration: none;
        }

        .back-to-site a:hover {
            color: #4CAF50;
        }

        /* Center the heading and give it some space */
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }
    </style>
</head>
<body>
    <div class="admin-login-container">
        <h1>Admin Login</h1>

        <!-- Show a nice message if they just logged out -->
        <?php if ($logout_message): ?>
            <div class="success-message">
                <?= htmlspecialchars($logout_message) ?>
            </div>
        <?php endif; ?>
        
        <!-- Show an error if something went wrong -->
        <?php if (isset($error)): ?>
            <div class="error-message">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <!-- Here's my login form - nice and simple! -->
        <form method="POST" action="">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required 
                       value="<?= htmlspecialchars($username ?? '') ?>"
                       autocomplete="username">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required
                       autocomplete="current-password">
            </div>

            <button type="submit" class="login-btn">Login</button>
        </form>

        <!-- Link back to the main site -->
        <div class="back-to-site">
            <a href="../index.php">← Back to Main Site</a>
        </div>
    </div>
</body>
</html>