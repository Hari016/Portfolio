<x-admin-layout title="Contact Messages">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.messages.index') }}" class="rounded-xl px-4 py-2 text-xs font-semibold {{ $filter === 'all' ? 'bg-[#8657F5] text-white' : 'border border-white/10 bg-white/5 text-[#A5A5B8]' }}">
                All Messages
            </a>
            <a href="{{ route('admin.messages.index', ['filter' => 'unread']) }}" class="rounded-xl px-4 py-2 text-xs font-semibold {{ $filter === 'unread' ? 'bg-[#8657F5] text-white' : 'border border-white/10 bg-white/5 text-[#A5A5B8]' }}">
                Unread ({{ $unreadCount }})
            </a>
            <a href="{{ route('admin.messages.index', ['filter' => 'read']) }}" class="rounded-xl px-4 py-2 text-xs font-semibold {{ $filter === 'read' ? 'bg-[#8657F5] text-white' : 'border border-white/10 bg-white/5 text-[#A5A5B8]' }}">
                Read
            </a>
        </div>
    </div>

    <div class="glass-card overflow-hidden rounded-2xl">
        @if($messages->isEmpty())
            <p class="p-10 text-center text-sm text-[#A5A5B8]">No messages match the selected filter.</p>
        @else
            <div class="divide-y divide-white/10">
                @foreach($messages as $msg)
                    <div class="flex flex-wrap items-center justify-between gap-4 p-5 {{ ! $msg->is_read ? 'bg-[#8657F5]/[0.06]' : '' }}">
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2.5">
                                @if(! $msg->is_read)
                                    <span class="rounded-full bg-[#B05CFF] px-2 py-0.5 text-[10px] font-bold uppercase text-white">New</span>
                                @endif
                                <a href="{{ route('admin.messages.show', $msg) }}" class="truncate text-sm font-bold text-white hover:text-[#B05CFF]">
                                    {{ $msg->subject }}
                                </a>
                            </div>
                            <p class="mt-1 text-xs text-[#A5A5B8]">
                                <strong class="text-[#E2E8F0]">{{ $msg->name }}</strong> &lt;{{ $msg->email }}&gt; • {{ $msg->created_at->format('M d, Y h:i A') }}
                            </p>
                            <p class="mt-1.5 line-clamp-1 text-xs text-[#C7C7DA]">{{ $msg->message }}</p>
                        </div>

                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.messages.show', $msg) }}" class="inline-flex items-center gap-1.5 rounded-lg border border-white/15 bg-white/5 px-3 py-1.5 text-xs font-medium text-white hover:border-[#8657F5]">
                                <i data-lucide="eye" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                <span>View</span>
                            </a>
                            <form action="{{ route('admin.messages.toggle-read', $msg) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="rounded-lg border border-white/15 bg-white/5 px-3 py-1.5 text-xs font-medium text-[#A5A5B8] hover:text-white">
                                    {{ $msg->is_read ? 'Mark Unread' : 'Mark Read' }}
                                </button>
                            </form>
                            <form action="{{ route('admin.messages.destroy', $msg) }}" method="POST" onsubmit="return confirm('Delete this message?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-lg border border-red-400/25 bg-red-500/10 px-3 py-1.5 text-xs font-medium text-red-200 hover:bg-red-500/20">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="border-t border-white/10 px-5 py-4">
                {{ $messages->links() }}
            </div>
        @endif
    </div>
</x-admin-layout>
