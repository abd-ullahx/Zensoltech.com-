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
       {!! $blog->schema !!}
    @endif  

@endsection

@section('css_files')
 

    <!-- Icons -->
 
@endsection

@section('content')

        <section class="blog-hero">

            <div class="blog-hero-container">
                
                <h1>
                    {{$blog->description}}
                </h1>

                <div class="blog-meta">
                    <span>{{ $blog->created_at->format('d M Y') }}</span>
                    @if($blog->category)
                        <span>•</span>
                        <span>{{ $blog->category }}</span>
                    @endif
                </div>

            </div>

        </section>

        <section class="blog-image">

             @if($blog->image)
            <img src="{{ asset('storage/' . $blog->image) }}"
              loading="lazy" alt="{{ $blog->image_alt ?? $blog->title }}" width="1200" height="800">
            @endif

        </section>

         <section class="blog-content">

            <div class="content-container   blog-rich-content">

                
                   {!! $blog->content !!}
                

                <a href="{{ route('blogs.index') }}" class="btn btn-secondary mt-4">
                    ← Back to Blogs
                    </a>

            </div>
                  
        </section>

        <section class="related-blogs">
            <h2>Related Articles</h2>
        </section>

        <section class="quote">  

        <blockquote class="blog-quote">
           {!! $blog->related_articles !!}
        </blockquote>

        </section>
       
 
   @include('frontend.layouts.chatbot')

@endsection

