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
                        Social Media <span> Marketing</span>
                    </h1>

                    <p>
                        ZENSOL Tech is a social media marketing agency based in Boise, Idaho, helping businesses across
                        the United States turn social platforms into revenue channels. We manage campaigns on Facebook,
                        Instagram, LinkedIn, TikTok, and X built on audience research, AI-powered targeting, and
                        creative that actually stops the scroll. We have managed social campaigns for e-commerce brands,
                        SaaS startups, and local businesses, and the one thing we never optimize for is vanity metrics.
                        Every campaign we run tracks cost per lead, customer acquisition cost, and revenue attributed to
                        social because followers do not pay bills, customers do.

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
                        <img src="{{ asset('images/Social media marketing.png') }}" alt="social-media-dashboard"
                            class="dashboard-img">
                    </div>

                    <!-- Floating Stats (positioned on flat hero-visual, not inside 3D wrapper) -->
                    <div class="floating-stat stat-1">📈 +50% Engagement</div>
                    <div class="floating-stat stat-2">🔝 +200% Followers</div>
                    <div class="floating-stat stat-3">💰 Higher Conversions</div>

                </div>

            </div>
        </section>

        <section class="seo-services">
            <div class="container-fluid service-container">

                <h2 class="section-title text-center">Our Social Media Marketing Services</h2>
                <p class="section-subtitle text-center">
                    We help businesses grow their social presence, engagement, and conversions with data-driven
                    strategies tailored to your audience, platforms, and revenue goals
                </p>

                <div class="row g-4 mt-4">

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-facebook-line"></i><br>
                            <span class="custom-h1">Social Media Strategy</span>
                            <p>Custom strategies built on audience research, competitor benchmarking, and
                                platform-specific data. We define content pillars, posting schedules, and KPIs tied to
                                your revenue targets — not vanity goals like follower count.</p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-instagram-line"></i><br>
                            <span class="custom-h1">Content Creation</span>
                            <p>Platform-native content that stops the scroll — Reels, TikToks, carousels, Stories,
                                LinkedIn thought pieces, and branded graphics. Our in-house team handles copy, design,
                                and video editing so every piece fits the algorithm and your brand voice.</p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-twitter-line"></i><br>
                            <span class="custom-h1">Social Media Ads</span>
                            <p>Full-funnel paid campaigns on Facebook, Instagram, LinkedIn, TikTok, and Pinterest. We
                                build prospecting, retargeting, and lookalike audiences — optimizing for cost per lead
                                and ROAS. Our clients have seen up to 3.2x return on ad spend within the first quarter.
                                [UPDATE WITH YOUR REAL DATA]</p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-bar-chart-line"></i><br>
                            <span class="custom-h1">Analytics & Reporting</span>
                            <p>Monthly reports tracking engagement rates, follower growth, website traffic from social,
                                cost per lead, and revenue attributed to each platform. We report numbers that tie
                                social activity to business outcomes — no dashboards full of impressions and reach with
                                zero context.</p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-community-line"></i><br>
                            <span class="custom-h1">Community Management</span>
                            <p>We monitor and respond to comments, DMs, reviews, and brand mentions across all your
                                platforms — maintaining your brand voice, building real relationships, and turning
                                everyday interactions into trust and customer loyalty.</p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="fas fa-bullhorn"></i><br>
                            <span class="custom-h1">Brand Awareness Campaigns</span>
                            <p>Targeted reach campaigns that put your brand in front of new audiences at scale. We
                                combine organic content amplification with paid reach, creator collaborations, and
                                trend-driven content to grow recognition in your market — measured by brand lift, not
                                just impressions.</p>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        @include('frontend.components.faq-cta', [
    'title' => 'Frequently Asked Questions',
    'subtitle' => 'Everything you need to know about our Social Media Marketing services.',
    'faqs' => [
        [
            'question' => 'Q: What is Social Media Marketing and why is it important?',
            'answer' => '<p>
                                Social media marketing (SMM) is the practice of using platforms like Facebook,
                                Instagram, LinkedIn, TikTok, and X to promote your brand, engage your audience, and
                                drive leads or sales. It matters because your customers are already on these platforms —
                                over 4.9 billion people use social media worldwide — and they evaluate your brand there
                                before ever visiting your website. Zensol Tech\'s SMM services connect that social
                                attention to actual revenue through data-driven strategy, targeted ads, and content that
                                converts.
                            </p>',
            'category' => 'services'
        ],
        [
            'question' => 'Q: How long does it take to see results from SMM campaigns?',
            'answer' => '<p>
                                Paid social campaigns can generate leads within the first 1–2 weeks of launch. Organic
                                social growth takes longer — typically 2–3 months to build real momentum, with
                                meaningful engagement and audience growth between months 3–6. The timeline depends on
                                your industry, ad budget, content quality, and starting point. We track performance
                                weekly and provide detailed monthly reports so progress is visible from day one.
                            </p>',
            'category' => 'pricing'
        ],
        [
            'question' => 'Q: Do you guarantee followers or likes?',
            'answer' => '<p>
                                No — and you should be cautious of any agency that does. Followers and likes are vanity
                                metrics that do not directly generate revenue. A smaller, engaged audience that buys is
                                worth significantly more than a large following that scrolls past. Our campaigns are
                                built to drive cost per lead, conversion rate, and revenue attribution — the metrics
                                your finance team actually cares about.
                            </p>',
            'category' => 'pricing'
        ],
        [
            'question' => 'Q: What makes your Social Media Marketing services different?',
            'answer' => '<p>
                                Three things. First, we use AI-powered tools for audience segmentation, content
                                performance prediction, and ad spend allocation — identifying high-converting segments
                                faster than manual methods. Second, we are a full-service technology company, not just a
                                social agency. If your campaign needs a custom landing page, a tracking pixel
                                integration, or an automation workflow, our dev team builds it in-house. Third, our
                                reporting ties every dollar to a result — cost per lead by platform, revenue by
                                campaign, and customer acquisition cost. No fluff dashboards.
                            </p>',
            'category' => 'process'
        ],
        [
            'question' => 'Q: Which social media platforms does Zensol Tech manage?',
            'answer' => '<p>
                                We manage campaigns on Facebook, Instagram, LinkedIn, TikTok, X (Twitter), Pinterest,
                                and YouTube. But we do not recommend every platform for every business. We analyze where
                                your specific audience spends time and converts, then focus budget and effort on the
                                channels that deliver ROI. For B2B businesses, LinkedIn usually leads. For consumer and
                                e-commerce brands, Instagram and TikTok perform best. For local service businesses in
                                Boise, Facebook still dominates.
                            </p>',
            'category' => 'services'
        ],
        [
            'question' => 'Q: Do you create all the content or do we provide it?',
            'answer' => '<p>
                                Our in-house creative team handles everything — copywriting, graphic design, short-form
                                video production (Reels, TikToks, Shorts), carousel posts, Stories, and branded
                                templates. At the start of every engagement, we develop a brand voice guide and content
                                pillars so all content sounds like your brand, not ours. You review and approve
                                everything before it goes live. If your team wants to co-create, we build workflows for
                                that too.
                            </p>',
            'category' => 'services'
        ],
        [
            'question' => 'Q: How much do social media marketing services cost?',
            'answer' => '<p>
                                Pricing depends on the number of platforms managed, content volume, ad spend budget, and
                                campaign complexity. Zensol Tech offers monthly retainer packages that typically include
                                strategy, content creation, community management, paid campaign management, and
                                reporting. We recommend a free consultation call where we understand your goals and
                                provide a transparent proposal — no hidden fees, no long-term lock-in.
                            </p>',
            'category' => 'pricing'
        ],
        [
            'question' => 'Q: Is it worth hiring an SMM agency vs doing it in-house?',
            'answer' => '<p>
                                It depends on your team size and expertise. If you have a dedicated social media manager
                                with paid ads experience, in-house can work. But most businesses we work with tried
                                in-house first and hit a ceiling — inconsistent posting, no paid strategy, no
                                performance tracking beyond likes. An agency like Zensol brings certified ad
                                specialists, professional creative production, AI-powered tools, and accountability to
                                real KPIs. For most SMBs, the ROI of an agency exceeds the cost of a full-time hire
                                within the first quarter.
                            </p>',
            'category' => 'process'
        ],
        [
            'question' => 'Q: Can social media marketing help with SEO?',
            'answer' => '<p>
                                Yes, indirectly. Social media links are not direct Google ranking factors, but active
                                social profiles drive referral traffic to your website, increase branded search volume,
                                earn backlinks when content gets shared by publications, and build the brand authority
                                signals that Google values in its E-E-A-T framework. At Zensol Tech, we align social
                                media and SEO strategies so both channels reinforce each other — social amplifies
                                content, content feeds social.
                            </p>',
            'category' => 'services'
        ],
        [
            'question' => 'Q: Does Zensol Tech offer social media marketing for Boise local businesses?',
            'answer' => '<p>
                                Yes. We work with local businesses in Boise, Meridian, Nampa, Eagle, and the broader
                                Treasure Valley area. Our local SMM approach includes geo-targeted paid campaigns,
                                location-based content, Google and Facebook review generation strategies,
                                community-focused posting, and local event promotion. We understand the Boise market and
                                tailor strategies to the way local customers discover and engage with businesses on
                                social platforms.
                            </p>',
            'category' => 'process'
        ],
    ],
    'cta_title' => 'Have a Social Media Campaign in Mind?',
    'cta_subtitle' => 'Get a free consultation and discover how we can turn your social media into a consistent source of
                    leads, engagement, and revenue. No vanity promises - just a clear plan built on data.',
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
        crossorigin="anonymous" defer></script>

    <script>
        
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


    </script>

@endpush

