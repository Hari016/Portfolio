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
    <title>Admin Login | Hari Singh Thagunna</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-[#070817] p-4 text-white antialiased">
    <div class="portfolio-backdrop" aria-hidden="true"></div>
    <div class="portfolio-grid-overlay" aria-hidden="true"></div>

    <main class="w-full max-w-md">
        <div class="glass-card rounded-3xl p-7 sm:p-9">
            <div class="text-center">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-lg font-bold font-display text-white">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-[#8657F5] to-[#B05CFF] text-sm font-extrabold shadow-lg shadow-[#8657F5]/35">
                        H
                    </span>
                    <span>Hari<span class="text-[#B05CFF]">.</span></span>
                </a>
                <h1 class="mt-5 text-2xl font-bold text-white font-display">Admin Sign In</h1>
                <p class="mt-1.5 text-sm text-[#A5A5B8]">
                    Manage projects, skills, education, profile, and messages.
                </p>
            </div>

            @if(session('status'))
                <div class="mt-5 rounded-xl border border-emerald-400/35 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200" role="status">
                    {{ session('status') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mt-5 rounded-xl border border-red-400/35 bg-red-500/10 px-4 py-3 text-sm text-red-200" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('admin.login.attempt') }}" method="POST" class="mt-6 space-y-5">
                @csrf

                <div>
                    <label for="email" class="mb-2 block text-sm font-medium text-[#E2E8F0]">Email Address</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="username"
                        autocorrect="off"
                        autocapitalize="none"
                        spellcheck="false"
                        placeholder="admin@harithagunna.com"
                        class="form-field-input"
                    >
                </div>

                <div>
                    <div class="mb-2 flex items-center justify-between">
                        <label for="password" class="block text-sm font-medium text-[#E2E8F0]">Password</label>
                        <button
                            type="button"
                            id="toggle-admin-password"
                            aria-pressed="false"
                            class="text-xs font-medium text-[#B05CFF] hover:text-white"
                        >
                            Show password
                        </button>
                    </div>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="••••••••••••"
                        class="form-field-input"
                    >
                </div>

                <div class="flex items-center gap-2.5">
                    <input
                        type="checkbox"
                        id="remember"
                        name="remember"
                        value="1"
                        class="h-4 w-4 rounded border-white/20 bg-[#070817] accent-[#8657F5]"
                    >
                    <label for="remember" class="text-sm text-[#A5A5B8]">Keep me signed in</label>
                </div>

                <button type="submit" class="btn-primary-glow w-full">
                    <i data-lucide="lock" class="h-4 w-4" aria-hidden="true"></i>
                    <span>Sign In to Dashboard</span>
                </button>
            </form>

            <div class="mt-6 text-center">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-xs font-medium text-[#A5A5B8] hover:text-white">
                    <i data-lucide="arrow-left" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span>Back to Portfolio</span>
                </a>
            </div>
        </div>
    </main>

    <script>
        document.getElementById('toggle-admin-password')?.addEventListener('click', (e) => {
            const btn = e.currentTarget;
            const input = document.getElementById('password');
            const isMasked = input.type === 'password';
            input.type = isMasked ? 'text' : 'password';
            btn.setAttribute('aria-pressed', isMasked ? 'true' : 'false');
            btn.textContent = isMasked ? 'Hide password' : 'Show password';
        });
    </script>
</body>
</html>
