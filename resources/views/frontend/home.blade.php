@extends('frontend.layouts.app')

<!-- For Meta Tags -->
@include('frontend.layouts.meta-tags')

@section('content')

@section('body_class','home')

@section('page_vite')
  @vite(['resources/css/pages/home.css'])
@endsection
    



<section class="hero-section">

    <!-- Video Background -->
    <video autoplay muted loop playsinline class="hero-video" aria-hidden="true">
        <source src="https://d8j0ntlcm91z4.cloudfront.net/user_38xzZboKViGWJOttwIXH07lWA1P/hf_20260324_024928_1efd0b0d-6c02-45a8-8847-1030900c4f63.mp4" type="video/mp4">
    </video>

    <!-- Gradient overlays -->
    <div class="hero-overlay-bottom" aria-hidden="true"></div>
    <div class="hero-overlay-left"  aria-hidden="true"></div>
    <div class="hero-glow"          aria-hidden="true"></div>

    <!-- Animated grain texture -->
    <canvas id="hero-grain" class="hero-grain" aria-hidden="true"></canvas>


    <!-- ── MAIN CONTENT ── -->
    <div class="hero-body">
        <div class="hero-container">
            <div class="hero-row">

                <!-- Left: Headline + CTAs -->
                <div class="hero-left">

                    <!-- Eyebrow tag -->
                    <div class="hero-eyebrow">
                        <span class="hero-eyebrow-dot"></span>
                        <span class="hero-eyebrow-text">AI-First Digital Agency</span>
                    </div>

                    <!-- Staggered headline -->
                    <h1 class="hero-h1">
                        <span class="hero-line">
                            <span class="hero-line-inner">AI-First</span>
                        </span>
                        <span class="hero-line hero-line-indent-1">
                            <span class="hero-line-inner hero-dim">Digital Marketing &amp;</span>
                        </span>
                        <span class="hero-line hero-line-indent-2">
                            <span class="hero-line-inner hero-accent">
                                <span id="element"></span>
                            </span>
                        </span>
                    </h1>
                   
                    <!-- CTA Buttons -->
                    <div class="hero-ctas">
                        <a href="{{ route('portfolio') }}" class="btn-ghost">
                            See Our Work
                            <span class="btn-arrow" aria-hidden="true">→</span>
                        </a>
                        <a href="tel:+12088046204" class="btn-primary">
                            <span class="btn-primary-icon" aria-hidden="true">
                                <svg width="11" height="11" viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.58 3.43 2 2 0 0 1 3.55 1h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L7.91 8.6a16 16 0 0 0 6.29 6.29l.91-.91a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                                </svg>
                            </span>
                            Free Strategy Call
                        </a>
                    </div>
                </div>

                <!-- Right: Glassmorphic card with stats -->
                <div class="hero-card-wrapper">
                    <div class="hero-card-social-row">
                        <a href="https://www.facebook.com/share/1B1U6tGvtx/" class="hero-card-social-link" aria-label="Facebook" target="_blank" rel="noopener" title="Facebook">
                            <i class="fab fa-facebook-f"></i>
                            <span class="hero-card-social-tooltip">Facebook</span>
                        </a>
                        <a href="https://www.instagram.com/zensoltech?igsh=MTduaHJ0Y2xzbWFyZA==" class="hero-card-social-link" aria-label="Instagram" target="_blank" rel="noopener" title="Instagram">
                            <i class="fab fa-instagram"></i>
                            <span class="hero-card-social-tooltip">Instagram</span>
                        </a>
                        <a href="https://www.linkedin.com/company/zensoltech/" class="hero-card-social-link" aria-label="LinkedIn" target="_blank" rel="noopener" title="LinkedIn">
                            <i class="fab fa-linkedin-in"></i>
                            <span class="hero-card-social-tooltip">LinkedIn</span>
                        </a>
                        <a href="https://www.youtube.com/@ZensolTechnologiesLimited" class="hero-card-social-link" aria-label="YouTube" target="_blank" rel="noopener" title="YouTube">
                            <i class="fab fa-youtube"></i>
                            <span class="hero-card-social-tooltip">YouTube</span>
                        </a>
                        <a href="https://www.tiktok.com/@zensolglobaltechnologies" class="hero-card-social-link" aria-label="TikTok" target="_blank" rel="noopener" title="TikTok">
                            <i class="fab fa-tiktok"></i>
                            <span class="hero-card-social-tooltip">TikTok</span>
                        </a>
                    </div>

                    <div class="hero-card">
                        <p class="hero-card-label">Why choose us</p>
                        <p class="hero-card-text">
                             {{ $home->hero_description ?? 'Default Hero Text' }}
                        </p>
                        <div class="hero-stats">
                            <div class="hero-stat">
                                <div class="hero-stat-num">50<span>+</span></div>
                                <div class="hero-stat-label">Happy Clients</div>
                            </div>
                            <div class="hero-stat">
                                <div class="hero-stat-num">24/<span>7</span></div>
                                <div class="hero-stat-label">Customer Support</div>
                            </div>
                            <div class="hero-stat">
                                <div class="hero-stat-num">98<span>%</span></div>
                                <div class="hero-stat-label">Retention Rate</div>
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
       
    </div>

    <!-- ── MARQUEE BAR ── -->
    <div class="hero-marquee-wrap">
        <div class="hero-container hero-marquee-header">
            <span class="hero-marquee-eyebrow">OUR Partners</span>
        </div>
        <div class="hero-marquee-bar">
            <div class="hero-marquee-fade-l" aria-hidden="true"></div>
            <div class="hero-marquee-fade-r" aria-hidden="true"></div>
            <div class="hero-marquee-track" aria-label="Our clients">
                @php
                    $clients = ['SpecsCraft','EAY Sport','Orbitra','WashHouse','ArdoSports','FDCcom','SuperACE','King Newswire','TASS LOCUMS','Prime Apparel','SkinRifix','Eligible Sports'];
                    $all = array_merge($clients, $clients); // doubled for seamless loop
                @endphp
                @foreach($all as $i => $client)
                    <span class="hero-marquee-item">
                        @if($i > 0)<span class="hero-marquee-sep" aria-hidden="true"></span>@endif
                        {{ $client }}
                    </span>
                @endforeach
            </div>
        </div>
    </div>

