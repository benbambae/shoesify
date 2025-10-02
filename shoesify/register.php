<?php
require_once 'include/header.php';
require_once 'include/db_connect.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = [];
    $success = false;
    
    // Validate inputs
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $email = trim($_POST['email'] ?? '');

    // Validation rules with regex
    if (empty($username) || !preg_match('/^[a-zA-Z0-9_]{3,50}$/', $username)) {
        $errors[] = "Username must be 3-50 characters and can only contain letters, numbers and underscore";
    }

    if (empty($password) || !preg_match('/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{8,}$/', $password)) {
        $errors[] = "Password must be at least 8 characters long and contain at least one letter and one number";
    }

    if (empty($email) || !preg_match('/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/', $email)) {
        $errors[] = "Please enter a valid email address";
    }

    // If no errors, insert into database
    if (empty($errors)) {
        try {
            // Check if username or email already exists
            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
            $stmt->execute([$username, $email]);
            
            if ($stmt->rowCount() > 0) {
                $errors[] = "Username or email already exists";
            } else {
                // Hash password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                $stmt = $pdo->prepare("
                    INSERT INTO users (username, email, password, created_at)
                    VALUES (?, ?, ?, NOW())
                ");
                
                $stmt->execute([$username, $email, $hashed_password]);
                $success = true;
            }
        } catch (PDOException $e) {
            $errors[] = "An error occurred. Please try again later.";
        }
    }
}
?>

<style>
.registration-container {
    max-width: 500px;
    margin: 4rem auto;
    padding: 3rem;
    background: #ffffff;
    border-radius: 15px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    animation: fadeIn 0.6s ease-out;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
}

.registration-container h1 {
    text-align: center;
    color: #2c3e50;
    margin-bottom: 2.5rem;
    font-size: 2.2rem;
    font-weight: 700;
}

.form-group {
    margin-bottom: 2rem;
    position: relative;
}

.form-group label {
    display: block;
    margin-bottom: 0.75rem;
    font-weight: 600;
    color: #2c3e50;
    font-size: 0.95rem;
    letter-spacing: 0.5px;
    transition: color 0.3s ease;
}

.form-control {
    width: 100%;
    padding: 1rem 1.2rem;
    border: 2px solid #e9ecef;
    border-radius: 10px;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: #f8f9fa;
}

.form-control:focus {
    border-color: #4CAF50;
    box-shadow: 0 0 0 4px rgba(76, 175, 80, 0.1);
    outline: none;
    background: #ffffff;
}

.form-group:focus-within label {
    color: #4CAF50;
}

.error {
    background-color: #fff3f3;
    border-left: 4px solid #dc3545;
    border-radius: 10px;
    padding: 1.25rem;
    margin: 1.5rem 0;
    box-shadow: 0 4px 15px rgba(220, 53, 69, 0.1);
    animation: slideIn 0.4s ease-out;
}

.error p {
    color: #dc3545;
    margin: 8px 0;
    font-size: 0.95rem;
    display: flex;
    align-items: center;
    line-height: 1.5;
}

.error p:before {
    content: "⚠️";
    margin-right: 12px;
    font-size: 1.2rem;
}

.success-modal {
    display: none;
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: white;
    padding: 3.5rem;
    border-radius: 20px;
    box-shadow: 0 20px 50px rgba(0,0,0,0.2);
    text-align: center;
    z-index: 1000;
    min-width: 360px;
    animation: modalSlideIn 0.5s ease-out;
}

@keyframes modalSlideIn {
    from { transform: translate(-50%, -60%); opacity: 0; }
    to { transform: translate(-50%, -50%); opacity: 1; }
}

.success-modal h2 {
    color: #28a745;
    margin-bottom: 1.5rem;
    font-size: 1.85rem;
    font-weight: 700;
}

.success-modal p {
    margin-bottom: 1.5rem;
    color: #4a5568;
    line-height: 1.7;
    font-size: 1.1rem;
}

.modal-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.7);
    z-index: 999;
    backdrop-filter: blur(5px);
    animation: fadeIn 0.3s ease-out;
}

