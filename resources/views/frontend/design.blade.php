<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

   <link rel="icon" type="image/x-icon" href="{{ asset('images/zonsol-logo.png') }}">
    <title>UI/UX Design Services — Web & App Design Company | Zensol Tech</title>
    <meta name="description"
        content="Zensol Tech is a top web design & development company offering UI/UX design, wireframing, and responsive design services. Free audit.">

    <!-- Preconnect (performance boost) -->
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">

    <!-- CSS Reset -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/modern-css-reset/dist/reset.min.css">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- New Bootstrap  -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

    <!-- Icons Second -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/devicon.min.css">

    <!-- Icons Third -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/devicon.min.css">

    <!--=============== REMIXICONS ===============-->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/css/pages/sub-services.css', 'resources/js/app.js'])
</head>

<body>

    <!--=============== HEADER ===============-->
    <header class="header">

        <div class="header-top">
            <div class="container header-top-content">

                <div class="header-email">
                    <a href="mailto:sales@zensoltech.com">
                        <i class="ri-mail-line"></i> sales@zensoltech.com
                    </a>
                </div>

                <div class="header-sales">
                    <a href="tel:+12088046204">
                        <i class="ri-phone-line"></i> Sales: +1 208-804-6204
                    </a>
                </div>

                <div class="header-cta">
                    <a href="{{ route('contact') }}" class="quote-btn">Get Quote</a>
                </div>

            </div>
        </div>

        <nav class="nav container">
            <div class="nav__data">

                <!--=============== Nav logo  
                <a href="index.html" class="nav__logo">
                    <i class="ri-code-s-slash-line"></i><span style="font-size: 1.5rem;">Zensol</span>
                </a> ===============-->


                <a href="/" class="nav__logo d-flex align-items-center gap-2">
                    <img src="{{ asset('images/zonsol-logo.png') }}" alt="Zensol Logo" class="nav-logo-img">
                    <span style="font-size: 1.6rem;">ZENSOL</span>
                </a>

                <div class="nav__toggle" id="nav-toggle">
                    <i class="ri-menu-line nav__toggle-menu"></i>
                    <i class="ri-close-line nav__toggle-close"></i>
                </div>
            </div>

            <!--=============== NAV MENU ===============-->
            <div class="nav__menu" id="nav-menu">
                <ul class="nav__list">
                    <li>
                        <a href="/" class="nav__link">Home</a>
                    </li>

                    <!--=============== DROPDOWN 1 ===============-->
                    <li class="dropdown__item">
                        <div class="nav__link dropdown__button">
                            Services <i class="ri-arrow-down-s-line dropdown__arrow"></i>
                        </div>

                        <div class="dropdown__container">
                            <div class="dropdown__content">
                                <div class="dropdown__group">
                                    <div class="dropdown__icon">
                                        <i class="ri-bar-chart-line"></i>
                                    </div>

                                    <a href="{{ route('digitalmarketing') }}"><span class="dropdown__title">Digital
                                            Marketing</span></a>

                                    <ul class="dropdown__list">
                                        <li>
                                            <a href="{{ route('searchengineoptimization') }}" class="dropdown__link">Search
                                                Engine Optimization</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('socialmediamarketing') }}"  class="dropdown__link">Social Media
                                                Marketing</a>
                                        </li>
                                        <li>  
                                            <a href="{{ route('searchenginemarketing') }}" class="dropdown__link">Search Engine
                                                Marketing </a>
                                        </li>
                                        <li>
                                            <a href="{{ route('googleads') }}" class="dropdown__link">Google Ads</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('socialmedia') }}" class="dropdown__link">Social Media</a>
                                        </li>

                                    </ul>
                                </div>

                                <div class="dropdown__group">
                                    <div class="dropdown__icon">
                                        <i class="ri-brain-line"></i>
                                    </div>

                                    <a href="{{ route('artificialintelligence') }}"><span class="dropdown__title">Artificial
                                            Intelligence</span></a>

                                    <ul class="dropdown__list">
                                        <li>
                                            <a href="{{ route('machinelearning') }}" class="dropdown__link">Machine Learning</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('naturallanguageprocessing') }}" class="dropdown__link">Natural
                                                Language Processing</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('aiautomation') }}" class="dropdown__link">Ai Automation</a>
                                        </li>
                                    </ul>
                                </div>

                                <div class="dropdown__group">
                                    <div class="dropdown__icon">
                                        <i class="ri-code-s-slash-line"></i>
                                    </div>

                                    <a href="{{ route('softwaredevelopment') }}"><span class="dropdown__title">Software
                                            Development</span></a>

                                    <ul class="dropdown__list">
                                        <li>
                                            <a href="{{ route('webdevelopment') }}" class="dropdown__link">Web development</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('mobileapps') }}" class="dropdown__link">Mobile Apps</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('customsoftware') }}" class="dropdown__link">Custom Software</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('UI&UXdesign') }}" class="dropdown__link">UI / UX Design</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </li>

                    <!--=============== DROPDOWN 2 ===============-->
                    <li class="dropdown__item">
                        <div class="nav__link dropdown__button">
                            Industries <i class="ri-arrow-down-s-line dropdown__arrow"></i>
                        </div>

                        <div class="dropdown__container">
                            <div class="dropdown__content industries-grid">

                                <div class="industry-item">
                                    <div class="industry-icon">
                                        <i class="ri-shopping-cart-line"></i>
                                    </div>
                                    <a href="{{ route('e-commerce') }}"><span class="dropdown__title">E-Commerce &
                                            Retail</span></a>
                                    <span class="dropdown__desc">High-conversion digital shopping experiences</span>
                                </div>

                                <div class="industry-item">
                                    <div class="industry-icon">
                                        <i class="ri-heart-pulse-line"></i>
                                    </div> 
                                    <a href="{{ route('healthcare') }}"><span class="dropdown__title">Healthcare & Life
                                            Sciences</span></a>
                                    <span class="dropdown__desc">Secure professional medical digital platforms</span>
                                </div>
                        
                                <div class="industry-item">
                                    <div class="industry-icon">
                                        <i class="ri-book-line"></i>
                                    </div>
                                    <a href="{{ route('education') }}"><span class="dropdown__title">Education</span></a>
                                    <span class="dropdown__desc">Accessible intuitive learning portals online</span>
                                </div>

                                <div class="industry-item">
                                    <div class="industry-icon">
                                        <i class="ri-truck-line"></i>
                                    </div> 
                                    <a href="{{ route('supplychain') }}"><span class="dropdown__title">Logistics & Supply
                                            Chain</span></a>
                                    <span class="dropdown__desc">Intelligent global operations tracking solutions</span>
                                </div>

                                <div class="industry-item">
                                    <div class="industry-icon">
                                        <i class="ri-car-line"></i> 
                                    </div>
                                    <a href="{{ route('automotive') }}"><span class="dropdown__title">Automotive</span></a>
                                    <span class="dropdown__desc">Custom tech solutions for auto dealerships</span>
                                </div>

                                <div class="industry-item">
                                    <div class="industry-icon">
                                        <i class="ri-bank-line"></i>
                                    </div> 
                                    <a href="{{ route('fintech') }}"><span class="dropdown__title">Fintech & Enterprise
                                            Software</span></a>
                                    <span class="dropdown__desc">Efficient advanced financial software platforms</span>
                                </div>

                                <div class="industry-item">
                                    <div class="industry-icon">
                                        <i class="ri-flight-takeoff-line"></i>
                                    </div> 
                                    <a href="{{ route('travel') }}"><span class="dropdown__title">Travel & Tourism</span></a>
                                    <span class="dropdown__desc">Engaging immersive travel booking platforms</span>
                                </div>

                                <div class="industry-item">
                                    <div class="industry-icon">
                                        <i class="ri-briefcase-line"></i>
                                    </div>
                                    <a href="{{ route('professionalservice') }}"><span class="dropdown__title">Professional
                                            Services</span></a>
                                    <span class="dropdown__desc">Authority-boosting strategic service promotion</span>
                                </div>
                            </div>
                        </div>
                    </li>


                    <li>
                        <a href="{{ route('portfolio') }}" class="nav__link">Portfolio</a>
                    </li>

                    <!--=============== DROPDOWN 3 ===============-->
                    <li class="dropdown__item">
                        <div class="nav__link dropdown__button">
                            Company <i class="ri-arrow-down-s-line dropdown__arrow"></i>
                        </div>

                        <div class="dropdown__container">
                            <div class="dropdown__content">
                                <div class="dropdown__group">
                                    <div class="dropdown__icon">
                                        <i class="ri-community-line"></i>
                                    </div>

                                    <a href="#"><span class="dropdown__title">About</span></a>

                                    <ul class="dropdown__list">

                                        <li>
                                            <a href="{{ route('about') }}"  class="dropdown__link">About us</a>
                                        </li>
                                        <li>
                                            <a href= "{{ route('contact') }}" class="dropdown__link">Contact us</a>
                                        </li>

                                    </ul>
                                </div>

                                <div class="dropdown__group">
                                    <div class="dropdown__icon">
                                        <i class="ri-edit-box-line"></i>
                                    </div>
                                    <a href="{{ route('blog') }}"><span class="dropdown__title">Blog</span></a>
                                    <ul class="dropdown__list">

                                        <li>
                                            <a href="{{ route('digitalmarketingblog') }}"  class="dropdown__link">Digital
                                                Marketing</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('artificialintelligenceblog') }}"
                                                class="dropdown__link">Artificial Intelligence</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('softwaredevelopmentblog') }}"
                                                class="dropdown__link">Software Development</a>
                                        </li>

                                    </ul>

                                </div>

                                <div class="dropdown__group">
                                    <div class="dropdown__icon">
                                      <i class="ri-calendar-event-line"></i>
                                    </div>
                                    <a href="{{ route('mobilityservices') }}"><span class="dropdown__title">Events & Mobility Services</span></a>
                                </div>

                                <!-- ✅ Image panel — ONLY in Company dropdown -->
                                <div class="company-dd-img">
                                 <a href="{{ route('mobilityservices') }}"><img src="{{ asset('images/global events and mobility.png') }}"
                                        alt="ZENSOL Global Technology" /> </a>
                                    <p class="company-dd-caption">Global Business Mobility</p>
                                </div>

                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </nav>

    </header>

    <!--=============== MAIN ===============-->
    <main id="main">

        <section class="hero">
            <div class="hero-container">

                <!-- LEFT CONTENT -->
                <div class="hero-content">
                    <h1>
                        UI / UX <span> Design</span>
                    </h1>

                    <p>
                        ZENSOL Tech is a web design and development company in Boise, Idaho, delivering high-performance
                        UI/UX design services for websites, web apps, and mobile applications. We create user-centered,
                        mobile-first designs that enhance usability, increase engagement, and improve conversion rates
                        for businesses across the USA.

                        Our UI/UX design approach combines UX research, modern visual design, and data-driven
                        optimization to build digital experiences that not only look great — but drive real business
                        results.

                    </p>


                    <div class="hero-buttons">
                        <a href="{{ route('contact') }}" class="btn primary" style="color: #ffffff;">Request Free Audit</a>
                        <a href="tel:+12088046204" class="btn secondary" style="color: #b9c6e3;">📞 Schedule a Call</a>
                    </div>
                </div>

                <!-- RIGHT HERO VISUAL -->
                <div class="hero-visual">

                    <!-- Static Image -->
                    <img src="{{ asset('images/UI UX.png') }}" alt="UI/UX Design" class="dashboard-img" loading="lazy" width="800" height="600">>

                    <!-- Floating Stats -->
                    <div class="floating-stat stat-1">🎨 Modern Interface</div>
                    <div class="floating-stat stat-2">📱 User-Centered Design</div>
                    <div class="floating-stat stat-3">⚡ Smooth Experience</div>

                </div>

            </div>
        </section>


        <section class="seo-services">
            <div class="container-fluid service-container">

                <h2 class="section-title text-center">Our UI / UX Design Services</h2>
                <p class="section-subtitle text-center">
                    We design intuitive, user-friendly, and visually engaging digital experiences that improve
                    usability, boost engagement, and increase conversions.
                </p>

                <div class="row g-4 mt-4">

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-layout-4-line"></i><br>
                            <span class="custom-h1">User Interface (UI) Design</span>
                            <p> We design modern, visually appealing interfaces aligned with your brand identity. Our UI
                                design focuses on clarity, consistency, and attractive layouts that enhance digital
                                experiences across web and mobile platforms.</p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-user-smile-line"></i><br>
                            <span class="custom-h1">User Experience (UX) Design</span>
                            <p> Our UX experts focus on usability, accessibility, and user behavior
                                to create seamless journeys that improve engagement and satisfaction.</p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-pencil-ruler-2-line"></i><br>
                            <span class="custom-h1">Wireframing & Prototyping</span>
                            <p>We build interactive wireframes and prototypes to visualize your product before
                                development. This helps identify issues early and ensures a smooth design-to-development
                                process.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-palette-line"></i><br>
                            <span class="custom-h1">Visual & Interaction Design</span>
                            <p> We create engaging visual elements, micro-interactions, and animations that enhance user
                                engagement and bring your product to life.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-smartphone-line"></i><br>
                            <span class="custom-h1">Responsive Design</span>
                            <p>We design mobile-first and mobile responsive interfaces that work flawlessly across all
                                devices — ensuring consistent user experience and better Google rankings.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-tools-line"></i><br>
                            <span class="custom-h1">Design Optimization</span>
                            <p>
                                We improve existing designs through UX audits, user flow improvements, and conversion
                                optimization — helping you increase performance and user satisfaction.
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
                    We use modern design tools and platforms to create intuitive,
                    visually stunning, and user-centered digital experiences.
                </p>

                <div class="marquee">
                    <div class="marquee-content">

                        <div class="skill"><i class="devicon-figma-plain colored"></i><span>Figma</span></div>
                        <div class="skill"><i class="devicon-xd-plain colored"></i><span>Adobe XD</span></div>
                        <div class="skill"><i class="devicon-sketch-line colored"></i><span>Sketch</span></div>
                        <div class="skill"><i class="devicon-photoshop-plain colored"></i><span>Photoshop</span></div>
                        <div class="skill"><i class="devicon-illustrator-plain colored"></i><span>Illustrator</span>
                        </div>
                        <div class="skill"><i class="devicon-aftereffects-plain colored"></i><span>After Effects</span>
                        </div>
                        <div class="skill"><i class="devicon-framermotion-plain colored"></i><span>Framer</span></div>

                        <!-- Duplicate for smooth marquee -->
                        <div class="skill"><i class="devicon-figma-plain colored"></i><span>Figma</span></div>
                        <div class="skill"><i class="devicon-xd-plain colored"></i><span>Adobe XD</span></div>
                        <div class="skill"><i class="devicon-sketch-line colored"></i><span>Sketch</span></div>
                        <div class="skill"><i class="devicon-photoshop-plain colored"></i><span>Photoshop</span></div>
                        <div class="skill"><i class="devicon-illustrator-plain colored"></i><span>Illustrator</span>
                        </div>
                        <div class="skill"><i class="devicon-aftereffects-plain colored"></i><span>After Effects</span>
                        </div>
                        <div class="skill"><i class="devicon-framermotion-plain colored"></i><span>Framer</span></div>


                    </div>
                </div>

            </div>
        </section>


        <section class="faq-section">
            <div class="container">

                <h3 class="section-title text-center">Frequently Asked Questions</h3>
                <p class="section-subtitle text-center">
                    Everything you need to know about our UI/UX Design services.
                </p>

                <div class="faq-container mt-5">

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: What is UI/UX design?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: UI/UX design combines visual interface design and user experience strategy to create
                                intuitive and engaging digital products. It ensures that users can easily navigate and
                                interact with your website or application.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: Why is UI/UX design important for my business?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>A: UI/UX design directly impacts user engagement, conversion rates, and customer
                                satisfaction. A well-designed interface helps retain users, reduce bounce rates, and
                                increase revenue.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: Do you create wireframes and prototypes?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: Yes, we create both low-fidelity wireframes and high-fidelity interactive prototypes
                                to visualize your product before development and ensure better results.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: Can you redesign an existing website or app?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: Yes, we provide redesign services by analyzing your current UI/UX, identifying
                                issues,
                                and improving usability and performance.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: What tools do you use for UI/UX design?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: We use tools like Figma, Adobe XD, Sketch, Photoshop, and Framer to create modern and
                                scalable UI/UX designs.
                            </p>
                        </div>
                    </div>


                </div>
            </div>
        </section>


        <section class="seo-contact-cta">
            <div class="cta-container">

                <h4>Have an Idea? Let’s Build It Together</h4>

                <p>
                    Great design is more than visuals. We create intuitive, engaging, and conversion-focused user
                    experiences that help your business stand out.

                    Whether you need a website design, mobile app UI, or a complete product redesign — Zensol Tech
                    delivers results that drive growth.

                </p>

                <div class="cta-buttons">
                    <a href="{{ route('contact') }}" class="btn primary">
                        🚀 Contact Us Now
                    </a>

                </div>

            </div>
        </section>


    </main>

    <!--=============== FOOTER ===============-->
    <footer id="site-footer" class="pt-5">
        <div class="container">
            <div class="row  gy-4">

                <!-- Company -->
                <div class="col-md-4">

                    <!-- Logo -->
                    <img src="{{ asset('images/zonsol-logo.png') }}" alt="Zensol Tech Logo" class="footer-logo mb-2"
                        loading="lazy">

                    <span class="fw-bold">ZENSOL Tech</span>
                    <p class="small">
                        ZENSOL GLOBAL TECHNOLOGIES is a multinational USA-based digital marketing and software development agency helping US businesses grow through AI-powered strategies and custom technology solutions.
                    </p>
                    <!-- Social Icons -->
                    <div class="footer-social mt-3">
                        <a href="https://www.facebook.com/share/1B1U6tGvtx/" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://www.instagram.com/zensoltech?igsh=MTduaHJ0Y2xzbWFyZA==" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="https://www.linkedin.com/company/zensoltech/" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                    </div>

                    <!-- Identity & Trust -->
                    <div class="identity-trust mt-3">
                        <small class="footer-trust-title d-block">Identity & Trust</small>

                        <div class="trust-brand d-flex align-items-center gap-2 mt-1">
                            
                            <img src="{{ asset('images/Technosofts-logo.png') }}" alt="Technosoft Logo"
                                class="technosoft-logo" loading="lazy">

                            <a href="https://technosofts.net" target="_blank" class="trust-badge">
                                Powered by Technosoft – 15+ Years of Engineering
                            </a>
                        </div>

                    </div>

                </div>

                <!-- Links -->
                <div class="col-md-2">
                    <span class="fw-semibold">Quick Links</span>
                    <ul class="list-unstyled">
                        <li><a href="/" class="footer-link">Home</a></li>
                        <li><a href="{{ route('portfolio') }}" class="footer-link">Portfolio</a></li>
                        <li><a href="{{ route('about') }}" class="footer-link">Company</a></li>
                        <li><a href="#" class="footer-link">Privacy Policy</a></li>
                        <li><a href="#" class="footer-link">Terms & Conditions</a></li>
                    </ul>
                </div>

                <!-- Services -->
                <div class="col-md-3">
                    <span class="fw-semibold">Services</span>
                    <ul class="list-unstyled small">
                        <li><a href="{{ route('digitalmarketing') }}" class="footer-link">Digital Marketing</a></li>
                        <li><a href="{{ route('artificialintelligence') }}" class="footer-link">Artificial Intelligence</a></li>
                        <li><a href="{{ route('softwaredevelopment') }}" class="footer-link">Software Development</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div class="col-md-3">
                    <span class="fw-semibold">Contact</span>
                    
                    <p class="small">
                        <strong style="font-weight: bold; color:white;"> USA Office</strong><br>
                        ZENSOL GLOBAL TECHNOLOGIES LLC
                        <br>16192 Coastal Highway Lewes, DE 19958 Sussex County United States
                    </p>
                    <p class="small mb-1"> <a href="tel:+1 208-804-6204" class="color">📞 +1 208-804-6204 </a>

                    </p>
                    <p class="small mb-1"> <a href="mailto:sales@zensoltech.com" class="color">📧 sales@zensoltech.com</a>
                    </p>

                </div>

                <!-- Contact
                <div class="footer-map mt-3">

                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d2773.270113903172!2d74.51607657417892!3d32.50675643981432!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zMzLCsDMwJzI0LjMiTiA3NMKwMzEnMTQuNSJF!5e1!3m2!1sen!2s!4v1774974264560!5m2!1sen!2s"
                        width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>

                </div>  -->

            </div>

            <hr class="border-secondary mt-4">

            <div class="text-center small pb-3 year-text">
                © <span class="year" id="currentYear"></span> ZENSOL Tech. All rights reserved.
            </div>
        </div>

    </footer>

    <!--=============== MAIN JS ===============-->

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


    <!-- Chat Button -->
     @include('frontend.layouts.chatbot')

</body>

</html>