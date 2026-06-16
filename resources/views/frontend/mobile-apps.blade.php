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
                        Mobile <span> Applications</span>
                    </h1>

                    <p>
                        ZENSOL Tech is a certified mobile app development company in Boise, Idaho, helping businesses
                        across the USA build high-performance iOS apps, Android apps, and cross-platform mobile
                        applications. From startup MVPs to enterprise-level solutions, we develop scalable apps using
                        Swift, Kotlin, Flutter, and React Native.

                        Our mobile apps are designed for performance, usability, and App Store success — delivering
                        seamless user experiences and measurable business growth.

                    </p>


                    <div class="hero-buttons">
                        <a href="{{ route('contact') }}" class="btn primary" style="color: #ffffff;">Request Free Audit</a>
                        <a href="tel:+12088046204" class="btn secondary" style="color: #b9c6e3;">📞 Schedule a Call</a>
                    </div>
                </div>

                <!-- RIGHT HERO VISUAL -->
                <div class="hero-visual">

                    <!-- Image Wrapper (carries 3D tilt — isolated from floating stats for iOS Safari fix) -->
                    <div class="img-wrapper">
                        <img src="{{ asset('images/mobile apps dev.png') }}" alt="Mobile Apps Development" class="dashboard-img">
                    </div>

                    <!-- Floating Stats (positioned on flat hero-visual, not inside 3D wrapper) -->
                    <div class="floating-stat stat-1">⚡ Fast & Optimized</div>
                    <div class="floating-stat stat-2">📱 Mobile Responsive</div>
                    <div class="floating-stat stat-3">🔒 Secure & Scalable</div>

                </div>

            </div>
        </section>

        <section class="seo-services">
            <div class="container-fluid service-container">

                <h2 class="section-title text-center">Our Mobile App Development Services</h2>
                <p class="section-subtitle text-center">
                    We build secure, scalable, and high-performance mobile applications for businesses across Boise,
                    Idaho and the USA — designed to deliver exceptional user experiences and long-term growth.
                </p>

                <div class="row g-4 mt-4">

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-smartphone-line"></i><br>
                            <span class="custom-h1">iOS App Development</span>
                            <p>We develop native iOS applications using Swift, optimized for iPhone and iPad. Our apps
                                follow Apple’s guidelines, ensuring App Store approval, high performance, and smooth
                                user experience across all iOS devices.</p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-android-line"></i><br>
                            <span class="custom-h1">Android App Development</span>
                            <p>Our Android apps are built using Kotlin and Java, ensuring compatibility across all
                                Android devices. We deliver scalable, secure, and high-performance apps optimized for
                                Google Play Store success.</p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-code-s-slash-line"></i><br>
                            <span class="custom-h1">Cross-Platform Development</span>
                            <p>Using Flutter and React Native, we build apps that run seamlessly on both iOS and Android
                                from a single codebase — reducing development cost and time while maintaining
                                native-like performance.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-apps-2-line"></i><br>
                            <span class="custom-h1">UI/UX Design</span>
                            <p>We design intuitive, user-friendly mobile interfaces using research-driven UX strategies,
                                wireframes, and interactive prototypes — ensuring better engagement and user retention.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-shield-check-line"></i><br>
                            <span class="custom-h1">App Security & Optimization</span>
                            <p>We implement advanced security protocols including data encryption, secure
                                authentication, and performance optimization to ensure your app is fast, secure, and
                                reliable.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-tools-line"></i><br>
                            <span class="custom-h1">App Maintenance & Support</span>
                            <p>We provide ongoing support including updates, bug fixes, performance monitoring, and
                                feature enhancements — keeping your app competitive and up-to-date.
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
                    We use modern frameworks and tools to build fast, scalable, and secure mobile applications for iOS
                    and Android.
                </p>

                <div class="marquee">
                    <div class="marquee-content">

                        <div class="skill"><i class="devicon-swift-plain colored"></i><span>Swift</span></div>
                        <div class="skill"><i class="devicon-kotlin-plain colored"></i><span>Kotlin</span></div>
                        <div class="skill"><i class="devicon-java-plain colored"></i><span>Java</span></div>
                        <div class="skill"><i class="devicon-react-original colored"></i><span>React Native</span></div>
                        <div class="skill"><i class="devicon-flutter-plain colored"></i><span>Flutter</span></div>
                        <div class="skill"><i class="devicon-android-plain colored"></i><span>Android</span></div>
                        <div class="skill"><i class="devicon-apple-original"></i><span>iOS</span></div>


                        <!-- Again For Smooth  -->
                        <div class="skill"><i class="devicon-python-plain colored"></i><span>Python</span></div>
                        <div class="skill"><i class="devicon-kotlin-plain colored"></i><span>Kotlin</span></div>
                        <div class="skill"><i class="devicon-java-plain colored"></i><span>Java</span></div>
                        <div class="skill"><i class="devicon-react-original colored"></i><span>React Native</span></div>
                        <div class="skill"><i class="devicon-flutter-plain colored"></i><span>Flutter</span></div>
                        <div class="skill"><i class="devicon-android-plain colored"></i><span>Android</span></div>
                        <div class="skill"><i class="devicon-apple-original"></i><span>iOS</span></div>


                    </div>
                </div>

            </div>
        </section>

        @include('frontend.components.faq-cta', [
    'title' => 'Frequently Asked Questions',
    'subtitle' => 'Everything you need to know about our Mobile App Development services.',
    'faqs' => [
        [
            'question' => 'Q: What mobile app development services do you offer?',
            'answer' => '<p>
                                A: Zensol Tech provides complete mobile app development services including iOS, Android,
                                and cross-platform app development, UI/UX design, testing, deployment, and maintenance.
                            </p>',
            'category' => 'services'
        ],
        [
            'question' => 'Q: How long does it take to develop a mobile app?',
            'answer' => '<p>
                                A: A simple app takes 8–14 weeks, while complex apps may take 4–6 months or more
                                depending on features and integrations.
                            </p>',
            'category' => 'pricing'
        ],
        [
            'question' => 'Q: Will my app work on all devices?',
            'answer' => '<p>
                                A: Yes, we build apps compatible with multiple devices, screen sizes, and operating
                                systems to ensure maximum reach and performance.
                            </p>',
            'category' => 'process'
        ],
        [
            'question' => 'Q: Do you provide app maintenance and updates?',
            'answer' => '<p>
                                A: Yes, we offer continuous maintenance, updates, bug fixes, and performance
                                optimization after launch.
                            </p>',
            'category' => 'services'
        ],
        [
            'question' => 'Q: What technologies do you use for mobile app development?',
            'answer' => '<p>
                                A: Mobile app development costs range from $15,000 to $100,000+ depending on complexity,
                                features, and platform.
                            </p>',
            'category' => 'services'
        ],
        [
            'question' => 'Q: Should I build a native or cross-platform app?',
            'answer' => '<p>
                                A: Native apps offer better performance, while cross-platform apps reduce cost and
                                development time. We help you choose the best option based on your goals.
                            </p>',
            'category' => 'services'
        ],
    ],
    'cta_title' => 'Ready to Build Your Mobile App?',
    'cta_subtitle' => 'Join businesses across Boise, Idaho and the USA that trust Zensol Tech to build powerful mobile
                    applications. Whether you need an iOS app, Android app, or cross-platform solution — we turn your
                    idea into a successful product.',
    'cta_buttons' => [
        [
            'text' => 'Contact Us Now',
            'link' => route('contact'),
            'type' => 'primary',
        ],
    ]
])

         <!-- Chat Button -->
       @include('frontend.layouts.chatbot')

@endsection

@push('scripts')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>

    <script>

        // iOS Safari fix: use both DOMContentLoaded and window.load as fallback
        function initHeroVisual() {
            const heroVisual = document.querySelector(".hero-visual");
            if (heroVisual && !heroVisual.classList.contains("loaded")) {
                setTimeout(() => {
                    heroVisual.classList.add("loaded");
                }, 200);
            }
        }
        document.addEventListener("DOMContentLoaded", initHeroVisual);
        window.addEventListener("load", initHeroVisual);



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

   


