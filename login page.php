<?php
session_start();

// If user is already logged in, redirect to home
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header("Location: home.php");
    exit();
}

// Get errors and form data from session for server-side errors
$server_errors = isset($_SESSION['errors']) ? $_SESSION['errors'] : [];
$form_data = isset($_SESSION['form_data']) ? $_SESSION['form_data'] : [];
$success_message = isset($_SESSION['success_message']) ? $_SESSION['success_message'] : '';

// Clear session messages
unset($_SESSION['errors']);
unset($_SESSION['form_data']);
unset($_SESSION['success_message']);

// Check if user is logged in (for navigation bar)
$is_logged_in = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
$username = $is_logged_in ? $_SESSION['username'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LOGIN PAGE</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .form-group {
            margin-bottom: 20px;
            position: relative;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        
        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        
        .form-group input.error {
            border-color: #dc3545;
        }
        
        .form-group input.success {
            border-color: #28a745;
        }
        
        .error-text {
            color: #dc3545;
            font-size: 12px;
            margin-top: 5px;
            display: none;
        }
        
        .error-text.show {
            display: block;
        }
        
        .server-error {
            background-color: #f8d7da;
            color: #721c24;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #f5c6cb;
            border-radius: 4px;
        }
        
        .success-message {
            background-color: #d4edda;
            color: #155724;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #c3e6cb;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <div class="loginbase">
        <div class="head">
            <?php include 'header.php'; ?>
        </div>
        
        <section class="highlight-section">
            <h2>Login</h2>
            
            <?php if (!empty($success_message)): ?>
                <div class="success-message"><?php echo htmlspecialchars($success_message); ?></div>
            <?php endif; ?>
            
            <?php if (!empty($server_errors)): ?>
                <div class="server-error">
                    <ul style="margin: 0; padding-left: 20px;">
                        <?php foreach ($server_errors as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            
            <form id="loginForm" action="login_process.php" method="post" novalidate class="form-container">
                <div class="form-group">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" value="<?php echo isset($form_data['username']) ? htmlspecialchars($form_data['username']) : ''; ?>">
                    <span class="error-text" id="username-error"></span>
                </div>

                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password">
                    <span class="error-text" id="password-error"></span>
                </div>

                <button type="submit">Login</button>
            </form>

            <div style="text-align: center; margin: 20px 0;">
                <button onclick="window.location.href='admin/index.php'" style="background: #666; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-family: 'Edu NSW ACT Cursive', cursive; font-size: 16px;">Login as Admin</button>
            </div>

            <p>Don't have an account? <a href="registration page.php">Register here</a></p>
        </section>
    <footer class="footer">
        <p>&copy; 2023 Custom Cake Studio. All rights reserved.</p>
        <p>
            <a href="home.php">Home</a> |
            <a href="gallery page.php">Gallery</a> |
            <a href="contact us page.php">Contact Us</a> |
            <a href="about us page.php">About Us</a>
        </p>
    </footer>

    <script>
        // Get form and input elements
        const form = document.getElementById('loginForm');
        const username = document.getElementById('username');
        const password = document.getElementById('password');

        // Real-time validation on input
        username.addEventListener('input', validateUsername);
        password.addEventListener('input', validatePassword);

        // Form submission
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Validate all fields
            const isUsernameValid = validateUsername();
            const isPasswordValid = validatePassword();
            
            // If all valid, submit form
            if (isUsernameValid && isPasswordValid) {
                form.submit();
            }
        });

        function validateUsername() {
            const value = username.value.trim();
            const errorElement = document.getElementById('username-error');
            
            if (value === '') {
                showError(username, errorElement, 'Username is required');
                return false;
            } else {
                showSuccess(username, errorElement);
                return true;
            }
        }

        function validatePassword() {
            const value = password.value;
            const errorElement = document.getElementById('password-error');
            
            if (value === '') {
                showError(password, errorElement, 'Password is required');
                return false;
            } else {
                showSuccess(password, errorElement);
                return true;
            }
        }

        function showError(input, errorElement, message) {
            input.classList.remove('success');
            input.classList.add('error');
            errorElement.textContent = message;
            errorElement.classList.add('show');
        }

        function showSuccess(input, errorElement) {
            input.classList.remove('error');
            input.classList.add('success');
            errorElement.textContent = '';
            errorElement.classList.remove('show');
        }
    </script>
</body>
</html>
