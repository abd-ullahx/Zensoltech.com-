@extends('frontend.layouts.app')

@section('page_vite')
    @vite(['resources/css/pages/portfolio.css'])
@endsection

<!-- For Meta Tags -->
@include('frontend.layouts.meta-tags')

@section('css_files')


    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/devicon.min.css">
 
@endsection

@section('content')
       <!--=============== MAIN ===============-->
    
        <section id="hero-portfolio">
            <div class="container-fluid service-container">

                <div class="section-title">
                    <h1>Our Portfolio – AI, Web & App Development Projects </h1>
                    <p style="color: #ffffff;">OUR CATEGORIES</p>
                </div>

                <div class="slider-wrapper">
                    <div class="curved-slider" id="slider">

                        <div class="slider-card">
                            <img src="{{ asset('images/card 1.png') }}" alt="Portfolio card 1" >

                        </div>

                        <div class="slider-card">
                            <img src="{{ asset('images/card 2.png') }}" alt="Portfolio card 2" loading="lazy">
                        </div>

                        <div class="slider-card">
                            <img src="{{ asset('images/card 3.png') }}" alt="Portfolio card 3" loading="lazy">
                        </div>

                        <div class="slider-card">
                            <img src="{{ asset('images/card 4.png') }}" alt="Portfolio card 4" loading="lazy">
                        </div>

                        <div class="slider-card">
                            <img src="{{ asset('images/card 5.png') }}" alt="Portfolio card 5" loading="lazy">
                        </div>

                        <div class="slider-card">
                            <img src="{{ asset('images/card 6.png') }}" alt="Portfolio card 6" loading="lazy">
                        </div>

                    </div>
                </div>

                <!--=============== Dots 
                <div class="dots" id="dots"></div> 
                                    ===============-->
            </div>

        </section>

        <!-- FILTER BUTTONS -->
        <section class="portfolio-filter">

            <div class="section-title">
                <h2>Innovative Digital Solutions We’ve Built </h2>
                <p class="paragraph">Browse our projects by category including AI development, web development, and
                    mobile app solutions. Each project demonstrates our expertise in delivering scalable,
                    high-performance digital products </p>
            </div>


            <button class="filter-btn active" data-filter="all">All</button>
            <button class="filter-btn" data-filter="ai">AI</button>
            <button class="filter-btn" data-filter="web">Web</button>
            <button class="filter-btn" data-filter="app">App</button>
        </section>

        <!-- PORTFOLIO GRID -->
        <section class="portfolio-container">

            <!-- AI CARD 1-->
            <div class="portfolio-card ai">
                <div class="card-inner">

                    <!-- FRONT -->
                    <div class="card-front">
                        <img src="{{ asset('images/AI Chatbot.png') }}" alt="AI Chatbot" loading="lazy">
                        
                    </div>

                    <!-- BACK -->
                    <div class="card-back">
                        <span class="custom-h4">AI Chatbot</span>
                        <p>Smart AI chatbot using NLP and automation to handle customer queries, improve
                            engagement, and automate support operations. <br>
                            ✔ Natural language processing<br>
                            ✔ 24/7 automated responses<br>
                            ✔ Business process automation </p>
                        <a href="#">View Details</a>
                    </div>

                </div>
            </div>

            <!-- AI CARD 2-->
            <div class="portfolio-card ai">
                <div class="card-inner">

                    <!-- FRONT -->
                    <div class="card-front">
                        <img src="{{ asset('images/2nd chatbot.png') }}" alt="AI Chatbot Image" loading="lazy">
                        
                    </div>

                    <!-- BACK -->
                    <div class="card-back">
                        <span class="custom-h4">AI Automation</span>
                        <p>Advanced AI automation systems to reduce manual tasks, improve efficiency, and
                            optimize business workflows.<br>
                            ✔ Intelligent automation<br>
                            ✔ Workflow optimization<br>
                            ✔ Cost reduction </p>
                        <a href="#">View Details</a>
                    </div>

                </div>
            </div>

            <!-- Web CARD 1 -->
            <div class="portfolio-card web">
                <div class="card-inner">
                    <div class="card-front">
                        <img src="{{ asset('images/e-commerce-web.png') }}" alt="E-commerce Web" loading="lazy" >
                        
                    </div>

                    <div class="card-back">
                        <span class="custom-h4">E-Commerce</span>
                        <p>Custom e-commerce platform development with secure payment integration, product
                            management, and optimized user experience. <br>
                            ✔ Secure payment gateway<br>
                            ✔ Scalable product system<br>
                            ✔ SEO-friendly structure
                        </p>
                        <a href="#">View Details</a>
                    </div>
                </div>



            </div>

            <!-- Web CARD 2 -->
            <div class="portfolio-card web">
                <div class="card-inner">
                    <div class="card-front">
                        <img src="{{ asset('images/Web app.png') }}" alt="Web app" loading="lazy" >
                      
                    </div>

                    <div class="card-back">
                        <span class="custom-h4">Web App</span>
                        <p>Custom web application development designed to streamline business operations and
                            improve workflow efficiency. <br>
                            ✔ Business automation <br>
                            ✔ Secure dashboards <br>
                            ✔ High performance </p>
                        <a href="#">View Details</a>
                    </div>
                </div>



            </div>

            <!-- App CARD 1 -->
            <div class="portfolio-card app">
                <div class="card-inner">
                    <div class="card-front">
                        <img src="{{ asset('images/Mobile app1.png') }}" alt="Mobile app 1" loading="lazy" >
                        
                    </div>

                    <div class="card-back">
                        <span class="custom-h4">Mobile App</span>
                        <p>Modern mobile app solution with real-time features, seamless performance, and user
                            friendly design for Android and iOS platforms. <br>
                            ✔ Cross-platform apps <br>
                            ✔ Real-time functionality <br>
                            ✔ Scalable architecture
                        </p>
                        <a href="#">View Details</a>
                    </div>
                </div>
            </div>

            <!-- App CARD 2 -->
            <div class="portfolio-card app">
                <div class="card-inner">
                    <div class="card-front">
                        <img src="{{ asset('images/mobile app 2.png') }}" alt="Mobile app 2" loading="lazy" >
                        
                    </div>

                    <div class="card-back">
                        <span class="custom-h4">Mobile App</span>
                        <p>On-demand food delivery app with real-time tracking, order management, and secure
                            payment integration. <br>
                            ✔ Live order tracking <br>
                            ✔ User-friendly interface <br>
                            ✔ Fast delivery system </p>
                        <a href="#">View Details</a>
                    </div>
                </div>
            </div>

        </section>

        <section class="portfolio-contact-cta">
            <div class="cta-container">

                <h3>Have a Project in Mind?</h3>

                <p>
                    Transform your business with innovative AI solutions, web applications, and mobile
                    apps. Let’s build scalable digital products that improve efficiency, reduce costs, and drive
                    growth.
                </p>

                <div class="cta-buttons">
                    <a href="{{ route('contact') }}" class="btn primary">
                        Let’s Work Together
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
        crossorigin="anonymous"></script>

    <script>

        //   For Hero
        const cards = document.querySelectorAll(".slider-card");

        let activeIndex = 2; // center card

        function updateSlider() {

            cards.forEach((card, i) => {
                const offset = i - activeIndex;

                const rotate = offset * 12;
                const scale = 1 - Math.abs(offset) * 0.15;
                const translateX = offset * 180;
                const translateY = Math.abs(offset) * 40;

                card.style.transform = `
            translateX(${translateX}px)
            translateY(${translateY}px)
            rotate(${rotate}deg)
            scale(${scale})
        `;
                card.style.zIndex = 10 - Math.abs(offset);
                card.style.opacity = Math.abs(offset) > 2 ? 0 : 1;
            });

           
        }

        function autoSlide() {
            activeIndex++;
            if (activeIndex >= cards.length - 2) {
                activeIndex = 2;
            }
            updateSlider();
        }

        setInterval(autoSlide, 3000);

        updateSlider();


        // FILTER
        const buttons = document.querySelectorAll(".filter-btn");
        const card = document.querySelectorAll(".portfolio-card");

        buttons.forEach(btn => {
            btn.addEventListener("click", () => {
                
                buttons.forEach(b => b.classList.remove("active"));
                btn.classList.add("active");

                let filter = btn.getAttribute("data-filter");

                card.forEach(card => {
                    if (filter === "all" || card.classList.contains(filter)) {
                        card.style.display = "block";
                    } else {
                        card.style.display = "none";
                    }
                });
            });
        });

        // VIDEO HOVER PLAY
        document.querySelectorAll("video").forEach(video => {
            video.addEventListener("mouseenter", () => video.play());
            video.addEventListener("mouseleave", () => video.pause());
        });

        // SCROLL REVEAL
        const revealElements = document.querySelectorAll(".portfolio-card");

        window.addEventListener("scroll", () => {
            let windowHeight = window.innerHeight;

            revealElements.forEach(el => {
                let top = el.getBoundingClientRect().top;

                if (top < windowHeight - 100) {
                    el.style.opacity = "1";
                    el.style.transform = "translateY(0)";
                }
            });
        });

        // INITIAL STYLE
        revealElements.forEach(el => {
            el.style.opacity = "0";
            el.style.transform = "translateY(50px)";
            el.style.transition = "0.6s ease";
        });



    </script>

@endpush