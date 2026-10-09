@props(['title' => null, 'metaDescription' => null])

@php
    $siteTitle = $title ? $title.' | کافه صاحبقرانیه' : 'کافه صاحبقرانیه';
    $siteDescription = $metaDescription ?? 'منوی دیجیتال کافه صاحبقرانیه — نوشیدنی‌های گرم، نوشیدنی‌های سرد و قلیان';
    $socialImage = asset('images/saheb-gharanieh-social.jpg');
@endphp

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#1A1A1A">
    <meta name="description" content="{{ $siteDescription }}">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="fa_IR">
    <meta property="og:site_name" content="کافه صاحبقرانیه">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ $siteTitle }}">
    <meta property="og:description" content="{{ $siteDescription }}">
    <meta property="og:image" content="{{ $socialImage }}">
    <meta property="og:image:secure_url" content="{{ $socialImage }}">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="لوگوی کافه صاحبقرانیه">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $siteTitle }}">
    <meta name="twitter:description" content="{{ $siteDescription }}">
    <meta name="twitter:image" content="{{ $socialImage }}">

    <title>{{ $siteTitle }}</title>

    {{-- Theme before first paint: dark unless the visitor chose light. Inline on
         purpose — the bundle is deferred, which would flash the wrong palette. --}}
    <script>
        (function () {
            var theme = 'light';
            try {
                if (localStorage.getItem('sg-theme') === 'dark') theme = 'dark';
            } catch (e) { /* private mode: stay on the house theme */ }

            document.documentElement.dataset.theme = theme;
            document.querySelector('meta[name="theme-color"]')
                ?.setAttribute('content', theme === 'light' ? '#F2F2F2' : '#1A1A1A');
        })();
    </script>

    <link rel="preload" href="{{ asset('fonts/vazirmatn-arabic-wght-normal.woff2') }}" as="font" type="font/woff2"
          crossorigin>
    <link rel="icon" href="{{ asset('favicon.svg?v=20261009') }}" type="image/svg+xml" sizes="any">
    <link rel="icon" href="{{ asset('favicon-32x32.png?v=20261009') }}" type="image/png" sizes="32x32">
    <link rel="shortcut icon" href="{{ asset('favicon.ico?v=20261009') }}" type="image/x-icon">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png?v=20261009') }}" sizes="180x180">
    <link rel="canonical" href="{{ url()->current() }}">

    @vite([
         'resources/css/app.css',
        'resources/js/app.js',
    ])
</head>
<body class="min-h-dvh antialiased">
    {{-- Loading veil: the mark inside spinning accent rings, lifted on window load. --}}
    <div class="preloader" id="preloader" role="status" aria-live="polite">
        <div class="flex flex-col items-center gap-3">
            <div class="preloader-ring">
                <x-logo class="w-14" label="" />
            </div>
            <p class="text-sm font-bold text-ink">کافه صاحبقرانیه</p>
            <p class="latin text-[0.5625rem] tracking-[0.3em] text-latin">Saheb Gharaniyeh</p>
            <p class="preloader-dots mt-1" aria-label="در حال بارگذاری">
                <span></span><span></span><span></span>
            </p>
        </div>
    </div>

    {{ $slot }}

    <x-site-footer />

    <x-theme-toggle />

    <button type="button" class="to-top" id="to-top" aria-label="بازگشت به بالا">
        <x-icon.chevron dir="up" class="h-5 w-5" />
    </button>
</body>
</html>
