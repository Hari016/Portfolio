@php
    $authorName = $profile?->full_name ?? 'Hari Singh Thagunna';
    $canonicalUrl = $post->canonical_url ?: route('blog.show', $post->slug);
    $coverUrl = $post->cover_image_url ?: asset('images/blog/laravel-mvc.svg');

    $blogPostingSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BlogPosting',
        'headline' => $post->title,
        'description' => $post->effective_meta_description,
        'image' => $coverUrl,
        'datePublished' => optional($post->published_at)->toAtomString(),
        'dateModified' => optional($post->updated_at)->toAtomString(),
        'author' => [
            '@type' => 'Person',
            'name' => $authorName,
            'url' => route('home'),
        ],
        'publisher' => [
            '@type' => 'Person',
            'name' => $authorName,
        ],
        'mainEntityOfPage' => [
            '@type' => 'WebPage',
            '@id' => $canonicalUrl,
        ],
        'keywords' => $post->meta_keywords ?: implode(', ', $post->tags ?? []),
    ];

    $breadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            [
                '@type' => 'ListItem',
                'position' => 1,
                'name' => 'Home',
                'item' => route('home'),
            ],
            [
                '@type' => 'ListItem',
                'position' => 2,
                'name' => 'Blog',
                'item' => route('blog.index'),
            ],
            [
                '@type' => 'ListItem',
                'position' => 3,
                'name' => $post->title,
                'item' => $canonicalUrl,
            ],
        ],
    ];
@endphp

@push('meta')
    @if($post->published_at)
        <meta property="article:published_time" content="{{ $post->published_at->toAtomString() }}">
    @endif
    <meta property="article:modified_time" content="{{ $post->updated_at->toAtomString() }}">
    <meta property="article:author" content="{{ $authorName }}">
    @foreach($post->tags ?? [] as $tag)
        <meta property="article:tag" content="{{ $tag }}">
    @endforeach
    <script type="application/ld+json">{!! json_encode($blogPostingSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

<x-app-layout
    :profile="$profile"
    :social-links="$socialLinks"
    :title="$post->effective_meta_title . ' | ' . $authorName"
    :description="$post->effective_meta_description"
    :keywords="$post->meta_keywords ?: implode(', ', $post->tags ?? [])"
    :canonical="$canonicalUrl"
    og-type="article"
    :og-image="$coverUrl"
>
    <article class="pt-32 pb-20 sm:pt-36">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <!-- Breadcrumb Navigation -->
            <nav aria-label="Breadcrumb" class="mb-6 flex flex-wrap items-center gap-2 text-xs text-[#A5A5B8]">
                <a href="{{ route('home') }}" class="hover:text-white">Home</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('blog.index') }}" class="hover:text-white">Blog</a>
                <span aria-hidden="true">/</span>
                <span class="truncate text-[#E2D9FF]" aria-current="page">{{ $post->title }}</span>
            </nav>

            <!-- Article Header -->
            <header>
                @if($post->category)
                    <span class="inline-flex items-center rounded-full border border-[#8657F5]/35 bg-[#8657F5]/15 px-3.5 py-1 text-xs font-semibold text-[#E2D9FF]">
                        {{ $post->category }}
                    </span>
                @endif

                <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-white font-display sm:text-4xl lg:text-5xl lg:leading-tight">
                    {{ $post->title }}
                </h1>

                <p class="mt-4 text-base leading-relaxed text-[#A5A5B8] sm:text-lg">
                    {{ $post->excerpt }}
                </p>

                <div class="mt-6 flex flex-wrap items-center justify-between gap-4 border-y border-white/10 py-4 text-xs text-[#A5A5B8]">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="font-semibold text-white">{{ $authorName }}</span>
                        @if($post->published_at)
                            <span aria-hidden="true">•</span>
                            <time datetime="{{ $post->published_at->toDateString() }}">
                                {{ $post->published_at->format('F d, Y') }}
                            </time>
                        @endif
                        <span aria-hidden="true">•</span>
                        <span>{{ $post->reading_time_minutes }} min read</span>
                    </div>

                    <a href="{{ route('blog.index') }}" class="inline-flex items-center gap-1.5 font-medium text-[#B05CFF] hover:text-white">
                        <i data-lucide="arrow-left" class="h-3.5 w-3.5" aria-hidden="true"></i>
                        <span>All Articles</span>
                    </a>
                </div>
            </header>

            <!-- Cover Visual -->
            <figure class="mt-8 overflow-hidden rounded-3xl border border-white/10 bg-[#0D1025]">
                <img
                    src="{{ $coverUrl }}"
                    alt="{{ $post->title }}"
                    width="960"
                    height="540"
                    class="aspect-[16/9] w-full object-cover"
                >
            </figure>

            <!-- Article Content -->
            <div class="article-prose glass-card mt-10 rounded-3xl p-6 sm:p-10">
                {!! $post->rendered_content !!}
            </div>

            <!-- Tags -->
            @if(!empty($post->tags))
                <div class="mt-8 flex flex-wrap items-center gap-2">
                    <span class="text-xs font-semibold uppercase tracking-wider text-[#A5A5B8]">Tags:</span>
                    @foreach($post->tags as $tag)
                        <span class="rounded-xl border border-white/10 bg-[#0D1025] px-3 py-1 text-xs font-medium text-[#E2D9FF]">
                            #{{ $tag }}
                        </span>
                    @endforeach
                </div>
            @endif

            <!-- Related Articles -->
            @if($relatedPosts->isNotEmpty())
                <section aria-labelledby="related-heading" class="mt-16 border-t border-white/10 pt-12">
                    <h2 id="related-heading" class="text-2xl font-bold text-white font-display">Related Articles</h2>
                    <div class="mt-6 grid gap-6 md:grid-cols-2">
                        @foreach($relatedPosts as $related)
                            <x-blog-card :post="$related" />
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </article>
</x-app-layout>
