<!--=============== HEADER ===============-->
    <header class="header">

        <div class="header-top">
            <div class="container header-top-content">

                <div class="header-email">
                    <a href="mailto:sales@zensoltech.com">
                        <i class="ri-mail-line"></i> sales@zensoltech.com
                    </a>
                </div>

                <div class="header-sales">
                    <a href="tel:+12088046204">
                        <i class="ri-phone-line"></i> Sales: +1 208-804-6204
                    </a>
                </div>

                <div class="header-cta">
                    <a href="{{ route('contact') }}" class="quote-btn">Get Quote</a>
                </div>

            </div>
        </div>

        <nav class="nav container">
            <div class="nav__data">

                <!--=============== Nav logo  
                <a href="index.html" class="nav__logo">
                    <i class="ri-code-s-slash-line"></i><span style="font-size: 1.5rem;">Zensol</span>
                </a> ===============-->


                <a href="/" class="nav__logo d-flex align-items-center gap-2">
                    <img src="{{ asset('images/logo-zensol.png') }}" alt="Zensol Logo" class="nav-logo-img" width="100" height="100">
                <!--    <span style="font-size: 1.6rem;">ZENSOL</span>-->
                </a>

                <div class="nav__toggle" id="nav-toggle">
                    <i class="ri-menu-line nav__toggle-menu"></i>
                    <i class="ri-close-line nav__toggle-close"></i>
                </div>
            </div>

            <!--=============== NAV   MENU ===============-->
            <div class="nav__menu" id="nav-menu">
                <ul class="nav__list">
                    <li>
                        <a href="/" class="nav__link">Home</a>
                    </li>

                    <!--=============== DROPDOWN 1 ===============-->
                    <li class="dropdown__item">
                        <div class="nav__link dropdown__button">
                            Services <i class="ri-arrow-down-s-line dropdown__arrow"></i>
                        </div>

                        <div class="dropdown__container">
                            <div class="dropdown__content">
                                <div class="dropdown__group">
                                    <div class="dropdown__icon">
                                        <i class="ri-bar-chart-line"></i>
                                    </div>

                                    <a href="{{ route('digital-marketing') }}"><span class="dropdown__title">Digital
                                            Marketing</span></a>

                                    <ul class="dropdown__list">
                                        <li>
                                            <a href="{{ route('search-engine-optimization') }}" class="dropdown__link">Search
                                                Engine Optimization</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('social-media-marketing') }}"  class="dropdown__link">Social Media
                                                Marketing</a>
                                        </li>
                                        <li>  
                                            <a href="{{ route('search-engine-marketing') }}" class="dropdown__link">Search Engine
                                                Marketing </a>
                                        </li>
                                        <li>
                                            <a href="{{ route('google-ads') }}" class="dropdown__link">Google Ads</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('social-media') }}" class="dropdown__link">Social Media</a>
                                        </li>

                                    </ul>
                                </div>

                                <div class="dropdown__group">
                                    <div class="dropdown__icon">
                                        <i class="fas fa-brain"></i>
                                    </div>

                                    <a href="{{ route('artificial-intelligence') }}"><span class="dropdown__title">Artificial
                                            Intelligence</span></a>

                                    <ul class="dropdown__list">
                                        <li>
                                            <a href="{{ route('machine-learning') }}" class="dropdown__link">Machine Learning</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('natural-language-processing') }}" class="dropdown__link">Natural
                                                Language Processing</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('ai-automation') }}" class="dropdown__link">Ai Automation</a>
                                        </li>
                                    </ul>
                                </div>

                                <div class="dropdown__group">
                                    <div class="dropdown__icon">
                                        <i class="ri-code-s-slash-line"></i>
                                    </div>

                                    <a href="{{ route('software-development') }}"><span class="dropdown__title">Software
                                            Development</span></a>

                                    <ul class="dropdown__list">
                                        <li>
                                            <a href="{{ route('web-development') }}" class="dropdown__link">Web development</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('mobile-apps') }}" class="dropdown__link">Mobile Apps</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('custom-software') }}" class="dropdown__link">Custom Software</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('ui-ux-design') }}" class="dropdown__link">UI / UX Design</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </li>

                    <!--=============== DROPDOWN 2 ===============-->
                    <li class="dropdown__item">
                        <div class="nav__link dropdown__button">
                            Industries <i class="ri-arrow-down-s-line dropdown__arrow"></i>
                        </div>

                        <div class="dropdown__container">
                            <div class="dropdown__content industries-grid">

                                <div class="industry-item">
                                    <div class="industry-icon">
                                        <i class="ri-shopping-cart-line"></i>
                                    </div>
                                    <a href="{{ route('ecommerce-web-development') }}"><span class="dropdown__title">E-Commerce &
                                            Retail</span></a>
                                    <span class="dropdown__desc">High-conversion digital shopping experiences</span>
                                </div>

                                <div class="industry-item">
                                    <div class="industry-icon">
                                        <i class="ri-heart-pulse-line"></i>
                                    </div> 
                                    <a href="{{ route('healthcare') }}"><span class="dropdown__title">Healthcare & Life
                                            Sciences</span></a>
                                    <span class="dropdown__desc">Secure professional medical digital platforms</span>
                                </div>
                        
                                <div class="industry-item">
                                    <div class="industry-icon">
                                        <i class="ri-book-line"></i>
                                    </div>
                                    <a href="{{ route('education-software-development') }}"><span class="dropdown__title">Education</span></a>
                                    <span class="dropdown__desc">Accessible intuitive learning portals online</span>
                                </div>

                                <div class="industry-item">
                                    <div class="industry-icon">
                                        <i class="ri-truck-line"></i>
                                    </div> 
                                    <a href="{{ route('supply-chain-software-solutions') }}"><span class="dropdown__title">Logistics & Supply
                                            Chain</span></a>
                                    <span class="dropdown__desc">Intelligent global operations tracking solutions</span>
                                </div>

                                <div class="industry-item">
                                    <div class="industry-icon">
                                        <i class="ri-car-line"></i> 
                                    </div>
                                    <a href="{{ route('automotive') }}"><span class="dropdown__title">Automotive</span></a>
                                    <span class="dropdown__desc">Custom tech solutions for auto dealerships</span>
                                </div>

                                <div class="industry-item">
                                    <div class="industry-icon">
                                        <i class="ri-bank-line"></i>
                                    </div> 
                                    <a href="{{ route('fintech-app-development') }}"><span class="dropdown__title">Fintech & Enterprise
                                            Software</span></a>
                                    <span class="dropdown__desc">Efficient advanced financial software platforms</span>
                                </div>

                                <div class="industry-item">
                                    <div class="industry-icon">
                                        <i class="ri-flight-takeoff-line"></i>
                                    </div> 
                                    <a href="{{ route('travel') }}"><span class="dropdown__title">Travel & Tourism</span></a>
                                    <span class="dropdown__desc">Engaging immersive travel booking platforms</span>
                                </div>

                                <div class="industry-item">
                                    <div class="industry-icon">
                                        <i class="ri-briefcase-line"></i>
                                    </div>
                                    <a href="{{ route('professional-services-digital-solutions') }}"><span class="dropdown__title">Professional
                                            Services</span></a>
                                    <span class="dropdown__desc">Authority-boosting strategic service promotion</span>
                                </div>
                            </div>
                        </div>
                    </li>


                    <li>
                        <a href="{{ route('portfolio') }}" class="nav__link">Portfolio</a>
                    </li>

                    <!--=============== DROPDOWN 3 ===============-->
                    <li class="dropdown__item">
                        <div class="nav__link dropdown__button">
                            Company <i class="ri-arrow-down-s-line dropdown__arrow"></i>
                        </div>

                        <div class="dropdown__container">
                            <div class="dropdown__content">
                                <div class="dropdown__group">
                                    <div class="dropdown__icon">
                                        <i class="ri-community-line"></i>
                                    </div>

                                    <a href="#"><span class="dropdown__title">About</span></a>

                                    <ul class="dropdown__list">

                                        <li>
                                            <a href="{{ route('about') }}"  class="dropdown__link">About us</a>
                                        </li>
                                        <li>
                                            <a href= "{{ route('contact') }}" class="dropdown__link">Contact us</a>
                                        </li>
                                        <li>
                                            <a href= "{{ route('careers') }}" class="dropdown__link">Careers</a>
                                        </li>

                                    </ul>
                                </div>

                                <div class="dropdown__group">
                                    <div class="dropdown__icon">
                                        <i class="ri-edit-box-line"></i>
                                    </div>
                                    <a href="{{ route('blogs.index') }}"><span class="dropdown__title">Blog</span></a>
                                    
                                    @if(isset($navBlogs) && $navBlogs->count() > 0)
                                        <ul class="dropdown__list">
                                         <!--   @foreach($navBlogs as $navBlog)
                                                <li>
                                                    <a href="{{ route('blogs.show', $navBlog->slug) }}" class="dropdown__link">{{ $navBlog->title }}</a>
                                                </li>
                                            @endforeach -->
                                            <li><a href="{{ route('blogs.index') }}" class="dropdown__link fw-bold">Digital Marketing</a></li>
                                            <li><a href="{{ route('blogs.index') }}" class="dropdown__link fw-bold">Artificial Intelligence</a></li>
                                            <li><a href="{{ route('blogs.index') }}" class="dropdown__link fw-bold">Software Development</a></li>
                                            <li>
                                                <a href="{{ route('blogs.index') }}" class="dropdown__link fw-bold">All Blogs →</a>
                                            </li>
                                        </ul>
                                    @endif
                                </div>

                                <div class="dropdown__group">
                                    <div class="dropdown__icon">
                                      <i class="ri-calendar-event-line"></i>
                                    </div>
                                    <a href="{{ route('business-mobility') }}"><span class="dropdown__title">Events & Mobility Services</span></a>
                                </div>

                                <!-- ✅ Image panel — ONLY in Company dropdown -->
                                <div class="company-dd-img">
                                 <a href="{{ route('business-mobility') }}"><img src="{{ asset('images/global events and mobility.png') }}"
                                        alt="business-mobility" /> </a>
                                    <p class="company-dd-caption">Global Business Mobility</p>
                                </div>

                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </nav>

    </header>