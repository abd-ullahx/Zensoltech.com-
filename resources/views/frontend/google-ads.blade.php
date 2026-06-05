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
                        Google <span> Ads</span>
                    </h1>

                    <p>
                        ZENSOL Tech is a certified Google Ads management agency in Boise, Idaho, helping businesses
                        across the USA generate high-quality leads, increase conversions, and maximize return on ad
                        spend (ROAS).

                        Our PPC experts create and manage Google Search, Display, Shopping, Retargeting, and YouTube ad
                        campaigns, targeting the right audience at the right time with data-driven strategies.

                        We focus on reducing cost-per-click, improving Quality Score, and delivering measurable ROI for
                        every campaign.

                    </p>

                    <div class="hero-buttons">
                        <a href="{{ route('contact') }}" class="btn primary" style="color: #ffffff;">Request Free Audit</a>
                        <a href="tel:+12088046204" class="btn secondary" style="color: #b9c6e3;">📞 Schedule a Call</a>
                    </div>
                </div>

                <!-- RIGHT HERO VISUAL -->
                <div class="hero-visual">

                    <!-- Static Image -->
                    <img src="{{ asset('images/google ads.png') }}" alt="Google Ads Dashboard" class="dashboard-img" >
                        

                    <!-- Floating Stats -->
                    <div class="floating-stat stat-1">📈 +45% CTR</div>
                    <div class="floating-stat stat-2">🔝 Top Ad Positions</div>
                    <div class="floating-stat stat-3">💰 +35% Conversions</div>

                </div>

            </div>
        </section>

        <section class="seo-services">
            <div class="container-fluid service-container">

                <h2 class="section-title text-center">Our Google Ads Services</h2>
                <p class="section-subtitle text-center">
                    We build and optimize high-performing Google Ads campaigns that drive targeted traffic, increase
                    conversions, and maximize your advertising ROI.
                </p>

                <div class="row g-4 mt-4">

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-search-line"></i><br>
                            <span class="custom-h1">Keyword Targeting</span>
                            <p>We perform advanced keyword research using tools like Google Keyword Planner and SEMrush
                                to identify high-intent search terms. Our strategy includes competitor analysis, bidding
                                strategy optimization, and negative keyword filtering to eliminate wasted ad spend.</p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-bar-chart-line"></i><br>
                            <span class="custom-h1">Ad Campaign Management</span>
                            <p>We create and manage Search, Display, Shopping, and Performance Max campaigns. Our team
                                continuously optimizes bidding strategies, improves Quality Score, and reduces
                                cost-per-click to deliver better ad positioning and results.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-code-line"></i><br>
                            <span class="custom-h1">Landing Page Optimization</span>
                            <p>We design high-converting landing pages that improve user experience, increase conversion
                                rates, and enhance campaign performance. Optimized landing pages directly impact Quality
                                Score and ROI.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-pie-chart-line"></i><br>
                            <span class="custom-h1">Performance Analytics</span>
                            <p>We track key metrics including CTR, CPC, conversion rate, and ROAS. Our data-driven
                                reports provide clear insights into campaign performance and help improve future
                                strategies.</p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-advertisement-line"></i><br>
                            <span class="custom-h1">Retargeting Ads</span>
                            <p>We track key metrics including CTR, CPC, conversion rate, and ROAS. Our data-driven
                                reports provide clear insights into campaign performance and help improve future
                                strategies.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-global-line"></i><br>
                            <span class="custom-h1">Display & Video Ads</span>
                            <p>We create engaging display and video ad campaigns to boost brand awareness and reach
                                targeted audiences across millions of websites and YouTube.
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
                    Everything you need to know about our Google Ads services.
                </p>

                <div class="faq-container mt-5">

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: What are Google Ads and why should I use them?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: Google Ads is an online advertising platform by Google that allows businesses to
                                display paid ads on search results, websites, and YouTube to reach potential customers
                                instantly.
                                Businesses should use Google Ads because it targets users who are actively searching for
                                products or services, making it one of the most effective ways to generate qualified
                                leads and sales. Unlike organic marketing, Google Ads delivers immediate visibility and
                                measurable results, making it ideal for businesses looking to scale quickly.

                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: How much does a Google Ads campaign cost?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: Google Ads campaign cost varies depending on factors such as industry competition,
                                keyword cost-per-click (CPC), targeting location, and campaign goals.
                                Most small and medium businesses typically invest between $500 to $5000 per month, while
                                highly competitive industries may require larger budgets. A well-optimized campaign
                                ensures that your budget is used efficiently to maximize return on ad spend (ROAS) and
                                minimize wasted spend.

                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: How long before I see results from Google Ads?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: Google Ads campaigns can start generating traffic and leads within 24 to 72 hours
                                after launch.
                                However, the best results are achieved over time through continuous optimization, data
                                analysis, and performance improvements. Typically, campaigns reach optimal performance
                                within 30 to 90 days as bidding strategies, audience targeting, and ad creatives are
                                refined.

                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: Do you manage Google Ads campaigns for all types of businesses?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: Yes, Google Ads can be customized for businesses of all sizes, including startups,
                                small businesses, and large enterprises.
                                Whether you are targeting a local audience in Boise, Idaho or a nationwide market,
                                campaigns can be tailored to your specific goals, budget, and industry. A strategic
                                approach ensures scalability and long-term growth.

                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: What is retargeting in Google Ads and how does it work?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A:Retargeting in Google Ads is a strategy that shows ads to users who have previously
                                visited your website but did not take action.
                                This works by using tracking codes to identify users and display relevant ads across the
                                Google Display Network and YouTube. Retargeting increases conversion rates because it
                                focuses on users who are already familiar with your brand, making them more likely to
                                convert.

                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: What is a good ROAS (Return on Ad Spend) for Google Ads?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: A good return on ad spend (ROAS) is generally considered to be 4:1 or higher, meaning
                                you earn $4 in revenue for every $1 spent on ads.
                                However, ROAS can vary based on industry, business model, and campaign objectives. Some
                                businesses focus on direct sales, while others prioritize lead generation. Continuous
                                optimization helps improve ROAS over time.

                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: Can Google Ads work for B2B businesses?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: Yes, Google Ads is highly effective for B2B businesses when implemented with a
                                targeted strategy.
                                By focusing on high-intent keywords, decision-makers, and specific industries, Google
                                Ads can generate qualified leads for B2B companies. When combined with strong landing
                                pages and conversion tracking, it becomes a powerful tool for business growth.

                            </p>
                        </div>
                    </div>

                </div>

            </div>
        </section>

        <section class="seo-contact-cta">
            <div class="cta-container">

                <h4>Ready to Launch Your Google Ads Campaign?</h4>

                <p>
                    Drive targeted traffic, generate qualified leads, and maximize ROI with expert Google Ads management
                    services.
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
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"
        defer></script>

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