<?php
session_start();

// Get errors, form data, and success message from session for server-side errors
$server_errors = isset($_SESSION['errors']) ? $_SESSION['errors'] : [];
$form_data = isset($_SESSION['form_data']) ? $_SESSION['form_data'] : [];
$success_message = isset($_SESSION['success_message']) ? $_SESSION['success_message'] : '';

// Clear session messages
unset($_SESSION['errors']);
unset($_SESSION['form_data']);
unset($_SESSION['success_message']);

// Check if user is logged in
$is_logged_in = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
$username = $is_logged_in ? $_SESSION['username'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'header.php'; ?>

        <section class="contact-section">
            <h2>Contact Us</h2>
            <p class="contact-intro">• Have questions? We'd love to hear from you! Fill out the form below and we'll get in touch as soon as possible.</p>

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

            <div class="form-container">
                <form id="contactForm" action="contact_process.php" method="POST" enctype="multipart/form-data" novalidate>
                    <div class="form-group">
                        <label for="name">Full Name:</label>
                        <input type="text" id="name" name="name" value="<?php echo isset($form_data['name']) ? htmlspecialchars($form_data['name']) : ''; ?>">
                        <span class="error-text" id="name-error"></span>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address:</label>
                        <input type="email" id="email" name="email" value="<?php echo isset($form_data['email']) ? htmlspecialchars($form_data['email']) : ''; ?>">
                        <span class="error-text" id="email-error"></span>
                    </div>

                    <div class="form-group">
                        <label for="message">Your Message OR Order:</label>
                        <textarea id="message" name="message" rows="5"><?php echo isset($form_data['message']) ? htmlspecialchars($form_data['message']) : ''; ?></textarea>
                        <span class="error-text" id="message-error"></span>
                    </div>

                    <label class="file-input-label">Attach Image (optional)
                        <input type="file" name="attachment" id="attachment" accept="image/*">
                    </label>
                    <div id="filePreview" class="file-preview" style="display:none;"></div>

                    <button type="submit" class="btn">Send Message</button>
                </form>
            </div>

        </section>
        <div class="foot">
            <footer class="footer">
                <p>&copy; 2023 Custom Cake Studio. All rights reserved.</p>
                <p>
                    <a href="home.php">Home</a> |
                    <a href="gallery page.php">Gallery</a> |
                    <a href="contact us page.php">Contact Us</a> |
                    <a href="about us page.php">About Us</a>
                </p>
            </footer>
        </div>

    <script>
        // Defensive DOM access: ensure elements exist before wiring handlers
        const form = document.getElementById('contactForm');
        const nameEl = document.getElementById('name');
        const emailEl = document.getElementById('email');
        const messageEl = document.getElementById('message');

        if (nameEl) nameEl.addEventListener('input', validateName);
        if (emailEl) emailEl.addEventListener('input', validateEmail);
        if (messageEl) messageEl.addEventListener('input', validateMessage);

        if (form) {
            form.addEventListener('submit', function(e) {
                // Validate all fields
                const isNameValid = validateName();
                const isEmailValid = validateEmail();
                const isMessageValid = validateMessage();

                // Debug logging to help diagnose submission issues
                if (window.console && console.log) console.log('contact submit:', { isNameValid, isEmailValid, isMessageValid });

                // If any validation failed, prevent submission
                if (!(isNameValid && isEmailValid && isMessageValid)) {
                    e.preventDefault();
                    return;
                }

                // All good — allow the form to submit normally (avoid calling form.submit())
            });
        }

        function validateName() {
            const value = nameEl ? nameEl.value.trim() : '';
            const errorElement = document.getElementById('name-error');
            if (!nameEl) return true;

            if (value === '') {
                showError(nameEl, errorElement, 'Full name is required');
                return false;
            } else if (value.length < 2) {
                showError(nameEl, errorElement, 'Full name must be at least 2 characters');
                return false;
            } else {
                showSuccess(nameEl, errorElement);
                return true;
            }
        }

        function validateEmail() {
            const value = emailEl ? emailEl.value.trim() : '';
            const errorElement = document.getElementById('email-error');
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailEl) return true;

            if (value === '') {
                showError(emailEl, errorElement, 'Email is required');
                return false;
            } else if (!emailRegex.test(value)) {
                showError(emailEl, errorElement, 'Please enter a valid email address');
                return false;
            } else {
                showSuccess(emailEl, errorElement);
                return true;
            }
        }

        function validateMessage() {
            const value = messageEl ? messageEl.value.trim() : '';
            const errorElement = document.getElementById('message-error');
            if (!messageEl) return true;

            if (value === '') {
                showError(messageEl, errorElement, 'Message is required');
                return false;
            } else if (value.length < 10) {
                showError(messageEl, errorElement, 'Message must be at least 10 characters');
                return false;
            } else {
                showSuccess(messageEl, errorElement);
                return true;
            }
        }

        function showError(input, errorElement, message) {
            if (!input) return;
            input.classList.remove('success');
            input.classList.add('error');
            if (errorElement) {
                errorElement.textContent = message;
                errorElement.classList.add('show');
            }
        }

        function showSuccess(input, errorElement) {
            if (!input) return;
            input.classList.remove('error');
            input.classList.add('success');
            if (errorElement) {
                errorElement.textContent = '';
                errorElement.classList.remove('show');
            }
        }

        // file preview for attachment (defensive)
        const attachment = document.getElementById('attachment');
        const preview = document.getElementById('filePreview');
        if (attachment) {
            attachment.addEventListener('change', function(){
                if (!preview) return;
                preview.innerHTML = '';
                if (!this.files || !this.files[0]) { preview.style.display='none'; return; }
                const f = this.files[0];
                if (!f.type.startsWith('image/')) { alert('Only image files allowed'); this.value=''; preview.style.display='none'; return; }
                const img = document.createElement('img');
                img.src = URL.createObjectURL(f);
                img.onload = () => URL.revokeObjectURL(img.src);
                preview.appendChild(img);
                preview.style.display = 'flex';
            });
        }
    </script>
</body>
</html>
