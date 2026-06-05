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
                    <img src="{{ asset('images/UI UX.png') }}" alt="Web Development" class="dashboard-img" >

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