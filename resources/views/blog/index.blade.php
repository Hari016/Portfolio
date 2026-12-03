<x-app-layout
    :profile="$profile"
    :social-links="$socialLinks"
    :title="'Blog & Technical Articles | ' . ($profile?->full_name ?? 'Hari Singh Thagunna')"
    description="Technical articles on Laravel, PHP, MySQL database design, full-stack web development, and technical SEO by Hari Singh Thagunna."
    keywords="Laravel Blog, PHP Tutorials, MySQL Schema Design, Web Development Nepal, Hari Singh Thagunna"
    :canonical="route('blog.index')"
>
    <section class="pt-32 pb-20 sm:pt-36">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <p class="text-xs font-semibold uppercase tracking-[0.22em] text-[#B05CFF]">
                    Writing &amp; Engineering Notes
                </p>
                <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-white font-display sm:text-5xl">
                    Developer <span class="gradient-text">Blog</span>
                </h1>
                <p class="mx-auto mt-3 max-w-2xl text-sm text-[#A5A5B8] sm:text-base">
                    Insights on Laravel, PHP, MySQL database design, and building modern full-stack web applications.
                </p>
            </div>

            <!-- Semantic Search & Category Filter -->
            <div class="mt-10 flex flex-col items-stretch justify-between gap-4 lg:flex-row lg:items-center">
                <search class="w-full lg:max-w-md">
                    <form action="{{ route('blog.index') }}" method="GET" class="flex gap-2">
                        @if($activeCategory)
                            <input type="hidden" name="category" value="{{ $activeCategory }}">
                        @endif
                        <label for="blog-search" class="visually-hidden">Search blog articles</label>
                        <input
                            type="search"
                            id="blog-search"
                            name="q"
                            value="{{ $searchQuery }}"
                            placeholder="Search Laravel, MySQL, SEO..."
                            class="form-field-input !min-h-[44px]"
                        >
                        <button type="submit" class="btn-primary-glow !min-h-[44px] !rounded-xl !px-5">
                            Search
                        </button>
                    </form>
                </search>

                <nav aria-label="Blog categories" class="flex flex-wrap items-center gap-2">
                    <a
                        href="{{ route('blog.index', array_filter(['q' => $searchQuery])) }}"
                        class="rounded-full px-4 py-2 text-xs font-semibold transition {{ $activeCategory === '' ? 'bg-[#8657F5] text-white' : 'border border-white/10 bg-[#0D1025] text-[#A5A5B8] hover:text-white' }}"
                    >
                        All Topics
                    </a>
                    @foreach($categories as $category)
                        <a
                            href="{{ route('blog.index', array_filter(['category' => $category, 'q' => $searchQuery])) }}"
                            class="rounded-full px-4 py-2 text-xs font-semibold transition {{ $activeCategory === $category ? 'bg-[#8657F5] text-white' : 'border border-white/10 bg-[#0D1025] text-[#A5A5B8] hover:text-white' }}"
                        >
                            {{ $category }}
                        </a>
                    @endforeach
                </nav>
            </div>

            @if($posts->isEmpty())
                <div class="glass-card mt-12 rounded-3xl p-12 text-center">
                    <p class="text-base font-medium text-white">No articles found matching your criteria.</p>
                    <a href="{{ route('blog.index') }}" class="btn-secondary-glass mt-5 !py-2.5 !text-sm">
                        Reset Filters
                    </a>
                </div>
            @else
                <div class="mt-12 grid gap-7 md:grid-cols-2 lg:grid-cols-3">
                    @foreach($posts as $index => $post)
                        <x-blog-card :post="$post" :delay="($index % 3) * 80" />
                    @endforeach
                </div>

                @if($posts->hasPages())
                    <div class="mt-12">
                        {{ $posts->links() }}
                    </div>
                @endif
            @endif
        </div>
    </section>
</x-app-layout>
