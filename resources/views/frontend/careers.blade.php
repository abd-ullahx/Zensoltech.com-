@extends('frontend.layouts.app')

@section('page_vite')
    @vite(['resources/css/pages/careers.css'])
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
                  
                    <h1 class="hero-title">
                      Build the Future of <br> 
                      AI-First Technology
                    </h1>

                    <p class="hero-desc">
                        Join a team of engineers, marketers & AI builders working on products that move the needle for US businesses.
                    </p>

                    <div class="hero-btns">
                        <a href="#positions" class="btn-primary-z">
                            Views Open Roles &nbsp;→
                        </a>
                        <a href="#process" class="btn-outline-z">
                            How We Hire
                        </a>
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
                    <p>Years Engineering Legacy</p>
                </div>

                <div class="stat-box">
                     <i class="ri-global-line"></i><br>
                    <span data-target="2">0+</span>
                    <p>Countries with Operations</p>
                </div>

                <div class="stat-box">
                    <i class="ri-user-3-line"></i><br>
                    <span data-target="50">0+</span>
                    <p>Team Members Worldwide</p>
                </div>
            </div>
        </section>

        <!-- ══ WHAT WE DO SECTION ══════════════════════════════════════ -->

        <section class="services-section" style="margin-bottom: 0rem !important;">
            <div class="container">
                <div class="text-center svc-header">
                    <span class="svc-eyebrow">Why Zensol</span>
                    <h2 class="svc-title">More than a job & a mission</h2>

                     <p class="wwd-desc" style="margin-top: 1rem;">
                      We're building real AI systems that reshape how US businesses grow. You'd be doing work that actually matters.
                    </p>
                </div>
                <div class="svc-grid">
                    <div class="svc-card">
                        <div class="svc-icon">🌍</div>
                        <strong class="svc-card-title">Remote-First Culture</strong>
                        <p class="svc-card-desc">Work from anywhere. Our remote-first model means geography is never a limitation — we've delivered from 3 countries.</p>
                    </div>
                    <div class="svc-card">
                        <div class="svc-icon">🤖</div>
                        <strong class="svc-card-title">AI-First Projects</strong>
                        <p class="svc-card-desc">You won't be working on legacy systems. Every project involves AI, automation, or cutting-edge digital tech.</p>
                    </div>
                    <div class="svc-card">
                        <div class="svc-icon">📈</div>
                        <strong class="svc-card-title">Fast Career Growth</strong>
                        <p class="svc-card-desc">Small team, big impact. Your work is visible, your ideas are heard, and growth is measured in months — not years.</p>
                    </div>
                    <div class="svc-card">
                        <div class="svc-icon">🎯</div>
                        <strong class="svc-card-title">Senior Mentorship</strong>
                        <p class="svc-card-desc">You'll work directly with senior engineers and marketers — not get passed to a junior team after onboarding. 
                        </p>
                    </div>
                    <div class="svc-card">
                        <div class="svc-icon">💡</div>
                        <strong class="svc-card-title">Competitive Salary</strong>
                        <p class="svc-card-desc">Market-rate pay, performance bonuses, and transparent compensation bands — no guessing games.</p>
                    </div>
                    <div class="svc-card">
                        <div class="svc-icon">🏆</div>
                        <strong class="svc-card-title">Work on US Clients</strong>
                        <p class="svc-card-desc">Real clients, real markets. You'll ship to live audiences and see direct impact on US business growth.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ══ OUR SERVICES SECTION ═════════════════════════════════════ -->
        <section class="services-section"  id="services">
            <div class="container">
                <div class="text-center svc-header">
                    <span class="svc-eyebrow">Departments</span>
                    <h3 class="svc-title">Where will you contribute?</h3>
                    <p class="wwd-desc" style="margin-top: 1rem;">
                      Three core departments, one shared mission. Find where your skills create the most impact.
                    </p> </div>
                <div class="svc-grid">
                    <div class="svc-card">
                        <div class="svc-icon">📊</div>
                        <strong class="svc-card-title">Digital Marketing</strong>
                        <p class="svc-card-desc">SEO, paid media, CRO, social media, and AI-driven campaign management for US markets.</p>
                    </div>
                    <div class="svc-card">
                        <div class="svc-icon">🧠</div>
                        <strong class="svc-card-title">Artificial Intelligence</strong>
                        <p class="svc-card-desc">ML models, NLP systems, AI automation, predictive analytics, and custom AI tools.</p>
                    </div>
                    <div class="svc-card">
                        <div class="svc-icon">💻</div>
                        <strong class="svc-card-title">Software Development</strong>
                        <p class="svc-card-desc">Full-stack, backend, mobile, SaaS, and custom software development for US clients.</p>
                    </div>
                </div>
            </div>
        </section>

       <!-- ══ Postion SECTION ══════════════════════════════════════ -->
        <section class="postion-section" id="positions">
            <div class="container">

                <!-- Header -->
                <div class="text-center wwd-header">
                    <span class="wwd-eyebrow">Open Positions</span>
                    <h5 class="wwd-title">Current Openings</h5>
                    
                </div>

                <!-- Filters -->
                <div class="job-filters text-center">
                    <button class="filter-btn active" data-filter="all">All Roles</button>
                    <button class="filter-btn" data-filter="software">Software Dev</button>
                    <button class="filter-btn" data-filter="ai">AI / ML</button>
                    <button class="filter-btn" data-filter="marketing">Marketing</button>
                </div>

                <!-- Jobs Container -->
                <div id="jobs-container" class="jobs-wrapper">
                    <p id="jobs-loading" style="text-align:center;">Loading jobs...</p>
                </div>

                <!-- No Jobs Message -->
                <div id="no-jobs" class="no-jobs" style="display:none;">
                    <h6>No jobs available at the moment</h6>
                    <p>Please check back later for new opportunities.</p>
                </div>
            
            </div>

        </section>
        
       <!-- ══ How  To Apply SECTION ══════════════════════════════════════ -->
        <section class="services-section"  id="process">
            <div class="container">
                <div class="text-center svc-header">
                    
                     <div class="text-center wwd-header">
                    <span class="wwd-eyebrow">Application Process</span>
                    <h5 class="wwd-title">How to Apply via ZenTeams</h5>
                    
                </div>

                    <p class="wwd-desc" style="margin-top: 1rem;">
                      We use ZenTeams — our own HR platform — to manage all applications. Simple, fast, transparent.
                    </p> 
                </div>

                <div class="svc-grid svc-grid-row">
                    <div class="svc-card">
                        <div class="svc-icon" style=" color:#1DC9A9; font-weight: bold; font-size: 2.4rem;">1</div>
                        <strong class="svc-card-title">Browse & Choose</strong>
                        <p class="svc-card-desc">Explore open roles above and click "Apply Now" on any position that fits your skills.</p>
                    </div>
                    <div class="svc-card">
                        <div class="svc-icon" style=" color:#1DC9A9; font-weight: bold; font-size: 2.4rem;">2</div>
                        <strong class="svc-card-title">Redirect to ZenTeams</strong>
                        <p class="svc-card-desc">You'll be taken to ZenTeams, our HR platform. Create a free account or login instantly.</p>
                    </div>
                    <div class="svc-card">
                        <div class="svc-icon" style=" color:#1DC9A9; font-weight: bold; font-size: 2.4rem;">3</div>
                        <strong class="svc-card-title">Submit Application</strong>
                        <p class="svc-card-desc">Fill your profile, upload your resume/portfolio, and answer role-specific questions.</p>
                    </div>
                     <div class="svc-card">
                        <div class="svc-icon" style=" color:#1DC9A9; font-weight: bold; font-size: 2.4rem;">4</div>
                        <strong class="svc-card-title">Track & Interview</strong>
                        <p class="svc-card-desc">Monitor your status in ZenTeams. We respond within 3–5 business days with next steps.</p>
                    </div>
                </div>
                
            </div>
        </section>

        <!-- ══ POWERED BY ZENSOL SECTION ══════════════════════════════════════ -->
        <section class="services-section" >
            <div class="container">
                <div class="text-center svc-header">
                    
                     <div class="text-center wwd-header">
                    <span class="wwd-eyebrow">POWERED BY ZENSOL</span>
                    <h5 class="wwd-title">Apply Smarter with ZenTeams Platform</h5>
                    
                </div>
                    <p class="wwd-desc" style="margin-top: 1rem;">
                      ZenTeams is Zensol Tech's own workforce management and recruitment platform. When you apply for any role, you'll be redirected to ZenTeams where your entire hiring journey is managed transparently.
                    </p> 
                </div>

                 <div class="zen-features">
    
                    <div class="zen-feature">
                        <strong>Real-time status tracking</strong>
                        <p>Know exactly where you are in the hiring pipeline at all times.</p>
                    </div>

                    <div class="zen-feature">
                        <strong>Centralized profile</strong>
                        <p>Apply to multiple Zensol roles from one unified candidate profile.</p>
                    </div>

                    <div class="zen-feature">
                        <strong>Direct communication</strong>
                        <p>Message the hiring team without email chains or delays.</p>
                    </div>

                    <div class="zen-feature">
                        <strong>Fast response</strong>
                        <p>Our team reviews applications within 3 business days via ZenTeams.</p>
                    </div>

                </div>

                <div class="text-center" style="margin-top: 2rem;">
                    <a href="https://zenteam.zensoltech.com/" class="zen-btn">Go to ZenTeams Platform</a>
                </div>
                
            </div>
        </section>
  
        <!-- ══ Our Values SECTION ══════════════════════════════════════ -->
        <section class="services-section" >
            <div class="container">
                <div class="text-center svc-header">
                    
                      <div class="text-center wwd-header">
                    <span class="wwd-eyebrow">Our Values</span>
                    <h5 class="wwd-title">What we stand for</h5>
                    
                </div>
                    <p class="wwd-desc" style="margin-top: 1rem;">
                      These aren't posters on a wall — they're how we actually operate every day.
                    </p> 
                </div>

                 <div class="svc-grid svc-grid-row">
                    <div class="svc-card">
                        <div class="svc-icon" style=" color:#1DC9A9; font-weight: bold; font-size: 2.4rem;">1</div>
                        <strong class="svc-card-title">Ownership Mindset</strong>
                        <p class="svc-card-desc">Everyone owns their outcomes. We don't pass the buck — if you ship it, you own it, improve it, and celebrate it.</p>
                    </div>
                    <div class="svc-card">
                        <div class="svc-icon" style=" color:#1DC9A9; font-weight: bold; font-size: 2.4rem;">2</div>
                        <strong class="svc-card-title">Data Over Gut</strong>
                        <p class="svc-card-desc">Decisions backed by data win. Every strategy, every campaign, every product decision starts with research.</p>
                    </div>
                    <div class="svc-card">
                        <div class="svc-icon" style=" color:#1DC9A9; font-weight: bold; font-size: 2.4rem;">3</div>
                        <strong class="svc-card-title">Speed with Quality</strong>
                        <p class="svc-card-desc">We move fast because we've done it before. Our processes are built so quality never suffers for speed.</p>
                    </div>
                     <div class="svc-card">
                        <div class="svc-icon" style=" color:#1DC9A9; font-weight: bold; font-size: 2.4rem;">4</div>
                        <strong class="svc-card-title">Radical Transparency</strong>
                        <p class="svc-card-desc">No hidden agendas. Salaries, decisions, and feedback are shared openly across the team.</p>
                    </div>
                </div>
                
            </div>
        </section>

        <!-- ══ CONTACT SECTION ══════════════════════════════════════════ -->
        <section class="contact-section">
            <div class="container">

                <!-- Header -->
                <div class="text-center contact-header">
                   
                    <div class="text-center wwd-header">
                    <span class="wwd-eyebrow">Ready to Join?</span>
                    <h5 class="wwd-title">Your next chapter starts at Zensol Tech</h5>
                    
                </div>
                    <p class="contact-desc">Browse open roles and apply directly through ZenTeams — our own hiring platform.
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

