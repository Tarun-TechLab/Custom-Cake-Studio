<?php
require_once 'db/config.php';

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data and sanitize
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);
    
    // Initialize error array
    $errors = [];
    
    // Validation
    if (empty($name)) {
        $errors[] = "Name is required";
    }
    
    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }
    
    if (empty($message)) {
        $errors[] = "Message is required";
    } elseif (strlen($message) < 10) {
        $errors[] = "Message must be at least 10 characters";
    }
    
    // If no errors, insert message
    if (empty($errors)) {
        // Handle file upload (optional)
        $attachmentPath = null;
        if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] !== UPLOAD_ERR_NO_FILE) {
            $file = $_FILES['attachment'];
            if ($file['error'] === UPLOAD_ERR_OK) {
                // validate type and size (max 5MB)
                $allowed = ['image/jpeg','image/png','image/gif','image/webp'];
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mime = finfo_file($finfo, $file['tmp_name']);
                finfo_close($finfo);
                if (!in_array($mime, $allowed)) {
                    $errors[] = 'Invalid attachment type. Only JPG/PNG/GIF/WEBP allowed.';
                } elseif ($file['size'] > 5 * 1024 * 1024) {
                    $errors[] = 'Attachment too large (max 5MB).';
                } else {
                    $uploadDir = __DIR__ . '/uploads/contact';
                    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
                    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                    try {
                        $newName = time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
                    } catch (Exception $e) {
                        if (function_exists('openssl_random_pseudo_bytes')) {
                            $newName = time() . '_' . bin2hex(openssl_random_pseudo_bytes(6)) . '.' . $ext;
                        } else {
                            $newName = time() . '_' . bin2hex(mt_rand()) . '.' . $ext;
                        }
                    }
                    $dest = $uploadDir . '/' . $newName;
                    if (move_uploaded_file($file['tmp_name'], $dest)) {
                        // store relative path
                        $attachmentPath = 'uploads/contact/' . $newName;
                    } else {
                        $errors[] = 'Failed to save attachment.';
                        error_log('contact_process: move_uploaded_file failed for ' . $file['name'] . ' dest=' . $dest);
                    }
                }
            } else {
                $errors[] = 'Attachment upload error.';
            }
        }

        // Ensure attachment column exists
        $colCheck = $conn->query("SHOW COLUMNS FROM contact_messages LIKE 'attachment'");
        if ($colCheck && $colCheck->num_rows === 0) {
            $conn->query("ALTER TABLE contact_messages ADD COLUMN attachment VARCHAR(255) DEFAULT NULL");
        }
        // Prepare insert statement
        $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, message, attachment) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $message, $attachmentPath);
        
        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Thank you for contacting us! We'll get back to you soon.";
            $redirect = 'contact us page.php';
            header('Location: ' . str_replace(' ', '%20', $redirect));
            exit();
        } else {
            error_log('contact_process: DB insert failed: ' . $stmt->error);
            $errors[] = "Failed to send message. Please try again.";
        }
        $stmt->close();
    }
    
    // If there are errors, store them in session and redirect back
    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        $_SESSION['form_data'] = [
            'name' => $name,
            'email' => $email,
            'message' => $message
        ];
        $redirect = 'contact us page.php';
        header('Location: ' . str_replace(' ', '%20', $redirect));
        exit();
    }
} else {
    // If not POST request, redirect to contact page
    $redirect = 'contact us page.php';
    header('Location: ' . str_replace(' ', '%20', $redirect));
    exit();
}

$conn->close();
?>
