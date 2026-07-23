<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
$is_logged_in = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
$username = $is_logged_in ? $_SESSION['username'] : '';
$cart_count = 0;
if ($is_logged_in) {
    // try to get cart count if DB config available
    if (file_exists(__DIR__ . '/db/config.php')) {
        require_once __DIR__ . '/db/config.php';
        $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
        if ($user_id) {
            $stmt = $conn->prepare("SELECT SUM(quantity) as cnt FROM cart WHERE user_id = ?");
            $stmt->bind_param('i', $user_id);
            $stmt->execute();
            $res = $stmt->get_result()->fetch_assoc();
            $cart_count = (int)($res['cnt'] ?? 0);
            $stmt->close();
        }
    }
}
?>
<header>
    <nav class="menu">
        <ul>
            <li><a class="pages" href="home.php">Home</a></li>
            <li><a class="pages" href="products.php">Products</a></li>
            <li><a class="pages" href="gallery page.php">Gallery</a></li>
            <li><a class="pages" href="contact us page.php">Contact Us</a></li>
            <li><a class="pages" href="about us page.php">About Us</a></li>

            <?php if ($is_logged_in): ?>
                <li>
                    <span class="user-info">Welcome, <?php echo htmlspecialchars($username); ?>!</span>
                    <a class="logout-btn" href="logout.php">Logout</a>
                </li>
            <?php else: ?>
                <li><a class="pages" href="login page.php">Login</a></li>
                <li><a class="pages" href="registration page.php">Register</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>

<?php if ($is_logged_in): ?>
    <!-- Mini cart button (bottom-right) -->
    <?php if ($cart_count > 0): ?>
        <a href="cart.php" class="mini-cart" title="View cart">
            <span class="mini-cart-icon">🛒</span>
            <span class="mini-cart-count"><?php echo $cart_count; ?></span>
        </a>
    <?php else: ?>
        <a href="#" class="mini-cart disabled" title="Cart is empty" data-empty="1">
            <span class="mini-cart-icon">🛒</span>
            <span class="mini-cart-count">0</span>
        </a>
    <?php endif; ?>
<?php endif; ?>