<!-- Toast -->
<div id="toast-notification" class="toast-notification"></div>

<style>
    .toast-notification {
        position: fixed;
        top: 20px;
        right: 20px;
        background: #111827;
        color: #fff;
        padding: 14px 22px;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 500;
        box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        transform: translateX(120%);
        opacity: 0;
        transition: all 0.4s ease;
        z-index: 999999;
        min-width: 280px;
        max-width: 400px;
    }

    .toast-notification.show {
        transform: translateX(0);
        opacity: 1;
    }

    .toast-success {
        background: linear-gradient(135deg, #10b981, #059669);
    }

    .toast-error {
        background: linear-gradient(135deg, #ef4444, #dc2626);
    }
</style>

@endsection
    
@push('scripts')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous">
    </script>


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




             function showToast(message, type = 'success') {

                    const toast = document.getElementById('toast-notification');
                
                    toast.innerHTML = message;
                
                    toast.className = `toast-notification show toast-${type}`;
                
                    setTimeout(() => {
                        toast.classList.remove('show');
                    }, 3000);
                }

        // for careers page

            let allJobs = [];

            // ✅ Fetch Jobs from ZenTeams API
            async function fetchJobs() {
                try {
                     let response = await fetch('https://zenteam.zensoltech.com/api/public/jobs', {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });
                    let data = await response.json();

                    if (data.success) {
                        allJobs = data.data;
                        renderJobs(allJobs);
                    }

                } catch (error) {
                    console.log("Error fetching jobs:", error);
                }
            }

            // ✅ Render Jobs
            function renderJobs(jobs) {
                document.getElementById('jobs-loading')?.remove();
                let container = document.getElementById('jobs-container');
                let noJobs = document.getElementById('no-jobs');
            
                container.innerHTML = "";

                if (jobs.length === 0) {
                    noJobs.style.display = "block";
                    return;
                } else {
                    noJobs.style.display = "none";
                }

                jobs.forEach(job => {
                    container.innerHTML += `
                        <div class="job-card">
                            <h3>${job.title}</h3>
                            <p>${job.job_type}</p>
                            <p>${job.employment_type.replace('_', ' ')}</p>
                            <p>${job.posted_date}</p>

                            <button 
                                class="apply-btn" style="border-radius: 30px; background-color: #1DC9A9; color: white; padding: 0.5rem 1.5rem; border: none; cursor: pointer;"
                                onclick="handleApplyClick(${job.id}, '${job.apply_action.endpoint}')">
                                ${job.apply_action.button_text}
                            </button>
                        </div>
                    `;
                });
            }

            // ✅ Handle Apply Click (ZenTeams Flow)
            async function handleApplyClick(jobId, endpoint) {
                try {
                    const response = await fetch(`https://zenteam.zensoltech.com${endpoint}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify({})
                    });

                    const data = await response.json();

                    if (data.success) {
                       // Professional Toast
                        showToast(data.message, 'success');
                        
                        // Redirect after delay
                        setTimeout(() => {
                            window.location.href = data.redirect_url;
                        }, 1500);
                    }

                } catch (error) {
                        console.error('Apply click failed:', error);
                    
                        showToast('Something went wrong. Please try again.', 'error');
                    }
            }

            // ✅ Filters (Updated for new API fields)
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.addEventListener('click', function () {

                    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                    this.classList.add('active');

                    let filter = this.getAttribute('data-filter');

                    if (filter === "all") {
                        renderJobs(allJobs);
                    } else {
                        let filtered = allJobs.filter(job => {
                            if (filter === "software") return job.job_type.toLowerCase().includes("software");
                            if (filter === "ai") return job.job_type.toLowerCase().includes("ai");
                            if (filter === "marketing") return job.job_type.toLowerCase().includes("marketing");
                        });

                        renderJobs(filtered);
                    }
                });
            });

            // ✅ Load Jobs on Page Load
            fetchJobs();
        </script>

@endpush
