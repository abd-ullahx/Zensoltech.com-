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
    
        <!--=============== HERO ===============-->
        <section class="hero">
            <div class="hero-container">

                <!-- LEFT CONTENT -->
                <div class="hero-content">
                    <h1>
                        Search Engine <span>Optimization</span>
                    </h1>

                    <p>
                        ZENSOL Tech delivers search engine optimization services that drive organic traffic, qualified
                        leads, and measurable revenue for businesses across the United States. Based in Boise, Idaho, we
                        combine AI-powered keyword research, technical precision, and content strategies built around
                        Google's E-E-A-T standards — so your website ranks higher, gets cited by AI answer engines, and
                        turns visitors into customers. No shortcuts. No guesswork. Just data-driven SEO that compounds
                        over time.
                    </p>

                    <div class="hero-buttons">
                        <a href="{{ route('contact') }}" class="btn primary" style="color: #ffffff;">Request Free Audit</a>
                        <a href="tel:+12088046204" class="btn secondary" style="color: #b9c6e3;">📞 Schedule a Call</a>
                    </div>
                </div>

                <!-- RIGHT HERO VISUAL -->
                <div class="hero-visual">

                    <!-- Static Image -->
                    <img src="{{ asset('images/Seo Optimization 2.jpg') }}" alt="SEO Dashboard" class="dashboard-img"
                       >

                    <!-- Floating Stats -->
                    <div class="floating-stat stat-1">📈 +320% Traffic</div>
                    <div class="floating-stat stat-2">🔝 #1 Rankings</div>
                    <div class="floating-stat stat-3">💰 More Leads</div>

                </div>

            </div>
        </section>

        <!--=============== SERVICE ===============-->
        <section class="seo-services">
            <div class="container-fluid service-container">

                <h2 class="section-title text-center">Our SEO Services</h2>
                <p class="section-subtitle text-center">
                    We use proven, AI-enhanced strategies to increase your rankings, organic traffic, and revenue.
                </p>

                <div class="row g-4 mt-4">

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-search-line"></i><br>
                            <span class="custom-h1">Keyword Research</span>
                            <p>We identify high-converting, intent-matched keywords your customers are searching for
                                using AI tools and semantic analysis to find opportunities your competitors miss.</p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-code-line"></i><br>
                            <span class="custom-h1">Technical SEO</span>
                            <p>We audit and optimize your site structure, crawlability, Core Web Vitals, mobile
                                performance, structured data, and indexation so search engines can find and rank every
                                page.</p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-edit-line"></i><br>
                            <span class="custom-h1">On-Page SEO</span>
                            <p>We optimize content, meta titles, header structures, internal linking, image alt-text,
                                and schema markup aligning every page with search intent and E-E-A-T quality signals.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-links-line"></i><br>
                            <span class="custom-h1">Search Engine Marketing Backlinks</span>
                            <p>We earn high-authority backlinks through digital PR, guest publications, and strategic
                                partnerships building your domain authority with contextually relevant links, not spam.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-bar-chart-line"></i><br>
                            <span class="custom-h1">Off-Page SEO</span>
                            <p>We build your brand's authority beyond your website through citation management, social
                                signals, brand mentions, and reputation building across high-trust platforms.</p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            <i class="ri-bar-chart-line"></i><br>
                            <span class="custom-h1">Content Writing</span>
                            <p>We create SEO-optimized pillar pages, blog articles, landing pages, and FAQ content
                                written for humans, structured for search engines, and designed to attract backlinks
                                naturally</p>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <section class="faq-section">
            <div class="container">

                <h3 class="section-title text-center">Frequently Asked Questions</h3>
                <p class="section-subtitle text-center">
                    Everything you need to know about our SEO services.
                </p>

                <div class="faq-container mt-5">

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: What is SEO and why is it important?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: SEO (Search Engine Optimization) is the process of improving your website's
                                visibility
                                in organic search results on Google and other search engines. It is important because
                                organic search drives over 50% of all website traffic, and users trust organic results
                                more than paid ads. Zensol Tech's SEO services help your business appear at the top of
                                search results for the keywords your customers are actively searching driving
                                consistent, qualified traffic without paying per click.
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
                                A: Most businesses see measurable ranking improvements within 3–6 months, with
                                significant traffic and revenue impact between months 6–12. The timeline depends on your
                                website's current authority, industry competition, and the scope of technical fixes
                                needed. Zensol Tech provides monthly reports tracking keyword positions, organic
                                traffic, backlink growth, and revenue attributed to organic search so you can see
                                progress at every stage.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: Do you guarantee rankings?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: No ethical SEO company can guarantee specific rankings because Google's algorithm
                                considers hundreds of factors and updates frequently. What we guarantee is a proven,
                                transparent process comprehensive audits, data-driven strategy, consistent execution,
                                and measurable progress. Our clients consistently see significant ranking improvements
                                because we focus on the fundamentals that Google rewards: technical health, quality
                                content, and earned authority.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: What makes your SEO services different?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: Three things set Zensol Tech apart. First, we use AI-powered tools for keyword
                                research, content gap analysis, and competitive intelligence finding opportunities
                                faster than manual methods. Second, we build content using semantic SEO and E-E-A-T
                                principles, which aligns with how both Google and AI answer engines evaluate and cite
                                sources. Third, we are a full-service technology company, so we fix technical SEO issues
                                in-house no waiting for a separate dev team.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: What is semantic SEO?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: Semantic SEO is the practice of optimizing content around topics and meaning rather
                                than individual keywords. Instead of targeting one phrase per page, semantic SEO builds
                                comprehensive content clusters covering all related subtopics and search intents. This
                                approach matches how modern search engines understand context and topical authority and
                                how AI answer engines like ChatGPT and Perplexity select sources to cite. Zensol Tech
                                uses semantic SEO as a core strategy for all organic campaigns.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: What is included in a technical SEO audit?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: Our technical SEO audit covers 100+ checkpoints including site crawlability,
                                indexation status, Core Web Vitals (page speed, LCP, CLS, INP), mobile responsiveness,
                                structured data and schema markup, XML sitemaps, robots.txt configuration, canonical
                                tags, duplicate content, internal linking structure, HTTPS security, and JavaScript
                                rendering issues. Every finding is prioritized by revenue impact with a clear fix
                                roadmap.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: Do you offer local SEO for Boise, Idaho businesses?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A:Yes. We offer specialized local SEO services for businesses in Boise, Meridian, Nampa,
                                Eagle, and the Treasure Valley area. This includes Google Business Profile optimization,
                                local citation building and cleanup, geo-targeted content creation, local schema markup,
                                review management strategy, and Apple Maps and Bing Places optimization to help you
                                dominate the local map pack and organic results.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: How much do SEO services cost?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A:SEO pricing depends on your website size, industry competitiveness, current authority,
                                and goals. Zensol Tech offers flexible models from one-time technical audits and content
                                projects to comprehensive monthly retainers covering technical SEO, content, and link
                                building. We recommend a free SEO consultation where we assess your current performance
                                and provide a transparent pricing proposal.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: Can SEO help my website get cited by AI like ChatGPT?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A:Yes. AI answer engines pull information from authoritative, well-structured web
                                content. By optimizing your website with semantic SEO, clear entity definitions,
                                comprehensive FAQ sections, and E-E-A-T quality signals, your content becomes more
                                likely to be selected and cited by AI tools like ChatGPT, Google AI Overviews,
                                Perplexity, and Bing Copilot. This is called AEO (Answer Engine Optimization) and GEO
                                (Generative Engine Optimization) — both are core to Zensol Tech's SEO approach.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: Does Zensol Tech provide SEO for e-commerce websites?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: Yes. We provide e-commerce SEO for Shopify, WooCommerce, custom platforms, and
                                headless commerce architectures. This includes product page optimization, category
                                structure, faceted navigation handling, product schema markup, image optimization,
                                internal linking strategy, and content creation for buying guides and comparison pages
                                that drive organic purchase-intent traffic
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <section class="seo-contact-cta">
            <div class="cta-container">

                <h4>Have a Project in Mind?</h4>

                <p>
                    Get a free SEO audit and discover exactly where your website is losing rankings, traffic, and
                    revenue — plus a clear roadmap to fix it.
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