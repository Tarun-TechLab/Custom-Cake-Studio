<?php
require_once 'db/config.php';

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
$is_logged_in = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
$user_id = $is_logged_in ? $_SESSION['user_id'] : null;
$username = $is_logged_in ? $_SESSION['username'] : '';

// Handle cart and rating actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $is_logged_in) {
    if (isset($_POST['add_to_cart'])) {
        $product_id = (int)$_POST['product_id'];
        // Check if item already in cart; if so increment quantity, otherwise insert
        $stmt = $conn->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?");
        $stmt->bind_param("ii", $user_id, $product_id);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res->num_rows === 0) {
            // Add to cart with quantity 1
            $stmt->close();
            $stmt = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, 1)");
            $stmt->bind_param("ii", $user_id, $product_id);
            $stmt->execute();
        } else {
            $row = $res->fetch_assoc();
            $currentQty = (int)$row['quantity'];
            $stmt->close();
            $stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
            $newQty = $currentQty + 1;
            $stmt->bind_param("ii", $newQty, $row['id']);
            $stmt->execute();
        }
        $stmt->close();
        $_SESSION['cart_message'] = 'Product added to cart!';
        header("Location: " . $_SERVER['REQUEST_URI']);
        exit();
    }

    if (isset($_POST['rate_product'])) {
        $product_id = (int)$_POST['product_id'];
        $rating = (int)$_POST['rating'];
        $review = trim($_POST['review']);

        if ($rating >= 1 && $rating <= 5) {
            // Check if user already rated this product
            $stmt = $conn->prepare("SELECT id FROM ratings WHERE user_id = ? AND product_id = ?");
            $stmt->bind_param("ii", $user_id, $product_id);
            $stmt->execute();
            $res = $stmt->get_result();
            if ($res->num_rows === 0) {
                // Add rating
                $stmt = $conn->prepare("INSERT INTO ratings (user_id, product_id, rating, review) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("iiis", $user_id, $product_id, $rating, $review);
                $stmt->execute();
            } else {
                // Update existing rating
                $stmt = $conn->prepare("UPDATE ratings SET rating = ?, review = ? WHERE user_id = ? AND product_id = ?");
                $stmt->bind_param("isii", $rating, $review, $user_id, $product_id);
                $stmt->execute();
            }
            $stmt->close();
            $_SESSION['rating_message'] = 'Thank you for your rating!';
        }
        header("Location: " . $_SERVER['REQUEST_URI']);
        exit();
    }
}

// Clear messages
$cart_message = isset($_SESSION['cart_message']) ? $_SESSION['cart_message'] : '';
$rating_message = isset($_SESSION['rating_message']) ? $_SESSION['rating_message'] : '';
unset($_SESSION['cart_message'], $_SESSION['rating_message']);

// Get category from URL parameter
$category = isset($_GET['category']) ? $_GET['category'] : 'all';

// Get products from database
if ($category !== 'all') {
    $stmt = $conn->prepare("SELECT * FROM products WHERE category = ? ORDER BY name");
    $stmt->bind_param("s", $category);
    $category_title = ucfirst($category) . ' Cakes & Desserts';
} else {
    $stmt = $conn->prepare("SELECT * FROM products ORDER BY category, name");
    $category_title = 'All Products';
}
$stmt->execute();
$result = $stmt->get_result();
$display_products = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Get ratings for each product
$product_ratings = [];
foreach ($display_products as $product) {
    $stmt = $conn->prepare("SELECT AVG(rating) as avg_rating, COUNT(*) as total_ratings FROM ratings WHERE product_id = ?");
    $stmt->bind_param("i", $product['id']);
    $stmt->execute();
    $rating_result = $stmt->get_result()->fetch_assoc();
    $product_ratings[$product['id']] = $rating_result;
    $stmt->close();
}

// Get user's rating for each product (if logged in)
$user_ratings = [];
if ($is_logged_in) {
    foreach ($display_products as $product) {
        $stmt = $conn->prepare("SELECT rating, review FROM ratings WHERE user_id = ? AND product_id = ?");
        $stmt->bind_param("ii", $user_id, $product['id']);
        $stmt->execute();
        $user_rating = $stmt->get_result()->fetch_assoc();
        $user_ratings[$product['id']] = $user_rating;
        $stmt->close();
    }
}

