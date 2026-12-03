@props(['profile' => null])

@php
    $brandName = $profile?->brand_name ?: 'Hari';
    $isHome = request()->routeIs('home');
    $prefix = $isHome ? '' : route('home');
@endphp

<header class="site-header">
    <div class="header-inner mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <a
            href="{{ $prefix }}#home"
            class="site-logo inline-flex items-center gap-2.5 text-xl font-bold tracking-tight text-white no-underline font-display"
        >
            <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-[#8657F5] to-[#B05CFF] text-sm font-extrabold text-white shadow-[0_0_20px_rgba(134,87,245,0.5)]">
                H
            </span>
            <span>{{ $brandName }}<span class="text-[#B05CFF]">.</span></span>
        </a>

        <nav class="site-nav" aria-label="Primary">
            <button
                class="menu-button"
                type="button"
                popovertarget="site-menu"
                popovertargetaction="toggle"
                aria-controls="site-menu"
            >
                <i data-lucide="menu" class="h-5 w-5" aria-hidden="true"></i>
                <span>Menu</span>
            </button>

            <ul id="site-menu" class="site-menu" popover="auto">
                <li><a href="{{ $prefix }}#home" @if($isHome) aria-current="true" @endif>Home</a></li>
                <li><a href="{{ $prefix }}#about">About</a></li>
                <li><a href="{{ $prefix }}#skills">Skills</a></li>
                <li><a href="{{ $prefix }}#portfolio">Portfolio</a></li>
                <li><a href="{{ $isHome ? '#blog' : route('blog.index') }}" @if(request()->routeIs('blog.*')) aria-current="page" @endif>Blog</a></li>
                <li><a href="{{ $prefix }}#contact">Contact</a></li>
            </ul>
        </nav>
    </div>
</header>
