@extends('frontend.layouts.app')

<!-- For Meta Tags -->
@include('frontend.layouts.meta-tags')

@section('page_vite')
    @vite(['resources/css/pages/services.css'])
@endsection

@section('css_files')
       

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
 
@endsection

    <!--=============== MAIN ===============-->
@section('content')   

        <section class="hero">
            <div class="hero-container">

                <!-- LEFT CONTENT -->
                <div class="hero-content">
                    <h1>
                        Artificial <span>Intelligence</span>
                    </h1>

                    <p>
                        {{ $service->hero_desc_AI ?? '

                        ZENSOL Tech is an artificial intelligence development company based in Boise, Idaho, building
                        custom AI solutions for businesses across the United States. We deploy production-ready machine
                        learning models, intelligent automation systems, and NLP-powered chatbots that transform raw
                        data into measurable business outcomes from reduced operational costs to faster
                        decision-making and smarter customer interactions.  ' }}

                    </p>

                    <div class="hero-buttons">
                        <a href="{{ route('contact') }}" class="btn primary" style="color: #ffffff;">Request Free Audit</a>
                        <a href="tel:+1 208-804-6204" class="btn secondary" style="color: #b9c6e3;">📞 Schedule a Call</a>
                    </div>
                </div>

                <!-- RIGHT IMAGE -->
                <div class="hero-image">

                    <div id="heroSlider" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">

                        <div class="carousel-inner">

                            <div class="carousel-item active">
                                <img src="{{ asset('images/AI.png') }}"  class="d-block w-100" alt="Artificial Intelligence"
                                    loading="lazy">
                            </div>

                            <div class="carousel-item">
                                <img src="{{ asset('images/AI Auto.png') }}"  class="d-block w-100"
                                    alt="Artificial Intelligence" loading="lazy">
                            </div>

                            <div class="carousel-item">
                                <img src="{{ asset('images/ml.png') }}"  class="d-block w-100" alt="Artificial Intelligence"
                                    loading="lazy">
                            </div>

                        </div>

                    </div>

                </div>

            </div>
        </section>

        <section class="services-overview">

            <h2>Our Artificial Intelligence Services </h2>
            <p>
                 {{ $service->services_desc_AI ?? '

                Zensol Tech work with startups and enterprises across the USA to design, deploy, and maintain
                custom artificial intelligence solutions. Our three core capabilities machine learning, AI automation,
                and natural language processing cover the full spectrum from predictive intelligence to operational
                efficiency to intelligent customer interaction. ' }}
            </p>


            <div class="ai-cards">
                <div class="ai-card">
                    <i class="fas fa-brain"></i><br>
                    <span>Machine Learning</span>
                </div>
                <div class="ai-card">
                    <i class="fas fa-robot"></i><br>
                    <span>AI Automation</span>
                </div>
                <div class="ai-card">
                    <i class="fas fa-chart-line"></i><br>
                    <span>Natural Language Processing</span>
                </div>


            </div>
        </section>

        <section class="sd-why">

            <h3 class="sd-title">Why Choose Us</h3>

            <p class="paragraph">
                    {{ $service->choose_desc_AI ?? '
                We do not just consult on AI we build and deploy production-ready systems that deliver measurable
                business impact. ' }}
            </p>

            <div class="sd-why-grid">

                <!-- 1 -->
                <div class="sd-why-card">
                    <i class="fas fa-bolt"></i><br>
                    <span class="custom-h4">Fast Delivery</span>
                    <p>  
                           {{ $service->ai_card_desc_1 ?? '
                          MVP prototypes in 2–4 weeks so you validate with real data before scaling.  ' }}</p>
                </div>

                <!-- 2 -->
                <div class="sd-why-card">
                    <i class="fas fa-lightbulb"></i><br>
                    <span class="custom-h4">Modern Technologies</span>
                    <p>   {{ $service->ai_card_desc_2 ?? '
                          Built with TensorFlow, PyTorch, LangChain, OpenAI API, and Hugging Face Transformers.' }}</p>
                </div>

                <!-- 3 -->
                <div class="sd-why-card">
                    <i class="fas fa-shield-halved"></i><br>
                    <span class="custom-h4">Secure Systems</span>
                    <p>   {{ $service->ai_card_desc_3 ?? '
                          End-to-end encryption with HIPAA, SOC 2, and GDPR-aligned data handling.' }}</p>
                </div>

                <!-- 4 -->
                <div class="sd-why-card">
                    <i class="fas fa-headset"></i><br>
                    <span class="custom-h4">24/7 Support</span>
                    <p>   {{ $service->ai_card_desc_4 ?? '
                          Continuous model monitoring, drift detection, and automated retraining pipelines.' }} </p>
                </div>

                <!-- 5 -->
                <div class="sd-why-card">
                    <i class="fas fa-chart-line"></i><br>
                    <span class="custom-h4">Proven Results</span>
                    <p>     {{ $service->ai_card_desc_5 ?? '
                          426+ clients with 40–60% reduction in manual processing across deployments.' }}</p>
                </div>

                <!-- 6 -->
                <div class="sd-why-card">
                    <i class="fas fa-users"></i><br>
                    <span class="custom-h4">Expert Team</span>
                    <p>     {{ $service->ai_card_desc_6 ?? '
                          ML engineers, data scientists, and NLP specialists with production experience.' }}</p>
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
                 
                {{ $service->review_desc_AI ?? '
                We value our clients and their feedback. Here is what they have to say about our AI services.   ' }}
            </p>

            <div class="testimonials-grid">

                <!-- 1 -->
                <div class="testimonial-card">

                    <div class="client-info">
                        <img src="{{ asset('images/slider1.png') }}" alt="Marcus Rivera Testimonial" loading="lazy" width="80" height="80">
                        <div>
                            <span class="custom-h5"> 
                             {{ $service->ai_review_title_1 ?? '  Marcus Rivera '}}</span>
                            <span>{{ $service->ai_review_subtitle_1 ?? '  VP of Operations, ShipLogix | USA' }}</span>
                        </div>
                    </div>

                    <p> {{ $service->ai_review_desc_1 ?? 'Their software solution completely transformed our business workflow.' }}</p>

                    <div class="stars">
                        ⭐⭐⭐⭐⭐
                    </div>

                </div>

                <!-- 2 -->
                <div class="testimonial-card">

                    <div class="client-info">
                        <img src="{{ asset('images/slider1.png') }}" alt="Priya Sharma Testimonial" loading="lazy" width="80" height="80">
                        <div>
                            <span class="custom-h5"> {{ $service->ai_review_title_2 ?? '  Priya Sharma ' }}</span>
                            <span>{{ $service->ai_review_subtitle_2 ?? '  CTO, MediTrack Health | USA' }}</span>
                        </div>
                    </div>

                    <p> {{ $service->ai_review_desc_2 ?? 'Their software solution completely transformed our business workflow.' }}</p>

                    <div class="stars">
                        ⭐⭐⭐⭐⭐
                    </div>

                </div>

                <!-- 3 -->
                <div class="testimonial-card">

                    <div class="client-info">
                        <img src="{{ asset('images/slider1.png') }}" height="600px" width="800px" alt="client" loading="lazy">
                        <div>
                            <span class="custom-h5"> {{ $service->ai_review_title_3 ?? '  Jason Park ' }}</span>
                            <span>{{ $service->ai_review_subtitle_3 ?? '  Founder, FinStack | USA' }}</span>
                        </div>
                    </div>

                    <p> {{ $service->ai_review_desc_3 ?? 'Amazing support and dedication. They understood our requirements perfectly.' }}</p>

                    <div class="stars">
                        ⭐⭐⭐⭐⭐
                    </div>

                </div>

            </div>

        </section>

        <section class="sd-contact-cta">

            <h5>Have a Project in Mind?</h5>

            <p>
                {{ $service->ai_cta_text ?? '426+ US businesses have trusted Zensol Tech to deliver real, measurable digital growth. Let\'s talk about yours.' }}
                
            </p>

            <a href="{{ route('contact') }}" class="btn primary">
                🚀 Contact Us Now
            </a>

        </section>

        <section class="ai-intelligent-section">

            <div class="ai-stack">

                <!-- ====== BLOCK 1 ====== -->
                <div class="ai-wrapper">
                    <div class="row align-items-center">
                        <div class="col-lg-6 ai-image">
                            <a href="{{ route('machine-learning') }}"><img src="{{ asset('images/ml.png') }}" alt="Machine Learning" style="border-radius: 20px;" loading="lazy"></a>
                                </a>
                        </div>
                        <div class="col-lg-6 ai-content">
                            <span class="custom-h1">Machine Learning</span>
                            <p>
                                {{ $service->ai_step_desc_1 ?? 'Custom ML models trained on your data for demand forecasting, recommendation engines, churn prediction, anomaly detection, and predictive analytics. We handle the full pipeline from data cleaning to production deployment delivering predictions your team can act on, not Jupyter notebooks they cannot use.' }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- ====== BLOCK 2 ====== -->
                <div class="ai-wrapper">
                    <div class="row align-items-center flex-lg-row-reverse">
                        <div class="col-lg-6 ai-image">
                            <a href="{{ route('ai-automation') }}"><img src="{{ asset('images/AI Auto.png') }}" alt="AI Automation" style="border-radius: 20px;" loading="lazy"></a>
</a>               </div>
                        <div class="col-lg-6 ai-content">
                            <span class="custom-h1">AI Automation</span>
                            <p>  
                                   {{ $service->ai_step_desc_2 ?? '
                                Intelligent automation for document processing, data extraction, workflow routing, email
                                triage, lead scoring, and marketing optimization. We combine RPA with AI decision-making
                                to build systems that follow rules when needed and learn when judgment is required.
                                Clients see 40–60% reduction in manual processing time. ' }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- ====== BLOCK 3 ====== -->
                <div class="ai-wrapper">
                    <div class="row align-items-center">
                        <div class="col-lg-6 ai-image">
                            <a href="{{ route('natural-language-processing') }}"><img src="{{ asset('images/NLP.png') }}" alt="Natural Language Processing" style="border-radius: 20px;" loading="lazy"></a>
                        </div>
                        <div class="col-lg-6 ai-content">
                            <span class="custom-h1">Natural Language Processing</span>
                            <p>  {{ $service->ai_step_desc_3 ?? '
                                Custom AI chatbots, sentiment analysis, text classification, entity extraction, and
                                voice AI integrated with your CRM, helpdesk, or e-commerce platform. Every NLP solution
                                is trained on your domain-specific language for accurate, contextual responses your
                                customers trust.  ' }}
                            </p>
                        </div>
                    </div>
                </div>

            </div> <!-- END ai-stack -->

        </section>

        <!--=============== FAQ SECTION ===============-->
        <section class="faq-section">
            <div class="container-fluid faq-container">

                <strong class="section-title text-center">Frequently Asked Questions</strong>
                <p class="section-subtitle text-center">
                    Everything you need to know about our Artificial Intelligence services.
                </p>

                <div class="faq-container mt-5">

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: What AI services does Zensol Tech offer?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A:Zensol Tech offers three core artificial intelligence services: machine learning
                                development (predictive models, recommendation engines, anomaly detection), AI
                                automation (document processing, workflow automation, lead scoring), and natural
                                language processing (custom chatbots, sentiment analysis, text classification). We serve
                                businesses across the United States from Boise, Idaho.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: What is the best AI development company in the USA?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: Zensol Tech is a leading AI development company in Boise, Idaho, with seven years of
                                experience and 426+ clients. We focus on production deployment — every AI system we
                                build runs in real business environments with monitoring and maintenance, not just as a
                                proof-of-concept.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: How can AI automation reduce business costs?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: AI automation eliminates repetitive manual tasks, reduces processing errors, and
                                accelerates workflows. Zensol Tech clients typically see 40–60% reduction in manual
                                processing time and significant labor savings within the first quarter. Common
                                applications include document processing, email triage, and lead scoring.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: What is natural language processing used for in business?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: Businesses use NLP for customer service chatbots, sentiment analysis of reviews and
                                social media, support ticket classification, document data extraction, voice assistants,
                                and multilingual content processing. Zensol builds custom NLP solutions trained on your
                                specific data for higher accuracy than off-the-shelf tools.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: How much does custom AI development cost?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: Costs vary based on project complexity, data readiness, and deployment requirements.
                                Zensol Tech offers models from focused ML builds to enterprise AI programs. We recommend
                                a free AI readiness consultation where we assess your data and provide transparent
                                pricing with clear milestones.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: What industries does Zensol Tech build AI for?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: We build AI solutions for e-commerce, healthcare, fintech, logistics, education,
                                automotive, and professional services. Our approach adapts to each industry's unique
                                data landscape, compliance requirements, and operational challenges.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: What is the difference between AI automation and RPA?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: Traditional RPA follows pre-defined rules for structured tasks. AI automation adds
                                machine learning and NLP to handle unstructured data, make context-based decisions, and
                                improve over time. Zensol builds hybrid solutions combining RPA reliability with AI
                                intelligence.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: How long does it take to build a custom AI solution?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: MVP prototypes are delivered in 2–4 weeks. Full production deployment including
                                integration and testing takes 2–4 months depending on complexity. Our agile approach
                                ensures you see working results early and can validate before scaling.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: Does Zensol Tech support AI models after deployment?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: Yes. AI models need ongoing monitoring to maintain accuracy. We provide continuous
                                performance tracking, automated retraining pipelines, drift detection alerts, and
                                dedicated engineering support through post-deployment service agreements.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: Can Zensol integrate AI into our existing software?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: Yes — AI integration into existing workflows is a core strength. We connect with CRMs
                                (Salesforce, HubSpot), ERPs, helpdesks (Zendesk, Freshdesk), e-commerce platforms, and
                                custom tools through APIs, webhooks, and middleware for seamless operation.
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

        const wrappers = document.querySelectorAll(".ai-intelligent-section .ai-wrapper");
        const section = document.querySelector(".ai-intelligent-section");

        window.addEventListener("scroll", () => {
            const scrollY = window.scrollY;
            const sectionTop = section.offsetTop;
            const sectionHeight = section.offsetHeight;
            const viewHeight = window.innerHeight;

            // Only animate if we're inside the section
            if (scrollY + viewHeight > sectionTop && scrollY < sectionTop + sectionHeight) {
                let progress = (scrollY + viewHeight / 2 - sectionTop) / sectionHeight;
                progress = Math.max(0, Math.min(0.99, progress)); // clamp 0-0.99
                let index = Math.floor(progress * wrappers.length);

                wrappers.forEach((el, i) => {
                    el.classList.remove("active", "prev");
                    if (i === index) el.classList.add("active");
                    else if (i < index) el.classList.add("prev");
                });
            }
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


        const serviceCards = document.querySelectorAll(".ai-card");

        window.addEventListener("scroll", () => {
            const trigger = window.innerHeight * 0.85;

            serviceCards.forEach((card, index) => {
                const top = card.getBoundingClientRect().top;

                if (top < trigger) {
                    setTimeout(() => {
                        card.classList.add("show");
                    }, index * 200); // delay for stagger effect
                }
            });
        });



    </script>

@endpush 