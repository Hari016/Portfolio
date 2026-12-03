@props(['post', 'delay' => 0])

@php
    $coverUrl = $post->cover_image_url ?: asset('images/blog/laravel-mvc.svg');
@endphp

<article
    class="glass-card glass-card-interactive group flex h-full flex-col overflow-hidden rounded-2xl"
    data-aos="fade-up"
    data-aos-delay="{{ $delay }}"
>
    <a href="{{ route('blog.show', $post->slug) }}" class="relative block aspect-[16/9] overflow-hidden border-b border-white/10 bg-[#0A0D20]">
        <img
            src="{{ $coverUrl }}"
            alt="{{ $post->title }}"
            loading="lazy"
            width="640"
            height="360"
            class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
        >
        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#070817]/80 via-transparent to-transparent"></div>
        @if($post->category)
            <span class="absolute top-3.5 left-3.5 inline-flex items-center rounded-full border border-white/15 bg-[#070817]/80 px-3 py-1 text-xs font-medium text-[#E2D9FF] backdrop-blur-md">
                {{ $post->category }}
            </span>
        @endif
    </a>

    <div class="flex flex-1 flex-col p-6">
        <div class="flex flex-wrap items-center gap-3 text-xs text-[#A5A5B8]">
            @if($post->published_at)
                <time datetime="{{ $post->published_at->toDateString() }}">
                    {{ $post->published_at->format('M d, Y') }}
                </time>
            @endif
            <span aria-hidden="true">•</span>
            <span>{{ $post->reading_time_minutes }} min read</span>
        </div>

        <h3 class="mt-2.5 text-lg font-bold tracking-tight text-white font-display">
            <a href="{{ route('blog.show', $post->slug) }}" class="transition-colors hover:text-[#D8B4FE]">
                {{ $post->title }}
            </a>
        </h3>

        <p class="mt-2.5 line-clamp-3 text-sm leading-relaxed text-[#A5A5B8]">
            {{ $post->excerpt }}
        </p>

        @if(!empty($post->tags))
            <div class="mt-4 flex flex-wrap gap-1.5">
                @foreach(array_slice($post->tags, 0, 3) as $tag)
                    <span class="rounded-lg border border-white/10 bg-white/[0.04] px-2.5 py-0.5 text-[11px] font-medium text-[#D1D1E4]">
                        #{{ $tag }}
                    </span>
                @endforeach
            </div>
        @endif

        <div class="mt-auto pt-5">
            <a
                href="{{ route('blog.show', $post->slug) }}"
                class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#B05CFF] transition hover:text-white"
            >
                <span>Read Article</span>
                <i data-lucide="arrow-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
            </a>
        </div>
    </div>
</article>
