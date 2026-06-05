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
                        Search Engine <span> Marketing</span>
                    </h1>

                    <p>
                        ZENSOL Tech is a certified search engine marketing agency serving businesses in Boise, Idaho and
                        across the United States. Our SEM specialists design and manage Google Ads campaigns, paid
                        search strategies, and conversion-optimized ad systems that deliver measurable results — more
                        qualified leads, lower cost-per-click, and a higher return on every advertising dollar you
                        spend.
                    </p>

                    <div class="hero-buttons">
                        <a href="{{ route('contact') }}" class="btn primary" style="color: #ffffff;">Request Free Audit</a>
                        <a href="tel:+12088046204" class="btn secondary" style="color: #b9c6e3;">📞 Schedule a Call</a>
                    </div>
                </div>

                <!-- RIGHT HERO VISUAL -->
                <div class="hero-visual">

                    <!-- Static Image -->
                    <img src="{{ asset('images/SEM.png') }}" alt="Search Engine Marketing Dashboard" class="dashboard-img"
                       >

                    <!-- Floating Stats -->
                    <div class="floating-stat stat-1">📈 +50% Traffic Growth</div>
                    <div class="floating-stat stat-2">🎯 Targeted Paid Campaigns</div>
                    <div class="floating-stat stat-3">💰 Higher ROI</div>

                </div>

            </div>
        </section>

        <section class="seo-services">
            <div class="container-fluid service-container">

                <h2 class="section-title text-center">Our Search Engine Marketing Services</h2>
                <p class="section-subtitle text-center">
                    We design and manage data-driven SEM campaigns for businesses in Boise, Idaho and nationwide
                    increasing visibility on Google, driving buyer-intent traffic, and converting clicks into qualified
                    leads and customers.
                </p>

                <div class="row g-4 mt-4">

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-search-line"></i><br>
                            <span class="custom-h1">Keyword & Market Research</span>
                            <p>We conduct deep keyword research using enterprise-grade tools to identify high-intent,
                                low-competition search terms that your target buyers in Boise, Idaho and across the USA
                                are actively using. We map keywords to buying stages - awareness, consideration, and
                                decision - so every campaign targets the right person at the right moment. Competitor ad
                                analysis is included to identify gaps your rivals are missing.</p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-advertisement-line"></i><br>
                            <span class="custom-h1">Paid Search Campaigns</span>
                            <p>Our certified Google Ads specialists build and manage Search, Display, Shopping, and
                                Performance Max campaigns from the ground up. Every campaign is structured for maximum
                                Quality Score — which lowers your cost-per-click and improves ad position
                                simultaneously. We write compelling ad copy tested across multiple variants, ensuring
                                your ads earn clicks from your highest-value prospects while minimizing wasted spend on
                                unqualified traffic.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-bar-chart-line"></i><br>
                            <span class="custom-h1">Campaign Optimization</span>
                            <p>SEM is not a set-it-and-forget-it channel. Our team performs weekly optimization cycles:
                                adjusting bids based on device, location, time-of-day, and audience performance data;
                                pruning negative keywords to eliminate irrelevant clicks; testing new ad variations; and
                                reallocating budget to your best-performing campaigns. Our optimization process has
                                reduced average cost-per-lead by 35% for clients within the first 90 days.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-code-line"></i><br>
                            <span class="custom-h1">Landing Page Optimization</span>
                            <p>Clicks mean nothing without conversions. We analyze and optimize the landing pages your
                                ads send traffic to — improving page load speed (under 2 seconds), strengthening your
                                headline and value proposition, adding trust signals like reviews and certifications,
                                and A/B testing CTAs and form layouts. A well-optimized landing page can double your
                                conversion rate without spending a single additional dollar on ads.</p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-pie-chart-line"></i><br>
                            <span class="custom-h1">Conversion Tracking</span>
                            <p>You cannot optimize what you cannot measure. We implement pixel-perfect conversion
                                tracking using Google Tag Manager, GA4, and Google Ads conversion actions to accurately
                                capture every lead form submission, phone call, purchase, and micro-conversion. We set
                                up multi-touch attribution models so you understand which campaigns, keywords, and ads
                                are driving real revenue — not just traffic — giving you full visibility into your
                                actual ROI.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-line-chart-line"></i><br>
                            <span class="custom-h1">Performance Reporting</span>
                            <p>Every Zensol Tech SEM client receives a custom monthly performance report covering:
                                impressions, click-through rate, cost-per-click, conversion rate, cost-per-lead, return
                                on ad spend (ROAS), and keyword position trends. Reports are delivered in plain language
                                — no confusing jargon — so you always know exactly how your budget is performing and
                                what we are doing next to improve it. We believe in full transparency, always.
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
                    Everything you need to know about our Search Engine Marketing services.
                </p>

                <div class="faq-container mt-5">

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: What is Search Engine Marketing (SEM)?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                Search Engine Marketing (SEM) is a form of digital advertising where businesses pay to
                                display ads on search engines like Google when users search for specific keywords. SEM
                                gives businesses immediate visibility at the top of search results, drives highly
                                targeted traffic, and generates leads fast — making it one of the highest-ROI digital
                                marketing channels available, especially for businesses in competitive markets like
                                Boise, Idaho.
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
                                Google Ads campaigns can start from as little as $500 per month in ad spend, though most
                                small-to-mid-sized businesses in Boise, Idaho invest $1,500–$5,000 per month for
                                meaningful results. The total cost depends on your industry's average cost-per-click,
                                your geographic targeting, and your campaign goals. Zensol Tech provides a free SEM
                                audit and budget recommendation tailored to your specific business before any
                                commitment.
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
                                Google Ads delivers results faster than any other digital marketing channel — most
                                campaigns show meaningful traffic and lead generation within the first 1–2 weeks of
                                launch. However, campaigns reach peak performance after 60–90 days of continuous
                                optimization, as data accumulates and bidding algorithms learn your ideal audience. Our
                                clients typically see a 30–50% improvement in cost-per-lead between month one and month
                                three.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: Do you manage Google Ads campaigns for businesses of all sizes?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                Yes. Zensol Tech manages Google Ads campaigns for businesses of all sizes — from local
                                Boise, Idaho startups spending $500 per month to national enterprises with $50,000+
                                monthly ad budgets. Our SEM services are scaled to match your business size, goals, and
                                competitive environment. Every client — regardless of budget — receives dedicated
                                campaign management, weekly optimization, and monthly performance reporting.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: What is the difference between SEM and SEO?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                SEM (Search Engine Marketing) refers to paid search advertising — you pay Google to
                                display your ads at the top of search results for targeted keywords. SEO (Search Engine
                                Optimization) earns organic rankings through content, backlinks, and technical
                                improvements — and is free per click but takes 3–6 months to show results. Most
                                businesses benefit from running both simultaneously: SEM drives immediate leads while
                                SEO builds long-term organic traffic.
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
                                A good ROAS for Google Ads is generally considered to be 4:1 or higher — meaning for
                                every $1 spent on ads, you generate $4 in revenue. However, target ROAS varies by
                                industry: ecommerce businesses often target 5:1–8:1, while service businesses may target
                                a cost-per-lead metric instead. Zensol Tech sets ROAS and cost-per-lead benchmarks
                                specific to your industry and monitors performance against those targets monthly.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: Do you offer SEM services for B2B companies?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                Yes. Zensol Tech specializes in B2B SEM campaigns on Google Ads and Microsoft Ads,
                                targeting decision-makers by job title, industry, company size, and search intent. B2B
                                SEM requires different bidding strategies, longer sales cycle tracking, and integration
                                with CRM systems like HubSpot and Salesforce — all of which our team handles. We serve
                                B2B clients across technology, professional services, logistics, and healthcare
                                industries.
                            </p>
                        </div>
                    </div>

                </div>

            </div>
        </section>

        <section class="seo-contact-cta">
            <div class="cta-container">

                <h4>Ready to Grow with Search Engine Marketing?</h4>

                <p>
                    Let’s drive highly targeted traffic and generate more leads for your business.
                    Get a free SEM strategy session and discover how we can maximize your
                    visibility, conversions, and return on investment.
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