@extends('frontend.layouts.app')

<!-- For Meta Tags -->
@include('frontend.layouts.meta-tags')

@section('page_vite')
    @vite(['resources/css/pages/industries.css'])
@endsection

@section('css_files')
 

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/devicon.min.css">
    <link rel="stylesheet" href="https://unpkg.com/@coreui/icons/css/all.min.css">

@endsection

@section('content')

    <!--=============== MAIN ===============-->
    
        <!-- HERO SECTION -->

        <section class="hero">
            <div class="hero-container">

                <!-- LEFT CONTENT -->
                <div class="hero-content">
                    <h1>E-Commerce & Retail <span>Solutions</span></h1>

                    <p>
                        We create intuitive, visually engaging, and user-centered designs that
                        enhance digital experiences. Our UI/UX design process focuses on usability,
                        accessibility, and modern design trends to ensure your website or application
                        delivers a seamless and enjoyable experience for users.
                    </p>


                    <div class="hero-buttons">
                        <a href="{{ route('contact') }}" class="btn primary" style="color: #ffffff;">Start Your Project</a>
                        <a href="{{ route('portfolio') }}"  class="btn secondary" style="color: #b9c6e3;">View Portfolio</a>
                    </div>
                </div>

                <!-- RIGHT HERO VISUAL -->
                <div class="hero-visual">

                    <!-- Static Image --> 
                    <img src="{{ asset('images/e-commerce.png') }}"  alt="E-commerce" class="dashboard-img">

                </div>

            </div>
        </section>

        <section class="sd-why">

            <h2 class="sd-title">E-Commerce Challenges We Solve</h2>

            <div class="sd-why-grid">

                <!-- 1 -->
                <div class="sd-why-card">
                     <i class="fa-solid fa-chart-line"></i><br>
                    <span class="custom-h4">Low Conversion</span>
                    <p>Optimized shopping experiences that increase checkout conversion.</p>
                </div>

                <!-- 2 -->
                <div class="sd-why-card">
                    <i class="fa-solid fa-mobile-screen"></i><br>
                    <span class="custom-h4">Mobile Experience</span>
                    <p>Mobile-first e-commerce design for modern customers.</p>
                </div>

                <!-- 3 -->
                <div class="sd-why-card">
                    <i class="fa-solid fa-bolt"></i><br>
                    <span class="custom-h4">Slow Performance</span>
                    <p>Lightning-fast websites built with modern technology.</p>
                </div>

                <!-- 4 -->
                <div class="sd-why-card">
                     <i class="fa-solid fa-box"></i><br>
                    <span class="custom-h4">Inventory Systems</span>
                    <p>Smart inventory and product management solutions.</p>
                </div>

            </div>

        </section>

        <!-- SERVICES -->
        <section class="services">

            <h3 class="section-title">Our E-Commerce Services</h3>

            <div class="services-grid">

                <div class="service-card">
                    <i class="fa-solid fa-cart-shopping"></i><br>
                    <span class="custom-h4">Custom E-Commerce</span>
                    <p>Fully customized online store development.</p>
                </div>

                <div class="service-card">
                    <i class="fa-brands fa-shopify"></i><br>
                    <span class="custom-h4">Shopify Development</span>
                    <p>Professional Shopify store design & optimization.</p>
                </div>

                <div class="service-card">
                    <i class="fa-solid fa-store"></i><br>
                    <span class="custom-h4">WooCommerce</span>
                    <p>Scalable WooCommerce store development.</p>
                </div>

                <div class="service-card">
                    <i class="fa-solid fa-credit-card"></i><br>
                    <span class="custom-h4">Payment Integration</span>
                    <p>Secure payment gateways and checkout systems.</p>
                </div>

            </div>
        </section>

        <!-- PLATFORMS -->
        <section class="platforms">

            <h4 class="section-title">Platforms We Work With</h4>

            <div class="platform-grid">

                <div class="tech-item">
                    <i class="devicon-react-original colored"></i>
                    <span>React</span>
                </div>

                <div class="tech-item">
                    <i class="devicon-laravel-plain colored"></i>
                    <span>Laravel</span>
                </div>

                <div class="tech-item">
                    <i class="devicon-magento-original colored"></i>
                    <span>Magento</span>
                </div>

                <div class="tech-item">
                    <i class="devicon-woocommerce-plain colored"></i>
                    <span>WooCommerce</span>
                </div>

                <div class="tech-item">
                    <i class="cib-shopify"></i>
                    <span>Shopify</span>
                </div>

                <div class="tech-item">
                    <i class="devicon-nodejs-plain colored"></i>
                    <span>Node.js</span>
                </div>



            </div>

        </section>

        <section class="faq-section">

            <h5 class="section-title">Frequently Asked Questions</h5>

            <div class="faq-container">

                <div class="faq-item">
                    <button class="faq-question">
                        What e-commerce platforms do you develop?
                        <span class="icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>We develop e-commerce platforms using Shopify, WooCommerce, Magento, and custom solutions
                            using Laravel and React.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question">
                        Can you redesign my existing online store?
                        <span class="icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>Yes, we can redesign and optimize your existing e-commerce store to improve user experience,
                            performance, and conversions.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question">
                        Do you integrate payment gateways?
                        <span class="icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>Yes, we integrate secure payment gateways such as Stripe, PayPal, and other regional payment
                            solutions.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question">
                        How long does it take to build an e-commerce website?
                        <span class="icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>The timeline depends on the project complexity. Most e-commerce projects take between 3 to 8
                            weeks.</p>
                    </div>
                </div>

            </div>

        </section>

        <!-- CTA -->
        <section class="seo-contact-cta">
            <div class="cta-container">

                <h6>Ready to Build Your E-Commerce Platform?</h6>

                <p>
                    Start your online store with scalable and secure technology.
                </p>

                <div class="cta-buttons">
                    <a href="{{ route('contact') }}" class="btn primary">
                        🚀 Contact Us Now
                    </a>

                </div>

            </div>
        </section>

        <!-- Chat Button -->
   
     @include('frontend.layouts.chatbot')

@endsection

@push('scripts') 

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>


    <!-- 🔥 JS -->
    <script>

        const whyCards = document.querySelectorAll(".sd-why-card");

        window.addEventListener("scroll", () => {
            const trigger = window.innerHeight * 0.85;

            whyCards.forEach((card, index) => {
                const top = card.getBoundingClientRect().top;

                if (top < trigger) {
                    setTimeout(() => {
                        card.classList.add("show");
                    }, index * 200);
                }
            });
        });

        const serviceCards = document.querySelectorAll(".service-card");

        window.addEventListener("scroll", () => {
            const trigger = window.innerHeight * 0.85;

            serviceCards.forEach((card, index) => {
                const top = card.getBoundingClientRect().top;

                if (top < trigger) {
                    setTimeout(() => {
                        card.classList.add("show");
                    }, index * 200);
                }
            });
        });




    </script>

@endpush
