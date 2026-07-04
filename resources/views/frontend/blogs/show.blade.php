@php
    $dbFaqs = \App\Models\Faq::where('page', 'blog/' . $blog->slug)->orderBy('sort_order')->get()->toArray();
    $blogFaqs = is_array($blog->faqs) ? $blog->faqs : [];
    
    // Normalize keys to support both objects/arrays
    $allFaqs = [];
    foreach ($blogFaqs as $faq) {
        $allFaqs[] = [
            'question' => $faq['question'] ?? '',
            'answer' => $faq['answer'] ?? ''
        ];
    }
    foreach ($dbFaqs as $faq) {
        // Prevent exact duplicates if any
        $q = $faq['question'] ?? '';
        $a = $faq['answer'] ?? '';
        
        $exists = false;
        foreach ($allFaqs as $existing) {
            if ($existing['question'] === $q) {
                $exists = true;
                break;
            }
        }
        if (!$exists) {
            $allFaqs[] = [
                'question' => $q,
                'answer' => $a
            ];
        }
    }
@endphp
@extends('frontend.layouts.app')

@section('page_vite')
    @vite(['resources/css/pages/single-blog.css'])
@endsection

@section('title')
    {{ $blog->meta_title ?? $blog->title ?? config('app.name') }}
    
@endsection

