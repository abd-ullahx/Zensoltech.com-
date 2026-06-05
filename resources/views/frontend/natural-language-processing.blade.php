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
                        Natural Language <span> Processing</span>
                    </h1>

                    <p>
                        ZENSOL Tech delivers advanced Natural Language Processing (NLP) services in Boise, Idaho,
                        enabling businesses to analyze, understand, and generate human language using AI.

                        Our NLP solutions help automate communication, improve customer experience, and extract valuable
                        insights from text data — driving smarter decisions and business growth.

                    </p>


                    <div class="hero-buttons">
                        <a href="{{ route('contact') }}"  class="btn primary" style="color: #ffffff;">Request Free Audit</a>
                        <a href="tel:+12088046204" class="btn secondary" style="color: #b9c6e3;">📞 Schedule a Call</a>
                    </div>
                </div>

                <!-- RIGHT HERO VISUAL -->
                <div class="hero-visual">

                    <!-- Static Image -->
                    <img src="{{ asset('images/NLP.png') }}" alt="Natural Language Processing AI" class="dashboard-img"  >
                        

                    <!-- Floating Stats -->
                    <div class="floating-stat stat-1">🧠 AI Language Models</div>
                    <div class="floating-stat stat-2">💬 Smart Chatbots</div>
                    <div class="floating-stat stat-3">📊 Text Analytics</div>

                </div>

            </div>
        </section>

        <section class="seo-services">
            <div class="container-fluid service-container">

                <h2 class="section-title text-center">Our Natural Language Processing Services</h2>
                <p class="section-subtitle text-center">
                    We build intelligent NLP solutions that help businesses understand, analyze, and
                    generate human language for smarter automation and deeper insights.
                </p>

                <div class="row g-4 mt-4">

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-message-3-line"></i><br>
                            <span class="custom-h1">Chatbot Development</span>
                            <p>We create AI-powered chatbots that understand user queries and provide intelligent,
                                automated responses.</p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-file-search-line"></i><br>
                            <span class="custom-h1">Text Analysis</span>
                            <p>Analyze large volumes of text data to extract insights, patterns, and valuable business
                                intelligence.</p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-emotion-line"></i><br>
                            <span class="custom-h1">Sentiment Analysis</span>
                            <p>Understand customer emotions and opinions from reviews, feedback, and social media
                                conversations.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-translate-2"></i><br>
                            <span class="custom-h1">Language Translation</span>
                            <p>Develop AI systems capable of translating text across multiple languages accurately and
                                efficiently.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-robot-line"></i><br>
                            <span class="custom-h1">AI Virtual Assistants</span>
                            <p>Build intelligent assistants that understand voice and text commands to automate tasks
                                and improve productivity.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-database-2-line"></i><br>
                            <span class="custom-h1">Text Data Processing</span>
                            <p>Process and structure unstructured text data for machine learning and analytics
                                applications.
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
                    Learn more about how Natural Language Processing can transform your business.
                </p>

                <div class="faq-container mt-5">

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: What is Natural Language Processing (NLP)?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: NLP is a branch of AI that enables machines to understand, interpret, and generate
                                human
                                language.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: How can NLP help my business?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: NLP helps automate communication, improve customer support, analyze data, and gain
                                insights from text.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: What industries use NLP?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: NLP is used in eCommerce, healthcare, finance, customer service, and many other
                                industries.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: Do you build custom NLP solutions?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: Yes, we build tailored NLP solutions based on your business needs and data
                                requirements.
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <section class="seo-contact-cta">
            <div class="cta-container">

                <h4>Ready to Build Intelligent NLP Solutions?</h4>

                <p>
                    Transform the way your business understands and interacts with language. From chatbots to advanced
                    analytics, our NLP solutions help you automate communication and gain deeper insights.
                </p>

                <div class="cta-buttons">
                    <a href="{{ route('contact') }}"  class="btn primary">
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