<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instructor Evaluation System</title>
    <link rel="stylesheet" href="{{ asset('css/evaluate.css') }}">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

<header>
    <h2>InstructorEval</h2>
    <nav>
        <a href="/login">Login</a>
        <a href="/register" class="btn">Sign Up</a>
    </nav>
</header>

<section class="hero">
    <div class="hero-text">
        <h1>Instructor Evaluation System</h1>
        <p>A simple and professional platform for students to evaluate instructors and help improve teaching quality.</p>
        <div class="buttons">
            <a href="/login" class="btn-primary">Get Started</a>
            <a href="/evaluate" class="btn-outline">Evaluate Instructor</a>
        </div>
    </div>
</section>

<section class="carousel-section">
    <div class="carousel-container">
        <div class="carousel-wrapper">
            <div class="carousel-slide active">
                <img src="{{ asset('IT-Faculty.png') }}" alt="IT Faculty" style="width: 100%; height: 100%; object-fit: cover;">
            </div>
            <div class="carousel-slide">
                <img src="{{ asset('IT-Faculty-2.png') }}" alt="Carousel Image 2" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                <div class="carousel-placeholder" style="display: none;">
                    <p>Add your second image here</p>
                    <small>Replace 'carousel-2.jpg' with your image path</small>
                </div>
            </div>
            <div class="carousel-slide">
                <img src="{{ asset('images/carousel-3.jpg') }}" alt="Carousel Image 3" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                <div class="carousel-placeholder" style="display: none;">
                    <p>Add your third image here</p>
                    <small>Replace 'carousel-3.jpg' with your image path</small>
                </div>
            </div>
        </div>
        <button class="carousel-btn carousel-prev" onclick="moveCarousel(-1)">&#10094;</button>
        <button class="carousel-btn carousel-next" onclick="moveCarousel(1)">&#10095;</button>
        <div class="carousel-indicators">
            <span class="indicator active" onclick="currentSlide(1)"></span>
            <span class="indicator" onclick="currentSlide(2)"></span>
            <span class="indicator" onclick="currentSlide(3)"></span>
        </div>
    </div>
</section>

<section class="features">
    <h2>System Features</h2>
    <div class="feature-grid">
        <div class="feature-box">
            <h3>Student Evaluations</h3>
            <p>Students can easily evaluate instructors using a clean and simple form.</p>
        </div>
        <div class="feature-box">
            <h3>Secure Login</h3>
            <p>Role-based access for Admin, Instructor, and Student users.</p>
        </div>
        <div class="feature-box">
            <h3>Reports & Feedback</h3>
            <p>Admins can view evaluation results to improve teaching performance.</p>
        </div>
    </div>
</section>

<footer>
    &copy; {{ date('Y') }} Instructor Evaluation System. All rights reserved.
</footer>

<script>
let currentCarouselSlide = 0;
const slides = document.querySelectorAll('.carousel-slide');
const indicators = document.querySelectorAll('.indicator');
const totalSlides = slides.length;

function showSlide(n) {
    if (n >= totalSlides) {
        currentCarouselSlide = 0;
    } else if (n < 0) {
        currentCarouselSlide = totalSlides - 1;
    } else {
        currentCarouselSlide = n;
    }

    slides.forEach(slide => slide.classList.remove('active'));
    indicators.forEach(indicator => indicator.classList.remove('active'));

    slides[currentCarouselSlide].classList.add('active');
    indicators[currentCarouselSlide].classList.add('active');
}

function moveCarousel(direction) {
    showSlide(currentCarouselSlide + direction);
}

function currentSlide(n) {
    showSlide(n - 1);
}

// Auto-play carousel
let carouselInterval = setInterval(() => {
    moveCarousel(1);
}, 5000);

// Pause on hover
const carouselContainer = document.querySelector('.carousel-container');
if (carouselContainer) {
    carouselContainer.addEventListener('mouseenter', () => {
        clearInterval(carouselInterval);
    });

    carouselContainer.addEventListener('mouseleave', () => {
        carouselInterval = setInterval(() => {
            moveCarousel(1);
        }, 5000);
    });
}

// Initialize first slide
showSlide(0);
</script>

</body>
</html>
