@extends('frontend.layouts.app')

<!-- For Meta Tags -->
@include('frontend.layouts.meta-tags')

@section('content')

@section('body_class','home')

@section('page_vite')
  @vite(['resources/css/pages/home.css'])
@endsection
    

<section class="hs">

    {{-- HLS video background --}}
    <video id="hs-video" class="hs__video" autoplay muted loop playsinline aria-hidden="true"></video>

    {{-- Overlay --}}
    <div class="hs__overlay"></div>

    {{-- Particle canvas (fills the right visual area) --}}
    <canvas id="hs-canvas" class="hs__canvas" aria-hidden="true"></canvas>

    {{-- Two-column grid --}}
    <div class="hs__wrap">

        {{-- ── LEFT ── --}}
        <div class="hs__left">

            {{-- Eyebrow badge --}}
            <div class="hs__badge">
                <span class="hs__badge-dot"></span>
                AI-Driven Technology Solutions
            </div>

            
                        <h1 class="h-title">
                            AI-First Digital Marketing & <span style="color:#1DC9A9;" id="element"></span>
                        </h1>

                        <p class="h-desc">
                            
                            {{ $home->hero_description ?? 'Default Hero Text' }}
                        </p>

            {{-- CTA buttons --}}
            <div class="hs__btns">
                <a href="{{ route('portfolio') }}" class="hs-btn hs-btn--primary">
                    See Our Work
                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none" aria-hidden="true">
                        <path d="M3 7h8M7 3l4 4-4 4" stroke="#fff" stroke-width="1.6" stroke-linecap="round"/>
                    </svg>
                </a>
                <a href="tel:+12088046204" class="hs-btn hs-btn--outline">
                    📞 Free Strategy Call
                </a>
            </div>

            {{-- Trust strip --}}
            <div class="hs__trust">
                
             
            </div>
        </div> 
            
 {{-- RIGHT column — add hs__right class and inner scaler div --}}
