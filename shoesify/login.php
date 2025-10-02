<?php
session_start(); // Start session at the beginning
require_once 'include/db_connect.php';
require_once 'include/header.php';

// If already logged in, redirect to home
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = [];
    
    // Validate inputs
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username)) {
        $errors[] = "Username is required";
    }

    if (empty($password)) {
        $errors[] = "Password is required";
    }

    // If no errors, attempt login
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
            $stmt->execute([$username]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                // Store user data in session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                
                // Redirect to home page (fixed path)
                header('Location: index.php');
                exit();
            } else {
                $errors[] = "Invalid username or password";
            }
        } catch (PDOException $e) {
            $errors[] = "An error occurred. Please try again later.";
        }
    }
}
?>

<style>
.login-container {
    max-width: 400px;
    margin: 4rem auto;
    padding: 2.5rem;
    background: white;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    animation: fadeIn 0.5s ease-out;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
}

.login-container h1 {
    text-align: center;
    color: #2c3e50;
    margin-bottom: 2rem;
    font-size: 2rem;
    font-weight: 600;
}

.form-group {
    margin-bottom: 1.8rem;
    position: relative;
}

.form-group label {
    display: block;
    margin-bottom: 0.7rem;
    font-weight: 500;
    color: #34495e;
    font-size: 0.95rem;
}

.form-control {
    width: 100%;
    padding: 0.9rem;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: #f8f9fa;
}

.form-control:focus {
    border-color: #4CAF50;
    box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.1);
    outline: none;
    background: white;
}

.error {
    background-color: #fff3f3;
    border-left: 4px solid #dc3545;
    border-radius: 8px;
    padding: 1rem;
    margin-bottom: 1.5rem;
    box-shadow: 0 2px 10px rgba(220, 53, 69, 0.1);
}

.error p {
    color: #dc3545;
    margin: 5px 0;
    font-size: 0.9rem;
    display: flex;
    align-items: center;
}

.error p:before {
    content: "⚠️";
    margin-right: 8px;
}

.validation-error {
    color: #dc3545;
    font-size: 0.8rem;
    margin-top: 0.5rem;
    display: none;
    padding-left: 0.5rem;
}

.login-btn {
    background: linear-gradient(45deg, #4CAF50, #45a049);
    color: white;
    padding: 1rem 2rem;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 1.1rem;
    width: 100%;
    font-weight: 600;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(76, 175, 80, 0.2);
}

.login-btn:hover {
    background: linear-gradient(45deg, #45a049, #3d8b40);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(76, 175, 80, 0.3);
}

.register-link {
    text-align: center;
    margin-top: 1.5rem;
}

.register-link p {
    color: #666;
    font-size: 0.95rem;
}

.register-link a {
    color: #purple;
    text-decoration: none;
    font-weight: 600;
    margin-left: 5px;
    transition: all 0.3s ease;
}

.register-link a:hover {
    color: #45a049;
    text-decoration: underline;
}

.form-control.invalid {
    border-color: #dc3545;
    background-color: #fff8f8;
}

.form-control.valid {
    border-color: #4CAF50;
    background-color: #f8fff8;
}
</style>

<div class="login-container">
    <h1>Welcome Back</h1>
    
    <?php if (!empty($errors)): ?>
        <div class="error">
            <?php foreach($errors as $error): ?>
                <p><?php echo htmlspecialchars($error); ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form id="loginForm" method="POST" action="">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" class="form-control" required
                   value="<?php echo htmlspecialchars($username ?? ''); ?>">
            <span class="validation-error" id="usernameError"></span>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" class="form-control" required>
            <span class="validation-error" id="passwordError"></span>
        </div>

        <button type="submit" class="login-btn">Sign In</button>
    </form>

    <div class="register-link">
        <p>Don't have an account? <a href="register.php">Register here</a></p>
    </div>
</div>

<script>
const validations = {
    username: {
        regex: /^[a-zA-Z0-9_]{4,20}$/,
        message: 'Username must be 4-20 characters and can only contain letters, numbers, and underscores'
    }
};

function validateField(field) {
    const value = field.value.trim();
    const fieldName = field.id;
    const errorElement = document.getElementById(`${fieldName}Error`);
    
    if (!value) {
        field.classList.add('invalid');
        field.classList.remove('valid');
        errorElement.style.display = 'block';
        errorElement.textContent = `${fieldName.charAt(0).toUpperCase() + fieldName.slice(1)} is required`;
        return false;
    }

    if (fieldName === 'username') {
        const validation = validations[fieldName];
        if (!validation.regex.test(value)) {
            field.classList.add('invalid');
            field.classList.remove('valid');
            errorElement.style.display = 'block';
            errorElement.textContent = validation.message;
            return false;
        }
    }

    field.classList.remove('invalid');
    field.classList.add('valid');
    errorElement.style.display = 'none';
    return true;
}

// Add blur event listeners to fields
document.getElementById('username').addEventListener('blur', function() {
    validateField(this);
});

document.getElementById('password').addEventListener('blur', function() {
    validateField(this);
});

document.getElementById('loginForm').addEventListener('submit', function(e) {
    const usernameValid = validateField(document.getElementById('username'));
    const passwordValid = validateField(document.getElementById('password'));

    if (!usernameValid || !passwordValid) {
        e.preventDefault();
    }
});
</script>
<?php require_once 'include/footer.php'; ?>
