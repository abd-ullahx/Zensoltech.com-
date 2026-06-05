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
   
        <section class="hero">
            <div class="hero-container">

                <!-- LEFT CONTENT -->
                <div class="hero-content">
                    <h1>
                        Digital <span>Marketing</span>
                    </h1>

                    <p>
                       {{ $service->hero_desc_digital ?? '

                        ZENSOL Tech is an AI-powered digital marketing agency based in Boise, Idaho, helping businesses
                        across the United States generate qualified leads, lower acquisition costs, and scale revenue.
                        We combine 1+ years of marketing experience with machine learning tools that optimize your
                        campaigns in real time — so every dollar in your budget is tracked, tested, and accountable to
                        real business results.  ' }}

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
                                <img src="{{ asset('images/digital Marketing 1.png') }}" class="d-block w-100"
                                    alt="Digital Marketing" >
                            </div>

                            <div class="carousel-item">
                                <img src="{{ asset('images/digital Marketing 2.png') }}" class="d-block w-100"
                                    alt="Digital Marketing " loading="lazy">
                            </div>

                            <div class="carousel-item">
                                <img src="{{ asset('images/digital Marketing 3.png') }}" class="d-block w-100"
                                    alt="Digital Marketing " loading="lazy">
                            </div>

                        </div>

                    </div>

                </div>

            </div>
        </section>

        <section class="services-overview">

            <h2>Our Digital Marketing Services </h2>
            <p>
                {{ $service->services_desc_digital ?? '
              
                Every business has different growth goals, and cookie-cutter campaigns do not work. Zensol Tech builds
                custom digital marketing strategies grounded in data analysis, competitive research, and AI-driven
                optimization. Our certified team manages the full
                marketing funnel . attracting traffic, converting visitors.so you see
                measurable growth, not just vanity metrics.   ' }}
            </p>


            <div class="cards">
                <div class="card">
                    <i class="fas fa-search"></i>
                    <span>Search Engine Optimization</span>
                </div>
                <div class="card">
                    <i class="fas fa-users"></i>
                    <span>Social Media Marketing</span>
                </div>
                <div class="card">
                    <i class="fas fa-chart-line"></i>
                    <span>Search Engine Marketing</span>
                </div>
                <div class="card">
                    <i class="fas fa-bullhorn"></i>
                    <span>Google Ads</span>
                </div>
                <div class="card">
                    <i class="fas fa-share-alt"></i>
                    <span>Social Media</span>
                </div>

            </div>

        </section>

        <section class="sd-why">

            <h3 class="sd-title">Why Choose Us</h3>

            <p class="paragraph">
                {{ $service->choose_desc_digital ?? '
                We do not just run campaigns . we build AI-enhanced marketing systems that learn, adapt, and improve
                with every dollar spent. Our digital marketing solutions are designed to deliver measurable growth,
                transparent reporting, and a clear return on your investment.  ' }}
            </p>

            <div class="sd-why-grid">

                <!-- 1 -->
                <div class="sd-why-card">
                    <i class="fas fa-bolt"></i><br>
                    <span class="custom-h4">Fast Delivery</span>
                    <p>  {{ $service->card_desc_1 ?? ' Campaigns go live within 7–14 days with data-driven optimizations from day one.
                         ' }}
                    </p>
                </div>

                <!-- 2 -->
                <div class="sd-why-card">
                    <i class="fas fa-lightbulb"></i><br>
                    <span class="custom-h4">Modern Technologies</span>
                    <p>{{ $service->card_desc_2 ?? '  AI-powered keyword research, predictive targeting, and automated bid management tools. ' }}</p>
                </div>

                <!-- 3 -->
                <div class="sd-why-card">
                    <i class="fas fa-shield-halved"></i><br>
                    <span class="custom-h4">Secure Systems</span>
                    <p>{{ $service->card_desc_3 ?? 'Encrypted dashboards, GDPR-aligned data handling, and full ownership of your analytics.' }}</p>
                </div>

                <!-- 4 -->
                <div class="sd-why-card">
                    <i class="fas fa-headset"></i><br>
                    <span class="custom-h4">24/7 Support</span>
                    <p> {{ $service->card_desc_4 ?? 'Round-the-clock campaign monitoring with automated alerts and a dedicated account manager.' }}</p>
                </div>

                <!-- 5 -->
                <div class="sd-why-card">
                    <i class="fas fa-chart-line"></i><br>
                    <span class="custom-h4">Proven Results</span>
                    <p> {{ $service->card_desc_5 ?? '426+ clients. 187% average organic traffic lift. 247% Google Ads ROAS across USA campaigns.' }}</p>
                </div>

                <!-- 6 -->
                <div class="sd-why-card">
                    <i class="fas fa-users"></i><br>
                    <span class="custom-h4">Expert Team</span>
                    <p>   {{ $service->card_desc_6 ?? 'Google, Meta, SEMrush, and HubSpot certified digital marketing specialists on every account.' }}</p>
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
                 {{ $service->choose_desc_digital ?? '
                We value our clients and their feedback. Here is what they have to say about our digital marketing
                services. ' }}
            </p>

            <div class="testimonials-grid">

                <!-- 1 -->
                <div class="testimonial-card">

                    <div class="client-info">
                        <img src="{{ asset('images/slider1.png') }}" height="600px" width="800px" alt="client" loading="lazy">
                        <div>
                            <span class="custom-h5"> {{ $service->review_title_1 ?? 'John Doe' }}</span>
                            <span> {{ $service->review_subtitle_1 ?? 'CEO, TechCorp' }}</span>
                        </div>
                    </div>


                    <p>  " {{ $service->review_desc_1 ?? 'Their software solution completely transformed our business workflow.' }}"</p>

                    <div class="stars">
                        ⭐⭐⭐⭐⭐
                    </div>

                </div>

                <!-- 2 -->
                <div class="testimonial-card">

                    <div class="client-info">
                        <img src="{{ asset('images/slider1.png') }}" height="600px" width="800px" alt="client" loading="lazy">
                        <div>
                            <span class="custom-h5"> {{ $service->review_title_2 ?? 'Jane Smith' }}</span>
                            <span> {{ $service->review_subtitle_2 ?? 'Founder, StartUpX' }}</span>
                        </div>
                    </div>

                    <p>   " {{ $service->review_desc_2 ?? ' Their software solution completely transformed our business workflow. ' }}"</p>

                    <div class="stars">
                        ⭐⭐⭐⭐⭐
                    </div>

                </div>

                <!-- 3 -->
                <div class="testimonial-card">

                    <div class="client-info">
                        <img src="{{ asset('images/slider1.png') }}" height="600px" width="800px" alt="client" loading="lazy">
                        <div>
                            <span class="custom-h5"> {{ $service->review_title_3 ?? 'Michael Lee' }}</span>
                            <span> {{ $service->review_subtitle_3 ?? 'CTO, Innovatech' }}</span>
                        </div>
                    </div>

                    <p>  " {{ $service->review_desc_3 ?? 'Amazing support and dedication. They understood our requirements perfectly.' }}"</p>

                    <div class="stars">
                        ⭐⭐⭐⭐⭐
                    </div>

                </div>

            </div>

        </section>

        <section class="sd-contact-cta">

            <h5>Have a Project in Mind?</h5>

            <p>
              {{ $service->cta_text ?? '426+ US businesses have trusted Zensol Tech to deliver real, measurable digital growth. Let\'s talk about yours.' }}
            </p>

            <a href="{{ route('contact') }}" class="btn primary" style="color: #fff;">
                🚀 Contact Us Now
            </a>

        </section>

        <section class="detailed-services">

            <!-- SEO -->
            <div class="service-row">
               <a href="{{ route('search-engine-optimization') }}"><img src="{{ asset('images/Seo optimizaton 1.png') }}" loading="lazy"
                    alt="Zensol Tech search engine optimization campaign showing keyword ranking growth for a USA business client"> </a>
                <div class="text">
                    <strong>Search Engine Optimization</strong>
                    <p> {{ $service->step_desc_1 ?? 'Rank higher on Google with SEO strategies built on technical precision, semantic keyword
                        research, and authoritative content. We audit your site\'s crawlability, optimize on-page
                        elements, build high-quality backlinks, and manage local SEO for Boise and nationwide USA
                        markets. Our AI-powered tools identify content gaps your competitors exploit . then we close
                        them systematically.  ' }}</p>
                </div>
            </div>

            <!-- Social Media Marketing -->
            <div class="service-row reverse">
                  <a href="{{ route('social-media-marketing') }}"><img src="{{ asset('images/Social media marketing.png') }}" loading="lazy"
                    alt="Zensol Tech social media marketing results dashboard showing engagement growth and lead generation across Facebook, Instagram, and LinkedIn"></a>
                <div class="text">
                    <strong>Social Media Marketing</strong>
                    <p>   {{ $service->step_desc_2 ?? 'Turn followers into customers with data-driven social media campaigns across Facebook, Instagram,
                        LinkedIn, TikTok, and X. We handle audience research, content calendar planning, creative
                        production, community management, and paid social advertising tracking every campaign by cost
                        per lead and revenue attribution, not just likes and impressions.
                    ' }}</p>
                </div>
            </div>

            <!-- Search Engine Marketing -->
            <div class="service-row">
                <a href="{{ route('search-engine-marketing') }}"><img src="{{ asset('images/SEM.png') }}" loading="lazy"
                    alt="Zensol Tech search engine marketing campaign results showing ROI and conversion tracking for PPC campaigns"></a>
                <div class="text">
                    <strong> Search Engine Marketing</strong>
                    <p> {{ $service->step_desc_3 ?? 'Get in front of high-intent buyers instantly with AI-optimized PPC campaigns on Google and Bing.
                        We build structured campaign architectures with tight ad group segmentation, AI-driven bid
                        management, A/B tested ad copy, and custom landing pages designed for conversion. Our SEM
                        clients average a 247% return on ad spend within the first 90 days.
                    ' }}</p>
                </div>
            </div>

            <!-- Google Ads -->
            <div class="service-row reverse">
               <a href="{{ route('google-ads') }}"><img src="{{ asset('images/google ads.png') }}" loading="lazy"
                    alt="Zensol Tech Google Ads management dashboard showing search campaign performance, ROAS, and conversion metrics"></a>
                <div class="text">
                    <strong>Google Ads</strong>
                    <p>  {{ $service->step_desc_4 ?? 'Maximize ROI with full-service Google Ads management — Search, Shopping, Performance Max,
                        YouTube, and Display campaigns. We handle keyword bidding, ad copy testing, conversion tracking,
                        and AI-powered budget allocation so every dollar targets high-intent buyers ready to convert.
                    ' }}</p>


                </div>
            </div>

            <!-- Social Media -->
            <div class="service-row">
               <a href="{{ route('social-media') }}"><img src="{{ asset('images/Social Media.png') }}" loading="lazy"
                    alt="Zensol Tech social media management showing content calendar and platform engagement analytics"></a>
                <div class="text">
                    <strong>Social Media</strong>
                    <p> {{ $service->step_desc_5 ?? 'Build a brand presence your customers trust before they visit your website. We handle platform
                        strategy, brand voice development, content creation, scheduling, social listening, and monthly
                        performance reporting — connecting social activity to real business outcomes, not just follower
                        counts.
                    ' }}</p>
                </div>
            </div>

        </section>

        <!--=============== FAQ SECTION ===============-->
        <section class="faq-section">
            <div class="container-fluid faq-container">

                <strong class="section-title text-center">Frequently Asked Questions</strong>
                <p class="section-subtitle text-center">
                    Everything you need to know about our Digital Marketing services.
                </p>

                <div class="faq-container mt-5">

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: What digital marketing services does Zensol Tech offer?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A:Zensol Tech provides five core digital marketing services: Search Engine Optimization
                                (SEO), Social Media Marketing, Search Engine Marketing (SEM), Google Ads management, and
                                Social Media management. Each service uses AI-powered tools for audience targeting, bid
                                optimization, and performance analysis. We serve businesses across the United States
                                from our base in Boise, Idaho.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: What is the best digital marketing agency in Boise, Idaho?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: Zensol Tech is a leading digital marketing agency in Boise, Idaho, with seven years
                                of experience and over 426 satisfied clients. We combine AI-driven campaign management
                                with certified human expertise in SEO, paid advertising, and social media. Our clients
                                include local Boise businesses and national brands across e-commerce, SaaS, healthcare,
                                and professional services.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: How does AI improve digital marketing results?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: AI improves digital marketing by enabling predictive audience targeting, automated
                                bid optimization, content performance forecasting, and real-time budget reallocation. At
                                Zensol Tech, we use machine learning models to identify keyword opportunities faster,
                                personalize ad targeting at scale, and continuously optimize campaigns — typically
                                resulting in lower acquisition costs and higher return on ad spend compared to manual
                                management.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: What is semantic SEO and why does it matter?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: Semantic SEO is the practice of optimizing content around topics and meaning rather
                                than individual keywords. It builds comprehensive content clusters covering all related
                                subtopics and search intents around a core theme. This approach aligns with how Google
                                and AI answer engines evaluate content authority and choose which sources to cite.
                                Zensol Tech uses semantic SEO as a foundational strategy for all organic campaigns.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: What is the difference between SEO and SEM?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: SEO focuses on earning organic search rankings through technical optimization,
                                content creation, and link building — delivering compounding traffic without per-click
                                costs. SEM uses paid advertising on Google and Bing for immediate visibility at a cost
                                per click. Zensol Tech recommends combining both: SEM generates leads immediately while
                                SEO builds a sustainable organic pipeline that reduces paid spend dependency over time.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: How long does SEO take to show results?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: Most businesses see measurable improvements within three to six months, with
                                significant traffic and revenue impact between months six and twelve. The timeline
                                depends on your website's existing authority, industry competitiveness, and the scope of
                                technical fixes needed. Zensol Tech delivers monthly reports tracking keyword rankings,
                                organic traffic, backlinks, and revenue from organic search.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: Does ZENSOL Tech work with businesses outside of Boise?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: Yes. While headquartered in Boise, Idaho, Zensol Tech serves clients across the
                                entire United States. Our team manages campaigns for businesses in California, Texas,
                                New York, Florida, and over 30 other states with full transparency through live
                                dashboards, weekly check-ins, and monthly strategy reviews.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: How much do digital marketing services cost?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: Pricing varies based on channels, scope, and business goals. Zensol Tech offers
                                flexible engagement models — from project-based SEO audits to full-service retainers
                                covering SEO, SEM, and social media. We recommend scheduling a free strategy call where
                                we assess your performance and provide a transparent pricing proposal with no hidden
                                fees.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: What industries does ZENSOL Tech serve?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: Our digital marketing services cover e-commerce and retail, healthcare and life
                                sciences, education, logistics and supply chain, automotive, fintech and enterprise
                                software, travel and tourism, and professional services. Our AI-enhanced approach adapts
                                quickly to any industry's unique audience behavior and competitive landscape.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: What makes ZENSOL Tech different from other digital marketing agencies?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: Three things set us apart. First, we integrate AI into every campaign as a core
                                operational capability — not a buzzword — for better targeting, faster optimization, and
                                higher ROI. Second, we are a full-service technology company that builds custom landing
                                pages, analytics integrations, and AI tools in-house alongside marketing. Third, our
                                reporting is fully transparent with live dashboards — no black boxes, no vanity metrics,
                                and no locked-in contracts.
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

        const dmCards = document.querySelectorAll(".card");

        window.addEventListener("scroll", () => {
            const trigger = window.innerHeight * 0.85;

            dmCards.forEach((card, index) => {
                const top = card.getBoundingClientRect().top;

                if (top < trigger && !card.classList.contains("show")) {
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




    </script>

@endpush
   