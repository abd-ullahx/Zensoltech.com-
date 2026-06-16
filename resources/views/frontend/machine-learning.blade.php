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
                        Machine <span>Learning</span>
                    </h1>

                    <p>
                        ZENSOL Tech is a leading machine learning services company in Boise, Idaho, helping businesses
                        across the USA transform raw data into actionable intelligence. We design and deploy custom AI
                        solutions, predictive analytics systems, deep learning models, and AI automation tools that
                        reduce costs, improve decision-making, and unlock new revenue opportunities.

                        Our machine learning solutions are built to scale — giving your business a long-term competitive
                        advantage powered by data.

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
                        <img src="{{ asset('images/ml.png') }}" 
                         alt="Machine Learning Visualization" class="dashboard-img">
                    </div>

                    <!-- Floating Stats (positioned on flat hero-visual, not inside 3D wrapper) -->
                    <div class="floating-stat stat-1">🤖 95% Prediction Accuracy</div>
                    <div class="floating-stat stat-2">📊 1M+ Data Points Processed</div>
                    <div class="floating-stat stat-3">⚡ Automated Insights</div>

                </div>

            </div>
        </section>

        <section class="seo-services">
            <div class="container-fluid service-container">

                <h2 class="section-title text-center">Our Machine Learning Services</h2>
                <p class="section-subtitle text-center">
                    We build powerful machine learning systems that automate processes, predict outcomes, and drive
                    measurable business growth.
                </p>

                <div class="row g-4 mt-4">

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="fas fa-brain"></i><br>
                            <span class="custom-h1">Predictive Modeling</span>
                            <p>We build advanced predictive models that forecast trends, customer behavior, and business
                                outcomes with high accuracy. From churn prediction and lead scoring to sales
                                forecasting, our models use algorithms like XGBoost, Random Forest, and LSTM to deliver
                                data-driven insights that improve decision-making.</p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-database-2-line"></i><br>
                            <span class="custom-h1">Data Processing & ETL</span>
                            <p>We clean, structure, and transform raw data into high-quality datasets for machine
                                learning. Our ETL pipelines integrate data from CRMs, APIs, and databases — ensuring
                                your ML models are trained on accurate and reliable data.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-robot-line"></i><br>
                            <span class="custom-h1">AI Automation</span>
                            <p>We create intelligent AI automation systems that replace manual workflows. From fraud
                                detection and document processing to smart decision engines, our automation solutions
                                reduce workload and improve efficiency.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-bar-chart-line"></i><br>
                            <span class="custom-h1">Deep Learning Solutions</span>
                            <p>We develop deep learning models for computer vision, NLP, and pattern recognition using
                                TensorFlow and PyTorch. Our solutions power applications like image recognition,
                                sentiment analysis, and speech processing.</p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-global-line"></i><br>
                            <span class="custom-h1">Recommendation Systems</span>
                            <p>We build personalized recommendation engines that increase engagement and revenue. Using
                                collaborative filtering and deep learning, we help businesses deliver the right content
                                or product to the right user at the right time.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-shield-keyhole-line"></i><br>
                            <span class="custom-h1">ML Model Deployment</span>
                            <p>We deploy machine learning models into production using MLOps, Docker, Kubernetes, and
                                CI/CD pipelines. We ensure your models are scalable, monitored, and continuously
                                optimized for performance.
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        @include('frontend.components.faq-cta', [
    'title' => 'Frequently Asked Questions',
    'subtitle' => 'Everything you need to know about our Machine Learning services.',
    'faqs' => [
        [
            'question' => 'Q: What is Machine Learning and how can it help my business?',
            'answer' => '<p>
                                A: Machine learning is a type of artificial intelligence that enables systems to learn
                                from data and make predictions or decisions automatically. It helps businesses improve
                                efficiency, automate processes, predict customer behavior, detect fraud, and generate
                                actionable insights that drive growth.
                            </p>',
            'category' => 'process'
        ],
        [
            'question' => 'Q: How long does it take to build a machine learning model?',
            'answer' => '<p>
                                A: A basic machine learning model can take 4–8 weeks, while complex solutions like
                                recommendation engines or deep learning systems may take 3–5 months depending on data
                                availability and complexity.
                            </p>',
            'category' => 'pricing'
        ],
        [
            'question' => 'Q: How much data is required for machine learning?',
            'answer' => '<p>
                                A: The data requirement depends on the use case. Simple models may need a few thousand
                                records, while advanced deep learning models require large datasets. We evaluate your
                                data and recommend the best approach.
                            </p>',
            'category' => 'process'
        ],
        [
            'question' => 'Q: Do you provide machine learning solutions for all business sizes?',
            'answer' => '<p>
                                A: Yes, we work with startups, SMEs, and enterprises. Our solutions are scalable and
                                customized based on your business needs and data maturity
                            </p>',
            'category' => 'services'
        ],
        [
            'question' => 'Q: What is the difference between machine learning and AI automation?',
            'answer' => '<p>
                                A: Machine learning is the technology that learns from data, while AI automation uses
                                machine learning to automate business processes and decision-making.',
            'category' => 'services'
        ],
        [
            'question' => 'Q: What are custom chatbot development services?',
            'answer' => '<p>
                                A: Custom chatbot development services involve building AI-powered chatbots tailored to
                                your business. These chatbots automate customer support, lead generation, and user
                                interactions using advanced NLP models.
                            </p>',
            'category' => 'services'
        ],
        [
            'question' => 'Q: What industries do you serve?',
            'answer' => '<p>
                                A: We serve industries including eCommerce, healthcare, fintech, logistics, SaaS, and
                                more across Boise, Idaho and the USA.
                            </p>',
            'category' => 'services'
        ],
    ],
    'cta_title' => 'Ready to Transform Your Business with Machine Learning?',
    'cta_subtitle' => 'Unlock the full potential of your data with advanced machine learning solutions. Join hundreds of
                    businesses across Boise, Idaho and the USA that trust ZENSOL Tech to automate processes, predict
                    outcomes, and scale faster.
                    Our experts will analyze your data and provide a custom machine learning roadmap — completely free.',
    'cta_buttons' => [
        [
            'text' => 'Contact Us Now',
            'link' => route('contact'),
            'type' => 'primary',
        ],
    ]
])

         
   

    <!-- Chat Box -->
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