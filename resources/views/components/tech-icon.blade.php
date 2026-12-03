@props(['name' => 'code', 'class' => 'h-5 w-5'])

@php
    $key = strtolower(trim((string) $name));
@endphp

@switch($key)
    @case('github')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.53 1.032 1.53 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z"/>
        </svg>
        @break

    @case('linkedin')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77Z"/>
        </svg>
        @break

    @case('instagram')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect width="20" height="20" x="2" y="2" rx="5" ry="5"/>
            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/>
            <line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/>
        </svg>
        @break

    @case('laravel')
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" fill="none" stroke="#FF2D20" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3z"/>
            <path d="m12 12 8-4.5M12 12v9M12 12 4 7.5"/>
        </svg>
        @break

    @case('php')
        <span {{ $attributes->merge(['class' => 'inline-flex items-center justify-center rounded-md bg-[#777BB4]/20 px-1.5 py-0.5 font-mono text-[10px] font-bold text-[#A8B0FF]']) }} aria-hidden="true">PHP</span>
        @break

    @case('javascript')
        <span {{ $attributes->merge(['class' => 'inline-flex items-center justify-center rounded-md bg-[#F7DF1E]/20 px-1.5 py-0.5 font-mono text-[10px] font-bold text-[#F7DF1E]']) }} aria-hidden="true">JS</span>
        @break

    @case('java')
        <i data-lucide="coffee" {{ $attributes->merge(['class' => $class . ' text-orange-400']) }} aria-hidden="true"></i>
        @break

    @case('c')
        <span {{ $attributes->merge(['class' => 'inline-flex items-center justify-center rounded-md bg-sky-500/20 px-1.5 py-0.5 font-mono text-[11px] font-bold text-sky-300']) }} aria-hidden="true">C</span>
        @break

    @case('cpp')
        <span {{ $attributes->merge(['class' => 'inline-flex items-center justify-center rounded-md bg-blue-500/20 px-1 py-0.5 font-mono text-[10px] font-bold text-blue-300']) }} aria-hidden="true">C++</span>
        @break

    @case('vbnet')
        <span {{ $attributes->merge(['class' => 'inline-flex items-center justify-center rounded-md bg-purple-500/20 px-1 py-0.5 font-mono text-[10px] font-bold text-purple-300']) }} aria-hidden="true">VB</span>
        @break

    @case('html5')
        <i data-lucide="file-code-2" {{ $attributes->merge(['class' => $class . ' text-orange-400']) }} aria-hidden="true"></i>
        @break

    @case('css3')
        <i data-lucide="palette" {{ $attributes->merge(['class' => $class . ' text-sky-400']) }} aria-hidden="true"></i>
        @break

    @case('bootstrap')
        <span {{ $attributes->merge(['class' => 'inline-flex items-center justify-center rounded-md bg-[#7952B3]/25 px-1.5 py-0.5 font-mono text-[11px] font-bold text-[#C29FFA]']) }} aria-hidden="true">B</span>
        @break

    @case('mysql')
    @case('sqlite')
    @case('sqlserver')
    @case('oracle')
    @case('dbms')
        <i data-lucide="database" {{ $attributes->merge(['class' => $class . ' text-[#B05CFF]']) }} aria-hidden="true"></i>
        @break

    @case('git')
        <i data-lucide="git-branch" {{ $attributes->merge(['class' => $class . ' text-orange-400']) }} aria-hidden="true"></i>
        @break

    @case('vscode')
        <i data-lucide="terminal" {{ $attributes->merge(['class' => $class . ' text-sky-400']) }} aria-hidden="true"></i>
        @break

    @case('api')
    @case('integration')
        <i data-lucide="webhook" {{ $attributes->merge(['class' => $class . ' text-[#8657F5]']) }} aria-hidden="true"></i>
        @break

    @case('auth')
        <i data-lucide="shield-check" {{ $attributes->merge(['class' => $class . ' text-emerald-400']) }} aria-hidden="true"></i>
        @break

    @case('oop')
        <i data-lucide="blocks" {{ $attributes->merge(['class' => $class . ' text-[#B05CFF]']) }} aria-hidden="true"></i>
        @break

    @case('dsa')
        <i data-lucide="network" {{ $attributes->merge(['class' => $class . ' text-sky-400']) }} aria-hidden="true"></i>
        @break

    @case('crud')
        <i data-lucide="layers" {{ $attributes->merge(['class' => $class . ' text-violet-400']) }} aria-hidden="true"></i>
        @break

    @case('responsive')
        <i data-lucide="smartphone" {{ $attributes->merge(['class' => $class . ' text-sky-400']) }} aria-hidden="true"></i>
        @break

    @default
        <i data-lucide="sparkles" {{ $attributes->merge(['class' => $class . ' text-[#B05CFF]']) }} aria-hidden="true"></i>
@endswitch
