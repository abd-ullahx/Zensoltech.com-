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
 
@endsection

@section('content')
        <!-- HERO SECTION -->

        <section class="hero">
            <div class="hero-container">

                <!-- LEFT CONTENT -->
                <div class="hero-content">
                    <h1>FinTech & <span>Enterprise Software</span></h1>

                    <p>
                        We create intuitive, visually engaging, and user-centered designs that
                        enhance digital experiences. Our UI/UX design process focuses on usability,
                        accessibility, and modern design trends to ensure your website or application
                        delivers a seamless and enjoyable experience for users.
                    </p>


                    <div class="hero-buttons">
                        <a href="{{ route('contact') }}" class="btn primary" style="color: #ffffff;">Start Your Project</a>
                        <a href="{{ route('portfolio') }}" class="btn secondary" style="color: #b9c6e3;">View Portfolio</a>
                    </div>
                </div>

                <!-- RIGHT HERO VISUAL -->
                <div class="hero-visual">
                    
                    <!-- Static Image -->
                    <img src="{{ asset('images/Fintech.png') }}" 
                     alt="Fintech" class="dashboard-img" >

                </div>

            </div>
        </section>

        <section class="sd-why">

            <h2 class="sd-title">Business Challenges We Solve</h2>

            <div class="sd-why-grid">

                <!-- 1 -->
                <div class="sd-why-card">
                     <i class="fa-solid fa-shield-halved"></i><br>
                    <span class="custom-h4">Financial Security</span>
                    <p>Secure systems for protecting financial data and transactions.</p>
                </div>

                <!-- 2 -->
                <div class="sd-why-card">
                      <i class="fa-solid fa-gears"></i><br>
                    <span class="custom-h4">Business Automation</span>
                    <p>Enterprise solutions that automate complex business processes</p>
                </div>

                <!-- 3 -->
                <div class="sd-why-card">
                     <i class="fa-solid fa-chart-line"></i><br>
                    <span class="custom-h4">Financial Analytics</span>
                    <p>Advanced analytics for financial reporting and decision making.</p>
                </div>

                <!-- 4 -->
                <div class="sd-why-card">
                     <i class="fa-solid fa-database"></i><br>
                    <span class="custom-h4">Data Management</span>
                    <p>Centralized systems for managing enterprise business data.</p>
                </div>

            </div>

        </section>

        <!-- SERVICES -->
        <section class="services">

            <h3 class="section-title">Our FinTech & Enterprise Services</h3>

            <div class="services-grid">

                <div class="service-card">
                    <i class="fa-solid fa-building-columns"></i><br>
                    <span class="custom-h4">Digital Banking Platform</span>
                    <p>Modern banking and financial service platforms.</p>

                </div>

                <div class="service-card">
                    <i class="fa-solid fa-wallet"></i><br>
                    <span class="custom-h4">Payment Systems</span>
                    <p>Secure payment gateway and digital wallet solutions.</p>
                </div>

                <div class="service-card">
                    <i class="fa-solid fa-briefcase"></i><br>
                    <span class="custom-h4">Enterprise Software</span>
                    <p>Custom enterprise systems for managing operations.</p>
                </div>

                <div class="service-card">
                    <i class="fa-solid fa-chart-simple"></i><br>
                    <span class="custom-h4">Business Intelligence</span>
                    <p>Data analytics and reporting solutions for enterprises.</p>
                </div>

            </div>
        </section>

        <!-- PLATFORMS -->
        <section class="platforms">

            <h4 class="section-title">Technologies We Use</h4>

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
                    <i class="devicon-python-plain colored"></i>
                    <span>Python</span>
                </div>

                <div class="tech-item">
                    <i class="devicon-amazonwebservices-plain-wordmark colored"></i>
                    <span>Cloud</span>
                </div>

                <div class="tech-item">
                    <i class="devicon-nodejs-plain colored"></i>
                    <span>Node.js</span>
                </div>

                <div class="tech-item">
                    <img src="https://cdn-icons-png.flaticon.com/512/9849/9849114.png" alt="Blockchain" width="40">
                    <span>Blockchain</span>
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

                <h6>Build Your Digital Technology Platform</h6>

                <p>
                    Transform education with modern e-learning platforms,
                    LMS systems, and innovative digital learning tools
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