</section>
       {{-- =============== SERVICES SECTION =============== --}}
<section id="services" class="services-modern-section">
    <div class="hero-container">

        {{-- Section Header --}}
        <div class="services-modern-header">
            <div class="services-modern-header-left">
                <span class="services-modern-eyebrow">OUR CAPABILITIES</span>
                
                <h6 class="section-title" data-aos="zoom-in" data-aos-duration="1200" data-aos-easing="ease-out-cubic"
                data-aos-delay="100">Services that  <span style="color: #1DC9A9;"> power</span> your growth</h6>

            </div>
            <div class="services-modern-header-right">
                <p class="services-modern-subtitle">
                    {{ $home->services_description ?? 'We combine cutting-edge technology, creative marketing strategies, and artificial intelligence to build software and digital campaigns that deliver measurable business results.' }}
                </p>
            </div>
        </div>

        {{-- Services Cards --}}
        <div class="services-modern-list">

            {{-- CARD 01 --}}
            <div class="services-modern-card" data-service-card>
                <div class="services-modern-card-header">
                    <div class="services-modern-card-meta">
                        <span class="services-modern-card-num">01</span>
                        <span class="services-modern-card-tag">INTELLIGENCE</span>
                    </div>
                    <a href="{{ route('artificial-intelligence') }}" class="services-modern-view-btn">
                        <span>View All AI Services</span>
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
                <div class="services-modern-card-body">
                    <div class="services-modern-content">
                        <h3 class="services-modern-card-title">Artificial Intelligence</h3>
                        <p class="services-modern-card-desc">
                            {{ $home->ai_description ?? 'Harness the power of machine learning, NLP, and intelligent automation to streamline operations and unlock hidden growth opportunities.' }}
                        </p>
                        <div class="services-modern-bullets-wrap">
                            <span class="services-modern-bullets-title">Our AI services include:</span>
                            <ul class="services-modern-bullets">
                                <li><a href="{{ route('machine-learning') }}"><span class="bullet-dot"></span><span class="bullet-text">Machine Learning Solutions</span></a></li>
                                <li><a href="{{ route('natural-language-processing') }}"><span class="bullet-dot"></span><span class="bullet-text">Natural Language Processing (NLP)</span></a></li>
                                <li><a href="{{ route('ai-automation') }}"><span class="bullet-dot"></span><span class="bullet-text">AI Automation Systems</span></a></li>
                                <li><div><span class="bullet-dot"></span><span class="bullet-text">Predictive Analytics & Reporting</span></div></li>
                                <li><div><span class="bullet-dot"></span><span class="bullet-text">AI Integration into Existing Software</span></div></li>
                                <li><div><span class="bullet-dot"></span><span class="bullet-text">AI Strategy Consulting</span></div></li>
                                <li><div><span class="bullet-dot"></span><span class="bullet-text">Custom AI Tool Development</span></div></li>
                            </ul>
                        </div>
                        <p class="services-modern-card-footer-text">
                            {{ $home->ai_bottom_text ?? 'Empower your enterprise with scalable, tailored AI architectures built for future-proof workflows.' }}
                        </p>
                    </div>
                    <div class="services-modern-images">
                        <div class="services-modern-img-frame services-modern-img-left-1">
                            <img src="https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?q=80&w=600&auto=format&fit=crop" alt="AI Neural Net" loading="lazy">
                        </div>
                        <div class="services-modern-img-frame services-modern-img-left-2">
                            <img src="https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?q=80&w=600&auto=format&fit=crop" alt="Digital Matrix Code" loading="lazy">
                        </div>
                        <div class="services-modern-img-frame services-modern-img-right">
                            <img src="https://images.unsplash.com/photo-1620712943543-bcc4688e7485?q=80&w=600&auto=format&fit=crop" alt="AI Concept Art" loading="lazy">
                        </div>
                    </div>
                </div>
            </div>

            {{-- CARD 02 --}}
            <div class="services-modern-card" data-service-card>
                <div class="services-modern-card-header">
                    <div class="services-modern-card-meta">
                        <span class="services-modern-card-num">02</span>
                        <span class="services-modern-card-tag">ACQUISITION</span>
                    </div>
                    <a href="{{ route('digital-marketing') }}" class="services-modern-view-btn">
                        <span>View All Marketing Services</span>
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
                <div class="services-modern-card-body">
                    <div class="services-modern-content">
                        <h3 class="services-modern-card-title">Digital Marketing</h3>
                        <p class="services-modern-card-desc">
                            {{ $home->marketing_description ?? 'Dominate search results, optimize paid media campaigns, and capture high-intent buyers through data-driven performance marketing.' }}
                        </p>
                        <div class="services-modern-bullets-wrap">
                            <span class="services-modern-bullets-title">We Provide You:</span>
                            <ul class="services-modern-bullets">
                                <li><a href="{{ route('search-engine-optimization') }}"><span class="bullet-dot"></span><span class="bullet-text">Search Engine Optimization (SEO)</span></a></li>
                                <li><div><span class="bullet-dot"></span><span class="bullet-text">Local SEO for Boise businesses</span></div></li>
                                <li><a href="{{ route('google-ads') }}"><span class="bullet-dot"></span><span class="bullet-text">Google Ads & Paid Media</span></a></li>
                                <li><a href="{{ route('social-media-marketing') }}"><span class="bullet-dot"></span><span class="bullet-text">Social Media Marketing</span></a></li>
                                <li><div><span class="bullet-dot"></span><span class="bullet-text">Conversion Rate Optimization (CRO)</span></div></li>
                                <li><div><span class="bullet-dot"></span><span class="bullet-text">AI-driven campaign optimization</span></div></li>
                            </ul>
                        </div>
                        <p class="services-modern-card-footer-text">
                            {{ $home->marketing_bottom_text ?? 'Achieve maximum return on ad spend (ROAS) and build long-term organic search authority.' }}
                        </p>
                    </div>
                    <div class="services-modern-images">
                        <div class="services-modern-img-frame services-modern-img-left-1">
                            <img src="https://images.unsplash.com/photo-1551836022-d5d88e9218df?q=80&w=600&auto=format&fit=crop" alt="Marketing Strategy" loading="lazy">
                        </div>
                        <div class="services-modern-img-frame services-modern-img-left-2">
                            <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?q=80&w=600&auto=format&fit=crop" alt="Marketing Growth Data" loading="lazy">
                        </div>
                        <div class="services-modern-img-frame services-modern-img-right">
                            <img src="https://images.unsplash.com/photo-1504868584819-f8e8b4b6d7e3?q=80&w=600&auto=format&fit=crop" alt="Analytics Dashboard" loading="lazy">
                        </div>
                    </div>
                </div>
            </div>

            {{-- CARD 03 --}}
            <div class="services-modern-card" data-service-card>
                <div class="services-modern-card-header">
                    <div class="services-modern-card-meta">
                        <span class="services-modern-card-num">03</span>
                        <span class="services-modern-card-tag">ENGINEERING</span>
                    </div>
                    <a href="{{ route('software-development') }}" class="services-modern-view-btn">
                        <span>View All Development Services</span>
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
                <div class="services-modern-card-body">
                    <div class="services-modern-content">
                        <h3 class="services-modern-card-title">Software Development</h3>
                        <p class="services-modern-card-desc">
                            {{ $home->development_description ?? 'Design and develop custom web solutions, SaaS platforms, and mobile apps with clean code, secure backend architectures, and high availability.' }}
                        </p>
                        <div class="services-modern-bullets-wrap">
                            <span class="services-modern-bullets-title">Our Development Services:</span>
                            <ul class="services-modern-bullets">
                                <li><a href="{{ route('ui-ux-design') }}"><span class="bullet-dot"></span><span class="bullet-text">UI / UX Design</span></a></li>
                                <li><a href="{{ route('web-development') }}"><span class="bullet-dot"></span><span class="bullet-text">Custom Business Websites</span></a></li>
                                <li><div><span class="bullet-dot"></span><span class="bullet-text">E-Commerce Platforms</span></div></li>
                                <li><div><span class="bullet-dot"></span><span class="bullet-text">SaaS Applications Development</span></div></li>
                                <li><a href="{{ route('mobile-apps') }}"><span class="bullet-dot"></span><span class="bullet-text">Mobile Apps (IOS & Android)</span></a></li>
                                <li><div><span class="bullet-dot"></span><span class="bullet-text">Secure Backend Systems</span></div></li>
                                <li><div><span class="bullet-dot"></span><span class="bullet-text">API & third-party integrations</span></div></li>
                            </ul>
                        </div>
                        <p class="services-modern-card-footer-text">
                            {{ $home->development_bottom_text ?? 'Create secure backend systems, headless solutions, and high-quality frontend interfaces.' }}
                        </p>
                    </div>
                    <div class="services-modern-images">
                        <div class="services-modern-img-frame services-modern-img-left-1">
                            <img src="https://images.unsplash.com/photo-1555066931-4365d14bab8c?q=80&w=600&auto=format&fit=crop" alt="Code IDE" loading="lazy">
                        </div>
                        <div class="services-modern-img-frame services-modern-img-left-2">
                            <img src="https://images.unsplash.com/photo-1531403009284-440f080d1e12?q=80&w=600&auto=format&fit=crop" alt="UI Wireframes" loading="lazy">
                        </div>
                        <div class="services-modern-img-frame services-modern-img-right">
                            <img src="https://images.unsplash.com/photo-1607799279861-4dd421887fb3?q=80&w=600&auto=format&fit=crop" alt="Developer Desk" loading="lazy">
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
 

    <section id="portfolio-section">

  <div style="position:absolute;inset:0;overflow:hidden;pointer-events:none;z-index:0">
    <div class="pf-glow pf-glow-1"></div>
    <div class="pf-glow pf-glow-2"></div>
