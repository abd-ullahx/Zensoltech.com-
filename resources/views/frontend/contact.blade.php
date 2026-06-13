@extends('frontend.layouts.app')

@section('page_vite')
    @vite(['resources/css/pages/contact.css'])
@endsection

<!-- For Meta Tags -->
@include('frontend.layouts.meta-tags')

@section('css_files')


    <!-- CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/css/intlTelInput.min.css"/>


    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/devicon.min.css">
 
@endsection

@section('content')
    
    

        <!-- ================= HERO SECTION ================= -->
        <section class="contact-hero text-white text-center">
            <div class="container-fluid hero-container">
                <span class="contact-eyebrow">READY FOR GROWTH</span>
                <h1 class="display-5 fw-bold contact-hero-title">Let’s Build <span class="highlight-text">Scalable Software</span> &amp; <span class="highlight-text-accent">AI Solutions</span></h1>
                <p class="lead mt-3 contact-hero-desc">We help startups and enterprises transform ambitious ideas into high-performance digital products.</p>
                <div class="mt-4 hero-cta-buttons">
                    <a href="#contactForm" class="apply-btn me-3">Proposal</a>
                    <a href="tel:+12088046204" class="apply-btn-2">Consultation</a>
                </div>
            </div>
        </section>

        <!-- ================= CONTACT SECTION ================= -->
        <section class="sd-contact">

            <div class="contact-container">

                <!-- LEFT CONTENT -->
                <div class="contact-info">
                    <div class="contact-info-header">
                        <span class="info-eyebrow">GET IN TOUCH</span>
                        <h2 class="info-title">Connect with <span class="text-gradient">ZENSOL</span></h2>
                    </div>

                    <h3 class="info-subtitle">Looking to Start a Project?</h3>

                    <p class="info-desc">
                        We partner with forward-thinking businesses to construct production-ready AI applications, secure cloud backend systems, and responsive layouts tailored to your exact business objectives.
                    </p>

                    <div class="info-benefits-list">
                        <div class="benefit-item">
                            <div class="benefit-icon">
                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                            </div>
                            <span>Request custom software development</span>
                        </div>
                        <div class="benefit-item">
                            <div class="benefit-icon">
                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                            </div>
                            <span>Discuss AI automation solutions</span>
                        </div>
                        <div class="benefit-item">
                            <div class="benefit-icon">
                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                            </div>
                            <span>Get consultation for web or mobile app development</span>
                        </div>
                        <div class="benefit-item">
                            <div class="benefit-icon">
                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                            </div>
                            <span>Explore digital transformation strategies</span>
                        </div>
                    </div>

                    <a href="tel:+12088046204" class="apply-btn btn-call-now">
                        Call Us Now
                    </a>
                </div>

                <!-- RIGHT FORM -->
                <div class="contact-form">

                        <!-- Success Alert -->
                        @if(session('success'))
                            <div class="form-alert" id="success-alert">
                                {{ session('success') }}
                            </div>
                        @endif

                        <!-- Error Alert (Validation Errors) -->
                        @if($errors->any())
                            <div class="form-alert error" id="error-alert">
                                <ul>
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif


                    <form id="contactForm" method="POST" action="{{ route('contact.store') }}">
                        @csrf

                        <div class="input-group">
                            <span class="input-icon">
                                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                            </span>
                            <input type="text" name="name" placeholder=" " required>
                            <label>Your Name</label>
                        </div>

                        <div class="input-group">
                            <span class="input-icon">
                                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="4" y="2" width="16" height="20" rx="2" ry="2"></rect>
                                    <line x1="9" y1="22" x2="9" y2="16"></line>
                                    <line x1="15" y1="22" x2="15" y2="16"></line>
                                    <line x1="9" y1="16" x2="15" y2="16"></line>
                                    <path d="M8 6h.01"></path>
                                    <path d="M16 6h.01"></path>
                                </svg>
                            </span>
                            <input type="text" name="company" placeholder=" " required>
                            <label>Company Name</label>
                        </div>

                        <div class="input-group">
                            <span class="input-icon">
                                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                    <polyline points="22,6 12,13 2,6"></polyline>
                                </svg>
                            </span>
                            <input type="email" name="email" placeholder=" " required>
                            <label>Email Address</label>
                        </div>
                             
                        <div class="input-group phone-group">
                            <input type="tel" name="phone" id="phone" placeholder=" " required>
                            <label for="phone" class="phone-label">Phone Number</label>
                            <!-- Hidden input (THIS goes to controller) -->
                            <input type="hidden" name="phone" id="full_phone">
                        </div>

                        <div class="input-group country-select-group">
                            <span class="input-icon">
                                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="2" y1="12" x2="22" y2="12"></line>
                                    <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
                                </svg>
                            </span>
                            <div class="custom-select" id="countryDropdown">
                                <div class="custom-select-trigger" id="countryTrigger">
                                    <span class="selected-flag-container">
                                        <img src="https://flagcdn.com/w20/us.png" alt="US flag" class="flag-icon-img">
                                    </span>
                                    <span class="selected-country-text">United States (+1)</span>
                                    <span class="dropdown-chevron">
                                        <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="6 9 12 15 18 9"></polyline>
                                        </svg>
                                    </span>
                                </div>
                                <div class="custom-options" id="countryOptions">
                                    <div class="custom-option selected" data-value="US" data-dial-code="+1" data-flag="https://flagcdn.com/w20/us.png">
                                        <img src="https://flagcdn.com/w20/us.png" alt="US flag">
                                        <span>United States (+1)</span>
                                    </div>
                                    <div class="custom-option" data-value="PK" data-dial-code="+92" data-flag="https://flagcdn.com/w20/pk.png">
                                        <img src="https://flagcdn.com/w20/pk.png" alt="PK flag">
                                        <span>Pakistan (+92)</span>
                                    </div>
                                    <div class="custom-option" data-value="GB" data-dial-code="+44" data-flag="https://flagcdn.com/w20/gb.png">
                                        <img src="https://flagcdn.com/w20/gb.png" alt="GB flag">
                                        <span>United Kingdom (+44)</span>
                                    </div>
                                    <div class="custom-option" data-value="CA" data-dial-code="+1" data-flag="https://flagcdn.com/w20/ca.png">
                                        <img src="https://flagcdn.com/w20/ca.png" alt="CA flag">
                                        <span>Canada (+1)</span>
                                    </div>
                                    <div class="custom-option" data-value="AU" data-dial-code="+61" data-flag="https://flagcdn.com/w20/au.png">
                                        <img src="https://flagcdn.com/w20/au.png" alt="AU flag">
                                        <span>Australia (+61)</span>
                                    </div>
                                    <div class="custom-option" data-value="AE" data-dial-code="+971" data-flag="https://flagcdn.com/w20/ae.png">
                                        <img src="https://flagcdn.com/w20/ae.png" alt="AE flag">
                                        <span>United Arab Emirates (+971)</span>
                                    </div>
                                    <div class="custom-option" data-value="SA" data-dial-code="+966" data-flag="https://flagcdn.com/w20/sa.png">
                                        <img src="https://flagcdn.com/w20/sa.png" alt="SA flag">
                                        <span>Saudi Arabia (+966)</span>
                                    </div>
                                    <div class="custom-option" data-value="DE" data-dial-code="+49" data-flag="https://flagcdn.com/w20/de.png">
                                        <img src="https://flagcdn.com/w20/de.png" alt="DE flag">
                                        <span>Germany (+49)</span>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" name="country" id="selectedCountryInput" value="US">
                            <label class="select-label active">Country</label>
                        </div>

                        <div class="input-group">
                            <span class="input-icon">
                                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="4" y1="21" x2="4" y2="14"></line>
                                    <line x1="4" y1="10" x2="4" y2="3"></line>
                                    <line x1="12" y1="21" x2="12" y2="12"></line>
                                    <line x1="12" y1="8" x2="12" y2="3"></line>
                                    <line x1="20" y1="21" x2="20" y2="16"></line>
                                    <line x1="20" y1="12" x2="20" y2="3"></line>
                                    <line x1="1" y1="14" x2="7" y2="14"></line>
                                    <line x1="9" y1="8" x2="15" y2="8"></line>
                                    <line x1="17" y1="16" x2="23" y2="16"></line>
                                </svg>
                            </span>
                            <select name="service" required>
                                <option value="" disabled selected hidden></option>
                                <option>Web Development</option>
                                <option>Mobile App Development</option>
                                <option>AI Solutions</option>
                                <option>SaaS Development</option>
                                <option>UI/UX Design</option>
                                <option>IT Consulting</option>
                            </select>
                            <label>Service Needed</label>
                        </div>

                        <div class="input-group">
                            <span class="input-icon" style="top: 14px;">
                                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                                </svg>
                            </span>
                            <textarea name="message" rows="4" placeholder=" " required></textarea>
                            <label>Your Message</label>
                        </div>

                        <button type="submit" class="btn primary form-btn"
                            style="background: #1DC9A9; border-radius: 30px; padding: 0.9rem 1.6rem; color: white;">Send
                            Message</button>
                    </form>

                </div>

            </div>

        </section>

        <!-- ================= LOCATION SECTION ================= -->
        <section id="location-section">

            <div class="container-fluid location-container">

                <!-- Title -->
                <div class="text-center mb-5">
                    <h4 class="section-title">Our Global Office <span>Locations</span></h4>
                </div>

                <div class="row g-4  px-4 justify-content-center">


                    <!-- Pakistan -->
                    <div class="col-lg-4 col-md-6">
                        <div class="location-card">
                            <img src="{{ asset('images/Pakistan-flag.webp')}}" class="flag" alt="Pakistan" loading="lazy" >
                            <div class="location-title">Pakistan Office, PK</div>
                            <p>ZENSOL Global Technologies (Private) Limited </p>
                            <p>City Square, R-7 Office Khadim Ali Rd, Sialkot, 51310, Pakistan </p>
                            <p class="phone">📞<a href="tel:+92-331-6166114">+92-331-6166114</a></p>
                            <p><a href="tel:+92 52 4269516" class="color">☎️ +92-52-4269516 </a></p>
                        </div>
                    </div>

                    <!-- USA -->
                    <div class="col-lg-4 col-md-6">
                        <div class="location-card">
                            <img src="{{ asset('images/usa-flag.png')}}" class="flag" alt="USA" loading="lazy" >
                            <div class="location-title">USA Office, US</div>
                            <p>ZENSOL GLOBAL TECHNOLOGIES LLC</p>
                            <p>16192 Coastal Highway Lewes, DE 19958 Sussex County United States</p>
                            <p class="phone">📞 <a href="tel:+18182229195">+1 208-804-6204</a></p>
                        </div>
                    </div>

                </div>
            </div>

        </section>

        <!--=============== FAQ SECTION ===============-->
        @include('frontend.components.faq-cta', [
    'title' => 'Frequently Asked <span
                        style="color: #1DC9A9;">Questions</span>',
    'subtitle' => '',
    'faqs' => [
        [
            'question' => 'Q: How can I contact ZENSOL for a project?',
            'answer' => '<p>
                                A: You can contact ZENSOL by filling out the contact form, requesting a proposal, or
                                scheduling a consultation for your AI development, software development, web, or
                                mobile app project.
                            </p>',
            'category' => 'process'
        ],
        [
            'question' => 'Q: What services can I inquire about?',
            'answer' => '<p>
                                A: You can inquire about AI solutions, custom software development, web development,
                                mobile app development, cloud systems, and digital transformation services.
                            </p>',
            'category' => 'services'
        ],
        [
            'question' => 'Q: How quickly will I receive a response?',
            'answer' => '<p>
                                A: Our team typically responds within 24 hours to discuss your requirements and next
                                steps.
                            </p>',
            'category' => 'process'
        ],
        [
            'question' => 'Q: Do you work with international clients?',
            'answer' => '<p>
                                A: Yes. ZENSOL Global Technologies operates as a multinational company, serving clients in 
                             Pakistan, the USA, and globally. 
                            </p>',
            'category' => 'process'
        ],
        [
            'question' => 'Q: Can I request a custom AI solution?',
            'answer' => '<p>
                                A: Yes. We specialize in AI-powered solutions including chatbots, automation systems, 
                                and intelligent applications tailored to business needs. 
                            </p>',
            'category' => 'services'
        ],
    ],
    'cta_title' => 'Ready to Build Something?',
    'cta_subtitle' => 'Our team is here to help you find the right solution for your business.',
    'cta_buttons' => [
        [
            'text' => 'Contact Us Now',
            'link' => route('contact'),
            'type' => 'primary',
        ],
    ]
])

            
          @include('frontend.layouts.chatbot')
        
