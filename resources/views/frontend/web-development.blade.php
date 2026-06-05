@extends('frontend.layouts.app')

<!-- For Meta Tags -->
@include('frontend.layouts.meta-tags')

@section('page_vite')
    @vite(['resources/css/pages/sub-services.css'])
@endsection

@section('css_files')


    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/devicon.min.css">
 
@endsection

@section('content')
 
    <!--=============== MAIN ===============-->
 
        <section class="hero">
            <div class="hero-container">

                <!-- LEFT CONTENT -->
                <div class="hero-content">
                    <h1>
                        Web <span> Development</span>
                    </h1>

                    <p>
                        ZENSOL Tech is a leading web development company in Boise, Idaho, delivering high-performance
                        custom websites and web applications for businesses across the USA. From simple business
                        websites to complex web platforms, we build fast, secure, and scalable solutions tailored to
                        your goals.

                        Our development approach focuses on performance, SEO optimization, and user experience, ensuring
                        your website not only looks great but converts visitors into customers.

                    </p>


                    <div class="hero-buttons">
                        <a href="{{ route('contact') }}" class="btn primary" style="color: #ffffff;">Request Free Audit</a>
                        <a href="tel:+12088046204" class="btn secondary" style="color: #b9c6e3;">📞 Schedule a Call</a>
                    </div>
                </div>

                <!-- RIGHT HERO VISUAL -->
                <div class="hero-visual">

                    <!-- Static Image -->
                    <img src="{{ asset('images/Web Development.png') }}" alt="Web Development" class="dashboard-img"
                       >

                    <!-- Floating Stats -->
                    <div class="floating-stat stat-1">⚡ Fast & Optimized</div>
                    <div class="floating-stat stat-2">📱 Mobile Responsive</div>
                    <div class="floating-stat stat-3">🔒 Secure & Scalable</div>

                </div>

            </div>
        </section>

        <section class="seo-services">
            <div class="container-fluid service-container">

                <h2 class="section-title text-center">Our Web Development Services</h2>
                <p class="section-subtitle text-center">
                    We design and develop high-performance websites and web applications that are secure, scalable, and
                    optimized for business growth.
                </p>

                <div class="row g-4 mt-4">

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-code-line"></i><br>
                            <span class="custom-h1">Website Development</span>
                            <p>We build custom websites tailored to your brand, business goals, and user experience —
                                ensuring fast performance and SEO optimization.</p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-layout-line"></i><br>
                            <span class="custom-h1">Frontend Development</span>
                            <p>We create modern, responsive, and visually engaging interfaces using the latest frontend
                                technologies for a seamless user experience.</p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-server-line"></i><br>
                            <span class="custom-h1">Backend Development</span>
                            <p>Our backend solutions ensure secure, scalable, and high-performance systems with robust
                                APIs and database architecture.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-shopping-cart-line"></i><br>
                            <span class="custom-h1">E-commerce Development</span>
                            <p>We develop powerful eCommerce websites with secure payment integration, optimized
                                checkout flows, and conversion-focused design.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-dashboard-line"></i><br>
                            <span class="custom-h1">CMS Development</span>
                            <p>We develop powerful eCommerce websites with secure payment integration, optimized
                                checkout flows, and conversion-focused design.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-tools-line"></i><br>
                            <span class="custom-h1">Website Maintenance & Support</span>
                            <p>We provide ongoing support, updates, security patches, and performance optimization to
                                keep your website running smoothly.
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <section class="tech-marquee">
            <div class="container-fluid  technology-container">

                <strong class="tech-title">Technologies We Work With</strong>
                <p class="section-subtitle text-center">
                    We work with modern technologies and frameworks to build fast,
                    scalable, and secure web applications.
                </p>

                <div class="marquee">
                    <div class="marquee-content">

                        <div class="skill"><i class="devicon-html5-plain colored"></i><span>HTML5</span></div>
                        <div class="skill"><i class="devicon-css3-plain colored"></i><span>CSS3</span></div>
                        <div class="skill"><i class="devicon-javascript-plain colored"></i><span>JavaScript</span></div>
                        <div class="skill"><i class="devicon-react-original colored"></i><span>React</span></div>
                        <div class="skill"><i class="devicon-php-plain colored"></i><span>PHP</span></div>
                        <div class="skill"><i class="devicon-laravel-plain colored"></i><span>Laravel</span></div>
                        <div class="skill"><i class="devicon-python-plain colored"></i><span>Python</span></div>
                        <div class="skill"><i class="devicon-django-plain colored"></i><span>Django</span></div>
                        <div class="skill"><i class="devicon-woocommerce-plain colored"></i><span>WooCommerce</span>
                        </div>
                        <div class="skill"><i class="devicon-magento-original colored"></i><span>Magento</span></div>

                        <!-- Again For Smooth  -->

                        <div class="skill"><i class="devicon-html5-plain colored"></i><span>HTML5</span></div>
                        <div class="skill"><i class="devicon-css3-plain colored"></i><span>CSS3</span></div>
                        <div class="skill"><i class="devicon-javascript-plain colored"></i><span>JavaScript</span></div>
                        <div class="skill"><i class="devicon-react-original colored"></i><span>React</span></div>
                        <div class="skill"><i class="devicon-php-plain colored"></i><span>PHP</span></div>
                        <div class="skill"><i class="devicon-laravel-plain colored"></i><span>Laravel</span></div>
                        <div class="skill"><i class="devicon-python-plain colored"></i><span>Python</span></div>
                        <div class="skill"><i class="devicon-django-plain colored"></i><span>Django</span></div>
                        <div class="skill"><i class="devicon-woocommerce-plain colored"></i><span>WooCommerce</span>
                        </div>
                        <div class="skill"><i class="devicon-magento-original colored"></i><span>Magento</span></div>


                    </div>
                </div>

            </div>
        </section>

        <section class="faq-section">
            <div class="container">

                <h3 class="section-title text-center">Frequently Asked Questions</h3>
                <p class="section-subtitle text-center">
                    Everything you need to know about our Web Development services.
                </p>

                <div class="faq-container mt-5">

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: What web development services do you offer?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: We offer custom website development, web application development, eCommerce
                                development,
                                CMS solutions, frontend and backend development, and ongoing maintenance.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: How long does it take to develop a website?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: A basic website takes 2–4 weeks, while complex web applications may take 2–6 months
                                depending on features and functionality.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: Do you provide responsive and mobile-friendly designs?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: Yes, all our websites are fully responsive and optimized for mobile, tablet, and
                                desktop
                                devices.

                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: Can you maintain and update my website after development?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: Yes, we provide ongoing maintenance, updates, security improvements, and performance
                                optimization.

                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: What technologies do you use for web development?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: We use modern technologies such as HTML5, CSS3, JavaScript, React, PHP, Laravel,
                                Python, and Django.
                            </p>
                        </div>
                    </div>


                </div>
            </div>
        </section>

        <section class="seo-contact-cta">
            <div class="cta-container">

                <h4>Ready to Build Your Dream Website?</h4>

                <p>
                    Let’s create a modern, high-performing website tailored to your business needs. From simple landing
                    pages to complex web applications, ZENSOL Tech helps you build digital experiences that drive
                    growth.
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

    <script>

        document.addEventListener("DOMContentLoaded", () => {
            const heroVisual = document.querySelector(".hero-visual");
            if (heroVisual) {
                // small delay for smooth effect
                setTimeout(() => {
                    heroVisual.classList.add("loaded");
                }, 200);
            }
        });


        const serviceCards = document.querySelectorAll(".service-card");

        window.addEventListener("scroll", () => {
            const trigger = window.innerHeight * 0.85;

            serviceCards.forEach((card, index) => {
                const top = card.getBoundingClientRect().top;

                if (top < trigger) {
                    setTimeout(() => {
                        card.classList.add("show");
                    }, index * 150); // smoother delay
                }
            });
        });


    </script>

@endpush