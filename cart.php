<?php
require_once 'db/config.php';

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Ensure logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login page.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Handle POST actions: remove or update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['remove']) && isset($_POST['cart_id'])) {
        $cart_id = (int)$_POST['cart_id'];
        $stmt = $conn->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
        $stmt->bind_param('ii', $cart_id, $user_id);
        $stmt->execute();
        $stmt->close();
    }
    if (isset($_POST['update']) && isset($_POST['cart_id']) && isset($_POST['quantity'])) {
        $cart_id = (int)$_POST['cart_id'];
        $qty = max(1, (int)$_POST['quantity']);
        $stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?");
        $stmt->bind_param('iii', $qty, $cart_id, $user_id);
        $stmt->execute();
        $stmt->close();
    }
    // Rating from cart
    if (isset($_POST['rate_product']) && isset($_POST['product_id'])) {
        $product_id = (int)$_POST['product_id'];
        $rating = max(1, min(5, (int)($_POST['rating'] ?? 0)));
        $review = isset($_POST['review']) ? trim($_POST['review']) : '';

        // Only allow if product is in user's cart
        $chk = $conn->prepare("SELECT id FROM cart WHERE user_id = ? AND product_id = ?");
        $chk->bind_param('ii', $user_id, $product_id);
        $chk->execute();
        $cres = $chk->get_result();
        $chk->close();
        if ($cres->num_rows > 0 && $rating >=1 && $rating <=5) {
            // insert or update
            $stmt = $conn->prepare("SELECT id FROM ratings WHERE user_id = ? AND product_id = ?");
            $stmt->bind_param('ii', $user_id, $product_id);
            $stmt->execute();
            $rres = $stmt->get_result();
            if ($rres->num_rows === 0) {
                $stmt->close();
                $ist = $conn->prepare("INSERT INTO ratings (user_id, product_id, rating, review) VALUES (?, ?, ?, ?)");
                $ist->bind_param('iiis', $user_id, $product_id, $rating, $review);
                $ist->execute();
                $ist->close();
            } else {
                $row = $rres->fetch_assoc();
                $stmt->close();
                $ust = $conn->prepare("UPDATE ratings SET rating = ?, review = ? WHERE id = ?");
                $ust->bind_param('isi', $rating, $review, $row['id']);
                $ust->execute();
                $ust->close();
            }
            $_SESSION['rating_message'] = 'Thank you for your rating!';
        } else {
            $_SESSION['rating_message'] = 'Unable to save rating. Ensure product is in your cart and rating is valid.';
        }
        header('Location: cart.php');
        exit();
    }
    header('Location: cart.php');
    exit();
}

// Fetch cart items
$stmt = $conn->prepare("SELECT c.id as cart_id, c.quantity, p.id as product_id, p.name, p.image, p.description, p.price FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = ?");
$stmt->bind_param('i', $user_id);
$stmt->execute();
$res = $stmt->get_result();
$items = $res->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$total = 0;
foreach ($items as $it) {
    $price = isset($it['price']) ? (float)$it['price'] : 0.0;
    $total += $price * (int)$it['quantity'];
}

// If cart is empty, redirect back to products page and show message
if (empty($items)) {
    if (session_status() === PHP_SESSION_NONE) session_start();
    $_SESSION['cart_message'] = 'Your cart is empty.';
    header('Location: products.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .cart-container { max-width:900px; margin:40px auto; }
        .cart-item { display:flex; gap:12px; padding:12px; border-bottom:1px solid #eee; }
        .cart-item img { width:100px; height:80px; object-fit:cover; }
        .cart-actions { margin-left:auto; display:flex; gap:8px; align-items:center; }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>
    <div class="cart-container">
        <h2>Your Cart</h2>
        <?php if (empty($items)): ?>
            <p>Your cart is empty.</p>
        <?php else: ?>
            <table class="cart-table" style="width:100%; border-collapse:collapse;">
                <thead>
                    <tr style="background:#f8f9fa;">
                        <th style="padding:12px; text-align:left;">Product</th>
                        <th style="padding:12px; width:120px; text-align:left;">Price</th>
                        <th style="padding:12px; width:160px; text-align:left;">Quantity</th>
                        <th style="padding:12px; width:220px; text-align:left;">Rate / Review</th>
                        <th style="padding:12px; width:120px; text-align:left;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $it): ?>
                    <tr style="border-bottom:1px solid #eee;">
                        <td style="padding:12px; vertical-align:top;">
                            <div style="display:flex; gap:12px; align-items:flex-start;">
                                <div style="min-width:120px; text-align:center;">
                                    <img src="<?php echo htmlspecialchars($it['image']); ?>" alt="<?php echo htmlspecialchars($it['name']); ?>" style="width:120px; height:90px; object-fit:cover; border-radius:6px;">
                                    <div style="margin-top:8px;">
                                        <form method="POST">
                                            <input type="hidden" name="cart_id" value="<?php echo (int)$it['cart_id']; ?>">
                                            <button type="submit" name="remove" class="btn" style="background:#dc3545;">Remove</button>
                                        </form>
                                    </div>
                                </div>
                                <div>
                                    <h3 style="margin:0 0 6px 0;"><?php echo htmlspecialchars($it['name']); ?></h3>
                                    <div style="color:#666; font-size:14px;"><?php echo htmlspecialchars($it['description']); ?></div>
                                </div>
                            </div>
                        </td>
                        <td style="padding:12px; vertical-align:middle;">₹ <?php echo isset($it['price']) ? htmlspecialchars(number_format((float)$it['price'],2)) : 'N/A'; ?></td>
                        <td style="padding:12px; vertical-align:middle;">
                            <form method="POST" style="display:flex; gap:8px; align-items:center;">
                                <input type="hidden" name="cart_id" value="<?php echo (int)$it['cart_id']; ?>">
                                <input type="number" name="quantity" value="<?php echo (int)$it['quantity']; ?>" min="1" style="width:80px; padding:6px; border-radius:6px; border:1px solid #ccc;">
                                <button type="submit" name="update" class="btn">Update</button>
                            </form>
                        </td>
                        <td style="padding:12px; vertical-align:middle;">
                            <button type="button" class="btn cart-open-rate" data-cart-id="<?php echo (int)$it['cart_id']; ?>" data-product-id="<?php echo (int)$it['product_id']; ?>">Rate this product</button>
                            <div id="cart-rate-<?php echo (int)$it['cart_id']; ?>" class="cart-rating-form" style="margin-top:8px;">
                                <form method="POST">
                                    <input type="hidden" name="product_id" value="<?php echo (int)$it['product_id']; ?>">
                                    <label>Rating:
                                        <select name="rating">
                                            <option value="1">1</option>
                                            <option value="2">2</option>
                                            <option value="3">3</option>
                                            <option value="4">4</option>
                                            <option value="5">5</option>
                                        </select>
                                    </label>
                                    <br>
                                    <label>Review:<br>
                                        <textarea name="review" rows="2" style="width:100%; border-radius:6px; border:1px solid #ddd;"></textarea>
                                    </label>
                                    <br>
                                    <button type="submit" name="rate_product" class="btn">Submit Rating</button>
                                </form>
                            </div>
                        </td>
                        <td style="padding:12px; vertical-align:middle;">₹ <?php echo htmlspecialchars(number_format(((float)$it['price'] * (int)$it['quantity']),2)); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <h3 style="text-align:right; margin-top:16px;">Total: ₹ <?php echo htmlspecialchars(number_format($total,2)); ?></h3>
        <?php endif; ?>
    </div>
    <?php include 'footer.php'; ?>
</body>
</html>
