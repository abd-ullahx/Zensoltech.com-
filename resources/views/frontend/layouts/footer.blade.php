

    {{-- ── MAIN FOOTER ── --}}
    <footer id="site-footer" class="fp">

        {{-- Background layers --}}
        <div class="fp__bg-glow fp__bg-glow--tl" aria-hidden="true"></div>
        <div class="fp__bg-glow fp__bg-glow--br" aria-hidden="true"></div>
        <div class="fp__scanline" aria-hidden="true"></div>
        <div class="fp__dot-grid" aria-hidden="true"></div>

        {{-- Watermark brand text --}}
        <div class="fp__watermark" aria-hidden="true">ZENSOL</div>

        <div class="fp__wrap">


            {{-- ── 4-COLUMN GRID ── --}}
            <div class="fp__cols">

                {{-- Col 1 — Brand --}}
                <div class="fp__col fp__col--brand">
                    <div class="fp__brand-row">
                        <img src="{{ asset('images/zensol-icon.webp') }}" alt="Zensol Tech" class="fp__logo" width="132" height="56" loading="lazy">
                         <span class="fp__brand-name" style="font-size: 1.6rem;">ZENSOL</span>
                    </div>
                    <p class="fp__about">
                        ZENSOL GLOBAL TECHNOLOGIES is a multinational USA-based digital marketing and software development agency helping US businesses grow through AI-powered strategies and custom technology solutions.
                    </p>
                    <div class="fp__social">
                        <a href="https://www.facebook.com/share/1B1U6tGvtx/" class="fp__soc" aria-label="Facebook" title="Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="https://www.instagram.com/zensoltech?igsh=MTduaHJ0Y2xzbWFyZA==" class="fp__soc" aria-label="Instagram" title="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="https://www.linkedin.com/company/zensoltech/" class="fp__soc" aria-label="LinkedIn" title="LinkedIn">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="https://www.youtube.com/@ZensolTechnologiesLimited" class="fp__soc" aria-label="YouTube" title="YouTube">
                            <i class="fab fa-youtube"></i>
                        </a>
                        <a href="https://www.tiktok.com/@zensolglobaltechnologies" class="fp__soc" aria-label="TikTok" title="TikTok">
                            <i class="fab fa-tiktok"></i>
                        </a>
                    </div>
                </div>

                {{-- Col 2 — Quick Links --}}
                <div class="fp__col">
                    <h3 class="fp__col-title">
                        <span class="fp__col-pip"></span>Quick Links
                    </h3>
                    <ul class="fp__nav">
                        <li><a href="/" class="fp__nav-link">
                            <span class="fp__nav-arr">›</span>Home</a></li>
                        <li><a href="{{ route('portfolio') }}" class="fp__nav-link">
                            <span class="fp__nav-arr">›</span>Portfolio</a></li>
                        <li><a href="{{ route('about') }}" class="fp__nav-link">
                            <span class="fp__nav-arr">›</span>Company</a></li>
                        <li><a href="{{ route('careers') }}" class="fp__nav-link">
                            <span class="fp__nav-arr">›</span>Careers</a></li>
                        <li><a href="{{ route('terms-conditions') }}" class="fp__nav-link">
                            <span class="fp__nav-arr">›</span>Terms &amp; Conditions</a></li>
                        <li><a href="{{ route('privacy-policy') }}" class="fp__nav-link">
                            <span class="fp__nav-arr">›</span>Privacy Policy</a></li>
                    </ul>
                </div>

                {{-- Col 3 — Services + Trust --}}
                <div class="fp__col">
                    <h3 class="fp__col-title">
                        <span class="fp__col-pip"></span>Services
                    </h3>
                    <ul class="fp__nav">
                        <li><a href="{{ route('digital-marketing') }}" class="fp__nav-link">
                            <span class="fp__nav-arr">›</span>Digital Marketing</a></li>
                        <li><a href="{{ route('artificial-intelligence') }}" class="fp__nav-link">
                            <span class="fp__nav-arr">›</span>Artificial Intelligence</a></li>
                        <li><a href="{{ route('software-development') }}" class="fp__nav-link">
                            <span class="fp__nav-arr">›</span>Software Development</a></li>
                    </ul>

                </div>

                {{-- Col 4 — Contact --}}
                <div class="fp__col">
                    <h3 class="fp__col-title">
                        <span class="fp__col-pip"></span>Contact Us
                    </h3>
                    <div class="fp__contact">
                        <div class="fp__contact-row">
                            <div class="fp__contact-ico"><i class="fas fa-map-marker-alt"></i></div>
                            <div>
                                <span class="fp__contact-office">USA Office</span>
                                <p>ZENSOL GLOBAL TECHNOLOGIES LLC<br>
                                   16192 Coastal Highway Lewes, DE 19958<br>
                                   Sussex County, United States</p>
                            </div>
                        </div>
                        <a href="tel:+12088046204" class="fp__contact-row fp__contact-row--link">
                            <div class="fp__contact-ico"><i class="fas fa-phone-alt"></i></div>
                            <span>+1 208-804-6204</span>
                        </a>
                        <a href="mailto:sales@zensoltech.com" class="fp__contact-row fp__contact-row--link">
                            <div class="fp__contact-ico"><i class="fas fa-envelope"></i></div>
                            <span>sales@zensoltech.com</span>
                        </a>
                    </div>
                </div>

            </div>{{-- /fp__cols --}}
 {{-- Identity & Trust glass card --}}
                    <div class="fp__trust">
                        <span class="fp__trust-label">Identity &amp; Trust</span>
                        <div class="fp__trust-row">
                            <img class="technosoft-logo" src="{{ asset('images/technologo.png') }}" alt="Technosoft" loading="lazy" class="fp__trust-img">
                            <a href="https://technosofts.net" target="_blank" rel="noopener" class="fp__trust-txt">
                                Powered by TechnoSofts – 7+ Years of Experience
                            </a>
                        </div>
                    </div>
               
            {{-- ── BOTTOM BAR ── --}}
            <div class="fp__bar">
                <div class="fp__bar-line"></div>
                <div class="fp__bar-inner">
                    <p class="fp__copy">
                        &copy; <span id="currentYear" style="font-size: 12px; color: #ffffff59;"></span> ZENSOL Global Technologies. All rights reserved.
                    </p>
                    <div class="fp__status">
                        <span class="fp__status-dot"></span>
                        All Systems Operational
                    </div>
                    <p class="fp__made">Built with AI &amp; Passion in the USA 🇺🇸</p>
                </div>
            </div>

        </div>{{-- /fp__wrap --}}

    </footer>

    <script>document.getElementById('currentYear').textContent = new Date().getFullYear();</script>