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
                    <h1>Automotive & <span>Dealership Solutions</span></h1>

                    <p>
                        Manage inventory and vehicle sales
                        Improve customer relationships
                        Optimize dealership operations <br>
                        ZENSOL Global Technologies provides advanced automotive software development
                        services including dealership management systems, CRM platforms, and AI-powered
                        solutions designed to streamline sales, inventory, and customer engagement.

                    </p>


                    <div class="hero-buttons">
                        <a href="{{ route('contact') }}"  class="btn primary" style="color: #ffffff;">Start Your Project</a>
                        <a href="{{ route('portfolio') }}" class="btn secondary" style="color: #b9c6e3;">View Portfolio</a>
                    </div>
                </div>

                <!-- RIGHT HERO VISUAL -->
                <div class="hero-visual">
                    
                    <!-- Static Image -->
                    <img src="{{ asset('images/Automotive.png') }}"  alt="Automotive" class="dashboard-img"  >

                </div>

            </div>
        </section>

        <section class="sd-why">

            <h2 class="sd-title">Automotive Software Challenges We Solve</h2>

            <div class="sd-why-grid">

                <!-- 1 -->
                <div class="sd-why-card">
                    <i class="fa-solid fa-car-side"></i><br>
                    <span class="custom-h4">Inventory Management</span>
                    <p>Track vehicles, parts, and stock levels with advanced automotive inventory management
                        software.</p>
                </div>

                <!-- 2 -->
                <div class="sd-why-card">
                    <i class="fa-solid fa-user-check"></i><br>
                    <span class="custom-h4">Customer Relationship Management</span>
                    <p>Improve engagement with automotive CRM systems for follow-ups, leads, and retention. </p>
                </div>

                <!-- 3 -->
                <div class="sd-why-card">
                    <i class="fa-solid fa-dollar-sign"></i><br>
                    <span class="custom-h4">Sales & Financing Management</span>
                    <p>Manage deals, financing options, and transactions using dealership sales management
                        software.</p>
                </div>

                <!-- 4 -->
                <div class="sd-why-card">
                    <i class="fa-solid fa-chart-line"></i><br>
                    <span class="custom-h4">Analytics & Reporting </span>
                    <p>Get real-time insights with automotive analytics dashboards for data-driven decisions. </p>
                </div>

            </div>

        </section>

        <!-- SERVICES -->
        <section class="services">

            <h3 class="section-title">Our Automotive Software Services</h3>

            <div class="services-grid">

                <div class="service-card">
                    <i class="fa-solid fa-car"></i><br>
                    <span class="custom-h4">Dealer Management Systems</span>
                    <p>Custom dealer management system (DMS) development to manage inventory, sales,
                        and dealership operations efficiently.
                    </p>
                </div>

                <div class="service-card">
                    <i class="fa-solid fa-users"></i><br>
                    <span class="custom-h4">Customer Relationship Management</span>
                    <p>Advanced automotive CRM software development to streamline customer
                        communication, lead tracking, and retention. </p>
                </div>

                <div class="service-card">
                    <i class="fa-solid fa-dollar-sign"></i><br>
                    <span class="custom-h4">Sales & Financing Software</span>
                    <p>Smart automotive sales and financing software to handle deals, payments, and financial
                        workflows. </p>
                </div>

                <div class="service-card">
                    <i class="fa-solid fa-chart-line"></i><br>
                    <span class="custom-h4">Analytics & Reporting</span>
                    <p>Data-driven automotive analytics software to track performance, sales trends, and
                        operational efficiency.
                    </p>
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
                    <i class="devicon-amazonwebservices-plain colored"></i>
                    <span>Cloud Solutions</span>
                </div>

                <div class="tech-item">
                    <i class="devicon-arduino-plain colored"></i>
                    <span>IoT Integration</span>
                </div>

                <div class="tech-item">
                    <i class="devicon-pytorch-original colored"></i>
                    <span>AI & Analytics</span>
                </div>

                <div class="tech-item">
                    <i class="devicon-salesforce-plain colored"></i>
                    <span>CRM Platforms</span>
                </div>

                <div class="tech-item">
                    <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="Automotive APIs" width="40">
                    <span>Automotive APIs</span>
                </div>

            </div>

        </section>

        <section class="faq-section">

            <h5 class="section-title">Frequently Asked Questions</h5>

            <div class="faq-container">

                <div class="faq-item">
                    <button class="faq-question">
                        Q: What is automotive software development?
                        <span class="icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>A: Automotive software development involves building digital systems such as dealer
                            management systems (DMS), CRM platforms, and inventory tracking solutions to optimize
                            dealership operations. </p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question">
                        Q: What features should a dealership management system include?
                        <span class="icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>A: A dealership system should include vehicle inventory tracking, CRM, sales management,
                            financing tools, reporting dashboards, and analytics. </p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question">
                        Q: How much does automotive software development cost?
                        <span class="icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>A: The cost depends on features and complexity. Basic dealership systems cost less, while
                            advanced AI-powered automotive platforms require higher investment. </p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question">
                        Q: Can you build custom dealership software solutions?
                        <span class="icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>A: Yes. ZENSOL provides custom automotive software development services tailored to
                            dealership needs including CRM, inventory systems, and analytics platforms. </p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question">
                        Q: How long does it take to develop dealership software?
                        <span class="icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>A: Development time depends on project scope. Basic systems may take 4–8 weeks, while
                            advanced platforms can take several months. </p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question">
                        Q: Do you provide mobile apps for automotive businesses?
                        <span class="icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>A: Yes. We develop automotive mobile apps for dealerships, sales teams, and customers
                            with real-time updates and tracking features. </p>
                    </div>
                </div>

            </div>

        </section>

        <!-- CTA -->
        <section class="seo-contact-cta">
            <div class="cta-container">

                <h6>Build Your Automotive Dealership Software </h6>

                <p>
                    Partner with ZENSOL to develop powerful automotive software solutions, dealership
                    management systems, and CRM platforms that streamline operations and boost sales.
                </p>

                <div class="cta-buttons">
                    <a href="{{ route('contact') }}"  class="btn primary">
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
