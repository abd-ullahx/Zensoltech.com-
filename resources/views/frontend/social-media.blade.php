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
                        Social <span> Media</span>
                    </h1>

                    <p>ZENSOL Tech is a social media marketing agency based in Boise, Idaho, helping businesses across
                        the USA build powerful online presences that convert followers into customers. We manage
                        end-to-end SMM campaigns across Facebook, Instagram, LinkedIn, and TikTok — combining strategic
                        content creation, paid social advertising, and audience growth tactics to deliver measurable
                        brand awareness, engagement, and lead generation results.
                    </p>

                    <div class="hero-buttons">
                        <a href="{{ route('contact') }}" class="btn primary" style="color: #ffffff;">Request Free Audit</a>
                        <a href="tel:+12088046204" class="btn secondary" style="color: #b9c6e3;">📞 Schedule a Call</a>
                    </div>
                </div>

                <!-- RIGHT HERO VISUAL -->
                <div class="hero-visual">

                    <!-- Static Image -->
                    <img src="{{ asset('images/Social Media.png') }}" alt="Social Media Dashboard" class="dashboard-img"
                       >

                    <!-- Floating Stats -->
                    <div class="floating-stat stat-1">📈 +300% Engagement</div>
                    <div class="floating-stat stat-2">🚀 Faster Audience Growth</div>
                    <div class="floating-stat stat-3">💰 +40% Leads</div>

                </div>

            </div>
        </section>

        <section class="seo-services">
            <div class="container-fluid service-container">

                <h2 class="section-title text-center">Our Social Media Services</h2>
                <p class="section-subtitle text-center">
                    We create and manage data-driven social media marketing strategies for businesses in Boise, Idaho
                    and across the USA — building your brand authority, growing your audience organically, and
                    converting followers into loyal customers and paying clients.
                </p>

                <div class="row g-4 mt-4">

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-instagram-line"></i><br>
                            <span class="custom-h1">Content Creation</span>
                            <p>We produce scroll-stopping social media content — branded graphics, short-form video,
                                Reels, Stories, and carousel posts — that captures your audience's attention and
                                reinforces your brand identity across Facebook, Instagram, LinkedIn, and TikTok. Every
                                piece of content is created with platform-specific best practices in mind: optimal
                                dimensions, captions engineered for engagement, and hashtag strategies that expand your
                                organic reach. Our content calendar ensures consistent, high-quality publishing 4–7
                                times per week without you lifting a finger.</p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-calendar-check-line"></i><br>
                            <span class="custom-h1">Account Management</span>
                            <p>We take the daily burden of social media management completely off your plate. Our team
                                handles content scheduling, community management (responding to comments and DMs),
                                profile optimization, and cross-platform consistency — so your brand stays active,
                                engaged, and professional 7 days a week. We use enterprise-grade tools including Sprout
                                Social and Hootsuite to manage your accounts with the efficiency of a full in-house team
                                at a fraction of the cost. Our clients see an average 42% improvement in response rate
                                within the first 60 days.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="fas fa-bullhorn"></i><br>
                            <span class="custom-h1">Social Media Advertising</span>
                            <p>We run high-converting paid social ad campaigns on Facebook, Instagram, LinkedIn, and
                                TikTok that precisely target your ideal customers by demographics, interests, behaviors,
                                job titles, and purchase intent. Our certified social ads specialists build full-funnel
                                campaigns — from awareness and retargeting to conversion — using compelling creative,
                                A/B-tested ad copy, and continuous bid optimization. Our paid social clients achieve an
                                average 3.8x return on ad spend (ROAS) within the first 90 days of campaign management.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-bar-chart-line"></i><br>
                            <span class="custom-h1">Performance Analytics</span>
                            <p>We track every metric that matters — reach, impressions, engagement rate, follower
                                growth, click-through rate, cost-per-lead, and ROAS — and translate the numbers into
                                actionable insights you can actually use. Every Zensol Tech social media client receives
                                a monthly performance report in plain language that shows exactly what is working, what
                                is being optimized, and what results you achieved for your investment. We measure social
                                media KPIs against your specific business goals, not vanity metrics.</p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-user-follow-line"></i><br>
                            <span class="custom-h1">Audience Growth</span>
                            <p>Building a genuine, engaged following takes strategy, consistency, and deep platform
                                knowledge — all of which we provide. We grow your audience organically using content
                                optimization, strategic hashtag research, platform algorithm intelligence, influencer
                                collaboration outreach, and community engagement tactics specific to your industry and
                                target market. We focus exclusively on growing your audience with real, in-market
                                followers who match your ideal customer profile — never bots, never bought followers,
                                never inflated vanity numbers
                            </p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-line-chart-line"></i><br>
                            <span class="custom-h1">Brand Strategy</span>
                            <p>Before we post a single piece of content, we build a comprehensive social media brand
                                strategy aligned with your business goals, target audience, competitive landscape, and
                                brand voice. This includes defining your content pillars, platform priorities, posting
                                frequency, visual identity guidelines, tone of voice, and a 90-day content roadmap. A
                                clear brand strategy is what separates businesses that get results from social media
                                from those that post randomly and wonder why nothing works.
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
                    Everything you need to know about our Social Media services.
                </p>

                <div class="faq-container mt-5">

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: What is Social Media Marketing (SMM)?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                Social Media Marketing (SMM) is the practice of using social media platforms like
                                Facebook, Instagram, LinkedIn, and TikTok to promote a business, build brand awareness,
                                engage with customers, and drive sales. SMM includes both organic strategies —
                                publishing content, growing a following, and managing community interactions — and paid
                                social advertising. For businesses in Boise, Idaho and beyond, a strong SMM strategy is
                                one of the most cost-effective ways to reach and convert target customers.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: How much do social media marketing services cost?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                Social media marketing services typically cost between $800 and $5,000 per month
                                depending on the number of platforms managed, content volume, ad spend management, and
                                reporting complexity. For small businesses in Boise, Idaho, a foundational SMM package
                                managing 2–3 platforms with weekly content and basic reporting starts around $800–$1,500
                                per month. Zensol Tech provides a free social media audit and transparent pricing
                                recommendation tailored to your specific goals and budget.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: How long does it take to see results from social media marketing?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                Social media marketing typically shows measurable results within 60–90 days for organic
                                growth strategies, and within 2–4 weeks for paid social advertising campaigns. Organic
                                reach builds gradually as content consistency, audience trust, and platform algorithms
                                work in your favor over time. Paid social ads deliver immediate visibility and can
                                generate leads within days of launch. Zensol Tech sets 30, 60, and 90-day milestones so
                                you always know what results to expect and when.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: Which social media platforms should my business be on?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                The right social media platforms for your business depend on where your target audience
                                spends their time. LinkedIn is essential for B2B companies and professional services.
                                Instagram and Facebook work best for B2C brands, local businesses, and visually driven
                                products. TikTok is ideal for reaching younger demographics and building viral brand
                                awareness. Zensol Tech conducts a platform audit for every client to identify where your
                                specific audience is most active and most reachable before investing in any channel.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: What is a good social media engagement rate?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A good social media engagement rate varies by platform and industry, but generally 1–5%
                                is considered healthy across most platforms. Instagram averages 1–3% for business
                                accounts. LinkedIn averages 0.5–2%. Engagement rate above 5% is excellent and indicates
                                highly relevant, resonant content. Zensol Tech tracks engagement rate as one of several
                                key social media KPIs alongside reach, follower growth rate, click-through rate, and
                                cost-per-lead to give you a complete performance picture.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: What does SMM mean in digital marketing?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                SMM stands for Social Media Marketing — the use of social media platforms to promote
                                products or services, build brand awareness, engage with customers, and generate leads
                                or sales. SMM in digital marketing is one of five core channels alongside SEO, PPC,
                                email marketing, and content marketing. A strong SMM strategy typically includes both
                                organic content publishing and paid social advertising managed together for maximum
                                reach and ROI.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: Do you manage social media for B2B companies?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                Yes. Zensol Tech specializes in B2B social media marketing, particularly on LinkedIn
                                where we help technology companies, professional service firms, and SaaS businesses
                                build thought leadership, grow decision-maker audiences, and generate qualified leads.
                                Our B2B SMM strategies include executive personal branding, LinkedIn content programs,
                                LinkedIn Ads management, and integration with CRM systems to track social-sourced leads
                                through to closed revenue.
                            </p>
                        </div>
                    </div>

                </div>

            </div>
        </section>

        <section class="seo-contact-cta">
            <div class="cta-container">

                <h4>Ready to Grow Your Brand on Social Media?</h4>

                <p>
                    Let’s build a powerful social media presence for your business.
                    Get a free social media audit and discover how we can increase
                    your followers, engagement, and conversions.
                </p>

                <div class="cta-buttons">
                    <a href="{{ route('contact') }}" class="btn primary">
                        🚀 Get Free Audit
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
        crossorigin="anonymous" defer></script>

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
