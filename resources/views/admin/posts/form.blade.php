<x-admin-layout :title="$isEdit ? 'Edit Blog Post' : 'New Blog Post'">
    <div class="mb-6">
        <a href="{{ route('admin.posts.index') }}" class="inline-flex items-center gap-2 text-sm text-[#A5A5B8] hover:text-white">
            <i data-lucide="arrow-left" class="h-4 w-4" aria-hidden="true"></i>
            <span>Back to Blog Posts</span>
        </a>
    </div>

    <form
        action="{{ $isEdit ? route('admin.posts.update', $post) : route('admin.posts.store') }}"
        method="POST"
        enctype="multipart/form-data"
        class="space-y-6"
    >
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <div class="glass-card space-y-5 rounded-2xl p-6 sm:p-8">
            <h2 class="border-b border-white/10 pb-3 text-lg font-bold font-display text-white">Article Content</h2>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="title" class="mb-1.5 block text-sm font-medium text-[#E2E8F0]">Title *</label>
                    <input type="text" id="title" name="title" value="{{ old('title', $post->title) }}" required class="form-field-input">
                </div>
                <div>
                    <label for="slug" class="mb-1.5 block text-sm font-medium text-[#E2E8F0]">URL Slug (auto-generated if blank)</label>
                    <input type="text" id="slug" name="slug" value="{{ old('slug', $post->slug) }}" placeholder="laravel-12-mvc-guide" class="form-field-input">
                </div>
            </div>

            <div class="grid gap-5 sm:grid-cols-3">
                <div>
                    <label for="category" class="mb-1.5 block text-sm font-medium text-[#E2E8F0]">Category</label>
                    <input type="text" id="category" name="category" value="{{ old('category', $post->category ?: 'Laravel') }}" placeholder="Laravel, Database, SEO" class="form-field-input">
                </div>
                <div>
                    <label for="tags_text" class="mb-1.5 block text-sm font-medium text-[#E2E8F0]">Tags (comma-separated)</label>
                    <input type="text" id="tags_text" name="tags_text" value="{{ old('tags_text', implode(', ', $post->tags ?? [])) }}" placeholder="Laravel, PHP, MySQL" class="form-field-input">
                </div>
                <div>
                    <label for="published_at" class="mb-1.5 block text-sm font-medium text-[#E2E8F0]">Publish Date &amp; Time</label>
                    <input
                        type="datetime-local"
                        id="published_at"
                        name="published_at"
                        value="{{ old('published_at', $post->published_at ? $post->published_at->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')) }}"
                        class="form-field-input"
                    >
                </div>
            </div>

            <div>
                <label for="excerpt" class="mb-1.5 block text-sm font-medium text-[#E2E8F0]">Excerpt / Summary *</label>
                <textarea id="excerpt" name="excerpt" rows="2" required class="form-field-input resize-y">{{ old('excerpt', $post->excerpt) }}</textarea>
            </div>

            <div>
                <label for="content" class="mb-1.5 block text-sm font-medium text-[#E2E8F0]">Body Content (Markdown supported) *</label>
                <textarea id="content" name="content" rows="12" required class="form-field-input font-mono text-sm resize-y">{{ old('content', $post->content) }}</textarea>
            </div>

            <div class="grid gap-5 sm:grid-cols-2 sm:items-center">
                <div>
                    <label for="cover_image_file" class="mb-1.5 block text-sm font-medium text-[#E2E8F0]">Cover Image</label>
                    <input type="file" id="cover_image_file" name="cover_image_file" accept="image/*" class="form-field-input !py-2.5 text-sm">
                    @if($post->cover_image_url)
                        <img src="{{ $post->cover_image_url }}" alt="Current cover" class="mt-3 h-20 rounded-xl border border-white/10 object-cover">
                    @endif
                </div>
                <div class="flex items-center gap-2.5">
                    <input type="checkbox" id="is_published" name="is_published" value="1" @checked(old('is_published', $post->is_published ?? true)) class="h-4 w-4 accent-[#8657F5]">
                    <label for="is_published" class="text-sm font-medium text-[#E2E8F0]">Publish article publicly</label>
                </div>
            </div>
        </div>

        <!-- Dedicated SEO Optimization Panel -->
        <div class="glass-card space-y-5 rounded-2xl p-6 sm:p-8">
            <div>
                <h2 class="text-lg font-bold font-display text-white">Search Engine Optimization (SEO)</h2>
                <p class="mt-1 text-xs text-[#A5A5B8]">
                    Controls &lt;title&gt;, meta description, Open Graph tags, canonical URL, and JSON-LD BlogPosting schema.
                </p>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="meta_title" class="mb-1.5 block text-sm font-medium text-[#E2E8F0]">SEO Meta Title (ideal: 50–60 chars)</label>
                    <input type="text" id="meta_title" name="meta_title" maxlength="180" value="{{ old('meta_title', $post->meta_title) }}" placeholder="Defaults to article title if left blank" class="form-field-input">
                </div>
                <div>
                    <label for="meta_keywords" class="mb-1.5 block text-sm font-medium text-[#E2E8F0]">Meta Keywords (comma-separated)</label>
                    <input type="text" id="meta_keywords" name="meta_keywords" maxlength="300" value="{{ old('meta_keywords', $post->meta_keywords) }}" placeholder="Laravel, PHP, MySQL, SEO" class="form-field-input">
                </div>
            </div>

            <div>
                <label for="meta_description" class="mb-1.5 block text-sm font-medium text-[#E2E8F0]">SEO Meta Description (ideal: 120–160 chars)</label>
                <textarea id="meta_description" name="meta_description" rows="2" maxlength="320" placeholder="Defaults to article excerpt if left blank" class="form-field-input">{{ old('meta_description', $post->meta_description) }}</textarea>
            </div>

            <div>
                <label for="canonical_url" class="mb-1.5 block text-sm font-medium text-[#E2E8F0]">Canonical URL (optional override)</label>
                <input type="url" id="canonical_url" name="canonical_url" value="{{ old('canonical_url', $post->canonical_url) }}" placeholder="Defaults to /blog/{slug}" class="form-field-input">
            </div>

            <div class="flex justify-end gap-3 border-t border-white/10 pt-5">
                <a href="{{ route('admin.posts.index') }}" class="btn-secondary-glass !rounded-xl !py-2.5">Cancel</a>
                <button type="submit" class="btn-primary-glow !rounded-xl !py-2.5">
                    <i data-lucide="check" class="h-4 w-4" aria-hidden="true"></i>
                    <span>{{ $isEdit ? 'Save Post Changes' : 'Publish Post' }}</span>
                </button>
            </div>
        </div>
    </form>
</x-admin-layout>
