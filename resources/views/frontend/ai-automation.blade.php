@extends('frontend.layouts.app')

<!-- For Meta Tags -->
@include('frontend.layouts.meta-tags')

@section('page_vite')
    @vite(['resources/css/pages/sub-services.css'])
@endsection

@section('css_files')


    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
 
@endsection

@section('content')

    <!--=============== MAIN ===============-->
    
        <section class="hero">
            <div class="hero-container">

                <!-- LEFT CONTENT -->
                <div class="hero-content">
                    <h1>
                        Ai <span> Automation</span>
                    </h1>

                    <p>
                        ZENSOL Tech provides advanced AI automation services in Boise, Idaho, helping businesses
                        automate repetitive tasks, improve efficiency, and reduce operational costs. We design and
                        deploy intelligent systems powered by machine learning and AI to streamline workflows and
                        enhance productivity.

                        Our AI automation solutions enable businesses to focus on high-value activities while technology
                        handles complex and time-consuming processes.

                    </p>


                    <div class="hero-buttons">
                        <a href="{{ route('contact') }}" class="btn primary" style="color: #ffffff;">Request Free Audit</a>
                        <a href="tel:+12088046204" class="btn secondary" style="color: #b9c6e3;">📞 Schedule a Call</a>
                    </div>
                </div>

                <!-- RIGHT HERO VISUAL -->
                <div class="hero-visual">

                    <!-- Static Image -->
                    <img src="{{ asset('images/AI Auto.png') }}" alt="AI Automation" class="dashboard-img"  >

                    <!-- Floating Stats -->
                    <div class="floating-stat stat-1">🧠 AI Language Models</div>
                    <div class="floating-stat stat-2">💬 Intelligent Chatbots</div>
                    <div class="floating-stat stat-3">📊 Text Analytics</div>

                </div>

            </div>
        </section>

        <section class="seo-services">
            <div class="container-fluid service-container">

                <h2 class="section-title text-center">Our AI Automation Services</h2>
                <p class="section-subtitle text-center">
                    We design and deploy intelligent AI systems that streamline processes, enhance productivity,
                    and deliver measurable results for your business.
                </p>

                <div class="row g-4 mt-4">

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-robot-line"></i><br>
                            <span class="custom-h1">Intelligent Workflow Automation</span>
                            <p>Automate repetitive tasks across departments to save time, reduce errors, and improve
                                operational efficiency using AI-powered systems.</p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-chat-1-line"></i><br>
                            <span class="custom-h1">Smart Chatbots & Virtual Assistants</span>
                            <p>Automate repetitive tasks across departments to save time, reduce errors, and improve
                                operational efficiency using AI-powered systems.</p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-bar-chart-line"></i><br>
                            <span class="custom-h1">AI Data Analytics</span>
                            <p>Leverage AI to analyze large datasets, identify patterns, and generate actionable
                                insights for smarter business decisions.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="fas fa-brain"></i><br>
                            <span class="custom-h1">Predictive Automation</span>
                            <p>Use predictive models to forecast trends, optimize workflows, and proactively solve
                                business challenges before they occur.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-code-line"></i><br>
                            <span class="custom-h1">AI Integration & Deployment</span>
                            <p>Integrate AI solutions into your existing systems and ensure seamless deployment with
                                real-time monitoring and optimization.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-shield-keyhole-line"></i><br>
                            <span class="custom-h1">Secure AI Operations</span>
                            <p>Implement secure and compliant AI systems that protect your data while automating
                                sensitive processes.
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <section class="faq-section">
            <div class="container">

                <h3 class="section-title text-center">Frequently Asked Questions</h3>
                <p class="section-subtitle text-center">
                    Everything you need to know about our AI Automation solutions.
                </p>

                <div class="faq-container mt-5">

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: What is AI automation?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: AI automation uses artificial intelligence technologies to automate tasks, processes,
                                and decision-making without human intervention.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: How can AI automation help my business?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: AI automation improves efficiency, reduces costs, minimizes errors, and allows
                                businesses to focus on strategic growth.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: What processes can be automated with AI?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: AI automation improves efficiency, reduces costs, minimizes errors, and allows
                                businesses to focus on strategic growth.

                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: Is AI automation suitable for small businesses?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: Yes, AI automation is scalable and can be customized for businesses of all sizes to
                                improve productivity and growth.
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <section class="seo-contact-cta">
            <div class="cta-container">

                <h4>Ready to Automate Your Business with AI?</h4>

                <p>
                    Transform your operations with intelligent AI automation. Build smarter systems that save time,
                    reduce costs, and improve efficiency across your business.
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