@section('meta')

    @if($blog->meta_description)
        <meta name="description" content="{{ $blog->meta_description }}">
    @endif

    @if($blog->meta_keywords)
        <meta name="keywords" content="{{ $blog->meta_keywords }}">
    @endif

    @if($blog->schema)
        @if(stripos($blog->schema, '<script') !== false)
            {!! $blog->schema !!}
        @else
            <script type="application/ld+json">
                {!! $blog->schema !!}
            </script>
        @endif
    @endif  

    {{-- FAQ Schema: Unified logic --}}
    @if(!empty($allFaqs) && ($blog->faq_schema_enabled ?? true))
        @if(!empty($blog->faq_custom_schema))
            {{-- Custom override --}}
            @if(stripos($blog->faq_custom_schema, '<script') !== false)
                {!! $blog->faq_custom_schema !!}
            @else
                <script type="application/ld+json">
                    {!! $blog->faq_custom_schema !!}
                </script>
            @endif
        @else
            {{-- Auto-generated FAQ schema --}}
            @php
                $faqSchema = [
                    '@context' => 'https://schema.org',
                    '@type' => 'FAQPage',
                    'mainEntity' => []
                ];
                foreach($allFaqs as $faq) {
                    $qClean = preg_replace('/^Q:\s*/i', '', $faq['question']);
                    $aClean = preg_replace('/^(<p[^>]*>)?\s*A:\s*/i', '$1', $faq['answer']);
                    $aCleanText = trim(strip_tags($aClean));
                    
                    if (!empty($qClean) && !empty($aCleanText)) {
                        $faqSchema['mainEntity'][] = [
                            '@type' => 'Question',
                            'name' => $qClean,
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => $aCleanText
                            ]
                        ];
                    }
                }
            @endphp
            @if(count($faqSchema['mainEntity']) > 0)
                <script type="application/ld+json">
                    {!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
                </script>
            @endif
        @endif
    @endif

@endsection

@section('css_files')
 

    <!-- Icons -->
 
@endsection

@section('content')

@php
    $catSlug = Str::slug($blog->category ?? 'general');
    $icon = '';
    if ($catSlug === 'artificial-intelligence') {
        $icon = '<svg class="cat-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2a10 10 0 0 0-7.54 16.59c.23.29.35.67.35 1.05v1.82c0 .8.64 1.44 1.44 1.44h11.5c.8 0 1.44-.64 1.44-1.44v-1.82c0-.38.12-.76.35-1.05A10 10 0 0 0 12 2z"/><path d="M8 10h8"/><path d="M8 14h8"/><path d="M12 2v4"/><path d="M12 18v4"/><path d="M4 12h4"/><path d="M16 12h4"/></svg>';
    } elseif ($catSlug === 'digital-marketing') {
        $icon = '<svg class="cat-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M23 7a2 2 0 0 0-2.45-1.45L11 8.7V3c0-1.1-.9-2-2-2H3a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h6c1.1 0 2-.9 2-2v-3.7l9.55 3.15A2 2 0 0 0 23 15V7z"/><path d="M6 6v6"/></svg>';
    } else {
        $icon = '<svg class="cat-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/><line x1="12" y1="2" x2="12" y2="22"/></svg>';
    }
@endphp

<div class="blog-theme-wrapper blog-theme-{{ $catSlug }}">

    {{-- ═══════ SPLIT HERO ═══════ --}}
    <section class="blog-hero-split">
        <div class="blog-hero-grid">
            <div class="blog-hero-text">
                <span class="blog-cat-badge badge-{{ $catSlug }}">
                    {!! $icon !!}
                    {{ $blog->category }}
                </span>
                <h1>{{ $blog->title }}</h1>
                @if($blog->description)
                    <p class="blog-hero-subtitle">{{ $blog->description }}</p>
                @endif
                <div class="blog-meta">
                    <span>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        {{ $blog->created_at->format('d M Y') }}
                    </span>
                    <span>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        {{ ceil(str_word_count(strip_tags($blog->content)) / 200) }} min read
                    </span>
                </div>
            </div>
            <div class="blog-hero-image">
                @if($blog->image)
                    <img src="{{ asset('storage/' . $blog->image) }}"
                      loading="lazy" alt="{{ $blog->image_alt ?? $blog->title }}" width="700" height="450">
                @endif
            </div>
        </div>
    </section>

    {{-- ═══════ CONTENT + TOC LAYOUT ═══════ --}}
    <section class="blog-body">
        <div class="blog-body-grid">

            {{-- Sticky TOC Sidebar --}}
            <aside class="blog-toc-sidebar" id="blog-toc-sidebar">
                <div class="blog-toc-sticky">
                    <h4 class="blog-toc-title">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="15" y2="12"/><line x1="3" y1="18" x2="18" y2="18"/></svg>
                        Table of Contents
                    </h4>
                    <nav id="blog-toc-nav">
                        {{-- TOC items will be generated by JS --}}
                    </nav>
                </div>
            </aside>

            {{-- Main Content --}}
            <article class="blog-main-content blog-rich-content" id="blog-article">
                {!! $blog->content !!}

            </article>

        </div>
    </section>

    {{-- ═══════ FAQ SECTION ═══════ --}}
    @if(!empty($allFaqs))
        <section class="blog-faqs-section">
            <div class="blog-faqs-wrap" id="section-faqs">
                <h2>Frequently Asked Questions</h2>
                <div class="faq-list">
                    @foreach($allFaqs as $index => $faq)
                        @php
                            $qClean = preg_replace('/^Q:\s*/i', '', $faq['question']);
                            $aClean = preg_replace('/^(<p[^>]*>)?\s*A:\s*/i', '$1', $faq['answer']);
                        @endphp
                        <div class="faq-item">
                            <button class="faq-question" aria-expanded="false">
                                <span class="faq-question-text">
                                    <span class="faq-number">{{ sprintf("%02d", $index + 1) }}</span>
                                    {{ $qClean }}
                                </span>
                                <span class="faq-icon-wrap">
                                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="6 9 12 15 18 9"></polyline>
                                    </svg>
                                </span>
                            </button>
                            <div class="faq-answer">
                                <div class="faq-answer-inner">
                                    {!! $aClean !!}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ═══════ CTA SECTION ═══════ --}}
    <section class="faq-section" style="padding-top: 0; padding-bottom: 60px;">
        <div class="faq-container">
            <div class="faq-cta" style="margin-top: 0; border: 1px solid rgba(255, 255, 255, 0.08); background: rgba(8, 19, 36, 0.4); backdrop-filter: blur(10px); border-radius: 20px;">
                <div class="faq-cta-layout">
                    <div class="faq-cta-content">
                        <div class="faq-cta-icon" style="background: rgba(29, 201, 169, 0.1); border-color: rgba(29, 201, 169, 0.2);">
                            <svg viewBox="0 0 24 24" fill="none" stroke="#1DC9A9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                            </svg>
                        </div>
                        <p class="faq-cta-text" style="color: #ffffff;">Still have questions?</p>
                        <p class="faq-cta-sub" style="color: #94a3b8;">Our team is here to help you find the right solution for your business.</p>
                        <div class="faq-cta-buttons">
                            <a href="/contact" class="faq-cta-btn faq-cta-btn-primary" style="background: linear-gradient(135deg, #1DC9A9 0%, #17a88d 100%); color: #040814 !important; font-weight: 700;">
                                Contact Sales
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                    <polyline points="12 5 19 12 12 19"></polyline>
                                </svg>
                            </a>
                            <a href="tel:+12088046204" class="faq-cta-btn faq-cta-btn-secondary" style="border: 1px solid rgba(255, 255, 255, 0.15); background: rgba(255, 255, 255, 0.03); color: #ffffff !important;">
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

    {{-- ═══════ RELATED ARTICLES ═══════ --}}
    @if($blog->related_articles)
    <section class="related-blogs">
        <h2>Related Articles</h2>
    </section>

    <section class="quote">  
        <blockquote class="blog-quote">
           {!! $blog->related_articles !!}
        </blockquote>
    </section>
    @endif

    {{-- ═══════ BACK BUTTON ═══════ --}}
    <div class="blog-back-wrap">
        <a href="{{ route('blogs.index') }}" class="btn btn-secondary">
            ← Back to Blogs
        </a>
    </div>