<div class="hs__right">
    <div class="hs__visual-scaler">
        <div class="hs__visual" id="hs-visual">
            {{-- ... all cards, hexagon, badges ... --}}
       
        {{-- ── RIGHT — animated visual ── --}}
        <div class="hs__right">
            <div class="hs__visual" id="hs-visual">

                {{-- Ambient glow --}}
                <div class="hs__glow"></div>

                {{-- Central hexagon --}}
                <div class="hs__hex-wrap">
                    <svg class="hs__hex-svg" viewBox="0 0 180 180" overflow="visible">
                        <defs>
                            <radialGradient id="hOrbGrad" cx="40%" cy="35%">
                                <stop offset="0%"   stop-color="#1DC9A9" stop-opacity="0.7"/>
                                <stop offset="55%"  stop-color="#0fa882" stop-opacity="0.2"/>
                                <stop offset="100%" stop-color="transparent" stop-opacity="0"/>
                            </radialGradient>
                            <filter id="hGlow" x="-30%" y="-30%" width="160%" height="160%">
                                <feGaussianBlur stdDeviation="4" result="blur"/>
                                <feMerge><feMergeNode in="blur"/><feMergeNode in="SourceGraphic"/></feMerge>
                            </filter>
                            <filter id="hSoftGlow" x="-60%" y="-60%" width="220%" height="220%">
                                <feGaussianBlur stdDeviation="8" result="blur"/>
                                <feMerge><feMergeNode in="blur"/><feMergeNode in="SourceGraphic"/></feMerge>
                            </filter>
                        </defs>

                        {{-- Outer pulse rings --}}
                        <polygon class="hs__hex-ring hs__hex-ring--1"
                            points="194,90 142,180.1 38,180.1 -14,90 38,-0.1 142,-0.1"
                            fill="none" stroke="#1DC9A9" stroke-width="0.6" stroke-opacity="0.18"/>
                        <polygon class="hs__hex-ring hs__hex-ring--2"
                            points="212,90 151,195.4 29,195.4 -32,90 29,-15.4 151,-15.4"
                            fill="none" stroke="#1DC9A9" stroke-width="0.6" stroke-opacity="0.12"/>

                        {{-- Main hex --}}
                        <polygon class="hs__hex-main"
                            points="166,90 128,155.8 52,155.8 14,90 52,24.2 128,24.2"
                            fill="url(#hOrbGrad)" stroke="#1DC9A9" stroke-width="1.4"
                            filter="url(#hGlow)"/>

                        {{-- Inner rotating dashed hex --}}
                        <g class="hs__hex-spin-cw">
                            <polygon
                                points="138.2,90 109.1,137.4 50.9,137.4 21.8,90 50.9,42.6 109.1,42.6"
                                fill="none" stroke="#1DC9A9" stroke-width="1"
                                stroke-opacity="0.5" stroke-dasharray="6 4"/>
                        </g>

                        {{-- Core hex --}}
                        <g class="hs__hex-spin-ccw">
                            <polygon
                                points="118.88,90 104.44,115.04 75.56,115.04 61.12,90 75.56,64.96 104.44,64.96"
                                fill="#1DC9A9" fill-opacity="0.15"
                                stroke="#1DC9A9" stroke-width="0.8"/>
                        </g>

                        {{-- Central glow dot --}}
                        <circle cx="90" cy="90" r="10" fill="#1DC9A9" opacity="0.9" filter="url(#hSoftGlow)"/>
                        <circle cx="90" cy="90" r="4"  fill="#fff" opacity="0.95"/>

                        {{-- 6 corner dots --}}
                        <circle class="hs__corner-dot" style="animation-delay:0s"    cx="166" cy="90"    r="3.5" fill="#1DC9A9" filter="url(#hGlow)"/>
                        <circle class="hs__corner-dot" style="animation-delay:.33s"  cx="128" cy="155.8" r="3.5" fill="#1DC9A9" filter="url(#hGlow)"/>
                        <circle class="hs__corner-dot" style="animation-delay:.66s"  cx="52"  cy="155.8" r="3.5" fill="#1DC9A9" filter="url(#hGlow)"/>
                        <circle class="hs__corner-dot" style="animation-delay:.99s"  cx="14"  cy="90"    r="3.5" fill="#1DC9A9" filter="url(#hGlow)"/>
                        <circle class="hs__corner-dot" style="animation-delay:1.32s" cx="52"  cy="24.2"  r="3.5" fill="#1DC9A9" filter="url(#hGlow)"/>
                        <circle class="hs__corner-dot" style="animation-delay:1.65s" cx="128" cy="24.2"  r="3.5" fill="#1DC9A9" filter="url(#hGlow)"/>

                        {{-- Circuit trace arms (0°/90°/180°/270°) --}}
                        {{-- Right --}}
                        <line class="hs__trace" x1="170" y1="90" x2="218" y2="90"
                            stroke="#1DC9A9" stroke-width="1" stroke-opacity="0.35" stroke-dasharray="3 5"/>
                        <circle class="hs__trace-dot" cx="194" cy="90" r="2" fill="#1DC9A9" opacity="0.5"/>
                        {{-- Down --}}
                        <line class="hs__trace" style="animation-delay:.5s" x1="90" y1="170" x2="90" y2="218"
                            stroke="#1DC9A9" stroke-width="1" stroke-opacity="0.35" stroke-dasharray="3 5"/>
                        <circle class="hs__trace-dot" style="animation-delay:.5s" cx="90" cy="194" r="2" fill="#1DC9A9" opacity="0.5"/>
                        {{-- Left --}}
                        <line class="hs__trace" style="animation-delay:1s" x1="10" y1="90" x2="-38" y2="90"
                            stroke="#1DC9A9" stroke-width="1" stroke-opacity="0.35" stroke-dasharray="3 5"/>
                        <circle class="hs__trace-dot" style="animation-delay:1s" cx="-14" cy="90" r="2" fill="#1DC9A9" opacity="0.5"/>
                        {{-- Up --}}
                        <line class="hs__trace" style="animation-delay:1.5s" x1="90" y1="10" x2="90" y2="-38"
                            stroke="#1DC9A9" stroke-width="1" stroke-opacity="0.35" stroke-dasharray="3 5"/>
                        <circle class="hs__trace-dot" style="animation-delay:1.5s" cx="90" cy="-14" r="2" fill="#1DC9A9" opacity="0.5"/>
                    </svg>

                    {{-- Hex center label --}}
                    <div class="hs__hex-label">
                        <span class="hs__hex-brand">Zensoltech</span>
                        <span class="hs__hex-sub">AI CORE</span>
                    </div>
                </div>

                {{-- ── Glass cards ── --}}

                {{-- AI Accuracy — top left --}}
                <div class="hs__card hs__card--tl" style="animation-delay:.1s">
                    <div class="hs__card-row">
                        <div class="hs__ring-wrap" style="width:52px;height:52px">
                            <svg width="52" height="52" style="transform:rotate(-90deg)">
                                <circle cx="26" cy="26" r="22" fill="none" stroke="rgba(255,255,255,.08)" stroke-width="4"/>
                                <circle id="ring-ai" cx="26" cy="26" r="22" fill="none"
                                    stroke="#1DC9A9" stroke-width="4"
                                    stroke-dasharray="138.23"
                                    stroke-dashoffset="138.23"
                                    stroke-linecap="round"
                                    style="filter:drop-shadow(0 0 4px #1DC9A9);transition:stroke-dashoffset .05s linear"/>
                            </svg>
                            <div class="hs__ring-val" id="ring-ai-val">0%</div>
                        </div>
                        <div>
                            <div class="hs__card-lbl">AI Accuracy</div>
                            <div class="hs__card-num">87%</div>
                            <div class="hs__card-sub" style="color:#1DC9A9">↑ 4.2% this quarter</div>
                        </div>
                    </div>
                </div>

                {{-- Revenue Growth — top right --}}
                <div class="hs__card hs__card--tr" style="animation-delay:.25s">
                    <div class="hs__card-lbl">Growth Rate</div>
                    <div class="hs__card-num" style="margin-bottom:6px">+38.4%</div>
                    <svg viewBox="0 0 100 32" width="100" height="32" overflow="visible">
                        <defs>
                            <linearGradient id="sparkGrad" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#1DC9A9" stop-opacity="0.3"/>
                                <stop offset="100%" stop-color="#1DC9A9" stop-opacity="0"/>
                            </linearGradient>
                        </defs>
                        <polygon fill="url(#sparkGrad)"
                            points="0,32 0,30 9.09,23.24 18.18,25.66 27.27,16.97 36.36,19.86 45.45,13.59 54.55,15.52 63.64,8.76 72.73,11.17 81.82,4.90 90.91,6.83 100,2 100,32"/>
                        <polyline fill="none" stroke="#1DC9A9" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round"
                            style="filter:drop-shadow(0 0 3px #1DC9A9)"
                            points="0,30 9.09,23.24 18.18,25.66 27.27,16.97 36.36,19.86 45.45,13.59 54.55,15.52 63.64,8.76 72.73,11.17 81.82,4.90 90.91,6.83 100,2"/>
                    </svg>
                    <div style="display:flex;justify-content:space-between;margin-top:3px">
                        <span class="hs__card-axis">Jan</span>
                        <span class="hs__card-axis">Dec</span>
                    </div>
                </div>

                {{-- Happy Clients — bottom left --}}
                <div class="hs__card hs__card--bl" style="animation-delay:.4s">
                    <div class="hs__card-row">
                        <div class="hs__ring-wrap" style="width:52px;height:52px">
                            <svg width="52" height="52" style="transform:rotate(-90deg)">
                                <circle cx="26" cy="26" r="22" fill="none" stroke="rgba(255,255,255,.08)" stroke-width="4"/>
                                <circle id="ring-cl" cx="26" cy="26" r="22" fill="none"
                                    stroke="#6366f1" stroke-width="4"
                                    stroke-dasharray="138.23"
                                    stroke-dashoffset="138.23"
                                    stroke-linecap="round"
                                    style="filter:drop-shadow(0 0 4px #6366f1);transition:stroke-dashoffset .05s linear"/>
                            </svg>
                            <div class="hs__ring-val" id="ring-cl-val">0</div>
                        </div>
                        <div>
                            <div class="hs__card-lbl">Happy Clients</div>
                            <div class="hs__card-num">50+</div>
                            <div class="hs__card-sub" style="color:#6366f1">↑ 18 this quarter</div>
                        </div>
                    </div>
                </div>

                {{-- SLA Uptime — bottom right --}}
                <div class="hs__card hs__card--br" style="animation-delay:.55s">
                    <div class="hs__card-lbl" style="margin-bottom:8px">Customer Support</div>
                    <div class="hs__card-row" style="gap:12px">
                        <div class="hs__ring-wrap" style="width:44px;height:44px">
                            <svg width="44" height="44" style="transform:rotate(-90deg)">
                                <circle cx="22" cy="22" r="18.25" fill="none" stroke="rgba(255,255,255,.08)" stroke-width="3.5"/>
                                <circle id="ring-up" cx="22" cy="22" r="18.25" fill="none"
                                    stroke="#f59e0b" stroke-width="3.5"
                                    stroke-dasharray="114.67"
                                    stroke-dashoffset="114.67"
                                    stroke-linecap="round"
                                    style="filter:drop-shadow(0 0 4px #f59e0b);transition:stroke-dashoffset .05s linear"/>
                            </svg>
                            <div class="hs__ring-val" style="font-size:7.5px" id="ring-up-val">0</div>
                        </div>
                        <div>
                            <div class="hs__card-num">24/7</div>
                            <div class="hs__bars" style="margin-top:5px">
                                <div class="hs__bar" style="height:8px"></div>
                                <div class="hs__bar" style="height:12px"></div>
                                <div class="hs__bar" style="height:7px"></div>
                                <div class="hs__bar" style="height:14px"></div>
                                <div class="hs__bar" style="height:9px"></div>
                                <div class="hs__bar" style="height:16px"></div>
                                <div class="hs__bar" style="height:11px"></div>
                                <div class="hs__bar" style="height:13px"></div>
                                <div class="hs__bar" style="height:10px"></div>
                                <div class="hs__bar" style="height:15px"></div>
                                <div class="hs__bar" style="height:12px"></div>
                                <div class="hs__bar hs__bar--amber" style="height:10px"></div>
                            </div>
                            <div class="hs__card-sub" style="color:#f59e0b;margin-top:3px">Zero downtime</div>
                        </div>
                    </div>
                </div>

                {{-- Tech badge pills --}}
                <div class="hs__badge-pill" style="top:30%;left:-2%;animation-delay:.7s">OPEN AI integration</div>
                <div class="hs__badge-pill" style="top:52%;left:-3%;animation-delay:.9s">React · PHP · Laravel</div>
                <div class="hs__badge-pill" style="top:20%;right:-2%;animation-delay:1.1s">Insights</div>
                <div class="hs__badge-pill" style="top:68%;right:-1%;animation-delay:1.3s">Reliability</div>
 </div>
    </div>
