<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
$is_logged_in = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
$username = $is_logged_in ? $_SESSION['username'] : '';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HOME PAGE</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="homebase">
        <?php include 'header.php'; ?>

        <div class="banner">
            <div class="slider">
                <div class="slides">
                    <div class="slide active">
                        <img src="home/banner/slideshow/slide1.jpg" alt="Elegant Cake Display">
                    </div>
                    <div class="slide">
                        <img src="home/banner/slideshow/slide2.jpg" alt="Colorful Cake Assortment">
                    </div>
                    <div class="slide">
                        <img src="home/banner/slideshow/slide3.jpg" alt="Wedding Cake">
                    </div>
                    <div class="slide">
                        <img src="home/banner/slideshow/slide4.jpg" alt="Birthday Cake">
                    </div>
                    <div class="slide">
                        <img src="home/banner/slideshow/slide5.jpg" alt="Luxury Cake Collection">
                    </div>
                    <div class="slide">
                        <img src="home/banner/slideshow/slide6.jpg" alt="Artisan Pastries">
                    </div>
                </div>
                <div class="slider-nav">
                    <button class="prev-btn">❮</button>
                    <button class="next-btn">❯</button>
                </div>
                <div class="slider-dots">
                    <span class="dot active" data-slide="0"></span>
                    <span class="dot" data-slide="1"></span>
                    <span class="dot" data-slide="2"></span>
                    <span class="dot" data-slide="3"></span>
                    <span class="dot" data-slide="4"></span>
                    <span class="dot" data-slide="5"></span>
                </div>
            </div>
        </div>

        <section class="highlight-section">
            <h2>CATEGORIES</h2>
            <div class="card-container">
                <a href="products.php?category=custom" class="card-link">
                    <div class="card">
                        <img src="home/categories/custom.png" alt="Custom Cake">
                        <h3>Custom Cakes</h3>
                    </div>
                </a>
                <a href="products.php?category=birthday" class="card-link">
                    <div class="card">
                        <img src="home/categories/bday.png" alt="Birthday Cake">
                        <h3>Birthday Cakes</h3>
                    </div>
                </a>
                <a href="products.php?category=wedding" class="card-link">
                    <div class="card">
                        <img src="home/categories/wedding.png" alt="Wedding Cake">
                        <h3>Wedding Cakes</h3>
                    </div>
                </a>
                <a href="products.php?category=desserts" class="card-link">
                    <div class="card">
                        <img src="home/categories/desserts.png" alt="Desserts">
                        <h3>Desserts</h3>
                    </div>
                </a>
            </div>
        </section>

        <section class="why-choose-section">
            <h2>Why Choose Us?</h2>
            <div class="why">
                <div class="why-container">
                    <div class="why-box">
                        <span>✨</span>
                        <p>Fresh Ingredients</p>
                    </div>
                    <div class="why-box">
                        <span>🚚</span>
                        <p>On-time Delivery</p>
                    </div>
                    <div class="why-box">
                        <span>🎨</span>
                        <p>Custom Designs</p>
                    </div>
                    <div class="why-box">
                        <span>🌿</span>
                        <p>100% Veg</p>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <?php include 'footer.php'; ?>
    <script>
        // Slider functionality
        let currentSlide = 0;
        const slides = document.querySelectorAll('.slide');
        const dots = document.querySelectorAll('.dot');
        const prevBtn = document.querySelector('.prev-btn');
        const nextBtn = document.querySelector('.next-btn');

        // Auto slide
        let autoSlideInterval = setInterval(nextSlide, 4000);

        function showSlide(index) {
            // Remove active class from all slides and dots
            slides.forEach(slide => slide.classList.remove('active'));
            dots.forEach(dot => dot.classList.remove('active'));

            // Add active class to current slide and dot
            slides[index].classList.add('active');
            dots[index].classList.add('active');

            currentSlide = index;
        }

        function nextSlide() {
            currentSlide = (currentSlide + 1) % slides.length;
            showSlide(currentSlide);
        }

        function prevSlide() {
            currentSlide = (currentSlide - 1 + slides.length) % slides.length;
            showSlide(currentSlide);
        }

        // Event listeners for navigation buttons
        nextBtn.addEventListener('click', () => {
            clearInterval(autoSlideInterval);
            nextSlide();
            autoSlideInterval = setInterval(nextSlide, 4000);
        });

        prevBtn.addEventListener('click', () => {
            clearInterval(autoSlideInterval);
            prevSlide();
            autoSlideInterval = setInterval(nextSlide, 4000);
        });

        // Event listeners for dots
        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                clearInterval(autoSlideInterval);
                showSlide(index);
                autoSlideInterval = setInterval(nextSlide, 4000);
            });
        });

        // Pause auto-slide on hover
        const slider = document.querySelector('.slider');
        slider.addEventListener('mouseenter', () => {
            clearInterval(autoSlideInterval);
        });

        slider.addEventListener('mouseleave', () => {
            autoSlideInterval = setInterval(nextSlide, 4000);
        });
    </script>
</body>

</html>
