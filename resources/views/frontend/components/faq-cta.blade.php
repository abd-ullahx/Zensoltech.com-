@php
    // Determine the page key (e.g. 'home', 'digital-marketing')
    $pageKey = $page ?? request()->route()?->getName() ?? request()->path();
    if ($pageKey === '/' || $pageKey === '') {
        $pageKey = 'home';
    }

    // If $faqs is already a Laravel Collection (fetched by a controller), we use it.
    // Otherwise, check if we have dynamic FAQs in the database for this page.
    if (!($faqs instanceof \Illuminate\Support\Collection)) {
        $dynamicFaqs = \Illuminate\Support\Facades\Cache::remember('faqs_' . $pageKey, 86400, function () use ($pageKey) {
            return \App\Models\Faq::where('page', $pageKey)->orderBy('sort_order')->get();
        });

        if ($dynamicFaqs && $dynamicFaqs->isNotEmpty()) {
            $faqs = $dynamicFaqs;
        }
    }

    // Retrieve FAQ schema config for this page
    $schemaConfig = \Illuminate\Support\Facades\Cache::remember('faq_schema_' . $pageKey, 86400, function () use ($pageKey) {
        return \App\Models\FaqSchema::where('page', $pageKey)->first();
    });

    $faqSchemaJson = null;
    $isEnabled = $schemaConfig ? $schemaConfig->is_enabled : true;

    if ($isEnabled) {
        if ($schemaConfig && !empty($schemaConfig->custom_schema)) {
            $customSchema = $schemaConfig->custom_schema;
            if (stripos($customSchema, '<script') !== false) {
                $faqSchemaJson = $customSchema;
            } else {
                $faqSchemaJson = '<script type="application/ld+json">' . "\n" . $customSchema . "\n" . '</script>';
            }
        } elseif (isset($faqs) && count($faqs) > 0) {
            // Auto-generate FAQPage schema JSON-LD ensuring 100% relevance to the rendered content
            $questions = [];
            foreach ($faqs as $faq) {
                $q = is_object($faq) ? ($faq->question ?? '') : ($faq['question'] ?? '');
                $a = is_object($faq) ? ($faq->answer ?? '') : ($faq['answer'] ?? '');
                
                // Clean prefixes Q: and A: to match frontend styling exactly
                $qClean = preg_replace('/^Q:\s*/i', '', $q);
                $aClean = preg_replace('/^(<p[^>]*>)?\s*A:\s*/i', '$1', $a);
                $aCleanText = trim(strip_tags($aClean));
                
                if (!empty($qClean) && !empty($aCleanText)) {
                    $questions[] = [
                        '@type' => 'Question',
                        'name' => trim($qClean),
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => $aCleanText
                        ]
                    ];
                }
            }
            if (count($questions) > 0) {
                $faqSchemaJsonBlock = json_encode([
                    '@context' => 'https://schema.org',
                    '@type' => 'FAQPage',
                    'mainEntity' => $questions
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
                
                $faqSchemaJson = '<script type="application/ld+json">' . "\n" . $faqSchemaJsonBlock . "\n" . '</script>';
            }
        }
    }

    $eyebrow = $eyebrow ?? 'Support Center';
    $title = $title ?? 'Frequently Asked <span>Questions</span>';
    $subtitle = $subtitle ?? 'Everything you need to know about working with ZENSOL Tech.';
    
    // Categorize FAQs if not already categorized
    $finalFaqs = [];
    foreach ($faqs as $faq) {
        $q = is_object($faq) ? ($faq->question ?? '') : ($faq['question'] ?? '');
        $a = is_object($faq) ? ($faq->answer ?? '') : ($faq['answer'] ?? '');
        $cat = is_object($faq) ? ($faq->category ?? 'services') : ($faq['category'] ?? 'services');
        if (empty($cat)) {
            $cat = 'services';
        }
        
        // Auto-clean Q: and A: prefixes if present
        $qClean = preg_replace('/^Q:\s*/i', '', $q);
        $aClean = preg_replace('/^(<p[^>]*>)?\s*A:\s*/i', '$1', $a);
        
        $finalFaqs[] = [
            'question' => $qClean,
            'answer' => $aClean,
            'category' => $cat
        ];
    }
    
    // Default stats
    $stats = $stats ?? [
        ['num' => '6', 'label' => 'Core Services'],
        ['num' => '50+', 'label' => 'Expert Team'],
        ['num' => '98%', 'label' => 'Client Retention']
    ];

    // Default CTA buttons
    $cta_buttons = $cta_buttons ?? [
        [
            'text' => 'Contact Us',
            'link' => route('contact'),
            'type' => 'primary'
        ]
    ];
@endphp

<section class="faq-section">
   

    <div class="faq-container">
        <!-- Header -->
        <div class="faq-header" data-aos="fade-up">
            <span class="faq-eyebrow">{{ $eyebrow }}</span>
            <h2 class="faq-title">{!! $title !!}</h2>
            @if($subtitle)
                <p class="faq-subtitle">{{ $subtitle }}</p>
            @endif
        </div>

        <!-- Category Tabs -->
        <div class="faq-tabs-wrapper" data-aos="fade-up" data-aos-delay="100">
            <div class="faq-tabs" id="faq-tabs-container">
                <div class="faq-tab-slider" id="faq-tab-slider"></div>
                <button class="faq-tab is-active" data-category="all">All Questions</button>
                <button class="faq-tab" data-category="services">Services</button>
                <button class="faq-tab" data-category="process">Process</button>
                <button class="faq-tab" data-category="pricing">Pricing</button>
            </div>
        </div>

        <!-- FAQ List -->
        <div class="faq-list" data-aos="fade-up" data-aos-delay="200">
            @foreach($finalFaqs as $index => $faq)
                <div class="faq-item" data-category="{{ $faq['category'] }}">
                    <button class="faq-question" aria-expanded="false">
                        <span class="faq-question-text">
                            <span class="faq-number">{{ sprintf("%02d", $index + 1) }}</span>
                            {{ $faq['question'] }}
                        </span>
                        <span class="faq-icon-wrap">
                            <svg viewBox="0 0 24 24" fill="none" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg>
                        </span>
                    </button>
                    <div class="faq-answer">
                        <div class="faq-answer-inner">
                            {!! $faq['answer'] !!}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="faq-cta">
    <div class="faq-cta-layout">
        <div class="faq-cta-content">

            <div class="faq-cta-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                </svg>
            </div>

            <p class="faq-cta-text">Still have questions?</p>
            <p class="faq-cta-sub">Our team is here to help you find the right solution for your business.</p>

            <div class="faq-cta-buttons">
                {{-- Primary Button --}}
                <a href="/contact" class="faq-cta-btn faq-cta-btn-primary">
                    Contact Sales
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>
                </a>
                {{-- Secondary Button --}}
                <a href="tel: +1 208-804-6204" class="faq-cta-btn faq-cta-btn-secondary">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.58 3.43 2 2 0 0 1 3.55 1h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L7.91 8.6a16 16 0 0 0 6.29 6.29l.91-.91a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                    </svg>
                    Call Us Now
                </a>
            </div>

        </div>
    </div>
</div>

    </div>
</section>

@once
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Accordion Logic
    const faqItems = document.querySelectorAll('.faq-section .faq-item');
    faqItems.forEach(item => {
        const question = item.querySelector('.faq-question');
        question.addEventListener('click', () => {
            const isOpen = item.classList.contains('is-open');

            // Close all other items
            faqItems.forEach(otherItem => {
                if (otherItem !== item) {
                    otherItem.classList.remove('is-open');
                    otherItem.querySelector('.faq-question').setAttribute('aria-expanded', 'false');
                }
            });

            // Toggle current item
            if (isOpen) {
                item.classList.remove('is-open');
                question.setAttribute('aria-expanded', 'false');
            } else {
                item.classList.add('is-open');
                question.setAttribute('aria-expanded', 'true');
            }
        });
    });

    // Category Tabs Logic
    const tabsContainer = document.getElementById('faq-tabs-container');
    const slider = document.getElementById('faq-tab-slider');
    
    if (tabsContainer && slider) {
        const tabs = tabsContainer.querySelectorAll('.faq-tab');
        const items = document.querySelectorAll('.faq-section .faq-item');

        function updateSlider(activeTab, isInitial = false) {
            slider.style.left = activeTab.offsetLeft + 'px';
            slider.style.width = activeTab.offsetWidth + 'px';
            
            // Scroll only the FAQ tabs container horizontally to keep the active tab centered
            const containerWidth = tabsContainer.clientWidth;
            const tabWidth = activeTab.clientWidth;
            const tabLeft = activeTab.offsetLeft;
            tabsContainer.scrollTo({
                left: tabLeft - (containerWidth / 2) + (tabWidth / 2),
                behavior: isInitial ? 'auto' : 'smooth'
            });
        }

        // Initial setup
        const initialActive = tabsContainer.querySelector('.faq-tab.is-active');
        if (initialActive) {
            // Wait for render/fonts
            setTimeout(() => updateSlider(initialActive, true), 150);
        }

        // Window resize adjustment
        window.addEventListener('resize', () => {
            const currentActive = tabsContainer.querySelector('.faq-tab.is-active');
            if (currentActive) updateSlider(currentActive, true);
        });

        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                const category = tab.dataset.category;

                // Update active tab
                tabs.forEach(t => t.classList.remove('is-active'));
                tab.classList.add('is-active');
                updateSlider(tab, false);

                // Filter items with transition
                items.forEach(item => {
                    const itemCategory = item.dataset.category;
                    if (category === 'all' || itemCategory === category) {
                        item.style.display = 'block';
                        setTimeout(() => {
                            item.style.opacity = '1';
                            item.style.transform = 'translateY(0)';
                        }, 50);
                    } else {
                        item.style.opacity = '0';
                        item.style.transform = 'translateY(10px)';
                        setTimeout(() => {
                            item.style.display = 'none';
                        }, 300);
                    }
                });
            });
        });
    }
});
</script>
@endpush
@endonce

@if(!empty($faqSchemaJson))
    @push('scripts')
        {!! $faqSchemaJson !!}
    @endpush
@endif