</div>
            </div>
        </div>{{-- /hs__right --}}

    </div>{{-- /hs__wrap --}}
</section>
        <!--=============== SERVICES SECTION ===============-->
        <section id="services-tabs" class="services-tabs section">
            <div class="container-fluid service-container">

                <!-- Section Header -->
                <div class="section-header text-center mb-5">
                    <h2>Our Services</h2>
                    <p>
                        {{ $home->services_description??  'Default Hero Text' }}
                    </p>
                </div>

                <!-- Services Layout -->
                <div class="services-wrapper">

                    <!-- LEFT SIDE (TABS) -->
                    <div class="services-tabs-left">

                        <button class="service-tab active" data-service="ai">
                            <i class="fas fa-brain"></i>
                            <span>Artificial Intelligence</span>
                        </button>

                        <button class="service-tab" data-service="data">
                            <i class="ri-bar-chart-line"></i>
                            <span>Digital Marketing</span>
                        </button>

                        <button class="service-tab" data-service="apps">
                            <i class="ri-code-s-slash-line"></i>
                            <span>Development</span>
                        </button>

                    </div>

                    <!-- RIGHT SIDE (CONTENT) -->
                    <div class="services-tabs-right">

                        <!-- AI CONTENT -->
                        <div class="service-content active" id="ai">
                            <strong class="custom-h3">Artificial Intelligence</strong>
                            <p>
                                {{ $home->ai_description ?? 'Default Hero Text'  }}
                                <br>
                                <p>Our AI services include:</p>
                            </p>

                            <ul>
                                <a href="{{ route('machine-learning') }}">
                                    <li>Machine Learning Solutions</li>
                                </a>
                                <a href="{{ route('natural-language-processing') }}">
                                    <li>Natural Language Processing (NLP)</li>
                                </a>
                                <a href="{{ route('ai-automation') }}">
                                    <li>AI Automation Systems</li>
                                </a>
                                <li>Predictive Analytics & Reporting </li>
                                <li>AI Integration into Existing Software</li>
                                <li>AI Strategy Consulting</li>
                                <li>Custom AI Tool Development</li>


                            </ul>

                            <p>{{ $home->ai_bottom_text ?? 'Default Hero Text'  }}
                            </p>

                            <a href="{{ route('artificial-intelligence') }}" class="service-btn">
                                View All AI Services →
                            </a>
                        </div>

                        <!-- DATA CONTENT -->
                        <div class="service-content" id="data">
                            <strong class="custom-h3">Digital Marketing</strong>
                            <p>
                                {{ $home->marketing_description ?? 'Default Hero Text'  }}
                            <p>We Provides You:</p>
                            </p>

                            <ul>
                                <a href="{{ route('search-engine-optimization') }}">
                                    <li>Search Engine Optimization (SEO)</li>
                                </a>
                                <li>Local SEO for Boise businesses</li>
                                <a href="{{ route('google-ads') }}">
                                    <li>Google Ads & Paid Media</li>
                                </a>
                                <a href="{{ route('social-media-marketing') }}">
                                    <li>Social Media Marketing</li>
                                </a>
                                <li>Conversion Rate Optimization (CRO)</li>
                                <li>AI-driven campaign optimization</li>
                            </ul>
                              
                            <p>  {{ $home->marketing_bottom_text ?? 'Default Hero Text' }}</p>

                            <a href="{{ route('digital-marketing') }}" class="service-btn">
                                View All Marketing Services →
                            </a>
                        </div>

                        <!-- APPLICATIONS CONTENT -->
                        <div class="service-content" id="apps">
                            <strong class="custom-h3">Software Development</strong>
                            <p>
                                {{ $home->development_description ?? 'Default Hero Text'  }}

                            </p>

                            <ul>
                                <a href="{{ route('ui-ux-design') }}">
                                    <li>UI / UX Design</li>
                                </a>
                                <a href="{{ route('web-development') }}">
                                    <li>Custom Business Websites</li>
                                </a>
                                <li>E-Commerce Platforms</li>
                                <li>SaaS Applications Development</li>
                                <a href="{{ route('mobile-apps') }}">
                                    <li>Mobile Apps (IOS & Android)</li>
                                </a>
                                <li>Secure Backend Systems</li>
                                <li>API & third-party integrations</li>

                            </ul>

                            <p>
                                {{ $home->development_bottom_text ?? 'Default Hero Text'  }}
                            </p>

                            <a href="{{ route('software-development') }}" class="service-btn">
                                View All Development Services →
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </section>

        <!--=============== PORTFOLIO SECTION ===============-->
        <section id="portfolio-section">
            <div class="portfolio-header">
                <h3>Our <span style="color: #1DC9A9;">Work</span> Speaks for Itself</h3>
                <p >
                    For over 1 years, we've helped businesses across multiple industries become market leaders backed by
                    TechnoSofts' 7 years of engineering excellence.
                </p>
            </div>

            <div id="portfolioCarousel" class="carousel slide " data-bs-ride="carousel" data-bs-interval="5000">

                <div class="carousel-inner">

                    <!-- Slide 1 -->
                    <!-- CLS FIX: Added style="aspect-ratio: 100/64;" to reserve space -->
                    <div class="carousel-item active">
                        <div class="portfolio-card">
                            <div class="portfolio-left">
                                <strong class="custom-4">King Newswire</strong>
                                <p>King Newswire is a press release platform that boosts visibility, improves search
                                    rankings, and reaches global audiences.</p>
                                <a href="{{ route('portfolio') }}" class="portfolio-btn">View Project</a>
                            </div>
                            <div class="portfolio-right" style="aspect-ratio: 100/64;">
                                <img src="{{ asset('images/h-portfolio-1.webp') }}" class="img-fluid h-100 object-fit-cover" alt="King Newswire" loading="lazy">
                            </div>
                        </div>
                    </div>

                    <!-- Slide 2 -->
                    <div class="carousel-item">
                        <div class="portfolio-card">
                            <div class="portfolio-left">
                                <strong class="custom-4">Specscraft</strong>
                                <p>SpecsCraft is an online eyewear store offering affordable, stylish glasses designed
                                    to enhance vision and everyday comfort</p>
                                <a href="{{ route('portfolio') }}" class="portfolio-btn">View Project</a>
                            </div>
                            <div class="portfolio-right" style="aspect-ratio: 100/64;">
                                <img src="{{ asset('images/h-portfolio-2.webp') }}" class="img-fluid h-100 object-fit-cover" alt="specscraft" loading="lazy">
                            </div>
                        </div>
                    </div>

                    <!-- Slide 3 -->
                    <div class="carousel-item">
                        <div class="portfolio-card">
                            <div class="portfolio-left">
                                <strong class="custom-4">TASS LOCUMS</strong>
                                <p>Tass Locums is a healthcare staffing platform connecting qualified medical
                                    professionals with flexible job opportunities and healthcare organizations.</p>
                                <a href="{{ route('portfolio') }}" class="portfolio-btn">View Project</a>
                            </div>
                            <div class="portfolio-right" style="aspect-ratio: 100/64;">
                                <img src="{{ asset('images/h-portfolio-3.webp') }}" class="img-fluid h-100 object-fit-cover" alt="TASS LOCUMS" loading="lazy">
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Controls -->
                <button class="carousel-control-prev" type="button" data-bs-target="#portfolioCarousel"
                    data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>

                <button class="carousel-control-next" type="button" data-bs-target="#portfolioCarousel"
                    data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>

            </div>


        </section>

        <!--=============== ABOUT SECTION ===============-->
        <section id="about">

            <div class="container-fluid about-container">

                <!-- Section Intro -->
                <div class="about-header">
                    <h4 class="about-title">About <span style="color: #1DC9A9;">ZENSOL
                            Technologies</span></h4>
                    <p>
                        {{ $home->about_description ?? 'Default Hero Text'  }}
                    </p>
                </div>

                <div class="about-grid">

                    <!-- Who We Are -->
                    <div class="about-card">
                        <span class="custom-h5">Who We Are</span>
                        <p>
                            {{ $home->about_content ?? 'Default Hero Text'  }}

                        </p>

                        <a href="{{ route('about') }}" class="about-btn">
                            Learn More →
                        </a>
                    </div>

                    <!-- Image -->
                    <!-- CLS FIX: Added aspect-ratio style -->
                    <div class="about-image" data-aos="fade-left" data-aos-duration="1200"
                        data-aos-easing="ease-out-cubic" data-aos-delay="300" style="aspect-ratio: 3/2;">
                        <img src="{{ asset('images/umar-home.webp') }}" class="img-fluid h-auto object-fit-cover height-100" alt="About Zensol Techologies" loading="lazy">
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
                    <h5 class="choose-title">Why Choose <span style="color: #1DC9A9;"> ZENSOL Tech </span></h5>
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
                    <strong>Here's Exactly How We Deliver <span style="color: #1DC9A9; ;">Results!</span></strong>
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
                <strong>Our Certificates</strong>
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
        <section class="faq-section">
            <div class="container-fluid faq-container">

                <strong class="section-title text-center">Frequently Asked Questions</strong>
                <p class="section-subtitle text-center">
                    Everything you need to know about our SEO services.
                </p>

                <div class="faq-container mt-5">

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: What services does ZENSOL Tech offer?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: We offer three core services: Digital Marketing (SEO, paid ads, social media, CRO),
                                Custom Software Development (websites, mobile apps, SaaS, APIs), and Artificial
                                Intelligence (automation, predictive analytics, custom AI tools). We're based in Boise,
                                Idaho and serve clients across the United States.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: Who is behind ZENSOL Tech?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: ZENSOL Tech was founded by Muhammad Umar Javid, a 7-year veteran in software
                                development and digital marketing. The company is powered by TechnoSofts, a software
                                development house with 15+ years of engineering experience and a 50+ person team.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: Do you work with businesses outside of Boise, Idaho?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: Absolutely. While we're headquartered in Boise, Idaho, we work with businesses across
                                the entire United States. Our remote-first model means geography is never a limitation
                                we've delivered results for clients in multiple states and industries.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: How is ZENSOL Tech different from other digital agencies?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: Most agencies are either marketing-focused or tech-focused. We're both. Our team
                                combines software engineers, AI developers, and marketing strategists under one roof —
                                which means your campaigns and your technology actually work together, not in silos.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: How long before I see results?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: For SEO, most clients see measurable ranking improvements within 60–90 days. Paid
                                media campaigns can generate leads within the first two weeks. Software projects are
                                delivered on milestone-based timelines, typically 8–16 weeks depending on scope.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: Do you work with startups or only established businesses?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: Both. We've helped early-stage startups build their first digital presence and helped
                                established businesses overhaul their entire tech and marketing stack. We scale our
                                approach to fit your stage, your budget, and your goals.
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!--=============== CTA SECTION ===============-->
        <section class="contact-cta">
            <div class="cta-container">

                <strong>Ready to Build Something?</strong>

                <p data-aos="fade-up" data-aos-duration="1200" data-aos-easing="ease-out-cubic" data-aos-delay="300">
                     {{ $home->cta_text ?? 'Default Hero Text'  }}
                </p>

                <div class="cta-buttons" data-aos="fade-up" data-aos-duration="1200" data-aos-easing="ease-out-cubic"
                    data-aos-delay="500">
                    <a href="{{ route('contact') }}" class="btn primary" style="color:#ffffff;">
                        Let’s Work Together
                    </a>

                </div>
            </div>
        </section>

    @push('scripts')

