<x-admin-layout :title="$isEdit ? 'Edit Project' : 'Add Project'">
    <div class="mb-6">
        <a href="{{ route('admin.projects.index') }}" class="inline-flex items-center gap-2 text-sm text-[#A5A5B8] hover:text-white">
            <i data-lucide="arrow-left" class="h-4 w-4" aria-hidden="true"></i>
            <span>Back to Projects</span>
        </a>
    </div>

    <form
        action="{{ $isEdit ? route('admin.projects.update', $project) : route('admin.projects.store') }}"
        method="POST"
        enctype="multipart/form-data"
        class="glass-card space-y-6 rounded-2xl p-6 sm:p-8"
    >
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="title" class="mb-2 block text-sm font-medium text-[#E2E8F0]">Project Title *</label>
                <input type="text" id="title" name="title" value="{{ old('title', $project->title) }}" required class="form-field-input">
            </div>

            <div>
                <label for="category" class="mb-2 block text-sm font-medium text-[#E2E8F0]">Category</label>
                <input type="text" id="category" name="category" value="{{ old('category', $project->category ?: 'Full-Stack Web') }}" placeholder="e.g., Full-Stack Web, Desktop App" class="form-field-input">
            </div>
        </div>

        <div>
            <label for="short_description" class="mb-2 block text-sm font-medium text-[#E2E8F0]">Short Description *</label>
            <textarea id="short_description" name="short_description" rows="3" required class="form-field-input resize-y">{{ old('short_description', $project->short_description) }}</textarea>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="technologies_text" class="mb-2 block text-sm font-medium text-[#E2E8F0]">Technologies (comma-separated) *</label>
                <input
                    type="text"
                    id="technologies_text"
                    name="technologies_text"
                    value="{{ old('technologies_text', implode(', ', $project->technologies ?? [])) }}"
                    required
                    placeholder="Laravel, PHP, MySQL, Bootstrap"
                    class="form-field-input"
                >
            </div>

            <div>
                <label for="sort_order" class="mb-2 block text-sm font-medium text-[#E2E8F0]">Display Order</label>
                <input type="number" id="sort_order" name="sort_order" min="0" value="{{ old('sort_order', $project->sort_order ?? 0) }}" class="form-field-input">
            </div>
        </div>

        <div>
            <label for="features_text" class="mb-2 block text-sm font-medium text-[#E2E8F0]">Key Features (one per line)</label>
            <textarea id="features_text" name="features_text" rows="4" placeholder="Place management&#10;CRUD operations&#10;Responsive interface" class="form-field-input resize-y">{{ old('features_text', implode("\n", $project->features ?? [])) }}</textarea>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="github_url" class="mb-2 block text-sm font-medium text-[#E2E8F0]">GitHub URL (optional)</label>
                <input type="url" id="github_url" name="github_url" value="{{ old('github_url', $project->github_url) }}" placeholder="https://github.com/Hari016/..." class="form-field-input">
            </div>

            <div>
                <label for="live_demo_url" class="mb-2 block text-sm font-medium text-[#E2E8F0]">Live Demo URL (only if live)</label>
                <input type="url" id="live_demo_url" name="live_demo_url" value="{{ old('live_demo_url', $project->live_demo_url) }}" placeholder="https://..." class="form-field-input">
            </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-2 sm:items-center">
            <div>
                <label for="thumbnail_file" class="mb-2 block text-sm font-medium text-[#E2E8F0]">Project Thumbnail Image</label>
                <input type="file" id="thumbnail_file" name="thumbnail_file" accept="image/*" class="form-field-input !py-2.5 text-sm">
                @if($project->thumbnail_url)
                    <img src="{{ $project->thumbnail_url }}" alt="Current thumbnail" class="mt-3 h-20 rounded-xl border border-white/10 object-cover">
                @endif
            </div>

            <div class="flex items-center gap-2.5">
                <input type="checkbox" id="is_featured" name="is_featured" value="1" @checked(old('is_featured', $project->is_featured ?? true)) class="h-4 w-4 accent-[#8657F5]">
                <label for="is_featured" class="text-sm font-medium text-[#E2E8F0]">Featured on portfolio</label>
            </div>
        </div>

        <div class="flex justify-end gap-3 border-t border-white/10 pt-5">
            <a href="{{ route('admin.projects.index') }}" class="btn-secondary-glass !rounded-xl !py-2.5">Cancel</a>
            <button type="submit" class="btn-primary-glow !rounded-xl !py-2.5">
                <i data-lucide="check" class="h-4 w-4" aria-hidden="true"></i>
                <span>{{ $isEdit ? 'Save Changes' : 'Create Project' }}</span>
            </button>
        </div>
    </form>
</x-admin-layout>
