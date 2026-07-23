<?php
require_once '../db/config.php';

// Ensure session started (config.php usually starts it, but be explicit)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Helper: check if a table exists
function table_exists($conn, $name) {
    $name = $conn->real_escape_string($name);
    $res = $conn->query("SHOW TABLES LIKE '" . $name . "'");
    return $res && $res->num_rows > 0;
}

// Helper: safe count query -> returns int or 0
function safe_count($conn, $sql) {
    $res = $conn->query($sql);
    if (!$res) return 0;
    $row = $res->fetch_assoc();
    return isset($row['count']) ? (int)$row['count'] : 0;
}

// Simple authentication - you should enhance this
$admin_username = 'admin';
$admin_password = 'change-this-password';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    // Check if login form is submitted
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['admin_login'])) {
        $username = $_POST['username'];
        $password = $_POST['password'];
        
        if ($username === $admin_username && $password === $admin_password) {
            $_SESSION['admin_logged_in'] = true;
            header("Location: index.php");
            exit();
        } else {
            $login_error = "Invalid credentials";
        }
    }
    
    // Show login form
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Admin Login</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                background-color: #f4f4f4;
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
                margin: 0;
            }
            .login-container {
                background: white;
                padding: 30px;
                border-radius: 8px;
                box-shadow: 0 2px 10px rgba(0,0,0,0.1);
                width: 300px;
            }
            h2 {
                text-align: center;
                color: #333;
            }
            input {
                width: 100%;
                padding: 10px;
                margin: 10px 0;
                border: 1px solid #ddd;
                border-radius: 4px;
                box-sizing: border-box;
            }
            button {
                width: 100%;
                padding: 10px;
                background-color: #007bff;
                color: white;
                border: none;
                border-radius: 4px;
                cursor: pointer;
            }
            button:hover {
                background-color: #0056b3;
            }
            .error {
                color: red;
                text-align: center;
                margin: 10px 0;
            }
        </style>
    </head>
    <body>
        <div class="login-container">
            <h2>Admin Login</h2>
            <?php if (isset($login_error)): ?>
                <p class="error"><?php echo $login_error; ?></p>
            <?php endif; ?>
            <form method="POST">
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" name="admin_login">Login</button>
            </form>
            <p style="text-align: center; margin-top: 20px; font-size: 12px; color: #666;">
                Got here by mistake? <a href="../login page.php">back to user login</a>
            </p>
        </div>
    </body>
    </html>
    <?php
    exit();
}