<script src="https://cdn.jsdelivr.net/npm/hls.js@1/dist/hls.min.js"></script>
<script>
(function () {
    'use strict';

    var C = '#1DC9A9';

    /* ─── HLS Video ─── */
    var HLS_SRC = 'https://stream.mux.com/Aa02T7oM1wH5Mk5EEVDYhbZ1ChcdhRsS2m1NYyx4Ua1g.m3u8';
    var video = document.getElementById('hs-video');
    if (video) {
        if (typeof Hls !== 'undefined' && Hls.isSupported()) {
            var hls = new Hls({ startLevel: -1, autoStartLoad: true });
            hls.loadSource(HLS_SRC);
            hls.attachMedia(video);
        } else if (video.canPlayType('application/vnd.apple.mpegurl')) {
            video.src = HLS_SRC;
        }
    }

    /* ─── Typing animation ─── */
    var words = ['Development', 'Solutions', 'Strategy', 'Growth', 'Branding'];
    var typedEl = document.getElementById('hs-typed');
    var wIdx = 0, cIdx = 0, deleting = false;

    function tick() {
        var word = words[wIdx];
        typedEl.textContent = word.slice(0, cIdx);
        if (!deleting && cIdx < word.length)      { cIdx++; setTimeout(tick, 85); }
        else if (!deleting && cIdx === word.length){ deleting = true; setTimeout(tick, 1900); }
        else if (deleting && cIdx > 0)             { cIdx--; setTimeout(tick, 42); }
        else { deleting = false; wIdx = (wIdx + 1) % words.length; setTimeout(tick, 85); }
    }
    if (typedEl) setTimeout(tick, 600);

    /* ─── Particle canvas ─── */
    var canvas = document.getElementById('hs-canvas');
    if (canvas) {
        var ctx = canvas.getContext('2d');
        var W, H, particles = [], rafId;
        var N = 52, MAX_DIST = 110;

        function resize() {
            W = canvas.width  = canvas.offsetWidth;
            H = canvas.height = canvas.offsetHeight;
            particles = [];
            for (var i = 0; i < N; i++) {
                particles.push({
                    x:  Math.random() * W,
                    y:  Math.random() * H,
                    vx: (Math.random() - 0.5) * 0.45,
                    vy: (Math.random() - 0.5) * 0.45,
                    r:  Math.random() * 2 + 1,
                    a:  Math.random() * 0.6 + 0.2
                });
            }
        }

        function drawParticles() {
            ctx.clearRect(0, 0, W, H);
            var p, q, dx, dy, d, alpha;

            for (var i = 0; i < particles.length; i++) {
                p = particles[i];
                p.x += p.vx; p.y += p.vy;
                if (p.x < 0 || p.x > W) p.vx *= -1;
                if (p.y < 0 || p.y > H) p.vy *= -1;
            }

            for (var i = 0; i < particles.length; i++) {
                for (var j = i + 1; j < particles.length; j++) {
                    p = particles[i]; q = particles[j];
                    dx = p.x - q.x; dy = p.y - q.y;
                    d = Math.sqrt(dx*dx + dy*dy);
                    if (d < MAX_DIST) {
                        alpha = (1 - d / MAX_DIST) * 0.35;
                        ctx.beginPath();
                        ctx.moveTo(p.x, p.y);
                        ctx.lineTo(q.x, q.y);
                        ctx.strokeStyle = 'rgba(29,201,169,' + alpha + ')';
                        ctx.lineWidth = 0.7;
                        ctx.stroke();
                    }
                }
            }

            for (var i = 0; i < particles.length; i++) {
                p = particles[i];
                ctx.beginPath();
                ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
                ctx.fillStyle = 'rgba(29,201,169,' + p.a + ')';
                ctx.shadowBlur = 6;
                ctx.shadowColor = C;
                ctx.fill();
                ctx.shadowBlur = 0;
            }

            rafId = requestAnimationFrame(drawParticles);
        }

        resize();
        window.addEventListener('resize', function() { cancelAnimationFrame(rafId); resize(); drawParticles(); });
        drawParticles();
    }

    /* ─── Animated SVG progress rings ─── */
    function animateRing(circleId, labelId, circumference, targetPct, label, duration) {
        duration = duration || 1600;
        var circle = document.getElementById(circleId);
        var labelEl = document.getElementById(labelId);
        if (!circle) return;
        var target = circumference * (1 - targetPct / 100);
        var start = null;

        function step(ts) {
            if (!start) start = ts;
            var p = Math.min((ts - start) / duration, 1);
            var ease = 1 - Math.pow(1 - p, 3);
            var offset = circumference - ease * (circumference - target);
            circle.setAttribute('stroke-dashoffset', offset);
            if (labelEl) {
                var cur = Math.round(ease * targetPct);
                labelEl.textContent = label.replace('{v}', cur);
            }
            if (p < 1) requestAnimationFrame(step);
        }
        requestAnimationFrame(step);
    }

    /* Ring circumferences:
       r=22 → circ = 2π×22 ≈ 138.23
       r=18.25 → circ = 2π×18.25 ≈ 114.67  */
    animateRing('ring-ai', 'ring-ai-val', 138.23, 87,   '{v}%', 1600);
    animateRing('ring-cl', 'ring-cl-val', 138.23, 94,   '{v}',  1800);
    animateRing('ring-up', 'ring-up-val', 114.67, 99.9, '{v}',  1400);

}());
</script>

    @endpush
    


        <!-- Chat Button -->
        @include('frontend.layouts.chatbot')

@endsection