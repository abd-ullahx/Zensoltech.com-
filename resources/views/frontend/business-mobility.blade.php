@extends('frontend.layouts.app')

@section('page_vite')
    @vite(['resources/css/pages/global-business.css'])
@endsection

<!-- For Meta Tags -->
@include('frontend.layouts.meta-tags')

@section('css_files')


    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/devicon.min.css">
 
@endsection

@section('content')

        <!-- HERO -->
        <section class="hero-section">
            <div class="hero-bg"></div>

            <div class="container">
                <div class="hero-content">
                    <div class="division-badge">
                        <span class="badge-dot"></span>
                        Multinational Business Mobility Division
                    </div>

                    <h1 class="hero-title">
                        Global Events &amp; Business Mobility
                    </h1>

                    <p class="hero-desc">
                        ZENSOL Global Technologies, a <strong>multinational company</strong> with operations in
                        Pakistan, United States, supports businesses,
                        professionals, and organizations through structured advisory and coordination services
                        related to international participation, networking, and documentation support.
                    </p>

                    <div class="hero-btns">
                        <a href="#services" class="btn-primary-z">
                            Explore Services &nbsp;→
                        </a>
                        <a href="{{ route('contact') }}" class="btn-outline-z">
                            Contact Us
                        </a>
                    </div>
                </div>
            </div>

        </section>

        <!-- ══ WHAT WE DO SECTION ══════════════════════════════════════ -->
        <section class="what-we-do-section">
            <div class="container">

                <!-- Header -->
                <div class="text-center wwd-header">
                    <span class="wwd-eyebrow">What We Do</span>
                    <h2 class="wwd-title">Structured International Coordination &amp; Advisory</h2>
                    <p class="wwd-desc">
                        Our Global Events &amp; Business Mobility Division is designed to help clients approach
                        international opportunities in a more organized, professional, and compliance-aware way.
                        We focus on process support, communication coordination, and structured advisory services.
                    </p>
                </div>

                <!-- Feature Cards -->
                <div class="wwd-cards-grid">
                    <div class="wwd-card">
                        <div class="wwd-icon">📋</div>
                        <div class="wwd-card-label">Advisory-Focused</div>
                    </div>
                    <div class="wwd-card">
                        <div class="wwd-icon">⚖️</div>
                        <div class="wwd-card-label">Compliance-Aware</div>
                    </div>
                    <div class="wwd-card">
                        <div class="wwd-icon">📄</div>
                        <div class="wwd-card-label">Documentation Support</div>
                    </div>
                    <div class="wwd-card">
                        <div class="wwd-icon">🤝</div>
                        <div class="wwd-card-label">Professional Coordination</div>
                    </div>
                </div>

                <!-- CTA Banner -->
                <div class="wwd-cta-banner">
                    <div class="wwd-cta-accent"></div>
                    <div class="wwd-cta-text">
                        <p class="wwd-cta-title">Ready to Expand Internationally?</p>
                        <p class="wwd-cta-sub">Discover how our multinational expertise supports global participation
                        </p>
                    </div>
                    <a href="{{ route('contact') }}" class="wwd-cta-btn">Get Started &nbsp;→</a>
                </div>

            </div>
        </section>

        <!-- ══ OUR SERVICES SECTION ═════════════════════════════════════ -->
        <section class="services-section"  id="services">
            <div class="container">
                <div class="text-center svc-header">
                    <span class="svc-eyebrow">Our Services</span>
                    <h3 class="svc-title">Comprehensive International Business Support</h3>
                </div>
                <div class="svc-grid">
                    <div class="svc-card">
                        <div class="svc-icon">🏢</div>
                        <strong class="svc-card-title">International IT Events</strong>
                        <p class="svc-card-desc">We assist clients in preparing for international exhibitions,
                            conferences, and professional technology events through participation planning and
                            coordination support.</p>
                    </div>
                    <div class="svc-card">
                        <div class="svc-icon">👥</div>
                        <strong class="svc-card-title">Delegation Coordination</strong>
                        <p class="svc-card-desc">We help organize business delegations, meetings, and participation
                            structures for professionals and organizations attending international expos, forums, and
                            networking programs.</p>
                    </div>
                    <div class="svc-card">
                        <div class="svc-icon">📋</div>
                        <strong class="svc-card-title">Documentation Support</strong>
                        <p class="svc-card-desc">We provide structured support for business and event participation
                            documentation to improve clarity, professionalism, and submission readiness.</p>
                    </div>
                    <div class="svc-card">
                        <div class="svc-icon">🌐</div>
                        <strong class="svc-card-title">International Networking Support</strong>
                        <p class="svc-card-desc">We help facilitate stronger communication and support structures for businesses seeking to connect with international clients, partners, and growth opportunities.
                        </p>
                    </div>
                    <div class="svc-card">
                        <div class="svc-icon">✈️</div>
                        <strong class="svc-card-title">Travel Coordination</strong>
                        <p class="svc-card-desc">We assist with business travel planning support for clients participating in exhibitions, corporate meetings, and international engagement opportunities.</p>
                    </div>
                    <div class="svc-card">
                        <div class="svc-icon">📝</div>
                        <strong class="svc-card-title">Visa Documentation Advisory Support</strong>
                        <p class="svc-card-desc">Professional advisory and documentation support for business visa applications related to international event participation and trade shows.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ══ WHY SECTION ═════════════════════════════════════ -->
        <section class="seo-services">
            <div class="container-fluid service-container">

                <strong class="section-title ">Why Businesses Choose ZENSOL </strong>
                <p class="section-subtitle text-center">
                    Businesses choose ZENSOL because we bring together technical capability, 
                    strategic  
                    thinking, and international perspective within one professional framework. We focus on  
                    delivering practical, scalable, and growth-driven solutions rather than generic service  
                    packages.
                </p>

                <div class="row g-4 mt-4">

                    <div class="col-md-4">
                        <div class="service-card">
                            
                            <span class="custom-h1">Scalable and future-ready systems  </span>
                            <p></p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                           
                            <span class="custom-h1">Strong focus on automation and efficiency  </span>
                            <p>
                            </p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            
                            <span class="custom-h1">Professional and compliance-aware business support</span>
                            <p>
                            </p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            
                            <span class="custom-h1">Global operational vision  </span>
                            <p></p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            
                            <span class="custom-h1">Long-term partnership mindset </span>
                            <p>
                            </p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="service-card">
                            
                            <span class="custom-h1"> Performance-driven execution</span>
                            <p>
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- ══ OUR LOCATION SECTION ═════════════════════════════════════ -->
        <section>

            <div class="container-fluid location-container">
                <!-- Header -->
                <div class="text-center wwd-header" style="margin-top: 2rem;">
                    <span class="wwd-eyebrow">Our Reach</span>
                    <h4 class="wwd-title">Multinational Operating Structure</h4>
                    <p class="wwd-desc">
                        ZENSOL Global Technologies operates with a global vision and a multinational business model. Our
                        framework is designed to support international growth while maintaining one unified brand
                        identity and service standard.
                    </p>
                </div>

                <div class="row g-4  px-4 justify-content-center">


                    <!-- Pakistan -->
                    <div class="col-lg-4 col-md-6">
                        <div class="location-card">
                            <img src="{{ asset('images/Pakistan-flag.webp')}}" class="flag" alt="Pakistan" loading="lazy" >
                            <div class="location-title">Pakistan Office, PK</div>
                            <p>ZENSOL Global Technologies (Private) Limited </p>
                            <p>Suite R-7, City Square Plaza Khadim Ali Road, Sialkot 51310 </p>
                            <p class="phone">📞<a href="tel:+92-331-6166114">+92-331-6166114</a></p>
                            <p><a href="tel:+92 52 4269516" class="color">☎️ +92-52-4269516 </a></p>
                        </div>
                    </div>

                    <!-- USA -->
                    <div class="col-lg-4 col-md-6">
                        <div class="location-card">
                            <img src="{{ asset('images/usa-flag.png')}}"  class="flag" alt="USA" loading="lazy" >
                            <div class="location-title">USA Office, US</div>
                            <p>ZENSOL GLOBAL TECHNOLOGIES LLC</p>
                            <p>16192 Coastal Highway Lewes, DE 19958 Sussex County United States</p>
                            <p class="phone">📞 <a href="tel:+18182229195">+1 208-804-6204</a></p>
                        </div>
                    </div>

                </div>

            </div>
        </section>

        <!-- ══ LEGAL DISCLAIMER SECTION ════════════════════════════════ -->
        <section class="disclaimer-section">
            <div class="container">
                <div class="disclaimer-box">
                    <h5 class="disclaimer-title">⚠️ Important Legal Disclaimer</h5>
                    <p class="disclaimer-bold">ZENSOL Global Technologies provides advisory, coordination, and
                        documentation support services only.<br>
                        <span class="disclaimer-sub">Final visa approvals, immigration outcomes, and regulatory
                            decisions are made solely by the relevant authorities.</span>
                    </p>
                    <p class="disclaimer-body">All visa applications, immigration processes, and regulatory approvals
                        are subject to the sole authority of relevant government departments and embassies. All services
                        are provided within legal and regulatory compliance frameworks of respective jurisdictions.</p>
                </div>
            </div>
        </section>

        <!--=============== FAQ SECTION ===============-->
        <section class="faq-section">
            <div class="container-fluid faq-container">

                <strong class="section-title text-center">Frequently Asked Questions</strong>
                <p class="section-subtitle text-center">
                    Everything you need to know about our services.
                </p>

                <div class="faq-container mt-5">

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: Do you guarantee visa approvals for international events?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: No. We provide advisory and documentation support only. Final visa decisions are made by relevant government authorities. We cannot and do not guarantee any visa approval outcomes.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: What makes your service different from travel agencies?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: We focus specifically on business event participation with professional documentation and strategic advisory - not general tourism or travel booking. Our expertise lies in international business coordination and compliance-aware documentation support.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: Which countries and events do you support?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: We primarily support participation in events across USA and other major technology and business hubs worldwide. Our multinational presence enables comprehensive global coordination.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: How long does the documentation preparation take?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: Typically 5-10 business days depending on complexity and completeness of information provided. We work efficiently while maintaining high quality standards.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: Do you handle flight and hotel bookings?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: We provide coordination support and can assist with travel planning, but you maintain control over final bookings. We focus on the documentation and advisory aspects of your international participation.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: What if my visa application is rejected?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: We provide honest assessment and advisory. While we prepare professional documentation, final decisions rest with authorities. We offer re-application guidance and support if needed.
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- ══ CONTACT SECTION ══════════════════════════════════════════ -->
        <section class="contact-section">
            <div class="container">

                <!-- Header -->
                <div class="text-center contact-header">
                    <span class="contact-eyebrow">Get In Touch</span>
                    <h6 class="contact-title">Contact ZENSOL Global Technologies</h6>
                    <p class="contact-desc">For business inquiries, partnerships, enterprise collaborations, or
                        consultation requests, please connect with our team through our official communication channels.
                    </p>
                </div>

                <!-- Still Have Questions Banner -->
                <div class="still-questions-banner">
                    <div class="sq-accent"></div>
                    <div class="sq-text">
                        <p class="sq-title">Still Have Questions?</p>
                        <p class="sq-sub">Our team is ready to provide detailed answers</p>
                    </div>
                    <a href="mailto:sales@zensoltech.com" class="sq-btn">Ask Us &nbsp;→</a>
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
