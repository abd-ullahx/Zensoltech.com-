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
                    <h1>Travel & <span>Tourism</span></h1>

                    <p>
                        Build smart travel booking platforms
                        Enhance digital tourism experiences
                        Streamline travel operations <br>
                        ZENSOL Global Technologies provides advanced travel software development services
                        including booking platforms, hotel reservation systems, and travel mobile apps designed
                        to deliver seamless digital experiences for travel businesses worldwide.
                    </p>


                    <div class="hero-buttons">
                        <a href="{{ route('contact') }}" class="btn primary" style="color: #ffffff;">Start Your Project</a>
                        <a href="{{ route('portfolio') }}" class="btn secondary" style="color: #b9c6e3;">View Portfolio</a>
                    </div>
                </div>

                <!-- RIGHT HERO VISUAL -->
                <div class="hero-visual">

                    <!-- Static Image --> 
                    <img src="{{ asset('images/travel and tourism.png') }}" alt="Web Development" class="dashboard-img"
                        >

                </div>

            </div>
        </section>

        <section class="sd-why">

            <h2 class="sd-title">Travel Industry Challenges We Solve</h2>

            <div class="sd-why-grid">

                <!-- 1 -->
                <div class="sd-why-card">
                    <i class="fa-solid fa-plane"></i><br>
                    <span class="custom-h4">Online Booking Systems</span>
                    <p>Build scalable travel booking systems for flights, hotels, and tours with seamless user
                        experience. </p>
                </div>

                <!-- 2 -->
                <div class="sd-why-card">
                    <i class="fa-solid fa-globe"></i><br>
                    <span class="custom-h4">Travel Marketplaces </span>
                    <p>Develop digital travel marketplace platforms connecting travelers with service providers. </p>
                </div>

                <!-- 3 -->
                <div class="sd-why-card">
                    <i class="fa-solid fa-mobile-screen"></i><br>
                    <span class="custom-h4">Travel Mobile Apps</span>
                    <p>Create smart travel mobile applications for booking, planning, and trip management. </p>
                </div>

                <!-- 4 -->
                <div class="sd-why-card">
                    <i class="fa-solid fa-map-location-dot"></i><br>
                    <span class="custom-h4">Tour Management </span>
                    <p>Manage packages, bookings, and operations with advanced tour management software. </p>
                </div>

            </div>

        </section>

        <!-- SERVICES -->
        <section class="services">

            <h3 class="section-title">Our Travel Software Services</h3>

            <div class="services-grid">

                <div class="service-card">
                    <i class="fa-solid fa-plane-departure"></i><br>
                    <span class="custom-h4">Travel Booking Platforms</span>
                    <p>Custom travel booking platform development for agencies, startups, and enterprises. </p>

                </div>

                <div class="service-card">
                    <i class="fa-solid fa-hotel"></i><br>
                    <span class="custom-h4">Hotel Reservation Systems</span>
                    <p>Advanced hotel booking and reservation system development with real-time availability
                        and management features.</p>
                </div>

                <div class="service-card">
                    <i class="fa-solid fa-route"></i><br>
                    <span class="custom-h4">Tour Management Systems</span>
                    <p>Scalable tour management software development for managing travel packages,
                        bookings, and customer data.</p>
                </div>

                <div class="service-card">
                    <i class="fa-solid fa-mobile-screen"></i><br>
                    <span class="custom-h4">Travel Mobile Apps</span>
                    <p>Modern travel mobile app development for booking, itinerary planning, and customer
                        engagement. </p>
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
                    <i class="devicon-pytorch-original colored"></i>
                    <span>AI Solutions</span>
                </div>

            </div>

        </section>

        <section class="faq-section">

            <h5 class="section-title">Frequently Asked Questions</h5>

            <div class="faq-container">

                <div class="faq-item">
                    <button class="faq-question">
                        Q: What is travel software development?
                        <span class="icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>A: Travel software development involves creating digital platforms such as booking systems,
                            travel marketplaces, and tourism management applications that help businesses manage
                            operations and enhance customer experiences. </p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question">
                        Q: What features should a travel booking platform include?
                        <span class="icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>A: A travel booking system should include real-time booking, payment integration, search
                            filters, user dashboards, and itinerary management features.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question">
                        Q: How much does it cost to develop travel software?
                        <span class="icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>The cost depends on features, integrations, and scalability. Basic booking platforms cost
                            less, while advanced AI-powered travel systems require higher investment. </p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question">
                        Q: Can you build custom travel booking platforms?
                        <span class="icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>A: Yes. ZENSOL provides custom travel software development services including booking
                            platforms, mobile apps, and tourism management systems. </p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question">
                        Q: How long does it take to develop a travel platform?
                        <span class="icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>A: Development time depends on complexity. A basic platform may take 4–8 weeks, while
                            advanced systems may take several months. </p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question">
                        Q: Do you provide mobile apps for travel businesses?
                        <span class="icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>A: Yes. We develop travel mobile apps for booking, itinerary management, and customer
                            engagement. </p>
                    </div>
                </div>

            </div>

        </section>

        <!-- CTA -->
        <section class="seo-contact-cta">
            <div class="cta-container">

                <h6>Build Your Travel Technology Platform</h6>

                <p>
                    Partner with ZENSOL to develop powerful travel booking platforms, tourism software,
                    and mobile apps that deliver seamless experiences for travelers worldwide.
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
