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
                    <h1>Logistics & <span>Supply Chain</span></h1>

                    <p>
                        Optimize logistics operations
                        Improve delivery efficiency
                        Enable real-time supply chain visibility.<br>
                        ZENSOL Global Technologies provides advanced logistics software development
                        services including fleet management systems, warehouse solutions, and AI-powered
                        supply chain platforms designed to streamline operations and improve efficiency.
                    </p>


                    <div class="hero-buttons">
                        <a href="{{ route('contact') }}" class="btn primary" style="color: #ffffff;">Start Your Project</a>
                        <a href="{{ route('portfolio') }}" class="btn secondary" style="color: #b9c6e3;">View Portfolio</a>
                    </div>
                </div>

                <!-- RIGHT HERO VISUAL -->
                <div class="hero-visual">

                    <!-- Static Image --> 
                    <img src="{{ asset('images/logistics and supply chain.png') }}" alt="Web Development" class="dashboard-img"
                        >

                </div>

            </div>
        </section>

        <section class="sd-why">

            <h2 class="sd-title">Logistics Challenges We Solve</h2>

            <div class="sd-why-grid">

                <!-- 1 -->
                <div class="sd-why-card">
                    <i class="fa-solid fa-truck"></i><br>
                    <span class="custom-h4">Fleet Management</span>
                    <p>Track and manage vehicles with advanced fleet management software for efficient
                        logistics operations. </p>
                </div>

                <!-- 2 -->
                <div class="sd-why-card">
                    <i class="fa-solid fa-warehouse"></i><br>
                    <span class="custom-h4">Inventory Optimization </span>
                    <p>Reduce costs and prevent stockouts with smart inventory management systems. </p>
                </div>

                <!-- 3 -->
                <div class="sd-why-card">
                    <i class="fa-solid fa-route"></i><br>
                    <span class="custom-h4">Route Planning</span>
                    <p>Optimize delivery routes using intelligent route planning software to save time and fuel. </p>
                </div>

                <!-- 4 -->
                <div class="sd-why-card">
                    <i class="fa-solid fa-boxes-packing"></i><br>
                    <span class="custom-h4">Supply Chain Visibility</span>
                    <p>Get real-time insights with supply chain tracking systems for better decision-making. </p>
                </div>

            </div>

        </section>

        <!-- SERVICES -->
        <section class="services">

            <h3 class="section-title">Our Logistics & Supply Chain Services</h3>

            <div class="services-grid">

                <div class="service-card">
                    <i class="fa-solid fa-truck-fast"></i><br>
                    <span class="custom-h4">Fleet Management Software</span>
                    <p>Custom fleet management software development to monitor vehicles, drivers, and
                        deliveries in real time. </p>
                </div>

                <div class="service-card">
                    <i class="fa-solid fa-warehouse"></i><br>
                    <span class="custom-h4">Warehouse Management Systems</span>
                    <p>Advanced warehouse management systems (WMS) for inventory tracking, storage
                        optimization, and automation.
                    </p>
                </div>

                <div class="service-card">
                    <i class="fa-solid fa-route"></i><br>
                    <span class="custom-h4">Route & Delivery Planning</span>
                    <p>Smart route optimization software to improve delivery speed and reduce operational
                        costs.</p>
                </div>

                <div class="service-card">
                    <i class="fa-solid fa-boxes-packing"></i><br>
                    <span class="custom-h4">Supply Chain Analytics</span>
                    <p>Data-driven supply chain analytics solutions to improve performance, forecasting, and
                        business decisions.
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
                    <i class="devicon-amazonwebservices-plain-wordmark colored"></i>
                    <span>Cloud</span>
                </div>

                <div class="tech-item">
                    <i class="devicon-arduino-plain colored"></i>
                    <span>IoT</span>
                </div>

                <div class="tech-item">
                    <i class="devicon-tensorflow-original colored"></i>
                    <span>AI</span>
                </div>

            </div>

        </section>

        <section class="faq-section">

            <h5 class="section-title">Frequently Asked Questions</h5>

            <div class="faq-container">

                <div class="faq-item">
                    <button class="faq-question">
                        Q: What is logistics software development?
                        <span class="icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>A: Logistics software development involves building digital systems such as fleet
                            management, warehouse management, and supply chain tracking platforms to optimize
                            logistics operations.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question">
                        Q: What features should logistics management software include?
                        <span class="icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>A: A logistics system should include fleet tracking, route optimization, inventory
                            management, real-time analytics, and reporting dashboards. </p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question">
                        Q: How much does logistics software development cost?
                        <span class="icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>The cost depends on features, integrations, and scalability. Basic systems cost less, while
                            advanced AI-powered logistics platforms require higher investment.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question">
                        Q: Can you build AI-powered supply chain solutions?
                        <span class="icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>A: Yes. Zensol develops AI-powered supply chain software with predictive analytics,
                            automation, and real-time decision-making capabilities. </p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question">
                        Q: How long does it take to develop logistics software?
                        <span class="icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>A: Development time depends on complexity. A basic logistics system may take 4–8 weeks,
                            while advanced platforms may take several months. </p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question">
                        Q: Do you provide mobile apps for logistics systems?
                        <span class="icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>A: Yes. We develop logistics mobile apps for drivers, managers, and customers with real
                            time tracking and notifications. </p>
                    </div>
                </div>

            </div>

        </section>

        <!-- CTA -->
        <section class="seo-contact-cta">
            <div class="cta-container">

                <h6>Build Your Logistics & Supply Chain Platform </h6>

                <p>
                    Partner with ZENSOL to develop powerful logistics management software, supply chain
                    solutions, and AI-driven platforms that optimize operations and improve efficiency.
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