// Admin is logged in, show dashboard
?>
<?php
// Handle admin POST actions: delete contact messages only
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete_message']) && isset($_POST['message_id'])) {
        $mid = (int)$_POST['message_id'];
        $dstmt = $conn->prepare("DELETE FROM contact_messages WHERE id = ?");
        if ($dstmt) {
            $dstmt->bind_param('i', $mid);
            $dstmt->execute();
            $dstmt->close();
        }
        header('Location: index.php');
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }
        .header {
            background-color: #333;
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .header h1 {
            font-size: 24px;
        }
        .logout-btn {
            background-color: #dc3545;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 4px;
        }
        .logout-btn:hover {
            background-color: #c82333;
        }
        .container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .stat-card h3 {
            color: #666;
            font-size: 14px;
            margin-bottom: 10px;
        }
        .stat-card .number {
            font-size: 32px;
            font-weight: bold;
            color: #007bff;
        }
        .section {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .section h2 {
            margin-bottom: 20px;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #f8f9fa;
            font-weight: bold;
            color: #333;
        }
        tr:hover {
            background-color: #f8f9fa;
        }
        .badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }
        .badge-new {
            background-color: #28a745;
            color: white;
        }
        .badge-read {
            background-color: #6c757d;
            color: white;
        }
        .no-data {
            text-align: center;
            padding: 40px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🎂 Custom Cake Studio - Admin Dashboard</h1>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>
    
    <div class="container">
        <!-- Statistics -->
        <div class="stats">
            <?php
            // Use safe helpers and only run queries when tables/columns exist
            $total_users = table_exists($conn, 'users') ? safe_count($conn, "SELECT COUNT(*) as count FROM users") : 0;
            $total_messages = table_exists($conn, 'contact_messages') ? safe_count($conn, "SELECT COUNT(*) as count FROM contact_messages") : 0;
            $new_messages = table_exists($conn, 'contact_messages') ? safe_count($conn, "SELECT COUNT(*) as count FROM contact_messages WHERE status = 'new'") : 0;

            $total_products = table_exists($conn, 'products') ? safe_count($conn, "SELECT COUNT(*) as count FROM products") : 0;
            $total_reviews = table_exists($conn, 'ratings') ? safe_count($conn, "SELECT COUNT(*) as count FROM ratings") : 0;
            $avg_rating = 0.0;
            if (table_exists($conn, 'ratings')) {
                $r = $conn->query("SELECT AVG(rating) as avg_rating FROM ratings");
                if ($r) {
                    $ar = $r->fetch_assoc();
                    $avg_rating = isset($ar['avg_rating']) ? (float)$ar['avg_rating'] : 0.0;
                }
            }

            $total_cart_items = table_exists($conn, 'cart') ? safe_count($conn, "SELECT SUM(quantity) as count FROM cart") : 0;

            // Messages with attachments: only if column exists
            $attachments_count = 0;
            if (table_exists($conn, 'contact_messages')) {
                $colRes = $conn->query("SHOW COLUMNS FROM contact_messages LIKE 'attachment'");
                if ($colRes && $colRes->num_rows > 0) {
                    $attachments_count = safe_count($conn, "SELECT COUNT(*) as count FROM contact_messages WHERE attachment IS NOT NULL AND attachment <> ''");
                }
            }
            ?>
            
            <div class="stat-card">
                <h3>Total Users</h3>
                <div class="number"><?php echo $total_users; ?></div>
            </div>
            
            <div class="stat-card">
                <h3>Total Products</h3>
                <div class="number"><?php echo $total_products; ?></div>
            </div>

            <div class="stat-card">
                <h3>Total Messages</h3>
                <div class="number"><?php echo $total_messages; ?></div>
            </div>
            
            <div class="stat-card">
                <h3>New Messages</h3>
                <div class="number"><?php echo $new_messages; ?></div>
            </div>

            <div class="stat-card">
                <h3>Total Reviews</h3>
                <div class="number"><?php echo $total_reviews; ?></div>
            </div>

            <div class="stat-card">
                <h3>Avg Rating</h3>
                <div class="number"><?php echo $avg_rating ? number_format($avg_rating,2) : '0.00'; ?></div>
            </div>

            <div class="stat-card">
                <h3>Items In Carts</h3>
                <div class="number"><?php echo $total_cart_items; ?></div>
            </div>

            <div class="stat-card">
                <h3>Messages With Attachments</h3>
                <div class="number"><?php echo $attachments_count; ?></div>
            </div>
        </div>
        
        <!-- Contact Messages -->
        <div class="section">
            <h2>Contact Messages</h2>
            <?php
            $result = $conn->query("SELECT * FROM contact_messages ORDER BY created_at DESC");
            
            if ($result->num_rows > 0):
            ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Message</th>
                        <th>Status</th>
                        <th>Actions</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo htmlspecialchars(substr($row['message'], 0, 100)) . (strlen($row['message']) > 100 ? '...' : ''); ?></td>
                        <td>
                            <span class="badge badge-<?php echo $row['status']; ?>">
                                <?php echo strtoupper($row['status']); ?>
                            </span>
                        </td>
                        <td>
                            <form method="POST" onsubmit="return confirm('Delete this message?');">
                                <input type="hidden" name="message_id" value="<?php echo (int)$row['id']; ?>">
                                <button type="submit" name="delete_message" class="badge badge-read">Delete</button>
                            </form>
                        </td>
                        <td><?php echo date('M d, Y H:i', strtotime($row['created_at'])); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="no-data">No messages yet</div>
            <?php endif; ?>
        </div>
        
        <!-- Recent Users -->
        <div class="section">
            <h2>Recent Users</h2>
            <?php
            $result = $conn->query("SELECT id, fullname, username, email, created_at FROM users ORDER BY created_at DESC LIMIT 10");
            
            if ($result->num_rows > 0):
            ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Registered</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['fullname']); ?></td>
                        <td><?php echo htmlspecialchars($row['username']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo date('M d, Y H:i', strtotime($row['created_at'])); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="no-data">No users yet</div>
            <?php endif; ?>
        </div>

        <!-- Recent Attachments -->
        <div class="section">
            <h2>Recent Attachments</h2>
            <?php
            $attSql = "SELECT id, name, email, attachment, created_at FROM contact_messages WHERE attachment IS NOT NULL AND attachment <> '' ORDER BY created_at DESC LIMIT 10";
            $attRes = $conn->query($attSql);
            if ($attRes && $attRes->num_rows > 0):
            ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Attachment</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($r = $attRes->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo (int)$r['id']; ?></td>
                        <td><?php echo htmlspecialchars($r['name']); ?></td>
                        <td><?php echo htmlspecialchars($r['email']); ?></td>
                        <td>
                            <?php if (!empty($r['attachment'])):
                                // admin file is in admin/, attachments stored as 'uploads/..' relative to project root
                                $attPath = '../' . ltrim($r['attachment'], '/');
                            ?>
                                <a href="<?php echo htmlspecialchars($attPath); ?>" target="_blank">
                                    <img src="<?php echo htmlspecialchars($attPath); ?>" alt="attachment-<?php echo (int)$r['id']; ?>" style="max-width:140px; max-height:90px; object-fit:cover; border-radius:6px; box-shadow:0 1px 4px rgba(0,0,0,0.12);" />
                                </a>
                            <?php else: ?>-
                            <?php endif; ?>
                        </td>
                        <td><?php echo date('M d, Y H:i', strtotime($r['created_at'])); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="no-data">No attachments found</div>
            <?php endif; ?>
        </div>

        <!-- Recent Reviews (read-only) -->
        <div class="section">
            <h2>Recent Reviews</h2>
            <?php
            $reviewsSql = "SELECT r.id, r.rating, r.review, r.created_at, u.username, p.name as product_name
                            FROM ratings r
                            LEFT JOIN users u ON r.user_id = u.id
                            LEFT JOIN products p ON r.product_id = p.id
                            ORDER BY r.created_at DESC
                            LIMIT 10";
            $result = $conn->query($reviewsSql);
            if ($result && $result->num_rows > 0):
            ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Product</th>
                        <th>User</th>
                        <th>Rating</th>
                        <th>Review</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo (int)$row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['product_name'] ?? 'Unknown'); ?></td>
                        <td><?php echo htmlspecialchars($row['username'] ?? 'User'); ?></td>
                        <td><?php echo (int)$row['rating']; ?>/5</td>
                        <td><?php echo htmlspecialchars(mb_strimwidth($row['review'] ?? '', 0, 120, '...')); ?></td>
                        <td><?php echo date('M d, Y H:i', strtotime($row['created_at'])); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="no-data">No reviews yet</div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
<?php
$conn->close();
?>
