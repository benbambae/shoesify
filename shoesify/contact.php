<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Shoesify</title>
    <link rel="stylesheet" href="assets/css/contact.css">
    <style>
        .error-message {
            color: #dc3545;
            font-size: 0.8rem;
            margin-top: 5px;
            display: none;
        }
        .form-group.error input,
        .form-group.error textarea {
            border-color: #dc3545;
        }
        .form-group.success input,
        .form-group.success textarea {
            border-color: #28a745;
        }
    </style>
</head>
<body>
    <?php include 'include/header.php'; ?>

    <div class="contact-container">
        <?php
        if (isset($_GET['status'])) {
            if ($_GET['status'] === 'success') {
                echo <<<HTML
                <div class="alert alert-success" id="successAlert">
                    <svg class="alert-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 22C6.477 22 2 17.523 2 12S6.477 2 12 2s10 4.477 10 10-4.477 10-10 10zm-.997-6l7.07-7.071-1.414-1.414-5.656 5.657-2.829-2.829-1.414 1.414L11.003 16z"/>
                    </svg>
                    <div class="alert-content">
                        <div class="alert-title">Message Sent Successfully!</div>
                        <div class="alert-message">Thank you for contacting us. We'll get back to you soon.</div>
                    </div>
                    <button class="alert-close" onclick="closeAlert('successAlert')">×</button>
                </div>
                HTML;
            } elseif ($_GET['status'] === 'error') {
                $error_message = isset($_GET['message']) ? htmlspecialchars(urldecode($_GET['message'])) : 'An unknown error occurred';
                
                // Convert technical errors to user-friendly messages
                $user_friendly_message = match($error_message) {
                    'Database connection not established' => 'We\'re having technical difficulties. Please try again later.',
                    'Invalid email format' => 'Please enter a valid email address.',
                    'All fields are required' => 'Please fill in all the required fields.',
                    'Failed to save contact message' => 'Unable to send your message. Please try again.',
                    'Message must be at least 10 characters long' => 'Your message is too short. Please provide more details (minimum 10 characters).',
                    'Name must be at least 2 characters long' => 'Please enter your full name (minimum 2 characters).',
                    'Subject must be at least 3 characters long' => 'Please enter a more specific subject (minimum 3 characters).',
                    'Invalid characters in name' => 'Please use only letters, spaces, and hyphens in your name.',
                    'Email address is too long' => 'Please use a shorter email address (maximum 100 characters).',
                    'Message is too long' => 'Your message exceeds the maximum length. Please shorten it.',
                    default => $error_message // Show the actual error message instead of generic one
                };
                
                echo <<<HTML
                <div class="alert alert-error" id="errorAlert">
                    <svg class="alert-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 22C6.477 22 2 17.523 2 12S6.477 2 12 2s10 4.477 10 10-4.477 10-10 10zm-1-7v2h2v-2h-2zm0-8v6h2V7h-2z"/>
                    </svg>
                    <div class="alert-content">
                        <div class="alert-title">Unable to Send Message</div>
                        <div class="alert-message">$user_friendly_message</div>
                    </div>
                    <button class="alert-close" onclick="closeAlert('errorAlert')">×</button>
                </div>
                HTML;
            }
        }
        ?>

        <div class="contact-header">
            <h1>Contact Us</h1>
            <p>We'd love to hear from you. Please fill out this form or use our contact information.</p>
        </div>

        <div class="contact-content">
            <div class="contact-info">
                <div class="info-item">
                    <h3>Visit Our Store</h3>
                    <p>123 Shoe Street<br>Fashion District<br>New York, NY 10001</p>
                </div>
                <div class="info-item">
                    <h3>Contact Information</h3>
                    <p>Email: info@shoesify.com<br>Phone: (555) 123-4567</p>
                </div>
                <div class="info-item">
                    <h3>Business Hours</h3>
                    <p>Monday - Friday: 9:00 AM - 8:00 PM<br>
                       Saturday: 10:00 AM - 6:00 PM<br>
                       Sunday: 11:00 AM - 5:00 PM</p>
                </div>
            </div>

            <div class="contact-form">
                <form action="contact_process.php" method="POST" id="contactForm" novalidate>
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" required>
                        <div class="error-message" id="nameError"></div>
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" required>
                        <div class="error-message" id="emailError"></div>
                    </div>
                    <div class="form-group">
                        <label for="subject">Subject</label>
                        <input type="text" id="subject" name="subject" required>
                        <div class="error-message" id="subjectError"></div>
                    </div>
                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea id="message" name="message" required></textarea>
                        <div class="error-message" id="messageError"></div>
                    </div>
                    <button type="submit" class="submit-btn">Send Message</button>
                </form>
            </div>
        </div>
    </div>

    <?php include 'include/footer.php'; ?>

    <script>
    function closeAlert(alertId) {
        const alert = document.getElementById(alertId);
        if (alert) {
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-20px)';
            setTimeout(() => alert.remove(), 300);
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            setTimeout(() => {
                if (alert && alert.parentNode) {
                    alert.style.opacity = '0';
                    alert.style.transform = 'translateY(-20px)';
                    setTimeout(() => alert.remove(), 300);
                }
            }, 5000);
        });

        const form = document.getElementById('contactForm');
        const formGroups = form.querySelectorAll('.form-group');

        const validators = {
            name: {
                regex: /^[a-zA-Z\s-]{2,50}$/,
                error: 'Name must be 2-50 characters long and contain only letters, spaces, and hyphens'
            },
            email: {
                regex: /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/,
                error: 'Please enter a valid email address'
            },
            subject: {
                regex: /^.{3,100}$/,
                error: 'Subject must be 3-100 characters long'
            },
            message: {
                regex: /^[\s\S]{10,1000}$/,
                error: 'Message must be 10-1000 characters long'
            }
        };

        formGroups.forEach(group => {
            const input = group.querySelector('input, textarea');
            const errorDiv = group.querySelector('.error-message');
            
            input.addEventListener('blur', () => {
                const validator = validators[input.name];
                if (!validator.regex.test(input.value)) {
                    group.classList.add('error');
                    group.classList.remove('success');
                    errorDiv.textContent = validator.error;
                    errorDiv.style.display = 'block';
                } else {
                    group.classList.remove('error');
                    group.classList.add('success');
                    errorDiv.style.display = 'none';
                }
            });
        });

        form.addEventListener('submit', (e) => {
            let hasError = false;
            formGroups.forEach(group => {
                const input = group.querySelector('input, textarea');
                const validator = validators[input.name];
                if (!validator.regex.test(input.value)) {
                    hasError = true;
                }
            });

            if (hasError) {
                e.preventDefault();
            }
        });
    });
    </script>
</body>
</html>