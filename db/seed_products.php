<?php
/**
 * db/seed_products.php
 *
 * Creates `products`, `ratings`, and `cart` tables if they don't exist
 * and seeds the products table with the in-code product array.
 *
 * Usage:
 * - In browser: http://localhost/CCS/db/seed_products.php
 * - Or via CLI: php d:\XAMPP\htdocs\CCS\db\seed_products.php
 */

require_once __DIR__ . '/config.php';

// Helper to run SQL and show result
function runSql($conn, $sql, $desc = '') {
    if ($conn->query($sql) === TRUE) {
        if ($desc) echo "OK: {$desc}<br>";
        return true;
    } else {
        echo "ERROR ({$conn->errno}): {$conn->error}<br>";
        return false;
    }
}

// Create products table
$sqlProducts = "CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    image VARCHAR(255) DEFAULT NULL,
    description TEXT DEFAULT NULL,
    category VARCHAR(50) DEFAULT 'uncategorized',
    price DECIMAL(10,2) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_products_name_category (name, category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
runSql($conn, $sqlProducts, 'Create products table');

// Create ratings table
$sqlRatings = "CREATE TABLE IF NOT EXISTS ratings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    rating TINYINT NOT NULL,
    review TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
runSql($conn, $sqlRatings, 'Create ratings table');

// Create cart table
$sqlCart = "CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
runSql($conn, $sqlCart, 'Create cart table');

// Product seed data (copied from previous in-code array)
$seedProducts = [
    ['name' => 'Rainbow Unicorn Cake', 'image' => 'gallery/1.jpeg', 'description' => 'Magical unicorn cake with rainbow colors and edible glitter. Perfect for fantasy-themed celebrations.', 'category' => 'custom'],
    ['name' => 'Superhero Cake', 'image' => 'gallery/2.jpeg', 'description' => 'Custom cake featuring your favorite superhero with detailed fondant decorations.', 'category' => 'custom'],
    ['name' => 'Sports Team Cake', 'image' => 'gallery/3.jpeg', 'description' => 'Cake designed with your team colors and logo, great for game day celebrations.', 'category' => 'custom'],

    ['name' => 'Chocolate Fudge Cake', 'image' => 'gallery/4.jpeg', 'description' => 'Rich chocolate cake with fudge frosting and chocolate shavings on top.', 'category' => 'birthday'],
    ['name' => 'Strawberry Shortcake', 'image' => 'gallery/5.jpeg', 'description' => 'Light vanilla cake layered with fresh strawberries and whipped cream.', 'category' => 'birthday'],
    ['name' => 'Red Velvet Delight', 'image' => 'gallery/6.jpeg', 'description' => 'Classic red velvet cake with cream cheese frosting and a hint of cocoa.', 'category' => 'birthday'],

    ['name' => 'Rose Garden Cake', 'image' => 'gallery/7.jpeg', 'description' => 'Elegant white cake adorned with edible roses and gold leaf accents.', 'category' => 'wedding'],
    ['name' => 'Lemon Blueberry Cake', 'image' => 'gallery/8.jpeg', 'description' => 'Tangy lemon cake with fresh blueberries and lemon curd filling.', 'category' => 'wedding'],
    ['name' => 'Champagne Cake', 'image' => 'gallery/9.jpeg', 'description' => 'Sophisticated champagne-infused cake with buttercream and fruit compote.', 'category' => 'wedding'],

    ['name' => 'Tiramisu Cake', 'image' => 'gallery/10.jpeg', 'description' => 'Italian-inspired coffee-flavored cake with mascarpone cream and cocoa dusting.', 'category' => 'desserts'],
    ['name' => 'Carrot Cake', 'image' => 'gallery/1.jpeg', 'description' => 'Moist carrot cake with cream cheese frosting and chopped walnuts.', 'category' => 'desserts'],
    ['name' => 'Black Forest Cake', 'image' => 'gallery/2.jpeg', 'description' => 'German chocolate cake with cherries, whipped cream, and chocolate shavings.', 'category' => 'desserts'],
];

// Prepare insert statement (idempotent: skip if exists)
$insertStmt = $conn->prepare("INSERT INTO products (name, image, description, category, price) VALUES (?, ?, ?, ?, ?)");
$checkStmt = $conn->prepare("SELECT id FROM products WHERE name = ? AND category = ?");

$inserted = 0;
foreach ($seedProducts as $p) {
    $name = $p['name'];
    $image = $p['image'];
    $desc = $p['description'];
    $cat = $p['category'];

    $checkStmt->bind_param('ss', $name, $cat);
    $checkStmt->execute();
    $res = $checkStmt->get_result();
    if ($res->num_rows > 0) {
        echo "Skipped existing: " . htmlspecialchars($name) . " ({$cat})<br>";
        continue;
    }

    // assign a random price in INR between 150 and 2500
    $randPrice = number_format(rand(15000,250000)/100, 2, '.', '');
    $insertStmt->bind_param('sssss', $name, $image, $desc, $cat, $randPrice);
    if ($insertStmt->execute()) {
        $inserted++;
        echo "Inserted: " . htmlspecialchars($name) . " ({$cat})<br>";
    } else {
        echo "Failed to insert " . htmlspecialchars($name) . ": " . $conn->error . "<br>";
    }
}

echo "<br>Done. Inserted {$inserted} new products.<br>";

// Ensure any existing products without a price get assigned a random price
$updated = 0;
$res = $conn->query("SELECT id FROM products WHERE price IS NULL OR price = 0");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $pid = (int)$row['id'];
        $newPrice = number_format(rand(15000,250000)/100, 2, '.', '');
        $uStmt = $conn->prepare("UPDATE products SET price = ? WHERE id = ?");
        $uStmt->bind_param('di', $newPrice, $pid);
        if ($uStmt->execute()) $updated++;
        $uStmt->close();
    }
}
if ($updated > 0) echo "Updated prices for {$updated} existing products.<br>";

$insertStmt->close();
$checkStmt->close();
$conn->close();

// If run from CLI, print a simple summary
if (php_sapi_name() === 'cli') {
    echo "Seed complete. Inserted {$inserted} new products.\n";
}

?>
