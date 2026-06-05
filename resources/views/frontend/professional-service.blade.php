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

    <!--=============== MAIN ===============-->
   
        <!-- HERO SECTION -->

        <section class="hero">
            <div class="hero-container">

                <!-- LEFT CONTENT -->
                <div class="hero-content">
                    <h1>Professional <span>Services</span></h1>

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
                    <img src= "{{ asset('images/professional services.png') }}" alt="Professional Services" class="dashboard-img"  >
                </div>

            </div>
        </section>

        <section class="sd-why">

            <h2 class="sd-title">Professional Services Challenges We Solve</h2>

            <div class="sd-why-grid">

                <!-- 1 -->
                <div class="sd-why-card">
                    <i class="fa-solid fa-briefcase"></i><br>
                    <span class="custom-h4">Workflow Optimization</span>
                    <p>Streamline business processes to enhance efficiency and reduce operational bottlenecks. </p>
                </div>

                <!-- 2 -->
                <div class="sd-why-card">
                     <i class="fa-solid fa-users"></i><br>
                    <span class="custom-h4">Client Relationship Management</span>
                    <p>Tools and systems to improve engagement, retention, and satisfaction of your clients.</p>
                </div>

                <!-- 3 -->
                <div class="sd-why-card">
                     <i class="fa-solid fa-chart-pie"></i><br>
                    <span class="custom-h4">Data-Driven Insights</span>
                    <p>Analytics platforms to support strategic decision-making and performance tracking.</p>
                </div>

                <!-- 4 -->
                <div class="sd-why-card">
                    <i class="fa-solid fa-bullseye"></i><br>
                    <span class="custom-h4">Strategic Planning & Execution</span>
                    <p>Solutions to align business goals with actionable plans for measurable growth.</p>
                </div>

            </div>

        </section>

        <!-- SERVICES -->
        <section class="services">

            <h3 class="section-title">Our Professional Services Solutions</h3>

            <div class="services-grid">

                <div class="service-card">
                    <i class="fa-solid fa-briefcase"></i><br>
                    <span class="custom-h4">Business Process Optimization</span>
                    <p>Streamlined workflows and operational tools to enhance efficiency and productivity.</p>
                </div>

                <div class="service-card">
                    <i class="fa-solid fa-users"></i><br>
                    <span class="custom-h4">Client Relationship Management</span>
                    <p>Advanced CRM systems to improve engagement, retention, and client satisfaction.</p>
                </div>

                <div class="service-card">
                    <i class="fa-solid fa-chart-pie"></i><br>
                    <span class="custom-h4">Data Analytics & Insights</span>
                    <p>Actionable insights and reporting tools for data-driven strategic decision-making.</p>
                </div>

                <div class="service-card">
                    <i class="fa-solid fa-bullseye"></i><br>
                    <span class="custom-h4">Strategic Planning Solutions</span>
                    <p>Solutions to align goals with actionable strategies and measurable growth outcomes.</p>
                </div>

            </div>
        </section>

        <!-- PLATFORMS -->
        <section class="platforms">

            <h4 class="section-title">Technologies We Use</h4>

            <div class="platform-grid">

                <!-- React -->
                <div class="tech-item">
                    <i class="devicon-react-original colored"></i>
                    <span>React</span>
                </div>

                <!-- Laravel -->
                <div class="tech-item">
                    <i class="devicon-laravel-plain colored"></i>
                    <span>Laravel</span>
                </div>

                <!-- Python -->
                <div class="tech-item">
                    <i class="devicon-python-plain colored"></i>
                    <span>Python</span>
                </div>

                <!-- Cloud Solutions (use AWS icon as example) -->
                <div class="tech-item">
                    <i class="devicon-amazonwebservices-plain colored"></i>
                    <span>Cloud Solutions</span>
                </div>

                <!-- AI & Analytics (use PyTorch icon for AI example) -->
                <div class="tech-item">
                    <i class="devicon-pytorch-original colored"></i>
                    <span>AI & Analytics</span>
                </div>

                <!-- ERP Systems (external icon) -->
                <div class="tech-item">
                    <img src="https://cdn-icons-png.flaticon.com/512/5579/5579149.png" alt="ERP Systems" width="40">
                    <span>ERP Systems</span>
                </div>

                <!-- CRM Platforms (external icon) -->
                <div class="tech-item">
                    <img src="https://cdn-icons-png.flaticon.com/512/888/888879.png" alt="CRM Platforms" width="40">
                    <span>CRM Platforms</span>
                </div>

                <!-- Business Intelligence (external icon) -->
                <div class="tech-item">
                    <img src="https://cdn-icons-png.flaticon.com/512/3105/3105898.png" alt="Business Intelligence"
                        width="40">
                    <span>Business Intelligence</span>
                </div>

                <!-- Data Visualization (external icon) -->
                <div class="tech-item">
                    <img src="https://cdn-icons-png.flaticon.com/512/1077/1077063.png" alt="Data Visualization"
                        width="40">
                    <span>Data Visualization</span>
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

                <h6>Elevate Your Professional Services</h6>

                <p>
                    Build authority-boosting software solutions and strategic systems that optimize operations,
                    enhance client engagement, and drive measurable business growth.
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
