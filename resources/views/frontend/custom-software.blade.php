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
    <!-- Icons Four -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">


@endsection

@section('content')
  
    <!--=============== MAIN ===============-->
   
        <section class="hero">
            <div class="hero-container">

                <!-- LEFT CONTENT -->
                <div class="hero-content">
                    <h1>
                        Custom Software <span> Development</span>
                    </h1>

                    <p>
                        We design and develop powerful custom software solutions
                        tailored to your business processes. From enterprise
                        platforms to automation tools, our team builds scalable,
                        secure, and high-performance systems that help your
                        business grow faster.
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
                        <img src="{{ asset('images/Custom Software dev.png') }}"  alt="Custom Software Development" class="dashboard-img">
                    </div>

                    <!-- Floating Stats (positioned on flat hero-visual, not inside 3D wrapper) -->
                    <div class="floating-stat stat-1">⚙️ Tailored Software</div>
                    <div class="floating-stat stat-2">📊 Business Automation</div>
                    <div class="floating-stat stat-3">🚀 Scalable Systems</div>

                </div>

            </div>
        </section>

        <section class="seo-services">
            <div class="container-fluid service-container">

                <h2 class="section-title text-center">Our Custom Software Solutions</h2>
                <p class="section-subtitle text-center">
                    We develop powerful and scalable software tailored to your
                    business needs. Our custom solutions streamline operations,
                    improve productivity, and support long-term growth.
                </p>

                <div class="row g-4 mt-4">

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="bi bi-building"></i><br>
                            <span class="custom-h1">Enterprise Software</span>
                            <p>Scalable enterprise-grade software designed to manage
                                complex workflows, operations, and business processes.</p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="bi bi-people"></i><br>
                            <span class="custom-h1">CRM Systems</span>
                            <p>Custom CRM solutions that help you manage customers,
                                sales pipelines, and relationships more effectively.</p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="bi bi-cloud"></i><br>
                            <span class="custom-h1">SaaS Applications</span>
                            <p> Cloud-based SaaS platforms built for scalability,
                                security, and seamless user experiences.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="bi bi-diagram-3"></i><br>
                            <span class="custom-h1">ERP Solutions</span>
                            <p>Integrated ERP systems to manage finance, HR,
                                inventory, and operations in one centralized platform.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="bi bi-gear"></i><br>
                            <span class="custom-h1">Business Automation</span>
                            <p> Automate repetitive tasks and streamline workflows
                                with intelligent custom software solutions.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="bi bi-link-45deg"></i><br>
                            <span class="custom-h1">API & System Integration</span>
                            <p> Connect your existing systems and third-party tools
                                through secure and efficient API integrations.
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
                    We use modern frameworks and tools to develop scalable, secure, and high-performance custom software
                    solutions.
                </p>

                <div class="marquee">
                    <div class="marquee-content">

                        <div class="skill"><i class="devicon-java-plain colored"></i><span>Java</span></div>
                        <div class="skill"><i class="devicon-php-plain colored"></i><span>PHP</span></div>
                        <div class="skill"><i class="devicon-python-plain colored"></i><span>Python</span></div>
                        <div class="skill"><i class="devicon-nodejs-plain colored"></i><span>Node.js</span></div>
                        <div class="skill"><i class="devicon-laravel-plain colored"></i><span>Laravel</span></div>
                        <div class="skill"><i class="devicon-django-plain colored"></i><span>Django</span></div>
                        <div class="skill"><i class="devicon-react-original colored"></i><span>React</span></div>
                        <div class="skill"><i class="devicon-angularjs-plain colored"></i><span>Angular</span></div>
                        <div class="skill"><i class="devicon-vuejs-plain colored"></i><span>Vue.js</span></div>
                        <div class="skill"><i class="devicon-mysql-plain colored"></i><span>MySQL</span></div>
                        <div class="skill"><i class="devicon-mongodb-plain colored"></i><span>MongoDB</span></div>

                        <!-- Duplicate for smooth infinite scroll -->
                        <div class="skill"><i class="devicon-java-plain colored"></i><span>Java</span></div>
                        <div class="skill"><i class="devicon-php-plain colored"></i><span>PHP</span></div>
                        <div class="skill"><i class="devicon-python-plain colored"></i><span>Python</span></div>
                        <div class="skill"><i class="devicon-nodejs-plain colored"></i><span>Node.js</span></div>
                        <div class="skill"><i class="devicon-laravel-plain colored"></i><span>Laravel</span></div>
                        <div class="skill"><i class="devicon-django-plain colored"></i><span>Django</span></div>
                        <div class="skill"><i class="devicon-react-original colored"></i><span>React</span></div>
                        <div class="skill"><i class="devicon-angularjs-plain colored"></i><span>Angular</span></div>
                        <div class="skill"><i class="devicon-vuejs-plain colored"></i><span>Vue.js</span></div>
                        <div class="skill"><i class="devicon-mysql-plain colored"></i><span>MySQL</span></div>
                        <div class="skill"><i class="devicon-mongodb-plain colored"></i><span>MongoDB</span></div>


                    </div>
                </div>

            </div>
        </section>

        @include('frontend.components.faq-cta', [
    'title' => 'Frequently Asked Questions',
    'subtitle' => 'Everything you need to know about our Custom Software Development services.',
    'faqs' => [
        [
            'question' => 'What types of custom software do you develop?',
            'answer' => '<p>
                                We develop enterprise software, CRM & ERP systems, SaaS platforms, business automation
                                tools,
                                cloud applications, and custom solutions tailored to your business needs.
                            </p>',
            'category' => 'services'
        ],
        [
            'question' => 'How long does it take to develop custom software?',
            'answer' => '<p>
                                Development timelines depend on complexity. Simple software can take 4–6 weeks,
                                while complex enterprise-grade solutions may take 3–6 months or longer.
                                We provide a detailed project plan after understanding your requirements.
                            </p>',
            'category' => 'pricing'
        ],
        [
            'question' => 'Can you integrate custom software with existing systems?',
            'answer' => '<p>
                                Absolutely. We provide seamless integration with existing tools, databases, and
                                third-party services
                                using secure APIs and custom connectors.
                            </p>',
            'category' => 'services'
        ],
        [
            'question' => 'Do you provide software maintenance and support?',
            'answer' => '<p>
                                Yes. We offer ongoing maintenance, performance optimization, bug fixes,
                                security updates, and feature enhancements to ensure your software runs flawlessly.
                            </p>',
            'category' => 'services'
        ],
        [
            'question' => 'What technologies do you use for custom software development?',
            'answer' => '<p>
                                We work with Java, PHP, Python, Node.js, Laravel, Django, React, Angular, Vue.js,
                                MySQL, MongoDB, cloud platforms, and other modern tools based on project requirements.
                            </p>',
            'category' => 'services'
        ],
        [
            'question' => 'Is custom software suitable for small businesses?',
            'answer' => '<p>
                                Absolutely. We build scalable software solutions tailored to businesses of all sizes,
                                enabling small businesses to automate processes and improve efficiency without high
                                costs.
                            </p>',
            'category' => 'pricing'
        ],
    ],
    'cta_title' => 'Ready to Build Your Custom Software?',
    'cta_subtitle' => 'Let’s transform your business with secure, scalable, and high-performance custom software.
                    From enterprise solutions to automation tools, we create software tailored to your needs
                    that drives efficiency and growth.',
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
