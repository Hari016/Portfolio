@props(['project', 'delay' => 0])

@php
    $dialogId = 'project-dialog-' . $project->id;
    $thumbUrl = $project->thumbnail_url ?: asset('images/projects/nepal-tourism.svg');
@endphp

<article
    class="glass-card glass-card-interactive group flex h-full flex-col overflow-hidden rounded-2xl"
    data-aos="fade-up"
    data-aos-delay="{{ $delay }}"
>
    <!-- Thumbnail -->
    <div class="relative aspect-[16/10] overflow-hidden border-b border-white/10 bg-[#0A0D20]">
        <img
            src="{{ $thumbUrl }}"
            alt="{{ $project->title }} preview thumbnail"
            loading="lazy"
            width="640"
            height="400"
            class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
        >
        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#070817]/85 via-transparent to-transparent"></div>
        @if($project->category)
            <span class="absolute top-3.5 left-3.5 inline-flex items-center rounded-full border border-white/15 bg-[#070817]/80 px-3 py-1 text-xs font-medium text-[#E2D9FF] backdrop-blur-md">
                {{ $project->category }}
            </span>
        @endif
    </div>

    <!-- Content -->
    <div class="flex flex-1 flex-col p-6">
        <h3 class="text-lg font-bold tracking-tight text-white font-display group-hover:text-[#D8B4FE] transition-colors">
            {{ $project->title }}
        </h3>

        <p class="mt-2.5 text-sm leading-relaxed text-[#A5A5B8]">
            {{ $project->short_description }}
        </p>

        @if(!empty($project->features))
            <ul class="mt-4 grid grid-cols-2 gap-x-3 gap-y-1.5 text-xs text-[#C7C7DA]">
                @foreach(array_slice($project->features, 0, 4) as $feature)
                    <li class="flex items-center gap-1.5 truncate">
                        <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-[#B05CFF]" aria-hidden="true"></span>
                        <span class="truncate">{{ $feature }}</span>
                    </li>
                @endforeach
            </ul>
        @endif

        <!-- Tech Stack Badges -->
        <div class="mt-5 flex flex-wrap gap-1.5">
            @foreach($project->technologies ?? [] as $tech)
                <span class="rounded-lg border border-white/10 bg-white/[0.04] px-2.5 py-1 text-xs font-medium text-[#D1D1E4]">
                    {{ $tech }}
                </span>
            @endforeach
        </div>

        <!-- Card Actions -->
        <div class="mt-auto flex flex-wrap items-center gap-2.5 pt-6">
            @if($project->github_url)
                <a
                    href="{{ $project->github_url }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex min-h-[40px] items-center gap-2 rounded-xl border border-white/12 bg-white/[0.05] px-4 py-2 text-xs font-semibold text-white transition hover:border-[#8657F5]/60 hover:bg-[#8657F5]/15"
                >
                    <x-tech-icon name="github" class="h-4 w-4" />
                    <span>GitHub</span>
                </a>
            @endif

            @if($project->live_demo_url)
                <a
                    href="{{ $project->live_demo_url }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex min-h-[40px] items-center gap-2 rounded-xl bg-gradient-to-r from-[#8657F5] to-[#B05CFF] px-4 py-2 text-xs font-semibold text-white shadow-md shadow-[#8657F5]/25 transition hover:brightness-110"
                >
                    <i data-lucide="external-link" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span>Live Demo</span>
                </a>
            @endif

            <button
                type="button"
                data-open-dialog="{{ $dialogId }}"
                class="ml-auto inline-flex min-h-[40px] items-center gap-1.5 rounded-xl border border-white/10 px-3.5 py-2 text-xs font-medium text-[#A5A5B8] transition hover:border-white/25 hover:text-white"
            >
                <span>Features</span>
                <i data-lucide="arrow-up-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
            </button>
        </div>
    </div>
</article>

<!-- Native Accessible Project Details Dialog -->
<dialog id="{{ $dialogId }}" class="project-dialog" aria-labelledby="{{ $dialogId }}-title">
    <div class="p-6 sm:p-8">
        <div class="flex items-start justify-between gap-4 border-b border-white/10 pb-4">
            <div>
                @if($project->category)
                    <span class="text-xs font-semibold uppercase tracking-wider text-[#B05CFF]">{{ $project->category }}</span>
                @endif
                <h3 id="{{ $dialogId }}-title" class="mt-1 text-xl font-bold text-white font-display">
                    {{ $project->title }}
                </h3>
            </div>
            <button
                type="button"
                data-close-dialog
                aria-label="Close project details"
                class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-white/5 text-[#A5A5B8] transition hover:border-white/25 hover:text-white"
            >
                <i data-lucide="x" class="h-5 w-5" aria-hidden="true"></i>
            </button>
        </div>

        <p class="mt-5 text-sm leading-relaxed text-[#A5A5B8]">
            {{ $project->short_description }}
        </p>

        @if(!empty($project->features))
            <div class="mt-6">
                <h4 class="text-xs font-semibold uppercase tracking-wider text-white/80">Key Features</h4>
                <ul class="mt-3 grid grid-cols-1 gap-2 sm:grid-cols-2">
                    @foreach($project->features as $feature)
                        <li class="flex items-center gap-2 rounded-xl border border-white/10 bg-white/[0.03] px-3.5 py-2 text-sm text-[#D8D8E8]">
                            <i data-lucide="check-circle-2" class="h-4 w-4 shrink-0 text-[#8657F5]" aria-hidden="true"></i>
                            <span>{{ $feature }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="mt-6">
            <h4 class="text-xs font-semibold uppercase tracking-wider text-white/80">Technologies Used</h4>
            <div class="mt-3 flex flex-wrap gap-2">
                @foreach($project->technologies ?? [] as $tech)
                    <span class="rounded-lg border border-[#8657F5]/30 bg-[#8657F5]/10 px-3 py-1 text-xs font-medium text-[#E2D9FF]">
                        {{ $tech }}
                    </span>
                @endforeach
            </div>
        </div>

        <div class="mt-8 flex flex-wrap items-center justify-end gap-3 border-t border-white/10 pt-5">
            @if($project->github_url)
                <a
                    href="{{ $project->github_url }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="btn-secondary-glass !py-2.5 !text-sm"
                >
                    <x-tech-icon name="github" class="h-4 w-4" />
                    <span>View on GitHub</span>
                </a>
            @endif
            @if($project->live_demo_url)
                <a
                    href="{{ $project->live_demo_url }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="btn-primary-glow !py-2.5 !text-sm"
                >
                    <i data-lucide="external-link" class="h-4 w-4" aria-hidden="true"></i>
                    <span>Live Demo</span>
                </a>
            @endif
        </div>
    </div>
</dialog>