// Get recent reviews (latest 3) for each product
$product_reviews = [];
foreach ($display_products as $product) {
    $stmt = $conn->prepare("SELECT r.rating, r.review, u.username, r.created_at FROM ratings r LEFT JOIN users u ON r.user_id = u.id WHERE r.product_id = ? ORDER BY r.created_at DESC LIMIT 3");
    $stmt->bind_param("i", $product['id']);
    $stmt->execute();
    $reviews = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $product_reviews[$product['id']] = $reviews;
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - <?php echo htmlspecialchars($category_title); ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="productsbase">
        <?php include 'header.php'; ?>

        <section class="products-section">
            <h2><?php echo htmlspecialchars($category_title); ?></h2>
            <p class="products-intro">Discover our delicious selection of freshly baked cakes and desserts!</p>

            <div class="category-filter">
                <a href="products.php" class="filter-btn <?php echo $category === 'all' ? 'active' : ''; ?>">All Cakes</a>
                <a href="products.php?category=custom" class="filter-btn <?php echo $category === 'custom' ? 'active' : ''; ?>">Custom Cakes</a>
                <a href="products.php?category=birthday" class="filter-btn <?php echo $category === 'birthday' ? 'active' : ''; ?>">Birthday Cakes</a>
                <a href="products.php?category=wedding" class="filter-btn <?php echo $category === 'wedding' ? 'active' : ''; ?>">Wedding Cakes</a>
                <a href="products.php?category=desserts" class="filter-btn <?php echo $category === 'desserts' ? 'active' : ''; ?>">Desserts</a>
            </div>

            <div class="products-search">
                <div style="position:relative;">
                    <input id="productSearch" class="search-input" placeholder="Search products by name..." autocomplete="off">
                    <ul id="searchSuggestions" class="search-suggestions" style="display:none;"></ul>
                </div>
            </div>

            <?php if ($cart_message): ?>
                <div class="success-message"><?php echo htmlspecialchars($cart_message); ?></div>
            <?php endif; ?>
            <?php if ($rating_message): ?>
                <div class="success-message"><?php echo htmlspecialchars($rating_message); ?></div>
            <?php endif; ?>

            <div class="products-container">
                <?php if (empty($display_products)): ?>
                    <p>No products found in this category.</p>
                <?php endif; ?>

                <?php foreach ($display_products as $product): ?>
                    <div class="product-card" data-name="<?php echo htmlspecialchars(strtolower($product['name'])); ?>">
                        <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                        <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                        <p class="product-short"><?php echo htmlspecialchars($product['description']); ?></p>
                        <?php $price = isset($product['price']) ? number_format((float)$product['price'], 2) : number_format( rand(150,2500), 2 ); ?>
                        <div class="product-price">Price: ₹ <?php echo $price; ?></div>

                        <div class="product-overlay">
                            <?php $avg = isset($product_ratings[$product['id']]['avg_rating']) ? round($product_ratings[$product['id']]['avg_rating'],1) : '0'; ?>
                            <div class="overlay-heading">Avg: <?php echo htmlspecialchars($avg); ?> • (<?php echo htmlspecialchars($product_ratings[$product['id']]['total_ratings'] ?? 0); ?>)</div>
                            <div class="overlay-reviews">
                                <?php if (!empty($product_reviews[$product['id']])): ?>
                                    <?php foreach ($product_reviews[$product['id']] as $rev): ?>
                                        <div class="overlay-review-item">
                                            <strong><?php echo htmlspecialchars($rev['username'] ?? 'User'); ?></strong>
                                            <span class="rev-score"><?php echo (int)$rev['rating']; ?>/5</span>
                                            <div class="rev-text"><?php echo htmlspecialchars($rev['review']); ?></div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="overlay-no-reviews">No reviews yet.</div>
                                <?php endif; ?>
                            </div>
                            <div class="overlay-actions">
                                <form method="POST" style="display:inline">
                                    <input type="hidden" name="product_id" value="<?php echo (int)$product['id']; ?>">
                                    <?php if ($is_logged_in): ?>
                                        <button type="submit" name="add_to_cart" class="order-btn">Add to Cart</button>
                                    <?php else: ?>
                                        <a href="login page.php" class="order-btn">Login to order</a>
                                    <?php endif; ?>
                                </form>
                            </div>
                        </div>

                        <!-- Rating handled after purchase; rate UI removed from product card per request -->
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    </div>
    <script>
        // Build product list for suggestions
        const products = <?php echo json_encode(array_map(function($p){ return ['id'=>$p['id'],'name'=>$p['name']]; }, $display_products)); ?>;
        const input = document.getElementById('productSearch');
        const sugg = document.getElementById('searchSuggestions');

        input.addEventListener('input', function(){
            const q = this.value.trim().toLowerCase();
            if (!q) { sugg.style.display='none'; document.querySelectorAll('.product-card').forEach(c=>{c.style.opacity=1;c.style.border='';}); return; }
            const matches = products.filter(p => p.name.toLowerCase().includes(q)).slice(0,8);
            if (matches.length === 0) { sugg.style.display='none'; return; }
            sugg.innerHTML = matches.map(m => `<li data-id="${m.id}">${m.name}</li>`).join('');
            sugg.style.display='block';
        });

        sugg.addEventListener('click', function(e){
            const li = e.target.closest('li');
            if (!li) return;
            const name = li.textContent;
            input.value = name;
            // highlight matching product card(s)
            const q = name.toLowerCase();
            document.querySelectorAll('.product-card').forEach(c => {
                if (c.dataset.name && c.dataset.name.includes(q)) {
                    c.style.border = '3px solid #7ffcf9';
                    c.style.opacity = 1;
                    c.scrollIntoView({behavior:'smooth', block:'center'});
                } else {
                    c.style.opacity = 0.35;
                    c.style.border = '';
                }
            });
            sugg.style.display='none';
        });

        // hide suggestions when clicking outside
        document.addEventListener('click', function(e){ if (!e.target.closest('.products-search')) sugg.style.display='none'; });
    </script>
    <?php include 'footer.php'; ?>
</body>
</html>
