<x-admin-layout title="Read Message">
    <div class="mb-6 flex items-center justify-between">
        <a href="{{ route('admin.messages.index') }}" class="inline-flex items-center gap-2 text-sm text-[#A5A5B8] hover:text-white">
            <i data-lucide="arrow-left" class="h-4 w-4" aria-hidden="true"></i>
            <span>Back to Inbox</span>
        </a>

        <div class="flex items-center gap-2.5">
            <form action="{{ route('admin.messages.toggle-read', $message) }}" method="POST">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn-secondary-glass !rounded-xl !py-2 !text-xs">
                    {{ $message->is_read ? 'Mark as Unread' : 'Mark as Read' }}
                </button>
            </form>
            <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" onsubmit="return confirm('Delete this message permanently?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="rounded-xl border border-red-400/30 bg-red-500/15 px-4 py-2 text-xs font-semibold text-red-200 hover:bg-red-500/25">
                    Delete
                </button>
            </form>
        </div>
    </div>

    <div class="glass-card rounded-2xl p-6 sm:p-8">
        <div class="border-b border-white/10 pb-5">
            <span class="rounded-full border border-[#8657F5]/35 bg-[#8657F5]/15 px-3 py-1 text-xs font-semibold text-[#E2D9FF]">
                {{ $message->is_read ? 'Read' : 'Unread' }}
            </span>
            <h2 class="mt-3 text-2xl font-bold font-display text-white">{{ $message->subject }}</h2>
            <p class="mt-2 text-sm text-[#A5A5B8]">
                From <strong class="text-white">{{ $message->name }}</strong>
                (<a href="mailto:{{ $message->email }}" class="text-[#B05CFF] hover:underline">{{ $message->email }}</a>)
                • Received {{ $message->created_at->format('M d, Y \a\t h:i A') }}
            </p>
        </div>

        <div class="mt-6 whitespace-pre-line text-base leading-relaxed text-[#E2E8F0]">
            {{ $message->message }}
        </div>

        <div class="mt-8 border-t border-white/10 pt-5">
            <a href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: ' . $message->subject) }}" class="btn-primary-glow !rounded-xl !py-2.5 !text-sm">
                <i data-lucide="mail" class="h-4 w-4" aria-hidden="true"></i>
                <span>Reply via Email</span>
            </a>
        </div>
    </div>
</x-admin-layout>
