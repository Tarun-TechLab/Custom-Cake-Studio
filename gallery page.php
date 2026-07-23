<?php
session_start();
// Check if user is logged in
$is_logged_in = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
$username = $is_logged_in ? $_SESSION['username'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Photo Gallery</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="gallerybase">
        <?php include 'header.php'; ?>

        <section class="gallery-section">
            <h2>Our Photo Gallery</h2>
            <p class="gallery-intro">Take a look at some of our sweet creations and memories!</p>

            <div class="gallery-container">
                <div class="gallery-item"><img src="gallery/1.jpeg" alt="Cake 1"></div>
                <div class="gallery-item"><img src="gallery/2.jpeg" alt="Cake 2"></div>
                <div class="gallery-item"><img src="gallery/3.jpeg" alt="Cake 3"></div>
                <div class="gallery-item"><img src="gallery/4.jpeg" alt="Cake 4"></div>
                <div class="gallery-item"><img src="gallery/5.jpeg" alt="Cake 5"></div>
                <div class="gallery-item"><img src="gallery/6.jpeg" alt="Cake 6"></div>
                <div class="gallery-item"><img src="gallery/7.jpeg" alt="Cake 7"></div>
                <div class="gallery-item"><img src="gallery/8.jpeg" alt="Cake 8"></div>
                <div class="gallery-item"><img src="gallery/9.jpeg" alt="Cake 9"></div>
                <div class="gallery-item"><img src="gallery/10.jpeg" alt="Cake 10"></div>
            </div>
        </section>
    </div>
    <?php include 'footer.php'; ?>
</body>
</html>
