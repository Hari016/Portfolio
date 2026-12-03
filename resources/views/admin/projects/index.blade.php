<x-admin-layout title="Projects">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <p class="text-sm text-[#A5A5B8]">Add, edit, reorder, and upload thumbnails for your portfolio projects.</p>
        <a href="{{ route('admin.projects.create') }}" class="btn-primary-glow !rounded-xl !py-2.5 !text-sm">
            <i data-lucide="plus" class="h-4 w-4" aria-hidden="true"></i>
            <span>Add Project</span>
        </a>
    </div>

    <div class="grid gap-5 md:grid-cols-2">
        @forelse($projects as $project)
            <div class="glass-card flex flex-col justify-between rounded-2xl p-5">
                <div class="flex gap-4">
                    <img
                        src="{{ $project->thumbnail_url ?: asset('images/projects/nepal-tourism.svg') }}"
                        alt="{{ $project->title }}"
                        class="h-20 w-28 shrink-0 rounded-xl border border-white/10 object-cover"
                    >
                    <div class="min-w-0">
                        <span class="text-xs font-semibold text-[#B05CFF]">{{ $project->category ?: 'Project' }}</span>
                        <h2 class="truncate text-base font-bold text-white font-display">{{ $project->title }}</h2>
                        <p class="mt-1 line-clamp-2 text-xs text-[#A5A5B8]">{{ $project->short_description }}</p>
                    </div>
                </div>

                <div class="mt-4 flex flex-wrap gap-1.5">
                    @foreach($project->technologies ?? [] as $tech)
                        <span class="rounded-md border border-white/10 bg-white/5 px-2 py-0.5 text-[11px] text-[#D1D1E4]">{{ $tech }}</span>
                    @endforeach
                </div>

                <div class="mt-5 flex items-center justify-between border-t border-white/10 pt-4">
                    <span class="text-xs text-[#A5A5B8]">Order: {{ $project->sort_order }}</span>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.projects.edit', $project) }}" class="inline-flex items-center gap-1.5 rounded-lg border border-white/15 bg-white/5 px-3 py-1.5 text-xs font-medium text-white hover:border-[#8657F5]">
                            <i data-lucide="pencil" class="h-3.5 w-3.5" aria-hidden="true"></i>
                            <span>Edit</span>
                        </a>
                        <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" onsubmit="return confirm('Delete this project?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg border border-red-400/25 bg-red-500/10 px-3 py-1.5 text-xs font-medium text-red-200 hover:bg-red-500/20">
                                <i data-lucide="trash-2" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                <span>Delete</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="glass-card col-span-full rounded-2xl p-10 text-center text-sm text-[#A5A5B8]">
                No projects found. Click "Add Project" to create one.
            </div>
        @endforelse
    </div>
</x-admin-layout>
