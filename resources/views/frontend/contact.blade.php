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
                <h1 class="display-5 fw-bold">Let’s Build Scalable Software & AI Solutions</h1>
                <p class="lead mt-3">We help startups and enterprises transform ideas into powerful digital products.
                </p>
                <div class="mt-4">
                    <a href="#contactForm" class="apply-btn me-3">Proposal</a>
                    <a href="tel:+12088046204" class="apply-btn-2 ">Consultation</a>
                </div>
            </div>
        </section>

        <!-- ================= CONTACT SECTION ================= -->
        <section class="sd-contact">

            <div class="contact-container">

                <!-- LEFT CONTENT -->
                <div class="contact-info">
                    <h2>Connect With ZENSOL</h2>

                    <h3>
                        Looking to Start a Project?
                    </h3>

                    <p>
                        We help businesses build AI-powered applications, scalable software systems, and
                        high-performance digital platforms tailored to their goals.
                        <br> Fill out the form to:
                    </p>

                    <p>
                        Request custom software development <br>
                        Discuss AI automation solutions<br>
                        Get consultation for web or mobile app development <br>
                        Explore digital transformation strategies
                    </p>

                    <a href="tel:+12088046204" class="apply-btn">
                        Contact us
                    </a>
                </div>

                <!-- RIGHT FORM -->
                <div class="contact-form">

                        <!-- Success Alert -->
                        @if(session('success'))
                            <div  class="form-alert" id="success-alert">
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
                            <input type="text"  name="name" placeholder=" " required>
                            <label>Your Name</label>
                        </div>

                        <div class="input-group">
                            <input type="text"  name="company" placeholder=" " required>
                            <label>Company Name</label>
                        </div>
                             
                        <div class="input-group phone-group">
  
    <input type="tel" name="phone" id="phone" placeholder=" " required>

         <!-- Hidden input (THIS goes to controller) -->
    <input type="hidden" name="phone" id="full_phone">
    
</div>

                        <div class="input-group">
                            <input type="email" name="email" placeholder=" " required>
                            <label>Email Address</label>
                        </div>

                        <div class="input-group">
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
                            <textarea  name="message" rows="4"  placeholder=" " required></textarea>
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
                            <p>Suite R-7, City Square Plaza Khadim Ali Road, Sialkot 51310 </p>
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
        <section class="faq-section">
            <div class="container-fluid faq-container">

                <strong class="section-title text-center">Frequently Asked <span
                        style="color: #1DC9A9;">Questions</span></strong>

                <div class="faq-container mt-5">

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: How can I contact ZENSOL for a project?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: You can contact ZENSOL by filling out the contact form, requesting a proposal, or
                                scheduling a consultation for your AI development, software development, web, or
                                mobile app project.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: What services can I inquire about?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: You can inquire about AI solutions, custom software development, web development,
                                mobile app development, cloud systems, and digital transformation services.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: How quickly will I receive a response?
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: Our team typically responds within 24 hours to discuss your requirements and next
                                steps.
                            </p>
                        </div>
                    </div>

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: Do you work with international clients? 
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: Yes. ZENSOL Global Technologies operates as a multinational company, serving clients in 
                             Pakistan, the USA, and globally. 
                            </p>
                        </div>
                    </div>

                

                    <!-- Item -->
                    <div class="faq-item">
                        <button class="faq-question">
                            Q: Can I request a custom AI solution? 
                            <span>+</span>
                        </button>
                        <div class="faq-answer">
                            <p>
                                A: Yes. We specialize in AI-powered solutions including chatbots, automation systems, 
                                and intelligent applications tailored to business needs. 
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </section>

            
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
