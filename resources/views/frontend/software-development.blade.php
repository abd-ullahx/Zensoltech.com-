@extends('frontend.layouts.app')

<!-- For Meta Tags -->
@include('frontend.layouts.meta-tags')

@section('page_vite')
    @vite(['resources/css/pages/services.css'])
@endsection

@section('css_files')


    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/devicon.min.css">
 
@endsection

@section('content')
    <!--=============== MAIN ===============-->
    
        <section class="sd-hero">
            <div class="sd-hero-container">

                <!-- LEFT CONTENT -->
                <div class="sd-hero-content">
                    <h1>
                        Software <span>Development</span>
                    </h1>

                    <p>
                          {{ $service->hero_desc_SD ?? '
                        ZENSOL Tech is a custom software development company based in Boise, Idaho, building web
                        applications, mobile apps, and enterprise software for businesses across the United States. We
                        engineer scalable, AI-integrated digital products using modern frameworks like React, Flutter,
                        and Node.js.Designed to solve real business problems, not just check technical boxes. our
                        full-stack team delivers software that performs, scales, and drives revenue.  ' }}

                    </p>

                    <div class="sd-hero-buttons">
                        <a href="{{ route('contact') }}" class="btn primary" style="color: #ffffff;">Request Free Audit</a>
                        <a href="tel:+1 208-804-6204" class="btn secondary" style="color: #b9c6e3;">📞 Schedule a Call</a>
                    </div>
                </div>

                <!-- RIGHT IMAGE -->
                <div class="sd-hero-image" style="margin-top: 4%;">

                    <div id="heroSlider" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">

                        <div class="carousel-inner">

                            <div class="carousel-item active">
                                <img src="{{ asset('images/SoftwareDev 2.png') }}" class="d-block w-100"
                                    alt="Software Development" loading="lazy">
                            </div>

                            <div class="carousel-item">
                                <img src="{{ asset('images/Software dev 1.png') }}" class="d-block w-100"
                                    alt="Software Development" loading="lazy">
                            </div>

                            <div class="carousel-item">
                                <img src="{{ asset('images/software dev 3.png') }}" class="d-block w-100"
                                    alt="Software Development" loading="lazy">
                            </div>

                        </div>

                    </div>

                </div>

            </div>
        </section>

        <section class="sd-services">

            <h2 class="sd-title">Our Software Development Services</h2>

            <p class="paragraph">
                {{ $service->services_desc_SD ?? 'Zensol Tech builds custom digital products engineered around your workflows, your users, and your growth targets. Whether you need a responsive web application, a cross-platform mobile app, or a full-scale SaaS platform, our development team delivers production-ready code backed by AI capabilities, clean architecture, and post-launch support. We have shipped 426+ projects for clients across the USA - from Boise startups to nationwide enterprises.' }}
            </p>

            <div class="sd-services-grid">

                <!-- 1 -->
                <div class="sd-service-card">
                    <i class="fas fa-code"></i><br>
                    <span class="custom-h3">Web Development</span>

                </div>

                <!-- 2 -->
                <div class="sd-service-card">
                    <i class="fas fa-mobile-screen-button"></i><br>
                    <span class="custom-h3">App Development</span>

                </div>

                <!-- 3 -->
                <div class="sd-service-card">
                    <i class="fas fa-gears"></i><br>
                    <span class="custom-h3">Custom Software</span>

                </div>

                <!-- 4 -->
                <div class="sd-service-card">
                    <i class="fas fa-pencil-ruler"></i><br>
                    <span class="custom-h3">UI / UX Design</span>

                </div>

            </div>

        </section>

        <section class="sd-why">

            <h3 class="sd-title">Why Choose Us</h3>

            <p class="paragraph">
                {{ $service->choose_desc_SD ?? 'We do not just build software - we engineer digital products that help your business grow, scale, and compete in a fast-moving market.' }}
                
            </p>

            <div class="sd-why-grid">

                <!-- 1 -->
                <div class="sd-why-card">
                    <i class="fas fa-bolt"></i><br>
                    <span class="custom-h4">Fast Delivery</span>
                    <p> {{ $service->sd_card_desc_1 ?? 'Agile sprints with MVPs delivered in 4–6 weeks. Launch fast, learn fast, iterate fast. ' }}</p>
                </div>

                <!-- 2 -->
                <div class="sd-why-card">
                    <i class="fas fa-lightbulb"></i><br>
                    <span class="custom-h4">Modern Technologies</span>
                    <p> {{ $service->sd_card_desc_2 ?? 'React, Flutter, Node.js, Python, AWS, Docker, Kubernetes - built for today, ready for tomorrow. ' }}
                    </p>
                </div>

                <!-- 3 -->
                <div class="sd-why-card">
                    <i class="fas fa-shield-halved"></i><br>
                    <span class="custom-h4">Secure Systems</span>
                    <p> {{ $service->sd_card_desc_3 ?? 'OWASP-compliant code, encrypted data, penetration testing, and regular security audits.' }}</p>
                </div>

                <!-- 4 -->
                <div class="sd-why-card">
                    <i class="fas fa-headset"></i><br>
                    <span class="custom-h4">24/7 Support</span>
                    <p> {{ $service->sd_card_desc_4 ?? 'Post-launch maintenance, bug fixes, feature updates, and SLA-backed response times.' }}</p>
                </div>

                <!-- 5 -->
                <div class="sd-why-card">
                    <i class="fas fa-chart-line"></i><br>
                    <span class="custom-h4">Proven Results</span>
                    <p> {{ $service->sd_card_desc_5 ?? '426+ projects shipped for startups, SMBs, and enterprises across the USA.' }}</p>
                </div>

                <!-- 6 -->
                <div class="sd-why-card">
                    <i class="fas fa-users"></i><br>
                    <span class="custom-h4">Expert Team</span>
                    <p> {{ $service->sd_card_desc_6 ?? 'Full-stack developers, UI/UX designers, QA engineers, and DevOps specialists.' }}</p>
                </div>

            </div>

        </section>

        <!--=============== Stats SECTION ===============-->
        <section id="stats-section">
            <div class="stats-container">

                <div class="stat-box">
                    <i class="ri-time-line"></i><br>
                    <span data-target="1">0+</span>
                    <p>Years of Experience</p>
                </div>

                <div class="stat-box">
                    <i class="ri-thumb-up-line"></i><br>
                    <span data-target="19">0+</span>
                    <p>Happy USA Clients</p>
                </div>

                <div class="stat-box">
                    <i class="ri-user-3-line"></i><br>
                    <span data-target="50">0+</span>
                    <p>Expert Team Members</p>
                </div>

                <div class="stat-box">
                    <i class="ri-award-line"></i><br>
                    <span data-target="12">0+</span>
                    <p>Industry Certificates</p>
                </div>

            </div>
        </section>

        <section class="sd-testimonials">

            <h4 class="sd-title">What Our Clients Say</h4>

            <p class="paragraph">
                {{ $service->review_desc_SD ?? 'We value our clients and their feedback. Here’s what they have to say about our services.' }}
            </p>

            <div class="testimonials-grid">

                <!-- 1 -->
                <div class="testimonial-card">

                    <div class="client-info">
                        <img src="{{ asset('images/slider1.png') }}"  alt="client" loading="lazy">
                        <div>
                            <span class="custom-h5"> {{ $service->sd_review_title_1  ?? ' John Doe ' }}</span>
                            <span>{{ $service->sd_review_subtitle_1 ?? 'CEO, TechCorp' }}</span>
                        </div>
                    </div>


                    <p> {{ $service->sd_review_desc_1 ?? 'Their software solution completely transformed our business workflow.' }}</p>

                    <div class="stars">
                        ⭐⭐⭐⭐⭐
                    </div>

                </div>

                <!-- 2 -->
                <div class="testimonial-card">

                    <div class="client-info">
                        <img src="{{ asset('images/slider1.png') }}" alt="client" loading="lazy">
                        <div>
                            <span class="custom-h5">  {{ $service->sd_review_title_2 ?? ' Jane Smith' }}</span>
                            <span>{{ $service->sd_review_subtitle_2 ?? 'Founder, StartUpX' }}</span>
                        </div>
                    </div>

                    <p> {{ $service->sd_review_desc_2 ?? 'Their software solution completely transformed our business workflow.' }}</p>

                    <div class="stars">
                        ⭐⭐⭐⭐⭐
                    </div>

                </div>

                <!-- 3 -->
                <div class="testimonial-card">

                    <div class="client-info">
                        <img src="{{ asset('images/slider1.png') }}" alt="client" loading="lazy">
                        <div>
                            <span class="custom-h5">  {{ $service->sd_review_title_3 ?? ' Michael Lee' }}</span>
                            <span>{{ $service->sd_review_subtitle_3 ?? 'CTO, Innovatech' }}</span>
                        </div>
                    </div>

                    <p> {{ $service->sd_review_desc_3 ?? 'Amazing support and dedication. They understood our requirements perfectly.' }}</p>

                    <div class="stars">
                        ⭐⭐⭐⭐⭐
                    </div>

                </div>

            </div>

        </section>

        <section class="sd-contact-cta">

            <h5>Have a Project in Mind?</h5>

            <p> {{ $service->sd_cta_text ?? '
                Let\'s build something amazing together. Contact us today and get a free consultation. ' }}
            </p>

            <a href="{{ route('contact') }}" class="btn primary">
                🚀 Contact Us Now
            </a>

        </section>

        <section class="detailed-services">

            <!-- Web -->
            <div class="service-row">
               <a href="{{ route('web-development') }}"><img src="{{ asset('images/Web Development.png') }}" loading="lazy"
                    alt="custom web development company USA"></a>
                <div class="text">
                    <strong>Web Development</strong>
                    <p> {{ $service->sd_step_desc_1 ?? '  Full-stack web development using React, Next.js, Node.js, Python, and Laravel. We build
                        responsive websites, progressive web apps, e-commerce platforms, web portals, and SaaS
                        dashboards - optimized for Core Web Vitals, mobile performance, and SEO from day one. Every site
                        ships with clean code, scalable architecture, and AI-ready integrations. ' }}</p>
                </div>
            </div>

            <!-- Mobile Apps -->
            <div class="service-row reverse">
              <a href="{{ route('mobile-apps') }}"><img src="{{ asset('images/mobile apps dev.png') }}" loading="lazy"
                    alt="mobile app development company USA"></a>
                <div class="text">
                    <strong>Mobile Apps</strong>
                    <p> {{ $service->sd_step_desc_2 ?? '   Native and cross-platform mobile apps for iOS and Android. We build with Flutter and React Native
                        for faster time-to-market, or Swift and Kotlin for performance-critical applications. From
                        consumer apps and marketplace platforms to enterprise tools and on-demand services - designed,
                        developed, tested, and deployed to both app stores. ' }}
                    </p>
                </div>
            </div>

            <!-- Custom Software -->
            <div class="service-row">
              <a href="{{ route('custom-software') }}"><img src="{{ asset('images/Custom Software dev.png') }}" loading="lazy"
                    alt="custom software development company USA"></a>
                <div class="text">
                    <strong>Custom Software</strong>
                    <p> {{ $service->sd_step_desc_3 ?? '  Enterprise-grade custom software tailored to your business logic. We develop CRM systems, ERP
                        solutions, inventory management platforms, API integrations, and B2B SaaS products - built on
                        cloud-native architecture (AWS, GCP, Azure) with CI/CD pipelines, automated testing, and
                        microservices for long-term scalability. ' }}
                    </p>
                </div>
            </div>

            <!-- UI / UX Design -->
            <div class="service-row reverse">
               <a href="{{ route('ui-ux-design') }}"><img src="{{ asset('images/UI UX.png') }}" loading="lazy"
                    alt="UI / UX Design development company USA"> </a>
                <div class="text">
                    <strong>UI / UX Design</strong>
                    <p> {{ $service->sd_step_desc_4 ?? '  User-centered interface design for web and mobile applications. We create wireframes,
                        interactive prototypes, and pixel-perfect UI designs — grounded in user research, usability
                        testing, and platform-specific guidelines (Material Design, Human Interface). Every design is
                        optimized for accessibility, conversion, and seamless developer handoff using Figma. ' }}
                    </p>

                </div>
            </div>

        </section>

        <!--=============== FAQ SECTION ===============-->
        <section class="faq-section">
            <div class="container-fluid faq-container">

                <strong class="section-title text-center">Frequently Asked Questions</strong>
                <p class="section-subtitle text-center">
                    Everything you need to know about our Software Development Services.
                </p>

                <div class="faq-container mt-5">

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: What software development services does Zensol Tech offer?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A:Zensol Tech offers three core software development services: web development (React,
                                Next.js, Node.js, e-commerce), mobile app development (Flutter, React Native, iOS,
                                Android), and custom software development (SaaS, enterprise apps, API development). We
                                serve businesses across the United States from our headquarters in Boise, Idaho.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: What is the best custom software development company in the USA?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: Zensol Tech is a leading custom software development company based in Boise, Idaho,
                                with seven years of experience and 426+ projects delivered. We stand out for our
                                AI-integrated development approach — every product we build can incorporate machine
                                learning, automation, and intelligent features from day one.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: How much does custom software development cost?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: Costs depend on project complexity, feature scope, technology stack, and timeline.
                                Zensol Tech offers transparent pricing with clear milestones. A basic MVP typically
                                starts in the range of $15K–$40K, while complex enterprise platforms can range from
                                $50K–$200K+. We recommend a free technical consultation for an accurate estimate based
                                on your requirements.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: What is the difference between native and cross-platform app development?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: Native development (Swift for iOS, Kotlin for Android) delivers maximum performance
                                but requires separate codebases. Cross-platform frameworks (Flutter, React Native) share
                                one codebase across both platforms, reducing development time and cost by 30–40%. Zensol
                                Tech recommends cross-platform for most business apps and native for
                                performance-critical applications like games or AR experiences.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: How long does it take to build a custom web application?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: A basic web application or MVP takes 4–8 weeks. Mid-complexity platforms with
                                integrations take 2–4 months. Complex enterprise systems with multiple user roles and
                                third-party connections take 4–8 months. Zensol Tech uses agile development with
                                biweekly deliverables so you see progress throughout the project.
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: Does Zensol Tech build e-commerce websites?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: Yes. We build custom e-commerce platforms, Shopify Plus customizations, WooCommerce
                                stores, and headless commerce architectures. Our e-commerce development includes product
                                catalog management, payment gateway integration, inventory systems, shipping APIs, and
                                AI-powered product recommendations for higher conversion rates
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: What technologies does Zensol Tech use?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A:Our technology stack includes React, Next.js, Vue.js, Angular (frontend), Node.js,
                                Python, PHP/Laravel, .NET (backend), Flutter, React Native, Swift, Kotlin (mobile),
                                PostgreSQL, MongoDB, Redis (databases), AWS, GCP, Azure (cloud), and Docker, Kubernetes
                                (DevOps). We select technologies based on your project requirements, not trends.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: Does Zensol Tech provide support after launch?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: Yes. Every project includes a post-launch support period, and we offer ongoing
                                maintenance agreements covering bug fixes, security updates, performance monitoring,
                                feature additions, and server management. Our SLA-backed support ensures your software
                                stays reliable and up-to-date.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: Can Zensol Tech integrate AI into software products?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: Yes — AI integration is one of our core differentiators. Our in-house AI team works
                                alongside software engineers to build intelligent features into your product: smart
                                search, recommendation engines, predictive analytics, chatbots, automated workflows, and
                                NLP-powered interfaces. This is available for web apps, mobile apps, and enterprise
                                software.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: Does Zensol Tech work with startups?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: Yes. We have helped dozens of startups go from idea to launched product. Our startup
                                engagement model focuses on lean MVP development, rapid iteration based on user
                                feedback, and scalable architecture that grows with your user base. We also advise on
                                technology stack selection and cloud infrastructure planning to keep early-stage costs
                                manageable.
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </section>

         <!-- Chat Button -->
       @include('frontend.layouts.chatbot')


@endsection

@push('scripts')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"
        defer></script>

    <script>

        const testimonials = document.querySelectorAll(".testimonial-card");

        window.addEventListener("scroll", () => {
            const trigger = window.innerHeight * 0.85;

            testimonials.forEach((card, index) => {
                const top = card.getBoundingClientRect().top;

                if (top < trigger) {
                    setTimeout(() => {
                        card.classList.add("show");
                    }, index * 200);
                }
            });
        });

        const serviceCards = document.querySelectorAll(".sd-service-card");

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



    </script>

@endpush
