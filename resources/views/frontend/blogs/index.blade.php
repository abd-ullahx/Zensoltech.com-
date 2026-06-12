@extends('frontend.layouts.app')

@section('page_vite')
    @vite(['resources/css/pages/blog.css'])
@endsection

@section('css_files')


    <!-- Icons -->
   
@endsection


@section('content')

<!-- 🔥 PROGRESS BAR -->
    <div id="progressBar"></div>

    <!--=============== MAIN ===============-->

        <!-- ================= HERO SECTION ================= -->
        <section class="blog-hero text-white text-center">
            <div class="container-fluid hero-container">
                <h1 class="display-5 fw-bold">
                    @if(isset($dbCategory))
                        {{ $dbCategory }} Insights
                    @else
                        Insights from the Journey of Designing, Engineering, and Scaling AI Systems for Real Businesses
                    @endif
                </h1>
                <p class="lead mt-3">
                    @if(isset($dbCategory))
                        Expert articles covering our latest work, solutions, and strategies in {{ $dbCategory }}.
                    @else
                        Expert articles covering AI development, real-world use cases, and emerging technologies.
                    @endif
                </p>

            </div>
        </section>

        <section class="blog-section">
            <div class="blog-container">
                <div class="blog-grid">
            
                   
                    @foreach($blogs as $blog)
                        <article class="blog-card">
                            
                            @if($blog->image)
                                <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->image_alt ?? $blog->title }}" loading="lazy" >
                            @endif

                            @if($blog->category)
                                <div class="category-tag-wrapper" style="margin-top: 15px; margin-bottom: 5px;">
                                    <span class="badge" style="background-color: #0d6efd; color: white; font-size: 0.8rem; padding: 5px 10px; border-radius: 4px;">{{ $blog->category }}</span>
                                </div>
                            @endif

                            <span class="custom-h2">{{ $blog->title }}</span><br>

                            
                            
                            <p>{{ \Illuminate\Support\Str::limit(strip_tags($blog->content), 120) }}</p>

                            <a href="{{ route('blogs.show', $blog->slug) }}"
                                        class="btn btn-primary btn-sm">
                                            Read More →
                            </a>
                        </article>    
                    @endforeach
                    
                </div>

                    <div class="pagination-wrapper mt-4" >
                        
                        {{ $blogs->appends(request()->query())->links('pagination::bootstrap-5') }}
                    </div>
            </div>
        </section>

    <!-- ================= Newletter SECTION ================= -->
        <section class="newsletter">

            <div class="newsletter-container">

                <h2>Stay Updated with AI Insights</h2>

                <p>
                    Get the latest articles on AI development, automation, and modern software engineering delivered to
                    your inbox.
                </p>

                <form id="newsletterForm" class="newsletter-form" method="POST" action="{{ route('subscribe.store') }}">
                      @csrf                                                             
                    <input type="email" name="email" placeholder="Enter your email">

                    <button type="submit">Subscribe</button>

                </form>

                    @if(session('success'))
                        <div class="alert-box" id="success-alert">
                            {{ session('success') }}
                        </div>
                    @endif
    
                    @if(session('error'))
                    <div class="alert-box" style="background:red; color:white;" id="success-alert">
                        {{ session('error') }}
                    </div>
                    @endif
            </div>

        </section>


   @include('frontend.layouts.chatbot')

@endsection


@push('scripts')

  

    <!-- 🔥 JS -->
    <script>

        window.addEventListener("scroll", () => {
            const scrollTop = document.documentElement.scrollTop;
            const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
            document.getElementById("progressBar").style.width = (scrollTop / height) * 100 + "%";
        });


         // Auto dismiss after 3 seconds
        setTimeout(() => {
            const alert = document.getElementById('success-alert');
            if (alert) {
                // Bootstrap 5 alert dispose
                const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
                bsAlert.close();
            }
        }, 3000);
       

    </script>

@endpush