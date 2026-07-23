// Slider functionality (guarded: only run on pages with slider)
let currentSlide = 0;
const slides = document.querySelectorAll('.slide');
const dots = document.querySelectorAll('.dot');
const prevBtn = document.querySelector('.prev-btn');
const nextBtn = document.querySelector('.next-btn');
let autoSlideInterval = null;

if (slides && slides.length > 0) {
    // Only initialize slider when slides exist
    autoSlideInterval = setInterval(nextSlide, 4000);

    function showSlide(index) {
        // Remove active class from all slides and dots
        slides.forEach(slide => slide.classList.remove('active'));
        dots.forEach(dot => dot.classList.remove('active'));

        // Add active class to current slide and dot
        slides[index].classList.add('active');
        if (dots && dots[index]) dots[index].classList.add('active');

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

    // Event listeners for navigation buttons (guard existence)
    if (nextBtn) {
        nextBtn.addEventListener('click', () => {
            clearInterval(autoSlideInterval);
            nextSlide();
            autoSlideInterval = setInterval(nextSlide, 4000);
        });
    }
    if (prevBtn) {
        prevBtn.addEventListener('click', () => {
            clearInterval(autoSlideInterval);
            prevSlide();
            autoSlideInterval = setInterval(nextSlide, 4000);
        });
    }

    // Event listeners for dots
    if (dots && dots.length) {
        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                clearInterval(autoSlideInterval);
                showSlide(index);
                autoSlideInterval = setInterval(nextSlide, 4000);
            });
        });
    }

    // Pause auto-slide on hover (guard slider)
    const slider = document.querySelector('.slider');
    if (slider) {
        slider.addEventListener('mouseenter', () => {
            clearInterval(autoSlideInterval);
        });
        slider.addEventListener('mouseleave', () => {
            autoSlideInterval = setInterval(nextSlide, 4000);
        });
    }
}

// Toggle rate form when clicking 'Rate' buttons inside product cards
document.addEventListener('click', function(e) {
    const btn = e.target.closest('.open-rate');
    if (!btn) return;
    const pid = btn.dataset.product;
    if (!pid) return;
    const form = document.getElementById('rate-' + pid);
    if (!form) return;
    // close any other open forms
    document.querySelectorAll('.rating-form.visible').forEach(f => {
        if (f !== form) f.classList.remove('visible');
    });
    // toggle visible class for smooth animation
    form.classList.toggle('visible');
    if (form.classList.contains('visible')) {
        form.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
});

// Show toast/message when clicking disabled mini-cart (cart empty)
function showToast(msg, timeout = 2400) {
    let t = document.createElement('div');
    t.className = 'site-toast';
    t.textContent = msg;
    Object.assign(t.style, {
        position: 'fixed',
        right: '20px',
        bottom: '90px',
        background: 'rgba(0,0,0,0.8)',
        color: '#fff',
        padding: '10px 14px',
        borderRadius: '8px',
        zIndex: 2000,
        fontFamily: 'sans-serif',
        fontSize: '14px'
    });
    document.body.appendChild(t);
    setTimeout(() => t.style.opacity = '0', timeout - 400);
    setTimeout(() => t.remove(), timeout);
}

document.addEventListener('click', function(e) {
    const m = e.target.closest('.mini-cart.disabled');
    if (!m) return;
    e.preventDefault();
    showToast('Your cart is empty. Add items first to view the cart.');
});

// toggle cart rating forms
document.addEventListener('click', function(e){
    const btn = e.target.closest('.cart-open-rate');
    if (!btn) return;
    const cid = btn.dataset.cartId;
    const form = document.getElementById('cart-rate-' + cid);
    if (!form) return;
    form.classList.toggle('visible');
});
