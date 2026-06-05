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
                    <h1>Education & <span>E-Learning</span></h1>

                    <p>
                        Build scalable e-learning platforms
                        Empower students, teachers, and institutions
                        Deliver modern digital learning experiences.<br>

                        ZENSOL Global Technologies provides advanced education software development
                        services including LMS platforms, virtual classrooms, and AI-powered learning solutions
                        designed for schools, universities, and startups.
                    </p>


                    <div class="hero-buttons">
                        <a href="{{ route('contact') }}" class="btn primary" style="color: #ffffff;">Start Your Project</a>
                        <a href="{{ route('portfolio') }}" class="btn secondary" style="color: #b9c6e3;">View Portfolio</a>
                    </div>
                </div>

                <!-- RIGHT HERO VISUAL -->
                <div class="hero-visual">

                    <!-- Static Image -->
                    <img src="{{ asset('images/education.png') }}"  alt="Education" class="dashboard-img"  >

                </div>

            </div>
        </section>

        <section class="sd-why">

            <h2 class="sd-title">Education Challenges We Solve</h2>

            <div class="sd-why-grid">

                <!-- 1 -->
                <div class="sd-why-card">
                    <i class="fa-solid fa-graduation-cap"></i><br>
                    <span class="custom-h4">Online Learning Platforms</span>
                    <p>Build scalable e-learning platforms for schools and universities with seamless user
                        experience.</p>
                </div>

                <!-- 2 -->
                <div class="sd-why-card">
                    <i class="fa-solid fa-users"></i><br>
                    <span class="custom-h4">Student Management</span>
                    <p>Manage students, attendance, performance, and records with advanced student
                        management systems. </p>
                </div>

                <!-- 3 -->
                <div class="sd-why-card">
                    <i class="fa-solid fa-video"></i><br>
                    <span class="custom-h4">Virtual Classrooms</span>
                    <p>Enable real-time learning with secure virtual classroom solutions and live video
                        integration. </p>
                </div>

                <!-- 4 -->
                <div class="sd-why-card">
                    <i class="fa-solid fa-book"></i><br>
                    <span class="custom-h4">Course Management</span>
                    <p>Organize and deliver courses efficiently using powerful course management systems
                        (CMS/LMS).</p>
                </div>

            </div>

        </section>

        <!-- SERVICES -->
        <section class="services">

            <h3 class="section-title">Our Education Software Services</h3>

            <div class="services-grid">

                <div class="service-card">
                    <i class="fa-solid fa-laptop"></i><br>
                    <span class="custom-h4">LMS Development</span>
                    <p>Custom learning management system (LMS development) solutions for schools,
                        institutes, and enterprises. </p>
                </div>

                <div class="service-card">
                    <i class="fa-solid fa-book-open"></i><br>
                    <span class="custom-h4">E-Learning Platforms</span>
                    <p>Interactive and scalable e-learning platform development with AI-driven learning
                        features. </p>
                </div>

                <div class="service-card">
                    <i class="fa-solid fa-mobile-screen"></i><br>
                    <span class="custom-h4">Education Mobile Apps</span>
                    <p>Build mobile apps for students and teachers with real-time learning, notifications, and
                        progress tracking. </p>
                </div>

                <div class="service-card">
                    <i class="fa-solid fa-chalkboard-user"></i><br>
                    <span class="custom-h4">Online Course Platforms</span>
                    <p>Develop platforms for selling and managing online courses with secure payment
                        integrations.</p>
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
                    <span>AI Learning</span>
                </div>

            </div>

        </section>

        <section class="faq-section">

            <h5 class="section-title">Frequently Asked Questions</h5>

            <div class="faq-container">

                <div class="faq-item">
                    <button class="faq-question">
                        Q: What is e-learning software development?
                        <span class="icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>A: E-learning software development involves creating digital platforms such as LMS, virtual
                            classrooms, and online course systems that enable remote education and interactive
                            learning experiences.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question">
                        Q: How much does it cost to develop an e-learning platform?
                        <span class="icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>A: The cost of developing an e-learning platform depends on features, complexity, and
                            integrations. Basic platforms may start from a few thousand dollars, while advanced AI
                            based systems require higher investment.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question">
                        Q: What features should an LMS include?
                        <span class="icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>A: A modern LMS should include course management, student tracking, assessments, live
                            classes, analytics, and mobile compatibility. </p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question">
                        Q: Can you build AI-powered education platforms?
                        <span class="icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>A: Yes. ZENSOL develops AI-powered education platforms with personalized learning,
                            automation, and smart recommendations.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question">
                        Q: How long does it take to develop education software?
                        <span class="icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>A: Development time depends on project scope. A basic e-learning platform may take 4–8
                            weeks, while advanced systems can take several months.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question">
                        Q: Do you provide mobile apps for education platforms?
                        <span class="icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>A: Yes. We develop education mobile apps for Android and iOS with seamless learning
                            experiences and real-time updates. </p>
                    </div>
                </div>

            </div>

        </section>

        <!-- CTA -->
        <section class="seo-contact-cta">
            <div class="cta-container">

                <h6>Build Future-Ready Education Platforms </h6>

                <p>
                    Partner with ZENSOL to develop modern e-learning platforms, LMS systems, and
                    education mobile apps that deliver engaging learning experiences.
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

