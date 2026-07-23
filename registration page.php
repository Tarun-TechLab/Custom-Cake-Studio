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
?>
<!DOCTYPE html>
<html lang="en">

<head> 
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
    <link rel="stylesheet" href="style.css">
</head>

<?php
// Check if user is logged in
$is_logged_in = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
$username = $is_logged_in ? $_SESSION['username'] : '';
?>
<body>
    <div class="head">
        <?php include 'header.php'; ?>
    </div>
            
        <div class="form-container">
            <h2>Create an Account</h2>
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
            
            <form id="registrationForm" action="register_process.php" method="POST" novalidate>
                <div class="form-group">
                    <label for="fullname">Full Name:</label>
                    <input type="text" id="fullname" name="fullname" placeholder="Enter your full name" value="<?php echo isset($form_data['fullname']) ? htmlspecialchars($form_data['fullname']) : ''; ?>">
                    <span class="error-text" id="fullname-error"></span>
                </div>

                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email" value="<?php echo isset($form_data['email']) ? htmlspecialchars($form_data['email']) : ''; ?>">
                    <span class="error-text" id="email-error"></span>
                </div>

                <div class="form-group">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" placeholder="Choose a username" value="<?php echo isset($form_data['username']) ? htmlspecialchars($form_data['username']) : ''; ?>">
                    <span class="error-text" id="username-error"></span>
                </div>

                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" placeholder="Enter password">
                    <span class="error-text" id="password-error"></span>
                </div>

                <div class="form-group">
                    <label for="cpassword">Confirm Password:</label>
                    <input type="password" id="cpassword" name="cpassword" placeholder="Re-enter password">
                    <span class="error-text" id="cpassword-error"></span>
                </div>

                <button type="submit" class="btn">Register</button>
            </form>
            <p>Already have an account? <a href="login page.php">Login here</a></p>
        </div>
    <?php include 'footer.php'; ?>

    <script>
        // Get form and input elements
        const form = document.getElementById('registrationForm');
        const fullname = document.getElementById('fullname');
        const email = document.getElementById('email');
        const username = document.getElementById('username');
        const password = document.getElementById('password');
        const cpassword = document.getElementById('cpassword');

        // Real-time validation on input
        fullname.addEventListener('input', validateFullname);
        email.addEventListener('input', validateEmail);
        username.addEventListener('input', validateUsername);
        password.addEventListener('input', validatePassword);
        cpassword.addEventListener('input', validateConfirmPassword);

        // Form submission
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Validate all fields
            const isFullnameValid = validateFullname();
            const isEmailValid = validateEmail();
            const isUsernameValid = validateUsername();
            const isPasswordValid = validatePassword();
            const isConfirmPasswordValid = validateConfirmPassword();
            
            // If all valid, submit form
            if (isFullnameValid && isEmailValid && isUsernameValid && isPasswordValid && isConfirmPasswordValid) {
                form.submit();
            }
        });

        function validateFullname() {
            const value = fullname.value.trim();
            const errorElement = document.getElementById('fullname-error');
            
            if (value === '') {
                showError(fullname, errorElement, 'Full name is required');
                return false;
            } else if (value.length < 2) {
                showError(fullname, errorElement, 'Full name must be at least 2 characters');
                return false;
            } else {
                showSuccess(fullname, errorElement);
                return true;
            }
        }

        function validateEmail() {
            const value = email.value.trim();
            const errorElement = document.getElementById('email-error');
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            
            if (value === '') {
                showError(email, errorElement, 'Email is required');
                return false;
            } else if (!emailRegex.test(value)) {
                showError(email, errorElement, 'Please enter a valid email address');
                return false;
            } else {
                showSuccess(email, errorElement);
                return true;
            }
        }

        function validateUsername() {
            const value = username.value.trim();
            const errorElement = document.getElementById('username-error');
            const usernameRegex = /^[a-zA-Z0-9_]+$/;
            
            if (value === '') {
                showError(username, errorElement, 'Username is required');
                return false;
            } else if (value.length < 3) {
                showError(username, errorElement, 'Username must be at least 3 characters');
                return false;
            } else if (!usernameRegex.test(value)) {
                showError(username, errorElement, 'Username can only contain letters, numbers, and underscores');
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
            } else if (value.length < 6) {
                showError(password, errorElement, 'Password must be at least 6 characters');
                return false;
            } else {
                showSuccess(password, errorElement);
                // Re-validate confirm password if it has a value
                if (cpassword.value !== '') {
                    validateConfirmPassword();
                }
                return true;
            }
        }

        function validateConfirmPassword() {
            const value = cpassword.value;
            const passwordValue = password.value;
            const errorElement = document.getElementById('cpassword-error');
            
            if (value === '') {
                showError(cpassword, errorElement, 'Please confirm your password');
                return false;
            } else if (value !== passwordValue) {
                showError(cpassword, errorElement, 'Passwords do not match');
                return false;
            } else {
                showSuccess(cpassword, errorElement);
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
