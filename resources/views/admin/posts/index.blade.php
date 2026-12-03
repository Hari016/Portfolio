<x-admin-layout title="Blog Posts">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <p class="text-sm text-[#A5A5B8]">Publish SEO-optimized technical articles with custom meta titles, descriptions, keywords, and canonical URLs.</p>
        <a href="{{ route('admin.posts.create') }}" class="btn-primary-glow !rounded-xl !py-2.5 !text-sm">
            <i data-lucide="plus" class="h-4 w-4" aria-hidden="true"></i>
            <span>New Blog Post</span>
        </a>
    </div>

    <div class="glass-card overflow-hidden rounded-2xl">
        @if($posts->isEmpty())
            <p class="p-10 text-center text-sm text-[#A5A5B8]">No blog posts yet. Click "New Blog Post" to write your first article.</p>
        @else
            <div class="divide-y divide-white/10">
                @foreach($posts as $post)
                    <div class="flex flex-wrap items-center justify-between gap-4 p-5">
                        <div class="flex min-w-0 flex-1 items-center gap-4">
                            <img
                                src="{{ $post->cover_image_url ?: asset('images/blog/laravel-mvc.svg') }}"
                                alt="{{ $post->title }}"
                                class="hidden h-16 w-24 shrink-0 rounded-xl border border-white/10 object-cover sm:block"
                            >
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="rounded-full px-2.5 py-0.5 text-[10px] font-bold uppercase {{ $post->is_published ? 'bg-emerald-500/20 text-emerald-300' : 'bg-amber-500/20 text-amber-300' }}">
                                        {{ $post->is_published ? 'Published' : 'Draft' }}
                                    </span>
                                    @if($post->category)
                                        <span class="text-xs font-medium text-[#B05CFF]">{{ $post->category }}</span>
                                    @endif
                                    <span class="text-xs text-[#A5A5B8]">• {{ $post->reading_time_minutes }} min read</span>
                                </div>
                                <h2 class="mt-1 truncate text-base font-bold text-white font-display">{{ $post->title }}</h2>
                                <p class="mt-0.5 truncate text-xs text-[#A5A5B8]">/blog/{{ $post->slug }}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <a href="{{ route('blog.show', $post->slug) }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 rounded-lg border border-white/15 bg-white/5 px-3 py-1.5 text-xs font-medium text-white hover:border-[#8657F5]">
                                <i data-lucide="external-link" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                <span>Preview</span>
                            </a>
                            <a href="{{ route('admin.posts.edit', $post) }}" class="inline-flex items-center gap-1.5 rounded-lg border border-white/15 bg-white/5 px-3 py-1.5 text-xs font-medium text-white hover:border-[#8657F5]">
                                <i data-lucide="pencil" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                <span>Edit</span>
                            </a>
                            <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Delete this blog post?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg border border-red-400/25 bg-red-500/10 px-3 py-1.5 text-xs font-medium text-red-200 hover:bg-red-500/20">
                                    <i data-lucide="trash-2" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                    <span>Delete</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            @if($posts->hasPages())
                <div class="border-t border-white/10 px-5 py-4">
                    {{ $posts->links() }}
                </div>
            @endif
        @endif
    </div>
</x-admin-layout>
