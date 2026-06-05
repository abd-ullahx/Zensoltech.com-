@extends('frontend.layouts.app')

<!-- For Meta Tags -->
@include('frontend.layouts.meta-tags')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
@section('content')

@section('body_class','about')

@section('page_vite')
  @vite(['resources/css/pages/about.css'])
@endsection

    <!--=============== MAIN ===============-->
   
        <!-- About Us Hero Section -->
        <section class="about-hero " style="padding-top: 30px;">
            <div class="container-fluid hero-container">
                <div class="row align-items-center gx-5">

                    <!-- Left Side: Text -->
                    <div class="col-lg-6 mb-4 mb-lg-0">
                        <h1 class="display-4 fw-bold">Our <span style="color: #1DC9A9; ;">Journey</span></h1>
                        <p class="lead">
                            Explore our story, innovation, and commitment to delivering
                            world-class digital solutions.ZENSOL GLOBAL TECHNOLOGIES LLC has grown and developed as the pioneer software
                            company in 16192 Coastal Highway Lewes, DE 19958 Sussex County United States with the vision to change the way that business firms work through the
                            incorporation of the advanced technology. Our mission right from our start has been to offer
                            quality and efficient and integrated business solution services to solve all operations
                            processes.
                        </p>
                    </div>

                    <!-- Right Side: CEO Image -->
                    <div class="col-lg-6 text-center">
                        <div class="ceo-image-wrapper">
                            <img src="{{ asset('images/CEO.jpeg') }}" alt="CEO Image"  class="img-fluid rounded-circle ceo-img">
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- Mission Section -->
        <section class="mission-section">
            <div class="container-fluid mission-container">
                <div class="row align-items-center">

                    <!-- Left Content -->
                    <div class="col-lg-6">

                        <!-- Tabs -->
                        <div class="mission-tabs mb-4">
                            <span class="tab-link active" data-tab="mission">Mission</span>
                            <span class="tab-link" data-tab="vision">Vision</span>
                            <span class="tab-link" data-tab="values">Values</span>
                        </div>

                        <!-- Tab Content -->
                        <div class="tab-content-wrapper position-relative">

                            <!-- Background Text 
                            <h2 class="bg-text">MISSION</h2> -->

                            <div class="tab-content active" id="mission">

                                <p>
                                    Our mission is to deliver intelligent technology solutions and structured business
                                    services that help organizations automate operations, improve efficiency, and grow
                                    sustainably in competitive global markets.<br>
                                    We focus on building AI-driven systems, scalable software solutions, and
                                    performance-oriented digital platforms that create measurable business impact and
                                    long-term success.
                                </p>

                            </div>

                            <div class="tab-content" id="vision">

                                <p>
                                    Our vision is to become a globally trusted partner in AI development, software
                                    solutions,
                                    and business expansion services, recognized for innovation, reliability, and
                                    operational
                                    excellence. <br>
                                    We aim to help businesses worldwide adopt modern technologies, strengthen their
                                    digital
                                    presence, and unlock new growth opportunities through intelligent systems.
                                </p>

                            </div>

                            <div class="tab-content" id="values">
                                <span class="custom-h2">Curiosity</span>
                                <p>
                                    We continuously explore new technologies and innovative approaches to build advanced
                                    AI solutions and software systems that solve complex business challenges.
                                </p>
                                <span class="custom-h2">Honesty</span>
                                <p>
                                    We believe in transparency, integrity, and ethical practices in every project,
                                    building long
                                    term trust with our clients and partners.
                                </p>
                                <span class="custom-h2">Positivity</span>
                                <p>
                                    We foster a collaborative and forward-thinking environment that encourages
                                    creativity,
                                    innovation, and excellence in software development and AI technologies.
                                </p>

                            </div>

                        </div>
                    </div>

                    <!-- Right Image -->
                    <div class="col-lg-6 text-center ">
                        <img src="{{ asset('images/Mission n Vision.png') }}" alt="Mission and Vision" class="img-fluid mission-img" loading="lazy">
                           
                    </div>

                </div>
            </div>
        </section>

       <!-- Team Section -->