@endsection

@push('scripts')        

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous" defer>
    </script>

    <!-- JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/intlTelInput.min.js"></script>


    <script>

        // Auto dismiss after 3 seconds
        setTimeout(() => {
            const alert = document.getElementById('success-alert');
            if (alert) {
                // Bootstrap 5 alert dispose
                const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
                bsAlert.close();
            }
        }, 3000);


         setTimeout(() => {
            const alert = document.getElementById('error-alert');
            if (alert) {
                // Bootstrap 5 alert dispose
                const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
                bsAlert.close();
            }
        }, 5000);

        


      
        const phoneInput = document.querySelector("#phone");

        const iti = window.intlTelInput(phoneInput, {
            initialCountry: "auto",
            preferredCountries: ["pk", "us", "gb"],
            separateDialCode: true,
            nationalMode: false,
            autoPlaceholder: "polite",
            dropdownContainer: document.body,  // ← KEY FIX 1: renders outside form

            geoIpLookup: function(callback) {
                fetch("https://ipapi.co/json")
                    .then(res => res.json())
                    .then(data => callback(data.country_code))
                    .catch(() => callback("us"));
            },

            utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/utils.js"
        });

        // KEY FIX 2: Force dropdown to always open BELOW the input
        phoneInput.addEventListener("open:countrydropdown", function () {
            const dropdown = document.querySelector(".iti__country-list");
            const input = phoneInput.getBoundingClientRect();

            if (dropdown) {
                dropdown.style.top = (input.bottom + window.scrollY + 4) + "px";
                dropdown.style.left = input.left + "px";
                dropdown.style.bottom = "auto";
                dropdown.style.position = "absolute";
                dropdown.style.zIndex = "99999";
            }
        });

        // Custom Country Selector Toggle and Selection
        const countryTrigger = document.getElementById('countryTrigger');
        const countryOptions = document.getElementById('countryOptions');
        const countryDropdown = document.getElementById('countryDropdown');
        const selectedCountryInput = document.getElementById('selectedCountryInput');

        if (countryTrigger && countryOptions && countryDropdown) {
            countryTrigger.addEventListener('click', (e) => {
                countryDropdown.classList.toggle('open');
                e.stopPropagation();
            });

            document.addEventListener('click', () => {
                countryDropdown.classList.remove('open');
            });

            const options = countryOptions.querySelectorAll('.custom-option');
            options.forEach(opt => {
                opt.addEventListener('click', () => {
                    options.forEach(o => o.classList.remove('selected'));
                    opt.classList.add('selected');

                    const flagSrc = opt.dataset.flag;
                    const countryName = opt.querySelector('span').textContent;

                    countryTrigger.querySelector('.flag-icon-img').src = flagSrc;
                    countryTrigger.querySelector('.selected-country-text').textContent = countryName;

                    // update hidden input
                    selectedCountryInput.value = opt.dataset.value; 

                    // Sync intl-tel-input
                    if (typeof iti !== 'undefined') {
                        iti.setCountry(opt.dataset.value.toLowerCase());
                    }

                    countryDropdown.classList.remove('open');
                });
            });

            // Listen to country change event in intlTelInput to keep the country selector in sync!
            phoneInput.addEventListener("countrychange", function() {
                const countryData = iti.getSelectedCountryData();
                if (countryData && countryData.iso2) {
                    const targetOption = countryOptions.querySelector(`.custom-option[data-value="${countryData.iso2.toUpperCase()}"]`);
                    if (targetOption) {
                        options.forEach(o => o.classList.remove('selected'));
                        targetOption.classList.add('selected');

                        const flagSrc = targetOption.dataset.flag;
                        const countryName = targetOption.querySelector('span').textContent;

                        countryTrigger.querySelector('.flag-icon-img').src = flagSrc;
                        countryTrigger.querySelector('.selected-country-text').textContent = countryName;
                        selectedCountryInput.value = targetOption.dataset.value;
                    }
                }
            });
        }

        const form = document.querySelector("#contactForm");

        form.addEventListener("submit", function (e) {

            // ✅ Optional validation (recommended)
            if (!iti.isValidNumber()) {
                e.preventDefault();
                alert("Please enter a valid phone number");
                return;
            }

            // ✅ MAIN FIX: get full number with country code
            const fullNumber = iti.getNumber();

            // ✅ put it into hidden input
            document.querySelector("#full_phone").value = fullNumber;
        });

    </script>

@endpush
