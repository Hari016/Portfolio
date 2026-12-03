<x-admin-layout title="Dashboard">
    <!-- Stats Overview -->
    <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
        <div class="glass-card rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-[#A5A5B8]">Total Projects</span>
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-[#8657F5]/15 text-[#B05CFF]">
                    <i data-lucide="folder-kanban" class="h-4 w-4" aria-hidden="true"></i>
                </span>
            </div>
            <p class="mt-3 text-3xl font-extrabold font-display text-white">{{ $stats['projects'] }}</p>
            <a href="{{ route('admin.projects.index') }}" class="mt-2 inline-block text-xs font-medium text-[#B05CFF] hover:underline">Manage projects &rarr;</a>
        </div>

        <div class="glass-card rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-[#A5A5B8]">Total Messages</span>
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-sky-500/15 text-sky-300">
                    <i data-lucide="inbox" class="h-4 w-4" aria-hidden="true"></i>
                </span>
            </div>
            <div class="mt-3 flex items-baseline gap-2.5">
                <p class="text-3xl font-extrabold font-display text-white">{{ $stats['messages'] }}</p>
                @if($stats['unreadMessages'] > 0)
                    <span class="rounded-full bg-[#B05CFF]/20 px-2.5 py-0.5 text-xs font-semibold text-[#E9D5FF]">
                        {{ $stats['unreadMessages'] }} unread
                    </span>
                @endif
            </div>
            <a href="{{ route('admin.messages.index') }}" class="mt-2 inline-block text-xs font-medium text-[#B05CFF] hover:underline">Open inbox &rarr;</a>
        </div>

        <div class="glass-card rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-[#A5A5B8]">Total Skills</span>
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-500/15 text-emerald-300">
                    <i data-lucide="code-2" class="h-4 w-4" aria-hidden="true"></i>
                </span>
            </div>
            <p class="mt-3 text-3xl font-extrabold font-display text-white">{{ $stats['skills'] }}</p>
            <a href="{{ route('admin.skills.index') }}" class="mt-2 inline-block text-xs font-medium text-[#B05CFF] hover:underline">Manage skills &rarr;</a>
        </div>

        <div class="glass-card rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-[#A5A5B8]">Education Records</span>
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-amber-500/15 text-amber-300">
                    <i data-lucide="graduation-cap" class="h-4 w-4" aria-hidden="true"></i>
                </span>
            </div>
            <p class="mt-3 text-3xl font-extrabold font-display text-white">{{ $stats['education'] }}</p>
            <a href="{{ route('admin.education.index') }}" class="mt-2 inline-block text-xs font-medium text-[#B05CFF] hover:underline">Edit timeline &rarr;</a>
        </div>
    </div>

    <!-- Recent Messages & Quick Actions -->
    <div class="mt-8 grid gap-6 lg:grid-cols-12">
        <div class="glass-card rounded-2xl p-6 lg:col-span-8">
            <div class="flex items-center justify-between border-b border-white/10 pb-4">
                <h2 class="text-lg font-bold font-display text-white">Recent Messages</h2>
                <a href="{{ route('admin.messages.index') }}" class="text-xs font-medium text-[#B05CFF] hover:underline">View all</a>
            </div>

            @if($recentMessages->isEmpty())
                <p class="py-10 text-center text-sm text-[#A5A5B8]">No contact messages received yet.</p>
            @else
                <div class="mt-4 divide-y divide-white/10">
                    @foreach($recentMessages as $msg)
                        <div class="flex flex-wrap items-center justify-between gap-3 py-3.5">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    @if(! $msg->is_read)
                                        <span class="h-2 w-2 rounded-full bg-[#B05CFF]" title="Unread"></span>
                                    @endif
                                    <a href="{{ route('admin.messages.show', $msg) }}" class="truncate text-sm font-semibold text-white hover:text-[#B05CFF]">
                                        {{ $msg->subject }}
                                    </a>
                                </div>
                                <p class="mt-0.5 text-xs text-[#A5A5B8]">
                                    From {{ $msg->name }} ({{ $msg->email }}) • {{ $msg->created_at->diffForHumans() }}
                                </p>
                            </div>
                            <a href="{{ route('admin.messages.show', $msg) }}" class="rounded-lg border border-white/10 bg-white/5 px-3 py-1.5 text-xs font-medium text-white hover:border-[#8657F5]/60">
                                Read
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="glass-card rounded-2xl p-6 lg:col-span-4">
            <h2 class="border-b border-white/10 pb-4 text-lg font-bold font-display text-white">Quick Actions</h2>
            <div class="mt-4 space-y-3">
                <a href="{{ route('admin.projects.create') }}" class="btn-primary-glow w-full !justify-start !rounded-xl">
                    <i data-lucide="plus" class="h-4 w-4" aria-hidden="true"></i>
                    <span>Add New Project</span>
                </a>
                <a href="{{ route('admin.posts.create') }}" class="btn-secondary-glass w-full !justify-start !rounded-xl">
                    <i data-lucide="file-text" class="h-4 w-4 text-[#B05CFF]" aria-hidden="true"></i>
                    <span>Write Blog Post ({{ $stats['posts'] ?? 0 }})</span>
                </a>
                <a href="{{ route('admin.profile.edit') }}" class="btn-secondary-glass w-full !justify-start !rounded-xl">
                    <i data-lucide="user" class="h-4 w-4 text-[#B05CFF]" aria-hidden="true"></i>
                    <span>Update Profile &amp; CV</span>
                </a>
                <a href="{{ route('admin.skills.index') }}" class="btn-secondary-glass w-full !justify-start !rounded-xl">
                    <i data-lucide="code-2" class="h-4 w-4 text-[#8657F5]" aria-hidden="true"></i>
                    <span>Add Skill or Category</span>
                </a>
            </div>
        </div>
    </div>
</x-admin-layout>