.register-btn {
    background: linear-gradient(135deg, #4CAF50, #45a049);
    color: white;
    padding: 1.2rem 2rem;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    font-size: 1.1rem;
    width: 100%;
    font-weight: 600;
    letter-spacing: 0.5px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(76, 175, 80, 0.2);
}

.register-btn:hover {
    background: linear-gradient(135deg, #45a049, #3d8b40);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(76, 175, 80, 0.3);
}

.register-btn:active {
    transform: translateY(0);
}

.login-link {
    text-align: center;
    margin-top: 2.5rem;
    color: #4a5568;
    font-size: 1rem;
}

.login-link a {
    color: #4CAF50;
    text-decoration: none;
    font-weight: 600;
    margin-left: 5px;
    transition: all 0.3s ease;
    border-bottom: 2px solid transparent;
}

.login-link a:hover {
    color: #3d8b40;
    border-bottom: 2px solid #3d8b40;
}

.error-message {
    color: #dc3545;
    font-size: 0.9rem;
    margin-top: 0.5rem;
    display: block;
    padding-left: 0.5rem;
    opacity: 0;
    transition: all 0.3s ease;
}

.form-control.invalid {
    border-color: #dc3545;
    background-color: #fff8f8;
}

.form-control.invalid:focus {
    box-shadow: 0 0 0 4px rgba(220, 53, 69, 0.1);
}

@keyframes slideIn {
    from {
        transform: translateY(-10px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}
</style>

<div class="registration-container">
    <h1>Create Account</h1>

    <?php if (!empty($errors)): ?>
        <div class="error">
            <?php foreach($errors as $error): ?>
                <p><?php echo htmlspecialchars($error); ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form id="registrationForm" method="POST" action="">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" class="form-control" required
                   value="<?php echo htmlspecialchars($username ?? ''); ?>">
            <span class="error-message" id="username-error"></span>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" class="form-control" required
                   value="<?php echo htmlspecialchars($email ?? ''); ?>">
            <span class="error-message" id="email-error"></span>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" class="form-control" required>
            <span class="error-message" id="password-error"></span>
        </div>

        <button type="submit" class="register-btn">Create Account</button>
    </form>

    <div class="login-link">
        Already have an account? <a href="login.php">Login here</a>
    </div>
</div>

<div class="modal-overlay" id="overlay"></div>
<div class="success-modal" id="successModal">
    <h2>Registration Successful! 🎉</h2>
    <p>Your account has been created successfully.</p>
    <p>Redirecting to login page...</p>
</div>

<script>
function validateInput(input, regex, errorMessage, errorElement) {
    const value = input.value.trim();
    const isValid = regex.test(value);
    const errorSpan = document.getElementById(errorElement);
    
    if (!isValid) {
        errorSpan.innerHTML = `<i class="fas fa-exclamation-circle"></i> ${errorMessage}`;
        errorSpan.style.opacity = '0';
        errorSpan.style.transform = 'translateY(-10px)';
        input.classList.add('invalid');
        // Fade in animation
        setTimeout(() => {
            errorSpan.style.opacity = '1';
            errorSpan.style.transform = 'translateY(0)';
        }, 100);
    } else {
        errorSpan.style.opacity = '0';
        errorSpan.style.transform = 'translateY(-10px)';
        setTimeout(() => {
            errorSpan.textContent = '';
            input.classList.remove('invalid');
        }, 300);
    }
    return isValid;
}

// Real-time validation for username
document.getElementById('username').addEventListener('blur', function() {
    validateInput(
        this,
        /^[a-zA-Z0-9_]{3,50}$/,
        'Username must be 3-50 characters and can only contain letters, numbers and underscore',
        'username-error'
    );
});

// Real-time validation for email
document.getElementById('email').addEventListener('blur', function() {
    validateInput(
        this,
        /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/,
        'Please enter a valid email address',
        'email-error'
    );
});

// Real-time validation for password
document.getElementById('password').addEventListener('blur', function() {
    validateInput(
        this,
        /^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{8,}$/,
        'Password must be at least 8 characters long and contain at least one letter and one number',
        'password-error'
    );
});

document.getElementById('registrationForm').addEventListener('submit', function(e) {
    const usernameValid = validateInput(
        document.getElementById('username'),
        /^[a-zA-Z0-9_]{3,50}$/,
        'Username must be 3-50 characters and can only contain letters, numbers and underscore',
        'username-error'
    );

    const emailValid = validateInput(
        document.getElementById('email'),
        /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/,
        'Please enter a valid email address',
        'email-error'
    );

    const passwordValid = validateInput(
        document.getElementById('password'),
        /^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{8,}$/,
        'Password must be at least 8 characters long and contain at least one letter and one number',
        'password-error'
    );

    if (!usernameValid || !emailValid || !passwordValid) {
        e.preventDefault();
    }
});

<?php if ($success): ?>
    document.getElementById('overlay').style.display = 'block';
    document.getElementById('successModal').style.display = 'block';
    
    setTimeout(function() {
        window.location.href = 'login.php';
    }, 3000);
<?php endif; ?>
</script>

<?php require_once 'include/footer.php'; ?>
