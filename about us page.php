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
    <title>ABOUT US PAGE</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="aboutbase">
        <div class="head">
            <?php include 'header.php'; ?>
        </div>
        <div class="about-section">
        <section class="highlight-section">
            <h2>About Us</h2>
            <p class="about-description">
                Welcome to <b>Custom Cake Studio</b> 🎂, your one-stop destination for freshly baked cakes and desserts.  
                We specialize in <b>custom-made cakes</b> for birthdays, weddings, and all your special occasions.  
                Our mission is to deliver happiness through every bite, using only the freshest ingredients and
                lots of love. 💖
            </p>
        </section>

        <section class="why-choose-section">
            <h2>Meet Our Team</h2>
            <div class="why-container">
                <div class="why-box">
                    <span>👩‍🍳</span>
                    <p>Trusha – Head Baker</p>
                </div>
                <div class="why-box">
                    <span>🎨</span>
                    <p>Umang – Cake Designer</p>
                </div>
                <div class="why-box">
                    <span>📦</span>
                    <p>Tarun – Delivery Manager</p>
                </div>
                <div class="why-box">
                    <span>💻</span>
                    <p>Team – Website Creators</p>
                </div>
            </div>
        </section>
        </div>
    </div>
    <?php include 'footer.php'; ?>
</body>
</html>