</div>

    {{-- Header --}}
    <div class="pf-header">
        <div class="pf-header-left">
            <span class="pf-eyebrow">OUR PORTFOLIO</span>
             <h6 class="section-title" data-aos="zoom-in" data-aos-duration="1200" data-aos-easing="ease-out-cubic"
                data-aos-delay="100">Our   <span style="color: #1DC9A9;">Work</span>  Speaks for Itself</h6>
        </div>
        <div class="pf-header-right">
            <p class="pf-subtitle">
                For over 1 year, we've helped businesses across multiple industries become market
                leaders backed by TechnoSofts' 7 years of engineering excellence.
            </p>
        </div>
    </div>

    {{-- Stack Container --}}
    <div class="pf-stack-container">
        <div class="pf-sticky">

            {{-- Cards overflow wrapper --}}
            <div class="pf-cards-wrap">

                {{-- Card 1 --}}
                <div class="pf-card" data-index="0">
                    <div class="pf-card-shimmer"></div>
                    <span class="pf-watermark">01</span>
                    <div class="pf-left">
                        <div class="pf-meta">
                            <span class="pf-num">01</span>
                            <span class="pf-tag">Press Release Platform</span>
                        </div>
                        <strong class="pf-name">King Newswire</strong>
                        <p class="pf-desc">King Newswire is a press release platform that boosts visibility, improves search rankings, and reaches global audiences.</p>
                        <a href="{{ route('portfolio') }}" class="pf-btn">
                            View Project
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </a>
                    </div>
                    <div class="pf-right">
                        <div class="browser-frame">
                            <div class="browser-bar">
                                <span class="bdot bdot-r"></span>
                                <span class="bdot bdot-y"></span>
                                <span class="bdot bdot-g"></span>
                                <span class="browser-url">kingnewswire.com</span>
                            </div>
                            <div class="browser-screen">
                                <img src="{{ asset('images/h-portfolio-1.webp') }}" alt="King Newswire" loading="lazy">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Card 2 --}}
                <div class="pf-card" data-index="1">
                    <div class="pf-card-shimmer"></div>
                    <span class="pf-watermark">02</span>
                    <div class="pf-left">
                        <div class="pf-meta">
                            <span class="pf-num">02</span>
                            <span class="pf-tag">E-Commerce / Eyewear</span>
                        </div>
                        <strong class="pf-name">Specscraft</strong>
                        <p class="pf-desc">SpecsCraft is an online eyewear store offering affordable, stylish glasses designed to enhance vision and everyday comfort.</p>
                        <a href="{{ route('portfolio') }}" class="pf-btn">
                            View Project
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </a>
                    </div>
                    <div class="pf-right">
                        <div class="browser-frame">
                            <div class="browser-bar">
                                <span class="bdot bdot-r"></span>
                                <span class="bdot bdot-y"></span>
                                <span class="bdot bdot-g"></span>
                                <span class="browser-url">specscraft.com</span>
                            </div>
                            <div class="browser-screen">
                                <img src="{{ asset('images/h-portfolio-2.webp') }}" alt="Specscraft" loading="lazy">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Card 3 --}}
                <div class="pf-card" data-index="2">
                    <div class="pf-card-shimmer"></div>
                    <span class="pf-watermark">03</span>
                    <div class="pf-left">
                        <div class="pf-meta">
                            <span class="pf-num">03</span>
                            <span class="pf-tag">Healthcare Staffing</span>
                        </div>
                        <strong class="pf-name">TASS LOCUMS</strong>
                        <p class="pf-desc">Tass Locums is a healthcare staffing platform connecting qualified medical professionals with flexible job opportunities.</p>
                        <a href="{{ route('portfolio') }}" class="pf-btn">
                            View Project
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </a>
                    </div>
                    <div class="pf-right">
                        <div class="browser-frame">
                            <div class="browser-bar">
                                <span class="bdot bdot-r"></span>
                                <span class="bdot bdot-y"></span>
                                <span class="bdot bdot-g"></span>
                                <span class="browser-url">tasslocums.com</span>
                            </div>
                            <div class="browser-screen">
                                <img src="{{ asset('images/h-portfolio-3.webp') }}" alt="TASS LOCUMS" loading="lazy">
                            </div>
                        </div>
                    </div>
                </div>

            </div>{{-- /.pf-cards-wrap --}}

            {{-- Vertical progress indicator --}}
            <div class="pf-progress">
                <div class="pf-prog-item active" data-prog="0">
                    <span class="pf-prog-num">01</span>
                    <div class="pf-prog-track"><div class="pf-prog-fill"></div></div>
                </div>
                <div class="pf-prog-item" data-prog="1">
                    <span class="pf-prog-num">02</span>
                    <div class="pf-prog-track"><div class="pf-prog-fill"></div></div>
                </div>
                <div class="pf-prog-item" data-prog="2">
                    <span class="pf-prog-num">03</span>
                    <div class="pf-prog-track"><div class="pf-prog-fill"></div></div>
                </div>
            </div>

        </div>{{-- /.pf-sticky --}}
    </div>{{-- /.pf-stack-container --}}

