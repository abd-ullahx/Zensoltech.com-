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
                    <h1>Healthcare & <span>Life Sciences</span></h1>

                    <p>
                        ZENSOL Tech delivers secure and scalable healthcare software solutions in Boise, Idaho, helping
                        hospitals, clinics, and healthcare organizations improve patient care, streamline operations,
                        and ensure data security. Our advanced digital solutions combine AI, mobile applications, and
                        cloud technologies to modernize healthcare systems across the USA.

                        From telemedicine platforms to electronic health record systems, we build innovative healthcare
                        solutions that enhance efficiency and patient experience.

                    </p>


                    <div class="hero-buttons">
                        <a href="{{ route('contact') }}" class="btn primary" style="color: #ffffff;">Start Your Project</a>
                        <a href="{{ route('portfolio') }}" class="btn secondary" style="color: #b9c6e3;">View Portfolio</a>
                    </div>
                </div>

                <!-- RIGHT HERO VISUAL -->
                <div class="hero-visual">

                    <!-- Static Image --> 
                    <img src="{{ asset('images/health care n life sciences.png') }}"  alt="Healthcare" class="dashboard-img"  >
                  

                </div>

            </div>
        </section>

        <section class="sd-why">

            <h2 class="sd-title">Healthcare Challenges We Solve</h2>

            <div class="sd-why-grid">

                <!-- 1 -->
                <div class="sd-why-card">
                    <i class="fa-solid fa-shield-halved"></i><br>
                    <span class="custom-h4">Patient Data Security</span>
                    <p>We develop secure healthcare systems that protect sensitive patient information and ensure
                        compliance with industry standards.</p>
                </div>

                <!-- 2 -->
                <div class="sd-why-card">
                    <i class="fa-solid fa-calendar-check"></i><br>
                    <span class="custom-h4">Appointment Systems</span>
                    <p>Smart scheduling platforms that help hospitals and clinics manage appointments efficiently and
                        reduce wait times.</p>
                </div>

                <!-- 3 -->
                <div class="sd-why-card">
                    <i class="fa-solid fa-heart-pulse"></i><br>
                    <span class="custom-h4">Telemedicine</span>
                    <p>Advanced telemedicine solutions that enable remote consultations and improve access to healthcare
                        services.</p>
                </div>

                <!-- 4 -->
                <div class="sd-why-card">
                    <i class="fa-solid fa-database"></i><br>
                    <span class="custom-h4">Medical Data Management</span>
                    <p>Efficient systems for managing patient records, analytics, and healthcare data for better
                        decision-making.</p>
                </div>

            </div>

        </section>

        <!-- SERVICES -->
        <section class="services">

            <h3 class="section-title">Our Healthcare Software Services</h3>

            <div class="services-grid">

                <div class="service-card">
                    <a href="web-development.html">
                        <i class="fa-solid fa-hospital"></i><br>
                        <span class="custom-h4">Hospital Management Systems</span>
                        <p>We build complete hospital management software to streamline operations, patient records,
                            billing, and administration.</p>
                    </a>
                </div>

                <div class="service-card">
                    <a href="mobile-apps.html">
                        <i class="fa-solid fa-video"></i><br>
                        <span class="custom-h4">Telemedicine Apps</span>
                        <p>Secure telemedicine applications that connect doctors and patients for remote consultations
                            and
                            digital healthcare services.</p>

                    </a>
                </div>

                <div class="service-card">
                    <a href="machine-learning.html">
                        <i class="fa-solid fa-notes-medical"></i><br>
                        <span class="custom-h4">Electronic Health Records</span>
                        <p>Scalable EHR systems that ensure secure and efficient management of patient medical records.
                        </p>
                    </a>
                </div>

                <div class="service-card">
                    <a href="mobile-apps.html">
                        <i class="fa-solid fa-mobile-screen"></i><br>
                        <span class="custom-h4">Healthcare Mobile Apps</span>
                        <p>Custom mobile healthcare applications designed to improve patient engagement and healthcare
                            accessibility.</p>
                    </a>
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
                        Q: What healthcare software solutions do you provide?
                        <span class="icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>A: We provide hospital management systems, telemedicine platforms, EHR solutions, and
                            healthcare mobile applications tailored to your needs.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question">
                        Q: Is your healthcare software secure?
                        <span class="icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>A: Yes, we build highly secure systems that protect patient data and comply with healthcare
                            standards.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question">
                        Q: Can you develop custom healthcare applications?
                        <span class="icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>A: Yes, we develop fully customized healthcare software solutions based on your business
                            requirements.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question">
                        Q: How long does it take to build healthcare software?
                        <span class="icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>A: Healthcare software development typically takes 6–12 weeks depending on features and
                            complexity.</p>
                    </div>
                </div>

            </div>

        </section>

        <!-- CTA -->
        <section class="seo-contact-cta">
            <div class="cta-container">

                <h6>Build Secure & Scalable Healthcare Software</h6>

                <p>
                    Partner with ZENSOL Tech to develop innovative healthcare solutions that improve patient care,
                    streamline operations, and ensure data security.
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