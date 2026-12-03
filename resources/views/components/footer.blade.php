@props(['profile' => null, 'socialLinks' => collect()])

<footer class="mt-24 border-t border-white/10 bg-[#070817]/90 backdrop-blur-md">
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="flex flex-col items-start justify-between gap-8 md:flex-row md:items-center">
            <div>
                <a href="#home" class="inline-flex items-center gap-2.5 text-xl font-bold text-white font-display">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-to-br from-[#8657F5] to-[#B05CFF] text-xs font-extrabold text-white">
                        H
                    </span>
                    <span>{{ $profile?->brand_name ?? 'Hari' }}<span class="text-[#B05CFF]">.</span></span>
                </a>
                <p class="mt-2 max-w-md text-sm text-[#A5A5B8]">
                    {{ $profile?->full_name ?? 'Hari Singh Thagunna' }} — Junior Full-Stack Web Developer crafting clean, database-driven Laravel &amp; PHP web applications.
                </p>
            </div>

            <nav aria-label="Footer navigation" class="flex flex-wrap items-center gap-5 text-sm text-[#A5A5B8]">
                <a href="{{ route('home') }}#home" class="transition-colors hover:text-white">Home</a>
                <a href="{{ route('home') }}#about" class="transition-colors hover:text-white">About</a>
                <a href="{{ route('home') }}#skills" class="transition-colors hover:text-white">Skills</a>
                <a href="{{ route('home') }}#portfolio" class="transition-colors hover:text-white">Portfolio</a>
                <a href="{{ route('blog.index') }}" class="transition-colors hover:text-white">Blog</a>
                <a href="{{ route('home') }}#contact" class="transition-colors hover:text-white">Contact</a>
                <a href="{{ route('admin.login') }}" class="inline-flex items-center gap-1.5 text-[#A5A5B8]/80 transition-colors hover:text-[#B05CFF]">
                    <i data-lucide="shield" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span>Admin</span>
                </a>
            </nav>

            @if($socialLinks->isNotEmpty())
                <div class="flex items-center gap-3">
                    @foreach($socialLinks as $social)
                        <a
                            href="{{ $social->url }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="{{ $social->platform }}"
                            class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-white/10 bg-[#0D1025] text-[#A5A5B8] transition hover:border-[#8657F5]/60 hover:text-white hover:shadow-[0_0_20px_rgba(134,87,245,0.35)]"
                        >
                            <x-tech-icon :name="$social->icon_key" class="h-4 w-4" />
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="mt-8 flex flex-col items-center justify-between gap-3 border-t border-white/10 pt-6 text-xs text-[#A5A5B8] sm:flex-row">
            <p>&copy; {{ date('Y') }} {{ $profile?->full_name ?? 'Hari Singh Thagunna' }}. All rights reserved.</p>
            <p class="flex items-center gap-1.5">
                <span>Built with Laravel &amp; MySQL</span>
                <span class="text-[#8657F5]" aria-hidden="true">•</span>
                <span>{{ $profile?->location ?? 'Bedkot, Kanchanpur, Nepal' }}</span>
            </p>
        </div>
    </div>
</footer>