</section>
        <!--=============== ABOUT SECTION ===============-->
        <section id="about" class="about-modern-section">
            <div class="hero-container">
                <div class="about-modern-grid">

                    <!-- Left Column: Content -->
                    <div class="about-modern-content">
                        <span class="about-modern-eyebrow">ABOUT US</span>
                    
                          <h6 class="section-title" data-aos="zoom-in" data-aos-duration="1200" data-aos-easing="ease-out-cubic"
                data-aos-delay="100">About <span style="color: #1DC9A9;">ZENSOL Technologies</span> </h6>
                        <p class="about-modern-desc">
                            {{ $home->about_description ?? 'Default Hero Text' }}
                        </p>

                        <!-- Who We Are Value Card -->
                        <div class="about-modern-card" data-aos="fade-up" data-aos-duration="1000">
                            <h3 class="about-modern-card-title">Who We Are</h3>
                            <p class="about-modern-card-text">
                                {{ $home->about_content ?? 'Default Hero Text' }}
                            </p>
                        </div>

                        <!-- Pill CTA Button -->
                        <a href="{{ route('about') }}" class="about-modern-btn">
                            <span>Explore Our Story</span>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                <path d="M5 12h14M12 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>

                    <!-- Right Column: Visual Composition -->
                    <div class="about-modern-visuals" data-aos="fade-left" data-aos-duration="1200">
                        <!-- Primary Image Frame -->
                        <div class="about-modern-image-wrap">
                            <img src="{{ asset('images/umar-about.webp') }}" alt="About Zensol Technologies" loading="lazy">
                        </div>

                        <!-- Floating Glassmorphic Card -->
                        <div class="about-glass-stats">
                            <div class="about-glass-badge">
                                <span class="about-glass-pulse"></span>
                                <span class="about-glass-badge-text">TECHNOSOFT'S ENGINEERING</span>
                            </div>
                            <h4 class="about-glass-title">7+ Years Experience</h4>
                            <p class="about-glass-text">
                                Backed by a dedicated team of 50+ expert developers and engineering leaders.
                            </p>
                        </div>
                    </div>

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

        <!--===============  WHY CHOOSE SECTION ===============-->
        <section id="choose-section">

            <div class="container-fluid choose-container">

                <!-- Section Intro -->
                <div class="choose-header">
                  
                    <h6 class="section-title" data-aos="zoom-in" data-aos-duration="1200" data-aos-easing="ease-out-cubic"
                data-aos-delay="100">Why Choose <span style="color: #1DC9A9;">ZENSOL Technologies</span> </h6>
                    <p>
                         {{ $home->why_choose_description?? 'Default Hero Text'  }}
                    </p>
                </div>


                <div class="choose-grid">

                    <!-- LEFT FEATURES -->
                    <div class="choose-card">

                        <div class="choose-item">
                            <div class="choose-icon">
                                <i class="fa-solid fa-clock"></i>
                            </div>

                            <div>
                                <span class="custom-h6">Real Intelligence</span>
                                <p> {{ $home->feature_desc_1 ?? 'Default Hero Text'  }}
                                </p>
                            </div>
                        </div>

                        <div class="choose-item">
                            <div class="choose-icon">
                                <i class="fa-solid fa-microchip"></i>
                            </div>

                            <div>
                                <span class="custom-h6">Technology That Scales</span>
                                <p> {{ $home->feature_desc_2 ?? 'Default Hero Text'  }}</p>
                            </div>
                        </div>

                        <div class="choose-item">
                            <div class="choose-icon">
                                <i class="fa-solid fa-stopwatch"></i>
                            </div>

                            <div>
                                <span class="custom-h6">Speed Without Shortcuts</span>
                                <p> {{ $home->feature_desc_3 ?? 'Default Hero Text'  }}</p>
                            </div>
                        </div>

                        <div class="choose-item">
                            <div class="choose-icon">
                                <i class="fa-solid fa-briefcase"></i>
                            </div>

                            <div>
                                <span class="custom-h6">A Team That's Actually Invested</span>
                                <p> {{ $home->feature_desc_4 ?? 'Default Hero Text'  }} </p>
                            </div>
                        </div>

                    </div>

                    <!-- Image -->
                    <!-- CLS FIX: Added aspect-ratio -->
                    <div class="choose-image" data-aos="fade-left" data-aos-duration="1200"
                        data-aos-easing="ease-out-cubic" data-aos-delay="300" style="aspect-ratio: 4/3;">
                        <img src="{{ asset('images/why-choose-home.webp') }}" class="img-fluid h-auto  object-fit-cover" alt="Why Zensol" loading="lazy">
                    </div>

                </div>
            </div>
        </section>

        <!--=============== REVIEW SECTION ===============-->
        <section id="reviews">

            <h6 class="section-title" data-aos="zoom-in" data-aos-duration="1200" data-aos-easing="ease-out-cubic"
                data-aos-delay="100">What Our Clients <span style="color: #1DC9A9;">Say About Us</span></h6>

                <div class="reviews-global-nav text-center mt-4">
                    <button id="reviewPrev" >
                        <i class="bi bi-arrow-left"></i>
                    </button>

                    <button id="reviewNext" >
                        <i class="bi bi-arrow-right"></i>
                    </button>
                </div>

            <div class="reviews-container container-fluid review-container">

                <!-- Review Card 1 -->
                <!-- CLS FIX: Added aspect-ratio to video wrapper -->
                <div class="review-card">
                    <div class="review-video" >
                        <video controls poster="{{ asset('images/gray.webp')}}" preload="none" class="w-100 h-100 object-fit-cover">
                            <source src="{{ asset('videos/video1.mp4') }}" type="video/mp4">
                        </video>
                    </div>
                    <div class="review-content">
                        <div class="review-header">
                            <div>
                                <strong> {{ $home->review_title_1 ?? 'Default Hero Text' }}</strong><br>
                                <span>Soundly</span>
                            </div>
                            <div class="review-country">
                                <img src="{{ asset('images/usa-flag.png')}}"  alt="USA Flag" loading="lazy">
                                <span>USA</span>
                            </div>
                        </div>
                        <p class="review-text">
                            {{ $home->review_desc_1 ??  'Default Hero Text' }}
                        </p>
                        
                    </div>
                </div>

                <!-- Review Card 2 -->
                <div class="review-card">
                    <div class="review-video" >
                        <video controls poster="{{ asset('images/gray.webp')}}" preload="none" class="w-100 h-100 object-fit-cover">
                            <source src="{{ asset('videos/video1.mp4') }}" type="video/mp4">
                        </video>
                    </div>
                    <div class="review-content">
                        <div class="review-header">
                            <div>
                                <strong>{{ $home->review_title_2 ??  'Default Hero Text' }}</strong><br>
                                <span>InnoTech</span>
                            </div>
                            <div class="review-country">
                                <img src="{{ asset('images/usa-flag.png')}}"  alt="Canada Flag" loading="lazy">
                                <span>USA</span>
                            </div>
                        </div>
                        <p class="review-text">
                            
                            {{ $home->review_desc_2 ?? 'Default Hero Text'  }}
                        </p>
                        
                        
                    </div>
                </div>

                <!-- Review Card 3 -->
                <div class="review-card">
                    <div class="review-video" >
                        <video controls poster="{{ asset('images/gray.webp')}}" preload="none" class="w-100 h-100 object-fit-cover">
                            <source src="{{ asset('videos/video1.mp4') }}" type="video/mp4">
                        </video>
                    </div>
                    <div class="review-content">
                        <div class="review-header">
                            <div>
                                <strong>{{ $home->review_title_3 ?? 'Default Hero Text'  }}</strong><br>
                                <span>TechWave</span>
                            </div>
                            <div class="review-country">
                                <img src="{{ asset('images/usa-flag.png')}}"  alt="UK Flag" loading="lazy">
                                <span>USA</span>
                            </div>
                        </div>
                        <p class="review-text">
                             {{ $home->review_desc_3 ?? 'Default Hero Text'  }}
                        </p>
                        
                       
                    </div>
                </div>

            </div>
        </section>

        <!--=============== Process SECTION ===============-->
        <section id="process-section">

            <div class="container-fluid process-container">

                <div class="process-header">
                    <h6 class="section-title" data-aos="zoom-in" data-aos-duration="1200" data-aos-easing="ease-out-cubic"
                data-aos-delay="100">Here's Exactly How We Deliver <span style="color: #1DC9A9;">Results!</span></h6>
                    <p>{{ $home->process_description ?? 'Default Hero Text'  }}
                    </p>
                </div>

                <div class="process">

                    <div class="process-step">
                        <div class="step-number">01</div>
                        <div class="step-content">
                            <span>Strategy & Market Research</span>
                            <p>{{ $home->step_desc_1 ?? 'Default Hero Text'  }}</p>
                        </div>
                    </div>

                    <div class="process-step">
                        <div class="step-number">02</div>
                        <div class="step-content">
                            <span>Custom Growth Roadmap</span>
                            <p>{{ $home->step_desc_2 ?? 'Default Hero Text'  }}</p>
                        </div>
                    </div>

                    <div class="process-step">
                        <div class="step-number">03</div>
                        <div class="step-content">
                            <span>Build & Launch</span>
                            <p>{{ $home->step_desc_3 ?? 'Default Hero Text'  }}
                            </p>
                        </div>
                    </div>

                    <div class="process-step">
                        <div class="step-number">04</div>
                        <div class="step-content">
                            <span>Track & Optimize</span>
                            <p>{{ $home->step_desc_4 ??  'Default Hero Text' }}</p>
                        </div>
                    </div>

                    <div class="process-step">
                        <div class="step-number">05</div>
                        <div class="step-content">
                            <span>Scale & Compound</span>
                            <p>{{ $home->step_desc_5 ?? 'Default Hero Text'  }}</p>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!--=============== Certificate SECTION ===============-->
        <section id="certifications">

            <div class="cert-header">
               
                 <h6 class="section-title" data-aos="zoom-in" data-aos-duration="1200" data-aos-easing="ease-out-cubic"
                data-aos-delay="100">Our <span style="color: #1DC9A9;"> Certificates</span></h6>

                <p>
                    {{ $home->certificates_text ?? 'Default Hero Text'  }}
                </p>
            </div>

            <div class="cert-carousel">
                <div class="cert-track">
                    <!-- Logos -->
                    <!-- CLS FIX: Removed fixed height/width attributes to prevent breakage, rely on CSS -->
                    <div class="logo-box"><img src="{{ asset('images/certificate-home-1.webp')}}" alt="PASHA"
                            loading="lazy"><span>PASHA</span>
                    </div>
                    <div class="logo-box"><img src="{{ asset('images/certificate-home-2.webp')}}"  alt="SECP"
                            loading="lazy"><span>SECP</span>
                    </div>
                    <div class="logo-box"><img src="{{ asset('images/certificate-home-3.webp')}}"  alt="PSEB"
                            loading="lazy"><span>PSEB</span>
                    </div>
                    <div class="logo-box"><img src="{{ asset('images/certificate-home-4.webp')}}"  alt="FBR"
                            loading="lazy"><span>FBR</span>
                    </div>
                    <div class="logo-box"><img src="{{ asset('images/certificate-home-5.webp')}}"  alt="PSEB"
                            loading="lazy"><span>PSEB</span>
                    </div>
                    <div class="logo-box"><img src="{{ asset('images/certificate-home-6.webp')}}"  alt="TDAP"
                            loading="lazy"><span>TDAP</span>
                    </div>
                   

                    <!-- Duplicate for infinite scroll -->
                     <div class="logo-box"><img src="{{ asset('images/certificate-home-1.webp')}}"  alt="PASHA"
                            loading="lazy"><span>PASHA</span>
                    </div>
                    <div class="logo-box"><img src="{{ asset('images/certificate-home-2.webp')}}"  alt="SECP"
                            loading="lazy"><span>SECP</span>
                    </div>
                    <div class="logo-box"><img src="{{ asset('images/certificate-home-3.webp')}}"  alt="PSEB"
                            loading="lazy"><span>PSEB</span>
                    </div>
                    <div class="logo-box"><img src="{{ asset('images/certificate-home-4.webp')}}"  alt="FBR"
                            loading="lazy"><span>FBR</span>
                    </div>
                    <div class="logo-box"><img src="{{ asset('images/certificate-home-5.webp')}}"  alt="PSEB"
                            loading="lazy"><span>PSEB</span>
                    </div>
                    <div class="logo-box"><img src="{{ asset('images/certificate-home-6.webp')}}"  alt="TDAP"
                            loading="lazy"><span>TDAP</span>
                    </div>
                   
                </div>
            </div>
        </section>

        <!--=============== FAQ SECTION ===============-->
        @include('frontend.components.faq-cta', [
            'title' => 'Frequently Asked Questions',
            'subtitle' => 'Everything you need to know about working with ZENSOL Tech.',
            'faqs' => $faqs,
            'cta_title' => 'Ready to Build Something?',
            'cta_subtitle' => $home->cta_text ?? 'Default Hero Text',
            'cta_buttons' => [
                [
                    'text' => 'Lets Work Together',
                    'link' => route('contact'),
                    'type' => 'primary',
                ],
            ]
        ])

    @push('scripts')

    <script>
  document.addEventListener('DOMContentLoaded', function () {
    const cards = document.querySelectorAll('[data-service-card]');
    if (!cards.length) return;

    // Use IntersectionObserver to animate each card sequentially as it enters the viewport
    const observerOptions = {
        root: null,
        rootMargin: '0px 0px -10% 0px', // Trigger when card is 10% within the viewport bottom
        threshold: 0.05
    };

    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    cards.forEach(card => {
        observer.observe(card);
    });

    // Dynamically adjust sticky top on mobile/tablet so tall cards reveal their bottom images before sticking
    function adjustStickyTops() {
        const isMobile = window.innerWidth <= 768;
        cards.forEach((card, idx) => {
            if (isMobile) {
                const cardH = card.offsetHeight;
                const winH = window.innerHeight;
                // Default top offset on mobile matches CSS (80px + idx * 30px)
                const defaultTop = 80 + idx * 30;
                // Target top allows the card to scroll up until its bottom is fully visible (with 20px padding)
                const targetTop = winH - cardH - 20;
                // Choose the smaller top so that it scrolls further up if it's too tall
                const finalTop = Math.min(defaultTop, targetTop);
                card.style.top = finalTop + 'px';
            } else {
                card.style.top = ''; // Reset inline style to let desktop CSS handle it
            }
        });
    }

    var lastWidth = window.innerWidth;
    adjustStickyTops();
    window.addEventListener('resize', function() {
        if (window.innerWidth !== lastWidth) {
            lastWidth = window.innerWidth;
            adjustStickyTops();
        }
    });
    window.addEventListener('load', adjustStickyTops);
});
    </script>

    <script>
        (function () {
    'use strict';

    var container = document.querySelector('.pf-stack-container');
    var sticky    = document.querySelector('.pf-sticky');
    var cards     = document.querySelectorAll('.pf-card');
    var progItems = document.querySelectorAll('.pf-prog-item');

    if (!container || cards.length < 2) return;

    var targetP = 0;
    var currentP = 0;
    var isAnimating = false;
    var lastActive = 0;
    var autoPlayInterval = null;
    var currentMobileIndex = 0;

    /* Easing ─────────────────────────────────── */
    function easeOutQuint(t) {
        return 1 - Math.pow(1 - t, 5);
    }

    function clamp(v, lo, hi) {
        return v < lo ? lo : v > hi ? hi : v;
    }

    /* Progress indicator ─────────────────────── */
    function setActive(index) {
        if (index === lastActive) return;
        lastActive = index;
        progItems.forEach(function (item, i) {
            item.classList.toggle('active', i === index);
        });
    }

    /* Apply styles based on progress 'p' ────── */
    function draw(p) {
        var c1 = cards[0];
        var c2 = cards[1];
        var c3 = cards[2] || null;

        /* ── Card 1 ──────────────────────────── */
        c1.style.zIndex = '1';
        if (p <= 0.15) {
            c1.style.transform = 'translateX(0) scale(1)';
            c1.style.opacity   = '1';
        } else {
            var t1 = easeOutQuint(clamp((p - 0.15) / 0.35, 0, 1));
            c1.style.transform = 'translateX(' + (-t1 * 3) + '%) scale(' + (1 - t1 * 0.07) + ')';
            c1.style.opacity   = String(1 - t1 * 0.35);
        }

        /* ── Card 2 ──────────────────────────── */
        c2.style.zIndex = '2';
        if (p < 0.15) {
            c2.style.transform = 'translateX(106%) scale(0.95)';
            c2.style.opacity   = '1';
        } else if (p < 0.50) {
            var t2 = easeOutQuint(clamp((p - 0.15) / 0.35, 0, 1));
            c2.style.transform = 'translateX(' + ((1 - t2) * 106) + '%) scale(' + (0.95 + t2 * 0.05) + ')';
            c2.style.opacity   = '1';
        } else if (p < 0.65) {
            c2.style.transform = 'translateX(0) scale(1)';
            c2.style.opacity   = '1';
        } else {
            var t2b = easeOutQuint(clamp((p - 0.65) / 0.35, 0, 1));
            c2.style.transform = 'translateX(' + (-t2b * 3) + '%) scale(' + (1 - t2b * 0.07) + ')';
            c2.style.opacity   = String(1 - t2b * 0.35);
        }

        /* ── Card 3 ──────────────────────────── */
        if (c3) {
            c3.style.zIndex = '3';
            if (p < 0.65) {
                c3.style.transform = 'translateX(106%) scale(0.95)';
                c3.style.opacity   = '1';
            } else {
                var t3 = easeOutQuint(clamp((p - 0.65) / 0.35, 0, 1));
                c3.style.transform = 'translateX(' + ((1 - t3) * 106) + '%) scale(' + (0.95 + t3 * 0.05) + ')';
                c3.style.opacity   = '1';
            }
        }

        /* ── Update progress indicator ────────── */
        setActive(p < 0.4 ? 0 : p < 0.775 ? 1 : 2);
    }

    /* Animation loop ─────────────────────────── */
    function animate() {
        var isMobile = window.innerWidth <= 768;
        var lerpFactor = isMobile ? 0.06 : 0.12;
        
        currentP += (targetP - currentP) * lerpFactor;

        // If difference is extremely small, snap to target and stop loop
        if (Math.abs(targetP - currentP) < 0.0001) {
            currentP = targetP;
            draw(currentP);
            isAnimating = false;
            return;
        }

        draw(currentP);
        requestAnimationFrame(animate);
    }

    function update() {
        var isMobile = window.innerWidth <= 768;
        if (isMobile) return;

        var rect       = container.getBoundingClientRect();
        var winH       = window.innerHeight;
        var scrollable = container.offsetHeight - winH;
        if (scrollable <= 0) return;

        targetP = clamp(-rect.top / scrollable, 0, 1);

        if (!isAnimating) {
            isAnimating = true;
            requestAnimationFrame(animate);
        }
    }

    /* Mobile autoplay controls ────────────────── */
    function startAutoPlay() {
        if (autoPlayInterval) return;
        autoPlayInterval = setInterval(function () {
            currentMobileIndex = (currentMobileIndex + 1) % cards.length;
            if (currentMobileIndex === 0) {
                targetP = 0;
            } else if (currentMobileIndex === 1) {
                targetP = 0.58;
            } else {
                targetP = 1;
            }
            if (!isAnimating) {
                isAnimating = true;
                requestAnimationFrame(animate);
            }
        }, 2500);
    }

    function stopAutoPlay() {
        if (autoPlayInterval) {
            clearInterval(autoPlayInterval);
            autoPlayInterval = null;
        }
    }

    function handleResponsive() {
        var isMobile = window.innerWidth <= 768;
        if (isMobile) {
            stopAutoPlay();
            window.removeEventListener('scroll', update);
            startAutoPlay();
        } else {
            stopAutoPlay();
            window.removeEventListener('scroll', update);
            window.addEventListener('scroll', update, { passive: true });
            update();
        }
    }

    /* Event listeners ────────────────────────── */
    var lastWidth = window.innerWidth;
    window.addEventListener('resize', function () {
        if (window.innerWidth !== lastWidth) {
            lastWidth = window.innerWidth;
            handleResponsive();
        }
    });

    /* Init ───────────────────────────────────── */
    draw(currentP);
    handleResponsive();
}());
        </script>

@endpush
    


        <!-- Chat Button -->
        @include('frontend.layouts.chatbot')

@endsection