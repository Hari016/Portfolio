<x-app-layout :profile="$profile" :social-links="$socialLinks">
    @php
        $typingTitles = $profile?->typing_titles ?: [
            'Full-Stack Web Developer',
            'Laravel Developer',
            'PHP Developer',
            'Software Developer',
        ];
        $techBadges = $profile?->hero_tech_badges ?: [
            'PHP',
            'Laravel',
            'JavaScript',
            'MySQL',
            'HTML & CSS',
            'Bootstrap',
        ];
        $headline = $profile?->headline ?: 'Software Developer';
        $headlineParts = explode(' ', $headline);
        $lastWord = count($headlineParts) > 1 ? array_pop($headlineParts) : $headline;
        $firstWords = count($headlineParts) > 0 ? implode(' ', $headlineParts) : '';
    @endphp

    <!-- 1. HERO SECTION -->
    <section id="home" tabindex="-1" class="relative pt-28 pb-16 sm:pt-36 sm:pb-24 lg:pt-40 lg:pb-28">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid items-center gap-12 lg:grid-cols-12 lg:gap-10">
                <!-- Left Content -->
                <div class="lg:col-span-6" data-aos="fade-up">
                    <div class="inline-flex items-center gap-2.5 rounded-full border border-[#8657F5]/35 bg-[#8657F5]/10 px-4 py-1.5 text-xs font-semibold tracking-wide text-[#E2D9FF] backdrop-blur-md">
                        <span class="relative flex h-2.5 w-2.5" aria-hidden="true">
                            <span class="pulse-ring absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-emerald-400"></span>
                        </span>
                        <span>{{ $profile?->availability_badge ?: 'Available for Opportunities' }}</span>
                    </div>

                    <p class="mt-6 text-sm font-medium uppercase tracking-[0.2em] text-[#A5A5B8]">
                        {{ $profile?->full_name ?: 'Hari Singh Thagunna' }}
                    </p>

                    <h1 class="mt-2 text-4xl font-extrabold tracking-tight text-white font-display sm:text-5xl lg:text-6xl lg:leading-[1.1]">
                        @if($firstWords)
                            {{ $firstWords }} <span class="gradient-text">{{ $lastWord }}</span>
                        @else
                            <span class="gradient-text">{{ $lastWord }}</span>
                        @endif
                    </h1>

                    <div class="mt-4 flex min-h-[2rem] items-center text-lg font-semibold text-[#E9E4FF] sm:text-xl">
                        <span class="mr-2 text-[#B05CFF]" aria-hidden="true">&gt;</span>
                        <span
                            id="typing-role"
                            data-titles='@json($typingTitles)'
                        >{{ $typingTitles[0] }}</span>
                        <span class="typing-caret" aria-hidden="true"></span>
                    </div>

                    <p class="mt-5 max-w-xl text-base leading-relaxed text-[#A5A5B8] sm:text-lg">
                        {{ $profile?->hero_intro ?: 'Building modern, responsive, and user-friendly web applications with a passion for solving real-world problems through technology.' }}
                    </p>

                    <!-- Technology Badges -->
                    <ul class="mt-6 flex flex-wrap gap-2" aria-label="Core technologies">
                        @foreach($techBadges as $badge)
                            <li class="inline-flex items-center gap-1.5 rounded-xl border border-white/10 bg-[#0D1025]/85 px-3 py-1.5 text-xs font-medium text-[#E2E8F0] shadow-sm">
                                <span class="h-1.5 w-1.5 rounded-full bg-[#8657F5]" aria-hidden="true"></span>
                                {{ $badge }}
                            </li>
                        @endforeach
                    </ul>

                    <!-- Primary Action Buttons -->
                    <div class="mt-8 flex flex-wrap items-center gap-3.5">
                        <a href="#portfolio" class="btn-primary-glow">
                            <span>View Projects</span>
                            <i data-lucide="arrow-right" class="h-4 w-4" aria-hidden="true"></i>
                        </a>
                        <a href="#contact" class="btn-secondary-glass">
                            <i data-lucide="mail" class="h-4 w-4 text-[#B05CFF]" aria-hidden="true"></i>
                            <span>Contact Me</span>
                        </a>
                        <a href="{{ route('cv.download') }}" class="btn-secondary-glass">
                            <i data-lucide="download" class="h-4 w-4 text-[#8657F5]" aria-hidden="true"></i>
                            <span>Download CV</span>
                        </a>
                    </div>

                    <!-- Social Icons -->
                    @if($socialLinks->isNotEmpty())
                        <div class="mt-8 flex items-center gap-4">
                            <span class="text-xs font-medium uppercase tracking-wider text-[#A5A5B8]">Connect</span>
                            <span class="h-px w-8 bg-white/15" aria-hidden="true"></span>
                            <div class="flex items-center gap-2.5">
                                @foreach($socialLinks as $social)
                                    <a
                                        href="{{ $social->url }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        aria-label="{{ $social->platform }}"
                                        class="inline-flex h-11 w-11 items-center justify-center rounded-xl border border-white/10 bg-[#0D1025]/80 text-[#A5A5B8] transition hover:-translate-y-0.5 hover:border-[#8657F5]/60 hover:text-white hover:shadow-[0_0_24px_rgba(134,87,245,0.4)]"
                                    >
                                        <x-tech-icon :name="$social->icon_key" class="h-5 w-5" />
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Right Animated Developer Illustration -->
                <div class="lg:col-span-6" data-aos="fade-left" data-aos-delay="120">
                    <x-hero-illustration />
                </div>
            </div>
        </div>
    </section>

    <!-- 2. ABOUT ME SECTION -->
    <section id="about" tabindex="-1" class="relative py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="text-center" data-aos="fade-up">
                <p class="text-xs font-semibold uppercase tracking-[0.22em] text-[#B05CFF]">
                    {{ $profile?->about_subtitle ?: 'Get to Know Me' }}
                </p>
                <h2 class="mt-2 text-3xl font-bold tracking-tight text-white font-display sm:text-4xl">
                    {{ $profile?->about_heading ?: 'About Me' }}
                </h2>
            </div>

            <div class="mt-12 grid items-center gap-10 lg:grid-cols-12">
                <!-- Profile Photo Card -->
                <div class="lg:col-span-5" data-aos="fade-right">
                    <div class="glass-card relative mx-auto max-w-sm overflow-hidden rounded-3xl p-3">
                        <div class="pointer-events-none absolute -inset-1 rounded-3xl bg-gradient-to-br from-[#8657F5]/30 via-transparent to-[#B05CFF]/30 opacity-60 blur-xl" aria-hidden="true"></div>
                        <div class="relative overflow-hidden rounded-2xl border border-white/10 bg-[#070817]">
                            <img
                                src="{{ $profile?->profile_image_url ?: asset('images/profile-avatar.svg') }}"
                                alt="{{ $profile?->full_name ?: 'Hari Singh Thagunna' }} profile photograph"
                                loading="lazy"
                                width="400"
                                height="400"
                                class="aspect-square w-full object-cover"
                            >
                        </div>
                        <div class="relative mt-3 flex items-center justify-between rounded-xl border border-white/10 bg-[#070817]/75 px-4 py-3 text-xs">
                            <div>
                                <p class="font-semibold text-white">{{ $profile?->full_name ?: 'Hari Singh Thagunna' }}</p>
                                <p class="text-[#A5A5B8]">{{ $profile?->location ?: 'Bedkot, Kanchanpur, Nepal' }}</p>
                            </div>
                            <span class="rounded-full border border-[#8657F5]/40 bg-[#8657F5]/15 px-3 py-1 font-medium text-[#D8B4FE]">
                                BCA Student
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Biography & Highlights -->
                <div class="lg:col-span-7" data-aos="fade-left">
                    <div class="glass-card rounded-3xl p-6 sm:p-8">
                        <div class="space-y-4 text-base leading-relaxed text-[#C7C7DA]">
                            @foreach(preg_split('/\R{2,}/', trim($profile?->bio ?? '')) as $paragraph)
                                @if(filled($paragraph))
                                    <p>{{ $paragraph }}</p>
                                @endif
                            @endforeach
                        </div>

                        <!-- Quick Summary Cards -->
                        <div class="mt-8 grid gap-4 sm:grid-cols-2">
                            <div class="rounded-2xl border border-white/10 bg-[#070817]/65 p-4">
                                <div class="flex items-center gap-3">
                                    <div class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-[#8657F5]/15 text-[#B05CFF]">
                                        <i data-lucide="graduation-cap" class="h-5 w-5" aria-hidden="true"></i>
                                    </div>
                                    <div>
                                        <p class="text-xs uppercase tracking-wider text-[#A5A5B8]">Education</p>
                                        <p class="text-sm font-semibold text-white">BCA (Pursuing)</p>
                                    </div>
                                </div>
                                <p class="mt-2 text-xs text-[#A5A5B8]">
                                    National Academy of Science &amp; Technology College • Pokhara University
                                </p>
                            </div>

                            <div class="rounded-2xl border border-[#8657F5]/30 bg-gradient-to-br from-[#8657F5]/15 to-[#B05CFF]/5 p-4">
                                <div class="flex items-center gap-3">
                                    <div class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-[#B05CFF]/20 text-[#E9D5FF]">
                                        <i data-lucide="award" class="h-5 w-5" aria-hidden="true"></i>
                                    </div>
                                    <div>
                                        <p class="text-xs uppercase tracking-wider text-[#D8B4FE]">Achievement</p>
                                        <p class="text-sm font-semibold text-white">Full Scholarship (2022)</p>
                                    </div>
                                </div>
                                <p class="mt-2 text-xs text-[#D8D8E8]">
                                    Full Scholarship for BCA from Pokhara University.
                                </p>
                            </div>
                        </div>

                        <div class="mt-8 flex flex-wrap items-center gap-4">
                            <a href="{{ route('cv.download') }}" class="btn-primary-glow">
                                <i data-lucide="download" class="h-4 w-4" aria-hidden="true"></i>
                                <span>Download CV</span>
                            </a>
                            <a href="#contact" class="btn-secondary-glass">
                                <span>Get in Touch</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. TECHNICAL SKILLS SECTION -->
    <section id="skills" tabindex="-1" class="relative py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="text-center" data-aos="fade-up">
                <p class="text-xs font-semibold uppercase tracking-[0.22em] text-[#B05CFF]">
                    Capabilities &amp; Stack
                </p>
                <h2 class="mt-2 text-3xl font-bold tracking-tight text-white font-display sm:text-4xl">
                    Technical Skills
                </h2>
                <p class="mx-auto mt-3 max-w-2xl text-sm text-[#A5A5B8] sm:text-base">
                    Technologies, databases, tools, and engineering fundamentals I work with to build reliable software.
                </p>
            </div>

            <div class="mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach($skillCategories as $index => $category)
                    <article
                        class="glass-card glass-card-interactive rounded-2xl p-6"
                        data-aos="fade-up"
                        data-aos-delay="{{ ($index % 3) * 80 }}"
                    >
                        <div class="flex items-center gap-3.5">
                            <div class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-[#8657F5]/35 bg-[#8657F5]/15 text-[#B05CFF]">
                                <i data-lucide="{{ $category->icon ?: 'code-2' }}" class="h-5 w-5" aria-hidden="true"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-white font-display">{{ $category->name }}</h3>
                                @if($category->description)
                                    <p class="text-xs text-[#A5A5B8]">{{ $category->description }}</p>
                                @endif
                            </div>
                        </div>

                        <ul class="mt-5 flex flex-wrap gap-2.5">
                            @foreach($category->skills as $skill)
                                <li class="inline-flex items-center gap-2 rounded-xl border border-white/10 bg-[#070817]/70 px-3 py-2 text-xs font-medium text-[#E2E8F0] transition hover:border-[#8657F5]/50 hover:bg-[#8657F5]/10">
                                    <x-tech-icon :name="$skill->icon_key ?: $skill->name" class="h-4 w-4" />
                                    <span>{{ $skill->name }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 4. EDUCATION & ACHIEVEMENTS SECTION -->
    <section id="education" tabindex="-1" class="relative py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-12 lg:grid-cols-12">
                <!-- Vertical Education Timeline -->
                <div class="lg:col-span-7" data-aos="fade-up">
                    <p class="text-xs font-semibold uppercase tracking-[0.22em] text-[#B05CFF]">
                        Academic Background
                    </p>
                    <h2 class="mt-2 text-3xl font-bold tracking-tight text-white font-display sm:text-4xl">
                        Education
                    </h2>

                    <ol class="timeline-line mt-10 space-y-6">
                        @foreach($educations as $edu)
                            <li class="relative pl-12">
                                <span
                                    class="absolute left-2 top-5 flex h-5 w-5 items-center justify-center rounded-full border-2 border-[#B05CFF] bg-[#070817] shadow-[0_0_16px_rgba(176,92,255,0.75)]"
                                    aria-hidden="true"
                                >
                                    <span class="h-2 w-2 rounded-full bg-[#B05CFF]"></span>
                                </span>

                                <div class="glass-card glass-card-interactive rounded-2xl p-6">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <span class="inline-flex items-center rounded-full border border-[#8657F5]/35 bg-[#8657F5]/15 px-3 py-1 text-xs font-semibold text-[#E2D9FF]">
                                            {{ $edu->status ?: 'Completed' }}
                                            @if($edu->completion_year)
                                                • {{ $edu->completion_year }}
                                            @endif
                                        </span>

                                        @if($edu->gpa)
                                            <span class="rounded-lg border border-white/10 bg-white/5 px-2.5 py-1 font-mono text-xs font-semibold text-emerald-300">
                                                GPA: {{ $edu->gpa }}
                                            </span>
                                        @endif
                                    </div>

                                    <h3 class="mt-3 text-lg font-bold text-white font-display">
                                        {{ $edu->degree }}
                                    </h3>
                                    <p class="mt-1 text-sm font-medium text-[#D1D1E4]">
                                        {{ $edu->institution }}
                                    </p>
                                    <p class="text-xs text-[#A5A5B8]">
                                        {{ $edu->board_university }}
                                    </p>

                                    @if($edu->description)
                                        <p class="mt-3 text-sm leading-relaxed text-[#A5A5B8]">
                                            {{ $edu->description }}
                                        </p>
                                    @endif

                                    @if($edu->highlight)
                                        <div class="mt-4 inline-flex items-center gap-2 rounded-xl border border-[#B05CFF]/35 bg-[#B05CFF]/10 px-3.5 py-2 text-xs font-semibold text-[#F3E8FF]">
                                            <i data-lucide="award" class="h-4 w-4 text-[#B05CFF]" aria-hidden="true"></i>
                                            <span>{{ $edu->highlight }}</span>
                                        </div>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </div>

                <!-- Achievements Column -->
                <div id="achievements" class="lg:col-span-5" data-aos="fade-up" data-aos-delay="120">
                    <p class="text-xs font-semibold uppercase tracking-[0.22em] text-[#B05CFF]">
                        Honors &amp; Recognition
                    </p>
                    <h2 class="mt-2 text-3xl font-bold tracking-tight text-white font-display sm:text-4xl">
                        Achievements
                    </h2>

                    <div class="mt-10 space-y-6">
                        @foreach($achievements as $achievement)
                            <article class="glass-card glass-card-interactive relative overflow-hidden rounded-3xl p-7">
                                <div class="pointer-events-none absolute -top-12 -right-12 h-40 w-40 rounded-full bg-[#8657F5]/25 blur-3xl" aria-hidden="true"></div>
                                <div class="relative">
                                    <div class="flex items-center justify-between gap-3">
                                        <div class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-[#8657F5] to-[#B05CFF] text-white shadow-[0_10px_28px_rgba(134,87,245,0.45)]">
                                            <i data-lucide="trophy" class="h-6 w-6" aria-hidden="true"></i>
                                        </div>
                                        @if($achievement->badge_text || $achievement->year)
                                            <span class="rounded-full border border-[#B05CFF]/40 bg-[#B05CFF]/15 px-3.5 py-1 text-xs font-semibold text-[#F3E8FF]">
                                                {{ $achievement->badge_text ?: $achievement->year }}
                                            </span>
                                        @endif
                                    </div>

                                    <h3 class="mt-5 text-xl font-bold text-white font-display">
                                        {{ $achievement->title }}
                                    </h3>

                                    @if($achievement->issuer)
                                        <p class="mt-1 text-sm font-medium text-[#B05CFF]">
                                            {{ $achievement->issuer }}
                                        </p>
                                    @endif

                                    <p class="mt-3 text-sm leading-relaxed text-[#A5A5B8]">
                                        {{ $achievement->description }}
                                    </p>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. PROJECT PORTFOLIO SECTION -->
    <section id="portfolio" tabindex="-1" class="relative py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col items-start justify-between gap-6 md:flex-row md:items-end" data-aos="fade-up">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.22em] text-[#B05CFF]">
                        Selected Work
                    </p>
                    <h2 class="mt-2 text-3xl font-bold tracking-tight text-white font-display sm:text-4xl">
                        My Recent Projects
                    </h2>
                    <p class="mt-2 max-w-2xl text-sm text-[#A5A5B8] sm:text-base">
                        Some of the projects I have developed using modern technologies.
                    </p>
                </div>
            </div>

            <div class="mt-12 grid gap-7 md:grid-cols-2 lg:grid-cols-3">
                @foreach($projects as $index => $project)
                    <x-project-card :project="$project" :delay="($index % 3) * 80" />
                @endforeach
            </div>
        </div>
    </section>

    <!-- 5.5. BLOG SECTION -->
    <section id="blog" tabindex="-1" class="relative py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col items-start justify-between gap-6 md:flex-row md:items-end" data-aos="fade-up">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.22em] text-[#B05CFF]">
                        Articles &amp; Tutorials
                    </p>
                    <h2 class="mt-2 text-3xl font-bold tracking-tight text-white font-display sm:text-4xl">
                        Latest from the Blog
                    </h2>
                    <p class="mt-2 max-w-2xl text-sm text-[#A5A5B8] sm:text-base">
                        Sharing what I learn about Laravel, PHP, MySQL, and SEO-friendly web development.
                    </p>
                </div>

                <a href="{{ route('blog.index') }}" class="btn-secondary-glass !py-2.5 !text-sm">
                    <span>View All Articles</span>
                    <i data-lucide="arrow-right" class="h-4 w-4 text-[#B05CFF]" aria-hidden="true"></i>
                </a>
            </div>

            @if($posts->isNotEmpty())
                <div class="mt-12 grid gap-7 md:grid-cols-2 lg:grid-cols-3">
                    @foreach($posts as $index => $post)
                        <x-blog-card :post="$post" :delay="($index % 3) * 80" />
                    @endforeach
                </div>
            @else
                <div class="glass-card mt-10 rounded-2xl p-8 text-center text-sm text-[#A5A5B8]">
                    New technical articles are coming soon.
                </div>
            @endif
        </div>
    </section>

    <!-- 6. CONTACT SECTION -->
    <section id="contact" tabindex="-1" class="relative py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="text-center" data-aos="fade-up">
                <p class="text-xs font-semibold uppercase tracking-[0.22em] text-[#B05CFF]">
                    Get In Touch
                </p>
                <h2 class="mt-2 text-3xl font-bold tracking-tight text-white font-display sm:text-4xl">
                    Let's Work Together
                </h2>
                <p class="mx-auto mt-3 max-w-xl text-sm text-[#A5A5B8] sm:text-base">
                    Have a project or opportunity? Feel free to contact me.
                </p>
            </div>

            <div class="mt-12 grid gap-8 lg:grid-cols-12">
                <!-- Contact Information -->
                <div class="space-y-5 lg:col-span-5" data-aos="fade-right">
                    <div class="glass-card rounded-3xl p-6 sm:p-8">
                        <h3 class="text-lg font-bold text-white font-display">Contact Information</h3>
                        <p class="mt-1 text-sm text-[#A5A5B8]">
                            Open to junior developer roles, internships, and collaborative web projects.
                        </p>

                        <dl class="mt-6 space-y-4">
                            <div class="flex items-start gap-4 rounded-2xl border border-white/10 bg-[#070817]/60 p-4">
                                <div class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#8657F5]/15 text-[#B05CFF]">
                                    <i data-lucide="user" class="h-5 w-5" aria-hidden="true"></i>
                                </div>
                                <div>
                                    <dt class="text-xs uppercase tracking-wider text-[#A5A5B8]">Name</dt>
                                    <dd class="mt-0.5 text-sm font-semibold text-white">{{ $profile?->full_name ?: 'Hari Singh Thagunna' }}</dd>
                                </div>
                            </div>

                            <div class="flex items-start gap-4 rounded-2xl border border-white/10 bg-[#070817]/60 p-4">
                                <div class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#8657F5]/15 text-[#B05CFF]">
                                    <i data-lucide="map-pin" class="h-5 w-5" aria-hidden="true"></i>
                                </div>
                                <div>
                                    <dt class="text-xs uppercase tracking-wider text-[#A5A5B8]">Location</dt>
                                    <dd class="mt-0.5 text-sm font-semibold text-white">{{ $profile?->location ?: 'Bedkot, Kanchanpur, Nepal' }}</dd>
                                </div>
                            </div>

                            <div class="flex items-start gap-4 rounded-2xl border border-white/10 bg-[#070817]/60 p-4">
                                <div class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#8657F5]/15 text-[#B05CFF]">
                                    <i data-lucide="mail" class="h-5 w-5" aria-hidden="true"></i>
                                </div>
                                <div class="min-w-0">
                                    <dt class="text-xs uppercase tracking-wider text-[#A5A5B8]">Email</dt>
                                    <dd class="mt-0.5 truncate text-sm font-semibold text-white">
                                        <a href="mailto:{{ $profile?->email ?: 'harithagunna829@gmail.com' }}" class="hover:text-[#B05CFF]">
                                            {{ $profile?->email ?: 'harithagunna829@gmail.com' }}
                                        </a>
                                    </dd>
                                </div>
                            </div>

                            <div class="flex items-start gap-4 rounded-2xl border border-white/10 bg-[#070817]/60 p-4">
                                <div class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#8657F5]/15 text-[#B05CFF]">
                                    <i data-lucide="phone" class="h-5 w-5" aria-hidden="true"></i>
                                </div>
                                <div>
                                    <dt class="text-xs uppercase tracking-wider text-[#A5A5B8]">Phone</dt>
                                    <dd class="mt-0.5 text-sm font-semibold text-white">
                                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $profile?->phone ?: '+9779868715097') }}" class="hover:text-[#B05CFF]">
                                            {{ $profile?->phone ?: '+977-9868715097' }}
                                        </a>
                                    </dd>
                                </div>
                            </div>
                        </dl>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="lg:col-span-7" data-aos="fade-left">
                    <form
                        id="contact-form"
                        action="{{ route('contact.store') }}"
                        method="POST"
                        aria-labelledby="contact-form-heading"
                        class="glass-card rounded-3xl p-6 sm:p-8"
                    >
                        @csrf
                        <h3 id="contact-form-heading" class="text-lg font-bold text-white font-display">
                            Send a Message
                        </h3>

                        <!-- Honeypot anti-spam field (non-autofillable name & hidden from browsers/assistive tech) -->
                        <div hidden aria-hidden="true" style="display: none !important;">
                            <label for="contact-hp-token">Leave this field blank</label>
                            <input type="text" id="contact-hp-token" name="contact_hp_token" tabindex="-1" autocomplete="new-password" value="">
                        </div>
                        <input type="hidden" name="form_started_at" value="{{ time() }}">

                        @if(session('contact_success'))
                            <div class="mt-4 rounded-xl border border-emerald-400/40 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200" role="status">
                                {{ session('contact_success') }}
                            </div>
                        @endif

                        @if($errors->any())
                            <div class="mt-4 rounded-xl border border-red-400/40 bg-red-500/10 px-4 py-3 text-sm text-red-200" role="alert">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <div class="mt-6 grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="contact-name" class="mb-2 block text-sm font-medium text-[#E2E8F0]">
                                    Full Name <span class="text-[#B05CFF]" aria-hidden="true">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="contact-name"
                                    name="name"
                                    value="{{ old('name') }}"
                                    required
                                    minlength="2"
                                    maxlength="120"
                                    autocomplete="name"
                                    enterkeyhint="next"
                                    placeholder="Your full name"
                                    data-error="contact-name-error"
                                    class="form-field-input"
                                >
                                <div id="contact-name-error" class="field-error-msg">
                                    <span role="img" aria-label="Error">!</span> Please enter your full name (at least 2 characters).
                                </div>
                            </div>

                            <div>
                                <label for="contact-email" class="mb-2 block text-sm font-medium text-[#E2E8F0]">
                                    Email Address <span class="text-[#B05CFF]" aria-hidden="true">*</span>
                                </label>
                                <input
                                    type="email"
                                    id="contact-email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    required
                                    maxlength="150"
                                    autocomplete="email"
                                    autocorrect="off"
                                    autocapitalize="none"
                                    spellcheck="false"
                                    enterkeyhint="next"
                                    placeholder="you@example.com"
                                    data-error="contact-email-error"
                                    class="form-field-input"
                                >
                                <div id="contact-email-error" class="field-error-msg">
                                    <span role="img" aria-label="Error">!</span> Enter an email address in the format you@example.com.
                                </div>
                            </div>
                        </div>

                        <div class="mt-5">
                            <label for="contact-subject" class="mb-2 block text-sm font-medium text-[#E2E8F0]">
                                Subject <span class="text-[#B05CFF]" aria-hidden="true">*</span>
                            </label>
                            <input
                                type="text"
                                id="contact-subject"
                                name="subject"
                                value="{{ old('subject') }}"
                                required
                                minlength="3"
                                maxlength="180"
                                enterkeyhint="next"
                                placeholder="Project inquiry, internship, or collaboration"
                                data-error="contact-subject-error"
                                class="form-field-input"
                            >
                            <div id="contact-subject-error" class="field-error-msg">
                                <span role="img" aria-label="Error">!</span> Please enter a subject (at least 3 characters).
                            </div>
                        </div>

                        <div class="mt-5">
                            <label for="contact-message" class="mb-2 block text-sm font-medium text-[#E2E8F0]">
                                Message <span class="text-[#B05CFF]" aria-hidden="true">*</span>
                            </label>
                            <textarea
                                id="contact-message"
                                name="message"
                                rows="5"
                                required
                                minlength="10"
                                maxlength="3000"
                                placeholder="Tell me about your project or opportunity..."
                                data-error="contact-message-error"
                                class="form-field-input min-h-[140px] resize-y"
                            >{{ old('message') }}</textarea>
                            <div id="contact-message-error" class="field-error-msg">
                                <span role="img" aria-label="Error">!</span> Please write a message of at least 10 characters.
                            </div>
                        </div>

                        <div id="contact-form-status" role="status" aria-live="polite" class="hidden"></div>

                        <div class="mt-6">
                            <button type="submit" id="contact-submit-btn" class="btn-primary-glow w-full sm:w-auto">
                                <i data-lucide="send" class="h-4 w-4" aria-hidden="true"></i>
                                <span>Send Message</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
