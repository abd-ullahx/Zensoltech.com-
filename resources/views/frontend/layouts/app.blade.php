<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="icon" type="image/x-icon" href="{{ asset('images/zensol-icon.webp') }}">


    @php
    $title = $seoMetaTag;
    @endphp

    <title>
        @yield('title', $title->meta_title ?? config('app.name'))
    </title>

    <meta name="title" content="@yield('title', $title->meta_title ?? config('app.name'))">

    @if($title && !View::hasSection('meta'))

    @if($title->meta_description)
    <meta name="description" content="{{ $title->meta_description }}">
    @endif
    <meta name="google-site-verification" content="B6VQWqOhn8_WcL1GAXHLJEDphA047vAcYvi1F6rtUTs"/>
    @if($title->meta_keywords)
    <meta name="keywords" content="{{ $title->meta_keywords }}">
    @endif

    @if($title->schema)
    {!! $title->schema !!}
    @endif

    @endif

    @yield('meta')

    <link rel="canonical" href="{{ url()->current() }}">

    <meta property="og:image" content="https://zensoltech.com/images/zensol-icon.webp" />
    <meta property="og:image:type" content="image/webp" />
    <meta property="og:image:width =60px" content="1200" />
    <meta property="og:image:height =30px" content="630" />

    <link rel="preconnect" href="https://cdnjs.cloudflare.com">
    <link rel="preconnect" href="https://cdn.jsdelivr.net">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css" crossorigin="anonymous">
 

    @vite([  'resources/js/app.js'])
    @yield('page_vite')
    @yield('css_files')
    @stack('styles')

</head>

<body class="@yield('body_class')">

    <!-- HEADER -->
    @include('frontend.layouts.header')

    <!-- MAIN CONTENT -->
    <main id="main">
        @yield('content')
    </main>

    <!-- FOOTER -->
    @include('frontend.layouts.footer')

    @stack('scripts')

</body>

</html>