<section class="team-section">
    <div class="container-fluid team-container">

        <!-- Heading -->
        <div class="team-header text-center mb-5">
            <h2>Meet The <span>Visionaries</span></h2>
            <p>Our team consists of experienced developers, engineers, designers, and technology
                specialists dedicated to building AI-powered solutions, web platforms, and mobile
                applications that drive business success.
                We combine innovation, technical excellence, and strategic thinking to deliver impactful
                digital products.</p>
        </div>

        <!-- Carousel Wrapper -->
        <div class="team-carousel-wrapper">
            
            <!-- Navigation Arrows -->
            <button class="team-arrow team-arrow-prev" id="teamPrev" aria-label="Previous">
                <i class="bi bi-chevron-left"></i>
            </button>
            <button class="team-arrow team-arrow-next" id="teamNext" aria-label="Next">
                <i class="bi bi-chevron-right"></i>
            </button>

            <!-- Carousel Track -->
            <div class="team-carousel" id="teamCarousel">
                
                <!-- Member 1: Javid Iqbal -->
                <div class="team-slide">
                    <div class="team-card">
                        <img src="{{ asset('images/') }}" alt="Javid Iqbal" loading="lazy">
                        <div class="overlay">
                            <span class="custom-h3">Javid Iqbal</span><br>
                            <span>Director</span>
                            <div class="social-icons">
                                <i class="bi bi-linkedin"></i>
                                <i class="bi bi-twitter"></i>
                                <i class="bi bi-envelope"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Member 2: Umar Javid -->
                <div class="team-slide">
                    <div class="team-card">
                        <img src="{{ asset('images/CEO.jpeg') }}" alt="Umar Javid" loading="lazy">
                        <div class="overlay">
                            <span class="custom-h3">Umar Javid</span><br>
                            <span>Founder & CEO</span>
                            <div class="social-icons">
                                <i class="bi bi-linkedin"></i>
                                <i class="bi bi-twitter"></i>
                                <i class="bi bi-envelope"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Member 3: Abdul Hadi -->
                <div class="team-slide">
                    <div class="team-card">
                        <img src="{{ asset('images/CTO.jpg') }}" alt="Abdul Hadi" loading="lazy">
                        <div class="overlay">
                            <span class="custom-h3">Abdul Hadi</span><br>
                            <span>Chief Technology Officer</span>
                            <div class="social-icons">
                                <i class="bi bi-linkedin"></i>
                                <i class="bi bi-twitter"></i>
                                <i class="bi bi-envelope"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Member 4: Anas Waleed -->
                <div class="team-slide">
                    <div class="team-card">
                        <img src="{{ asset('images/anas.webp') }}" alt="Anas Waleed" loading="lazy">
                        <div class="overlay">
                            <span class="custom-h3">Anas Waleed</span><br>
                            <span>Product Manager</span>
                            <div class="social-icons">
                                <i class="bi bi-linkedin"></i>
                                <i class="bi bi-twitter"></i>
                                <i class="bi bi-envelope"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Member 5: Khadija Akhtar -->
                <div class="team-slide">
                    <div class="team-card">
                        <img src="{{ asset('images/khadija-akhtar-640x640.jpg') }}" alt="Khadija Akhtar" loading="lazy">
                        <div class="overlay">
                            <span class="custom-h3">Khadija Akhtar</span><br>
                            <span>Requirements Analyst</span>
                            <div class="social-icons">
                                <i class="bi bi-linkedin"></i>
                                <i class="bi bi-twitter"></i>
                                <i class="bi bi-envelope"></i>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>
</section>
        <!-- Contact Section -->
        <section class="about-contact-cta">
            <div class="cta-container">

                <h3>Have a Mind to be a Partner?</h3>

                <p>
                    Transform your operations with intelligent AI automation.
                    Let’s build smart systems that save time, reduce costs, and
                    improve efficiency across your business.
                </p>

                <div class="cta-buttons">
                    <a href="{{ route('contact') }}" class="btn primary">
                        Let’s Work Together
                    </a>

                </div>

            </div>
        </section>
   

                 @push('scripts')
                 <script>
                document.addEventListener('DOMContentLoaded', function () {
    const carousel = document.getElementById('teamCarousel');
    const prevBtn = document.getElementById('teamPrev');
    const nextBtn = document.getElementById('teamNext');
    const slides = carousel.querySelectorAll('.team-slide');

    let currentIndex = 0;
    let slidesPerView = getSlidesPerView();
    const totalSlides = slides.length;
    const maxIndex = totalSlides - slidesPerView;

    // Get number of visible slides based on viewport
    function getSlidesPerView() {
        const width = window.innerWidth;
        if (width >= 1200) return 4;
        if (width >= 992) return 3;
        if (width >= 768) return 2;
        return 1;
    }

    // Update slidesPerView on resize and recalculate position
    function handleResize() {
        const newSlidesPerView = getSlidesPerView();
        if (newSlidesPerView !== slidesPerView) {
            slidesPerView = newSlidesPerView;
            // Clamp currentIndex to valid range
            const newMaxIndex = totalSlides - slidesPerView;
            currentIndex = Math.min(currentIndex, Math.max(0, newMaxIndex));
            updateCarousel();
        }
    }

    // Move carousel to current index
    function updateCarousel() {
        // Calculate slide width including gap
        const slideWidth = slides[0].offsetWidth;
        const gap = 24; // matches CSS gap
        const offset = currentIndex * (slideWidth + gap);
        
        carousel.style.transform = `translateX(-${offset}px)`;
        
        // Update button states
        prevBtn.disabled = currentIndex === 0;
        nextBtn.disabled = currentIndex >= totalSlides - slidesPerView;
    }

    // Slide Next (by 1)
    function slideNext() {
        if (currentIndex < totalSlides - slidesPerView) {
            currentIndex++;
            updateCarousel();
        }
    }

    // Slide Prev (by 1)
    function slidePrev() {
        if (currentIndex > 0) {
            currentIndex--;
            updateCarousel();
        }
    }

    // Event Listeners
    nextBtn.addEventListener('click', slideNext);
    prevBtn.addEventListener('click', slidePrev);

    // Touch/Swipe Support
    let touchStartX = 0;
    let touchEndX = 0;

    carousel.addEventListener('touchstart', function (e) {
        touchStartX = e.changedTouches[0].screenX;
    }, { passive: true });

    carousel.addEventListener('touchend', function (e) {
        touchEndX = e.changedTouches[0].screenX;
        handleSwipe();
    }, { passive: true });

    function handleSwipe() {
        const swipeThreshold = 50;
        const diff = touchStartX - touchEndX;
        
        if (Math.abs(diff) > swipeThreshold) {
            if (diff > 0) {
                slideNext(); // Swipe left → next
            } else {
                slidePrev(); // Swipe right → prev
            }
        }
    }

    // Keyboard navigation
    document.addEventListener('keydown', function (e) {
        if (e.key === 'ArrowLeft') slidePrev();
        if (e.key === 'ArrowRight') slideNext();
    });

    // Resize handler with debounce
    let resizeTimer;
    window.addEventListener('resize', function () {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(handleResize, 150);
    });

    // Initialize
    updateCarousel();
});
</script>
@endpush


         <!-- Chat Button -->
                 @include('frontend.layouts.chatbot')


@endsection  