</div>

{{-- ═══════ SCRIPTS ═══════ --}}
<script>
document.addEventListener('DOMContentLoaded', function() {

    const article = document.getElementById('blog-article');
    const tocNav = document.getElementById('blog-toc-nav');
    
    let headings = [];
    if (article) {
        headings = Array.from(article.querySelectorAll('h2, h3'));
    }
    const faqHeading = document.querySelector('.blog-faqs-wrap h2');
    if (faqHeading) {
        headings.push(faqHeading);
    }

    if (headings.length > 0 && tocNav) {
        const tocList = document.createElement('ul');
        tocList.className = 'blog-toc-list';

        headings.forEach((heading, index) => {
            const id = 'section-' + index;
            heading.id = id;

            const li = document.createElement('li');
            li.className = heading.tagName === 'H3' ? 'toc-sub' : '';
            const a = document.createElement('a');
            a.href = '#' + id;
            a.textContent = heading.textContent;
            a.className = 'toc-link';
            a.addEventListener('click', function(e) {
                e.preventDefault();
                heading.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
            li.appendChild(a);
            tocList.appendChild(li);
        });

        tocNav.appendChild(tocList);

        // ── Active state on scroll ──
        const tocLinks = tocNav.querySelectorAll('.toc-link');
        const observerOptions = {
            rootMargin: '-80px 0px -60% 0px',
            threshold: 0
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    tocLinks.forEach(link => link.classList.remove('is-active'));
                    const activeLink = tocNav.querySelector(`a[href="#${entry.target.id}"]`);
                    if (activeLink) activeLink.classList.add('is-active');
                }
            });
        }, observerOptions);

        headings.forEach(heading => observer.observe(heading));
    } else {
        // Hide TOC if no headings
        const sidebar = document.getElementById('blog-toc-sidebar');
        if (sidebar) sidebar.style.display = 'none';
    }

    // ── FAQ Accordion ──
    const faqItems = document.querySelectorAll('.faq-list .faq-item');
    faqItems.forEach(item => {
        const question = item.querySelector('.faq-question');
        if (!question) return;
        question.addEventListener('click', () => {
            const isOpen = item.classList.contains('is-open');

            // Close others
            faqItems.forEach(otherItem => {
                if (otherItem !== item) {
                    otherItem.classList.remove('is-open');
                    otherItem.querySelector('.faq-question').setAttribute('aria-expanded', 'false');
                }
            });

            // Toggle current
            if (isOpen) {
                item.classList.remove('is-open');
                question.setAttribute('aria-expanded', 'false');
            } else {
                item.classList.add('is-open');
                question.setAttribute('aria-expanded', 'true');
            }
        });
    });
});
</script>
       
 
   @include('frontend.layouts.chatbot')

@endsection
