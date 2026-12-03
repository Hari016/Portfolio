<x-admin-layout title="Skills Management">
    <div class="grid gap-6 lg:grid-cols-12">
        <!-- Add Skill Form -->
        <div class="glass-card rounded-2xl p-6 lg:col-span-6">
            <h2 class="text-lg font-bold font-display text-white">Add Skill</h2>
            <form action="{{ route('admin.skills.store') }}" method="POST" class="mt-4 space-y-4">
                @csrf
                <div>
                    <label for="skill_category_id" class="mb-1.5 block text-sm font-medium text-[#E2E8F0]">Category *</label>
                    <select id="skill_category_id" name="skill_category_id" required class="form-field-input">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="skill_name" class="mb-1.5 block text-sm font-medium text-[#E2E8F0]">Skill Name *</label>
                        <input type="text" id="skill_name" name="name" required placeholder="e.g., Laravel" class="form-field-input">
                    </div>
                    <div>
                        <label for="icon_key" class="mb-1.5 block text-sm font-medium text-[#E2E8F0]">Icon Key (optional)</label>
                        <input type="text" id="icon_key" name="icon_key" placeholder="laravel, php, mysql..." class="form-field-input">
                    </div>
                </div>
                <div>
                    <label for="skill_sort_order" class="mb-1.5 block text-sm font-medium text-[#E2E8F0]">Order</label>
                    <input type="number" id="skill_sort_order" name="sort_order" value="0" min="0" class="form-field-input">
                </div>
                <button type="submit" class="btn-primary-glow !rounded-xl !py-2.5 !text-sm">
                    <i data-lucide="plus" class="h-4 w-4" aria-hidden="true"></i>
                    <span>Add Skill</span>
                </button>
            </form>
        </div>

        <!-- Add Category Form -->
        <div class="glass-card rounded-2xl p-6 lg:col-span-6">
            <h2 class="text-lg font-bold font-display text-white">Add Skill Category</h2>
            <form action="{{ route('admin.skill-categories.store') }}" method="POST" class="mt-4 space-y-4">
                @csrf
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="cat_name" class="mb-1.5 block text-sm font-medium text-[#E2E8F0]">Category Name *</label>
                        <input type="text" id="cat_name" name="name" required placeholder="e.g., Cloud & DevOps" class="form-field-input">
                    </div>
                    <div>
                        <label for="cat_icon" class="mb-1.5 block text-sm font-medium text-[#E2E8F0]">Lucide Icon</label>
                        <input type="text" id="cat_icon" name="icon" value="code-2" class="form-field-input">
                    </div>
                </div>
                <div>
                    <label for="cat_desc" class="mb-1.5 block text-sm font-medium text-[#E2E8F0]">Description</label>
                    <input type="text" id="cat_desc" name="description" placeholder="Short category summary" class="form-field-input">
                </div>
                <div>
                    <label for="cat_order" class="mb-1.5 block text-sm font-medium text-[#E2E8F0]">Order</label>
                    <input type="number" id="cat_order" name="sort_order" value="0" min="0" class="form-field-input">
                </div>
                <button type="submit" class="btn-secondary-glass !rounded-xl !py-2.5 !text-sm">
                    <i data-lucide="plus" class="h-4 w-4 text-[#B05CFF]" aria-hidden="true"></i>
                    <span>Add Category</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Existing Categories & Skills -->
    <div class="mt-8 space-y-6">
        @foreach($categories as $category)
            <div class="glass-card rounded-2xl p-6">
                <div class="flex flex-wrap items-center justify-between gap-4 border-b border-white/10 pb-4">
                    <div>
                        <h3 class="text-lg font-bold font-display text-white">{{ $category->name }}</h3>
                        @if($category->description)
                            <p class="text-xs text-[#A5A5B8]">{{ $category->description }}</p>
                        @endif
                    </div>
                    <form action="{{ route('admin.skill-categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Delete this category and all its skills?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-lg border border-red-400/25 bg-red-500/10 px-3 py-1.5 text-xs font-medium text-red-200 hover:bg-red-500/20">
                            Delete Category
                        </button>
                    </form>
                </div>

                <div class="mt-4 divide-y divide-white/10">
                    @forelse($category->skills as $skill)
                        <div class="flex flex-wrap items-center justify-between gap-3 py-3">
                            <form action="{{ route('admin.skills.update', $skill) }}" method="POST" class="flex flex-1 flex-wrap items-center gap-3">
                                @csrf
                                @method('PUT')
                                <select name="skill_category_id" aria-label="Category for {{ $skill->name }}" class="rounded-lg border border-white/15 bg-[#070817] px-3 py-1.5 text-xs text-white">
                                    @foreach($categories as $catOption)
                                        <option value="{{ $catOption->id }}" @selected($catOption->id === $skill->skill_category_id)>{{ $catOption->name }}</option>
                                    @endforeach
                                </select>
                                <input type="text" name="name" value="{{ $skill->name }}" required aria-label="Skill name" class="rounded-lg border border-white/15 bg-[#070817] px-3 py-1.5 text-xs text-white">
                                <input type="text" name="icon_key" value="{{ $skill->icon_key }}" placeholder="icon_key" aria-label="Icon key" class="w-28 rounded-lg border border-white/15 bg-[#070817] px-3 py-1.5 text-xs text-white">
                                <input type="number" name="sort_order" value="{{ $skill->sort_order }}" aria-label="Order" class="w-16 rounded-lg border border-white/15 bg-[#070817] px-2 py-1.5 text-xs text-white">
                                <button type="submit" class="rounded-lg border border-[#8657F5]/40 bg-[#8657F5]/15 px-3 py-1.5 text-xs font-medium text-white hover:bg-[#8657F5]/30">
                                    Save
                                </button>
                            </form>

                            <form action="{{ route('admin.skills.destroy', $skill) }}" method="POST" onsubmit="return confirm('Remove skill {{ $skill->name }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-lg border border-red-400/25 bg-red-500/10 px-3 py-1.5 text-xs font-medium text-red-200 hover:bg-red-500/20">
                                    Delete
                                </button>
                            </form>
                        </div>
                    @empty
                        <p class="py-4 text-xs text-[#A5A5B8]">No skills in this category yet.</p>
                    @endforelse
                </div>
            </div>
        @endforeach
    </div>
</x-admin-layout>
