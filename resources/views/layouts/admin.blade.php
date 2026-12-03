<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#070817">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <title>{{ $title ? $title . ' | Admin Dashboard' : 'Admin Dashboard | Hari Portfolio' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#070817] text-white antialiased">
    <div class="portfolio-backdrop" aria-hidden="true"></div>
    <div class="portfolio-grid-overlay" aria-hidden="true"></div>

    @php
        $unreadCount = \App\Models\ContactMessage::query()->where('is_read', false)->count();
    @endphp

    <div class="flex min-h-screen flex-col lg:flex-row">
        <!-- Sidebar -->
        <aside class="w-full shrink-0 border-b border-white/10 bg-[#0D1025]/85 backdrop-blur-xl lg:w-64 lg:border-r lg:border-b-0">
            <div class="flex items-center justify-between px-5 py-4 lg:py-6">
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2.5 text-lg font-bold font-display text-white">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-to-br from-[#8657F5] to-[#B05CFF] text-xs font-extrabold">H</span>
                    <span>Portfolio Admin</span>
                </a>
                <a href="{{ route('home') }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1 rounded-lg border border-white/10 px-2.5 py-1.5 text-xs text-[#A5A5B8] hover:text-white lg:hidden">
                    <span>View Site</span>
                    <i data-lucide="external-link" class="h-3.5 w-3.5" aria-hidden="true"></i>
                </a>
            </div>

            <nav aria-label="Admin navigation" class="flex gap-1.5 overflow-x-auto px-4 pb-4 lg:flex-col lg:px-4 lg:pb-6">
                <a
                    href="{{ route('admin.dashboard') }}"
                    class="inline-flex shrink-0 items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#8657F5]/20 text-white border border-[#8657F5]/40' : 'text-[#A5A5B8] hover:bg-white/5 hover:text-white' }}"
                >
                    <i data-lucide="layout-dashboard" class="h-4 w-4" aria-hidden="true"></i>
                    <span>Dashboard</span>
                </a>

                <a
                    href="{{ route('admin.projects.index') }}"
                    class="inline-flex shrink-0 items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-medium transition {{ request()->routeIs('admin.projects.*') ? 'bg-[#8657F5]/20 text-white border border-[#8657F5]/40' : 'text-[#A5A5B8] hover:bg-white/5 hover:text-white' }}"
                >
                    <i data-lucide="folder-kanban" class="h-4 w-4" aria-hidden="true"></i>
                    <span>Projects</span>
                </a>

                <a
                    href="{{ route('admin.posts.index') }}"
                    class="inline-flex shrink-0 items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-medium transition {{ request()->routeIs('admin.posts.*') ? 'bg-[#8657F5]/20 text-white border border-[#8657F5]/40' : 'text-[#A5A5B8] hover:bg-white/5 hover:text-white' }}"
                >
                    <i data-lucide="file-text" class="h-4 w-4" aria-hidden="true"></i>
                    <span>Blog Posts</span>
                </a>

                <a
                    href="{{ route('admin.skills.index') }}"
                    class="inline-flex shrink-0 items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-medium transition {{ request()->routeIs('admin.skills.*') ? 'bg-[#8657F5]/20 text-white border border-[#8657F5]/40' : 'text-[#A5A5B8] hover:bg-white/5 hover:text-white' }}"
                >
                    <i data-lucide="code-2" class="h-4 w-4" aria-hidden="true"></i>
                    <span>Skills</span>
                </a>

                <a
                    href="{{ route('admin.education.index') }}"
                    class="inline-flex shrink-0 items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-medium transition {{ request()->routeIs('admin.education.*') ? 'bg-[#8657F5]/20 text-white border border-[#8657F5]/40' : 'text-[#A5A5B8] hover:bg-white/5 hover:text-white' }}"
                >
                    <i data-lucide="book-open" class="h-4 w-4" aria-hidden="true"></i>
                    <span>Education</span>
                </a>

                <a
                    href="{{ route('admin.profile.edit') }}"
                    class="inline-flex shrink-0 items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-medium transition {{ request()->routeIs('admin.profile.*') ? 'bg-[#8657F5]/20 text-white border border-[#8657F5]/40' : 'text-[#A5A5B8] hover:bg-white/5 hover:text-white' }}"
                >
                    <i data-lucide="settings" class="h-4 w-4" aria-hidden="true"></i>
                    <span>Profile &amp; Links</span>
                </a>

                <a
                    href="{{ route('admin.messages.index') }}"
                    class="inline-flex shrink-0 items-center justify-between gap-3 rounded-xl px-3.5 py-2.5 text-sm font-medium transition {{ request()->routeIs('admin.messages.*') ? 'bg-[#8657F5]/20 text-white border border-[#8657F5]/40' : 'text-[#A5A5B8] hover:bg-white/5 hover:text-white' }}"
                >
                    <span class="inline-flex items-center gap-3">
                        <i data-lucide="inbox" class="h-4 w-4" aria-hidden="true"></i>
                        <span>Messages</span>
                    </span>
                    @if($unreadCount > 0)
                        <span class="rounded-full bg-[#B05CFF] px-2 py-0.5 text-[11px] font-bold text-white">
                            {{ $unreadCount }}
                        </span>
                    @endif
                </a>
            </nav>

            <div class="hidden border-t border-white/10 p-4 lg:block">
                <a
                    href="{{ route('home') }}"
                    target="_blank"
                    rel="noopener"
                    class="mb-2 flex items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-3 py-2 text-xs font-medium text-[#E2E8F0] transition hover:border-[#8657F5]/50 hover:text-white"
                >
                    <i data-lucide="external-link" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span>View Public Portfolio</span>
                </a>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button
                        type="submit"
                        class="flex w-full items-center justify-center gap-2 rounded-xl border border-red-400/20 bg-red-500/10 px-3 py-2 text-xs font-semibold text-red-200 transition hover:bg-red-500/20"
                    >
                        <i data-lucide="log-out" class="h-3.5 w-3.5" aria-hidden="true"></i>
                        <span>Sign Out</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Workspace -->
        <div class="flex-1">
            <header class="border-b border-white/10 bg-[#0D1025]/50 px-5 py-4 backdrop-blur-md sm:px-8">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <h1 class="text-xl font-bold text-white font-display">{{ $title ?? 'Dashboard' }}</h1>
                    <div class="flex items-center gap-3">
                        <span class="text-xs text-[#A5A5B8]">Signed in as <strong class="text-white">{{ auth()->user()?->name }}</strong></span>
                        <form action="{{ route('admin.logout') }}" method="POST" class="lg:hidden">
                            @csrf
                            <button type="submit" class="rounded-lg border border-red-400/30 bg-red-500/10 px-3 py-1.5 text-xs font-semibold text-red-200">
                                Sign Out
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <main class="mx-auto max-w-6xl p-5 sm:p-8">
                @if(session('success'))
                    <div class="mb-6 rounded-xl border border-emerald-400/35 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200" role="status">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-6 rounded-xl border border-red-400/35 bg-red-500/10 px-4 py-3 text-sm text-red-200" role="alert">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
