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
    @if(!empty($blog->faqs) && ($blog->faq_schema_enabled ?? true))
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
                foreach($blog->faqs as $faq) {
                    $faqSchema['mainEntity'][] = [
                        '@type' => 'Question',
                        'name' => $faq['question'],
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => strip_tags($faq['answer'])
                        ]
                    ];
                }
            @endphp
            <script type="application/ld+json">
                {!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
            </script>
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

                {{-- ═══════ FAQ SECTION ═══════ --}}
                @if(!empty($blog->faqs))
                    <div class="blog-faqs-wrap mt-5" id="section-faqs">
                        <h2>Frequently Asked Questions</h2>
                        <div class="faq-list">
                            @foreach($blog->faqs as $index => $faq)
                                <div class="faq-item">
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
                                            <p>{!! nl2br(e($faq['answer'])) !!}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </article>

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

    // ── TOC Generation ──
    const article = document.getElementById('blog-article');
    const tocNav = document.getElementById('blog-toc-nav');
    const headings = article.querySelectorAll('h2, h3');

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
