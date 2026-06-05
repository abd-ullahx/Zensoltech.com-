<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="icon" type="image/x-icon" href="{{ asset('images/zonsol-logo.png') }}">
    <title>Global Events & Business Mobility | ZENSOL Global Technologies</title>
    <meta name="description"
        content="ZENSOL supports businesses through structured advisory and coordination services for international participation, networking, and documentation support.">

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

    <!--=============== CSS ===============-->
    @vite(['resources/css/app.css', 'resources/css/pages/global-business.css', 'resources/js/app.js'])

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

        <!-- HERO -->
        <section class="hero-section">
            <div class="hero-bg"></div>

            <div class="container">
                <div class="hero-content">
                    <div class="division-badge">
                        <span class="badge-dot"></span>
                        Multinational Business Mobility Division
                    </div>

                    <h1 class="hero-title">
                        Global Events &amp; Business Mobility
                    </h1>

                    <p class="hero-desc">
                        ZENSOL Global Technologies, a <strong>multinational company</strong> with operations in
                        Pakistan, United States, supports businesses,
                        professionals, and organizations through structured advisory and coordination services
                        related to international participation, networking, and documentation support.
                    </p>

                    <div class="hero-btns">
                        <a href="#" class="btn-primary-z">
                            Explore Services &nbsp;→
                        </a>
                        <a href="{{ route('contact') }}" class="btn-outline-z">
                            Contact Us
                        </a>
                    </div>
                </div>
            </div>

        </section>

        <!-- ══ WHAT WE DO SECTION ══════════════════════════════════════ -->
        <section class="what-we-do-section">
            <div class="container">

                <!-- Header -->
                <div class="text-center wwd-header">
                    <span class="wwd-eyebrow">What We Do</span>
                    <h2 class="wwd-title">Structured International Coordination &amp; Advisory</h2>
                    <p class="wwd-desc">
                        Our Global Events &amp; Business Mobility Division is designed to help clients approach
                        international opportunities in a more organized, professional, and compliance-aware way.
                        We focus on process support, communication coordination, and structured advisory services.
                    </p>
                </div>

                <!-- Feature Cards -->
                <div class="wwd-cards-grid">
                    <div class="wwd-card">
                        <div class="wwd-icon">📋</div>
                        <div class="wwd-card-label">Advisory-Focused</div>
                    </div>
                    <div class="wwd-card">
                        <div class="wwd-icon">⚖️</div>
                        <div class="wwd-card-label">Compliance-Aware</div>
                    </div>
                    <div class="wwd-card">
                        <div class="wwd-icon">📄</div>
                        <div class="wwd-card-label">Documentation Support</div>
                    </div>
                    <div class="wwd-card">
                        <div class="wwd-icon">🤝</div>
                        <div class="wwd-card-label">Professional Coordination</div>
                    </div>
                </div>

                <!-- CTA Banner -->
                <div class="wwd-cta-banner">
                    <div class="wwd-cta-accent"></div>
                    <div class="wwd-cta-text">
                        <p class="wwd-cta-title">Ready to Expand Internationally?</p>
                        <p class="wwd-cta-sub">Discover how our multinational expertise supports global participation
                        </p>
                    </div>
                    <a href="{{ route('contact') }}" class="wwd-cta-btn">Get Started &nbsp;→</a>
                </div>

            </div>
        </section>

        <!-- ══ OUR SERVICES SECTION ═════════════════════════════════════ -->
        <section class="services-section">
            <div class="container">
                <div class="text-center svc-header">
                    <span class="svc-eyebrow">Our Services</span>
                    <h3 class="svc-title">Comprehensive International Business Support</h3>
                </div>
                <div class="svc-grid">
                    <div class="svc-card">
                        <div class="svc-icon">🏢</div>
                        <strong class="svc-card-title">International IT Events</strong>
                        <p class="svc-card-desc">We assist clients in preparing for international exhibitions,
                            conferences, and professional technology events through participation planning and
                            coordination support.</p>
                    </div>
                    <div class="svc-card">
                        <div class="svc-icon">👥</div>
                        <strong class="svc-card-title">Delegation Coordination</strong>
                        <p class="svc-card-desc">We help organize business delegations, meetings, and participation
                            structures for professionals and organizations attending international expos, forums, and
                            networking programs.</p>
                    </div>
                    <div class="svc-card">
                        <div class="svc-icon">📋</div>
                        <strong class="svc-card-title">Documentation Support</strong>
                        <p class="svc-card-desc">We provide structured support for business and event participation
                            documentation to improve clarity, professionalism, and submission readiness.</p>
                    </div>
                    <div class="svc-card">
                        <div class="svc-icon">🌐</div>
                        <strong class="svc-card-title">Global Network Access</strong>
                        <p class="svc-card-desc">We connect clients with our multinational network across Pakistan, UAE,
                            USA, and Netherlands to facilitate strategic introductions and international partnerships.
                        </p>
                    </div>
                    <div class="svc-card">
                        <div class="svc-icon">⚖️</div>
                        <strong class="svc-card-title">Compliance Advisory</strong>
                        <p class="svc-card-desc">We guide clients through international compliance requirements,
                            regulatory frameworks, and best practices for cross-border business participation and
                            operations.</p>
                    </div>
                    <div class="svc-card">
                        <div class="svc-icon">📊</div>
                        <strong class="svc-card-title">Strategic Event Planning</strong>
                        <p class="svc-card-desc">We offer end-to-end event strategy and logistics coordination for
                            organizations seeking to host or participate in high-profile international business
                            gatherings.</p>
                    </div>
                </div>
            </div>
        </section>


        <section>

            <div class="container-fluid location-container">
                <!-- Header -->
                <div class="text-center wwd-header" style="margin-top: 2rem;">
                    <span class="wwd-eyebrow">Our Reach</span>
                    <h4 class="wwd-title">Multinational Operating Structure</h4>
                    <p class="wwd-desc">
                        ZENSOL Global Technologies operates with a global vision and a multinational business model. Our
                        framework is designed to support international growth while maintaining one unified brand
                        identity and service standard.
                    </p>
                </div>

                <div class="row g-4  px-4 justify-content-center">


                    <!-- Pakistan -->
                    <div class="col-lg-4 col-md-6">
                        <div class="location-card">
                            <img src="{{ asset('images/Pakistan-flag.webp')}}" class="flag" alt="Pakistan" loading="lazy" width="40" height="30">>
                            <div class="location-title">Pakistan Office, PK</div>
                            <p>ZENSOL Global Technologies (Private) Limited </p>
                            <p>Suite R-7, City Square Plaza Khadim Ali Road, Sialkot 51310 </p>
                            <p class="phone">📞<a href="tel:+92-331-6166114">+92-331-6166114</a></p>
                            <p><a href="tel:+92 52 4269516" class="color">☎️ +92-52-4269516 </a></p>
                        </div>
                    </div>

                    <!-- USA -->
                    <div class="col-lg-4 col-md-6">
                        <div class="location-card">
                            <img src="{{ asset('images/usa-flag.png')}}"  class="flag" alt="USA" loading="lazy" width="40" height="30">>
                            <div class="location-title">USA Office, US</div>
                            <p>ZENSOL GLOBAL TECHNOLOGIES LLC</p>
                            <p>16192 Coastal Highway Lewes, DE 19958 Sussex County United States</p>
                            <p class="phone">📞 <a href="tel:+18182229195">+1 208-804-6204</a></p>
                        </div>
                    </div>

                </div>

            </div>
        </section>


        <!-- ══ LEGAL DISCLAIMER SECTION ════════════════════════════════ -->
        <section class="disclaimer-section">
            <div class="container">
                <div class="disclaimer-box">
                    <h5 class="disclaimer-title">⚠️ Important Legal Disclaimer</h5>
                    <p class="disclaimer-bold">ZENSOL Global Technologies provides advisory, coordination, and
                        documentation support services only.<br>
                        <span class="disclaimer-sub">Final visa approvals, immigration outcomes, and regulatory
                            decisions are made solely by the relevant authorities.</span>
                    </p>
                    <p class="disclaimer-body">All visa applications, immigration processes, and regulatory approvals
                        are subject to the sole authority of relevant government departments and embassies. All services
                        are provided within legal and regulatory compliance frameworks of respective jurisdictions.</p>
                </div>
            </div>
        </section>


        <!--=============== FAQ SECTION ===============-->
        <section class="faq-section">
            <div class="container-fluid faq-container">

                <strong class="section-title text-center">Frequently Asked Questions</strong>
                <p class="section-subtitle text-center">
                    Everything you need to know about our SEO services.
                </p>

                <div class="faq-container mt-5">

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: What services does ZENSOL Tech offer?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: We offer three core services: Digital Marketing (SEO, paid ads, social media, CRO),
                                Custom Software Development (websites, mobile apps, SaaS, APIs), and Artificial
                                Intelligence (automation, predictive analytics, custom AI tools). We're based in Boise,
                                Idaho and serve clients across the United States.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: Who is behind ZENSOL Tech?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: ZENSOL Tech was founded by Muhammad Umar Javid, a 7-year veteran in software
                                development and digital marketing. The company is powered by TechnoSofts, a software
                                development house with 15+ years of engineering experience and a 50+ person team.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: Do you work with businesses outside of Boise, Idaho?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: Absolutely. While we're headquartered in Boise, Idaho, we work with businesses across
                                the entire United States. Our remote-first model means geography is never a limitation
                                we've delivered results for clients in multiple states and industries.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: How is ZENSOL Tech different from other digital agencies?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: Most agencies are either marketing-focused or tech-focused. We're both. Our team
                                combines software engineers, AI developers, and marketing strategists under one roof —
                                which means your campaigns and your technology actually work together, not in silos.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: How long before I see results?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: For SEO, most clients see measurable ranking improvements within 60–90 days. Paid
                                media campaigns can generate leads within the first two weeks. Software projects are
                                delivered on milestone-based timelines, typically 8–16 weeks depending on scope.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: Do you work with startups or only established businesses?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: Both. We've helped early-stage startups build their first digital presence and helped
                                established businesses overhaul their entire tech and marketing stack. We scale our
                                approach to fit your stage, your budget, and your goals.
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </section>


        <!-- ══ CONTACT SECTION ══════════════════════════════════════════ -->
        <section class="contact-section">
            <div class="container">

                <!-- Header -->
                <div class="text-center contact-header">
                    <span class="contact-eyebrow">Get In Touch</span>
                    <h2 class="contact-title">Contact ZENSOL Global Technologies</h2>
                    <p class="contact-desc">For business inquiries, partnerships, enterprise collaborations, or
                        consultation requests, please connect with our team through our official communication channels.
                    </p>
                </div>

                <!-- Still Have Questions Banner -->
                <div class="still-questions-banner">
                    <div class="sq-accent"></div>
                    <div class="sq-text">
                        <p class="sq-title">Still Have Questions?</p>
                        <p class="sq-sub">Our team is ready to provide detailed answers</p>
                    </div>
                    <a href="mailto:sales@zensoltech.com" class="sq-btn">Ask Us &nbsp;→</a>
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

    



    <!-- Chat Button -->
     @include('frontend.layouts.chatbot')


</body>

</html>