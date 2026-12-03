<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $seoTitle = $title ?? ($profile?->meta_title ?: 'Hari Singh Thagunna | Junior Full-Stack Web Developer');
        $seoDescription = $description ?? ($profile?->meta_description ?: 'Personal portfolio of Hari Singh Thagunna, a Junior Full-Stack Web Developer specializing in PHP, Laravel, MySQL, JavaScript, and responsive web applications.');
        $seoCanonical = $canonical ?? url()->current();
        $seoOgType = $ogType ?? 'website';
        $ogImage = $ogImage ?? ($profile?->profile_image_url ?: asset('images/profile-avatar.svg'));
    @endphp

    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDescription }}">
    @if(!empty($keywords))
        <meta name="keywords" content="{{ $keywords }}">
    @endif
    <meta name="author" content="{{ $profile?->full_name ?? 'Hari Singh Thagunna' }}">
    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#070817">
    <link rel="canonical" href="{{ $seoCanonical }}">

    <!-- Favicons & App Manifest -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <link rel="alternate" type="application/rss+xml" title="{{ $profile?->full_name ?? 'Hari Singh Thagunna' }} Blog RSS" href="{{ route('blog.feed') }}">

    <!-- Open Graph / Social Meta -->
    <meta property="og:type" content="{{ $seoOgType }}">
    <meta property="og:site_name" content="{{ $profile?->full_name ?? 'Hari Singh Thagunna' }}">
    <meta property="og:url" content="{{ $seoCanonical }}">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    <meta property="og:image" content="{{ $ogImage }}">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDescription }}">
    <meta name="twitter:image" content="{{ $ogImage }}">

    @stack('meta')

    <!-- Fonts: Poppins, Inter & JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Structured Data (JSON-LD) -->
    @if(!empty($profile))
        @php
            $jsonLd = [
                '@context' => 'https://schema.org',
                '@type' => 'Person',
                'name' => $profile->full_name,
                'jobTitle' => 'Junior Full-Stack Web Developer',
                'url' => url('/'),
                'email' => 'mailto:' . $profile->email,
                'telephone' => $profile->phone,
                'address' => [
                    '@type' => 'PostalAddress',
                    'addressLocality' => $profile->location,
                    'addressCountry' => 'NP',
                ],
                'sameAs' => isset($socialLinks) ? $socialLinks->pluck('url')->values()->all() : [],
            ];
        @endphp
        <script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endif

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased selection:bg-[#8657F5]/40 selection:text-white">
    <div class="portfolio-backdrop" aria-hidden="true"></div>
    <div class="portfolio-grid-overlay" aria-hidden="true"></div>

    <a href="#main-content" class="skip-link visually-hidden">Skip to main content</a>

    <x-navbar :profile="$profile ?? null" />

    <main id="main-content" tabindex="-1">
        {{ $slot }}
    </main>

    <x-footer :profile="$profile ?? null" :social-links="$socialLinks ?? collect()" />

    <button
        type="button"
        id="scroll-top-btn"
        class="scroll-top-btn"
        aria-label="Scroll back to top"
    >
        <i data-lucide="arrow-up" class="h-5 w-5" aria-hidden="true"></i>
    </button>
</body>
</html>
