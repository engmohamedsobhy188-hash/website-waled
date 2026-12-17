<!doctype html>
<html lang="ar-SA" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>
    <meta name="description" content="@yield('description')">
    <link rel="canonical" href="@yield('canonical')">
    <meta name="theme-color" content="#f7faff">
    <meta property="og:type" content="website">
    <meta property="og:url" content="@yield('canonical')">
    <meta property="og:locale" content="ar_SA">
    <meta property="og:title" content="@yield('title')">
    <meta property="og:description" content="@yield('description')">
    <meta property="og:image" content="https://broz.com.sa/images/villa-1050.webp">
    <link rel="icon" href="/images/broz.png">
    @unless(Vite::isRunningHot())
        <link rel="preload" as="font" type="font/woff2" crossorigin href="{{ Vite::asset('node_modules/@fontsource-variable/alexandria/files/alexandria-arabic-wght-normal.woff2') }}">
    @endunless
    @yield('metadata')
    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/home.jsx'])
</head>
<body id="home">
<a class="skip" href="#main">انتقل إلى المحتوى</a>
<div class="intro">
    <header class="wrap">
        @include('brand')
        <nav aria-label="التنقل الرئيسي" id="nav">
            <a href="/" @if(request()->routeIs('home')) aria-current="page" @endif>الرئيسية</a>
            <a href="/search" @if(request()->routeIs('search')) aria-current="page" @endif>البحث عن عقارك</a>
        </nav>
        <a class="contact-button" href="#contact"><x-icon name="phone"/> تواصل معنا</a>
        <button id="menu" type="button" aria-label="القائمة" aria-expanded="false" aria-controls="nav"><x-icon name="menu"/></button>
    </header>
    @yield('intro')
</div>
@yield('content')
<footer id="contact">
    <div class="wrap">
        @include('brand', ['animateOnScroll' => request()->routeIs('home')])
        <div @if(request()->routeIs('home')) data-scroll-motion="right" @endif><h2>تواصل معنا</h2><a href="tel:{{ $phone }}" dir="ltr">+966 56 673 6346</a><a href="mailto:{{ $email }}">{{ $email }}</a></div>
        <a class="action" href="{{ $whatsapp }}" @if(request()->routeIs('home')) data-scroll-motion="left" @endif>راسلنا عبر واتساب <x-icon name="arrow"/></a>
        <div class="bottom"><span @if(request()->routeIs('home')) data-scroll-motion="right" @endif>© {{ date('Y') }} بروز العصرية</span><a href="#home" @if(request()->routeIs('home')) data-scroll-motion="left" @endif>العودة إلى الأعلى ↑</a></div>
    </div>
</footer>
<script id="project-data" type="application/json">{!! json_encode($projects, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
</body>
</html>
