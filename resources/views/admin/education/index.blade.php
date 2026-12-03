<x-admin-layout title="Education & Achievements">
    <div class="grid gap-6 lg:grid-cols-12">
        <!-- Add Education Form -->
        <div class="glass-card rounded-2xl p-6 lg:col-span-6">
            <h2 class="text-lg font-bold font-display text-white">Add Education Entry</h2>
            <form action="{{ route('admin.education.store') }}" method="POST" class="mt-4 space-y-4">
                @csrf
                <div>
                    <label for="degree" class="mb-1.5 block text-sm font-medium text-[#E2E8F0]">Degree / Program *</label>
                    <input type="text" id="degree" name="degree" required class="form-field-input">
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="institution" class="mb-1.5 block text-sm font-medium text-[#E2E8F0]">Institution *</label>
                        <input type="text" id="institution" name="institution" required class="form-field-input">
                    </div>
                    <div>
                        <label for="board_university" class="mb-1.5 block text-sm font-medium text-[#E2E8F0]">University / Board *</label>
                        <input type="text" id="board_university" name="board_university" required class="form-field-input">
                    </div>
                </div>
                <div class="grid gap-4 sm:grid-cols-3">
                    <div>
                        <label for="status" class="mb-1.5 block text-sm font-medium text-[#E2E8F0]">Status</label>
                        <input type="text" id="status" name="status" placeholder="Pursuing / Completed" class="form-field-input">
                    </div>
                    <div>
                        <label for="gpa" class="mb-1.5 block text-sm font-medium text-[#E2E8F0]">GPA</label>
                        <input type="text" id="gpa" name="gpa" placeholder="e.g., 3.06" class="form-field-input">
                    </div>
                    <div>
                        <label for="completion_year" class="mb-1.5 block text-sm font-medium text-[#E2E8F0]">Year</label>
                        <input type="text" id="completion_year" name="completion_year" placeholder="2021" class="form-field-input">
                    </div>
                </div>
                <div>
                    <label for="highlight" class="mb-1.5 block text-sm font-medium text-[#E2E8F0]">Highlight / Scholarship</label>
                    <input type="text" id="highlight" name="highlight" class="form-field-input">
                </div>
                <div>
                    <label for="edu_description" class="mb-1.5 block text-sm font-medium text-[#E2E8F0]">Description</label>
                    <textarea id="edu_description" name="description" rows="2" class="form-field-input"></textarea>
                </div>
                <button type="submit" class="btn-primary-glow !rounded-xl !py-2.5 !text-sm">Add Education</button>
            </form>
        </div>

        <!-- Add Achievement Form -->
        <div class="glass-card rounded-2xl p-6 lg:col-span-6">
            <h2 class="text-lg font-bold font-display text-white">Add Achievement</h2>
            <form action="{{ route('admin.achievements.store') }}" method="POST" class="mt-4 space-y-4">
                @csrf
                <div>
                    <label for="ach_title" class="mb-1.5 block text-sm font-medium text-[#E2E8F0]">Achievement Title *</label>
                    <input type="text" id="ach_title" name="title" required class="form-field-input">
                </div>
                <div class="grid gap-4 sm:grid-cols-3">
                    <div>
                        <label for="ach_issuer" class="mb-1.5 block text-sm font-medium text-[#E2E8F0]">Issuer</label>
                        <input type="text" id="ach_issuer" name="issuer" class="form-field-input">
                    </div>
                    <div>
                        <label for="ach_year" class="mb-1.5 block text-sm font-medium text-[#E2E8F0]">Year</label>
                        <input type="text" id="ach_year" name="year" class="form-field-input">
                    </div>
                    <div>
                        <label for="ach_badge" class="mb-1.5 block text-sm font-medium text-[#E2E8F0]">Badge Text</label>
                        <input type="text" id="ach_badge" name="badge_text" class="form-field-input">
                    </div>
                </div>
                <div>
                    <label for="ach_desc" class="mb-1.5 block text-sm font-medium text-[#E2E8F0]">Description *</label>
                    <textarea id="ach_desc" name="description" rows="3" required class="form-field-input"></textarea>
                </div>
                <button type="submit" class="btn-secondary-glass !rounded-xl !py-2.5 !text-sm">Add Achievement</button>
            </form>
        </div>
    </div>

    <!-- Existing Education Entries -->
    <div class="mt-8 glass-card rounded-2xl p-6">
        <h2 class="border-b border-white/10 pb-4 text-lg font-bold font-display text-white">Education Timeline Records</h2>
        <div class="mt-4 space-y-5">
            @foreach($educations as $edu)
                <div class="rounded-xl border border-white/10 bg-[#070817]/60 p-4">
                    <form action="{{ route('admin.education.update', $edu) }}" method="POST" class="grid gap-3 sm:grid-cols-3">
                        @csrf
                        @method('PUT')
                        <input type="text" name="degree" value="{{ $edu->degree }}" required class="form-field-input !min-h-[40px] !py-1.5 text-sm sm:col-span-2">
                        <input type="number" name="sort_order" value="{{ $edu->sort_order }}" class="form-field-input !min-h-[40px] !py-1.5 text-sm" placeholder="Order">
                        <input type="text" name="institution" value="{{ $edu->institution }}" required class="form-field-input !min-h-[40px] !py-1.5 text-sm sm:col-span-2">
                        <input type="text" name="board_university" value="{{ $edu->board_university }}" required class="form-field-input !min-h-[40px] !py-1.5 text-sm">
                        <input type="text" name="status" value="{{ $edu->status }}" placeholder="Status" class="form-field-input !min-h-[40px] !py-1.5 text-sm">
                        <input type="text" name="gpa" value="{{ $edu->gpa }}" placeholder="GPA" class="form-field-input !min-h-[40px] !py-1.5 text-sm">
                        <input type="text" name="completion_year" value="{{ $edu->completion_year }}" placeholder="Year" class="form-field-input !min-h-[40px] !py-1.5 text-sm">
                        <input type="text" name="highlight" value="{{ $edu->highlight }}" placeholder="Highlight" class="form-field-input !min-h-[40px] !py-1.5 text-sm sm:col-span-3">
                        <textarea name="description" rows="2" class="form-field-input !py-2 text-sm sm:col-span-3">{{ $edu->description }}</textarea>
                        <div class="flex items-center gap-2 sm:col-span-3">
                            <button type="submit" class="rounded-lg border border-[#8657F5]/40 bg-[#8657F5]/20 px-4 py-1.5 text-xs font-semibold text-white">Update</button>
                        </div>
                    </form>
                    <form action="{{ route('admin.education.destroy', $edu) }}" method="POST" class="mt-2" onsubmit="return confirm('Delete this education record?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-lg border border-red-400/25 bg-red-500/10 px-3 py-1 text-xs font-medium text-red-200">Delete</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Existing Achievements -->
    <div class="mt-8 glass-card rounded-2xl p-6">
        <h2 class="border-b border-white/10 pb-4 text-lg font-bold font-display text-white">Achievements</h2>
        <div class="mt-4 space-y-4">
            @foreach($achievements as $ach)
                <div class="rounded-xl border border-white/10 bg-[#070817]/60 p-4">
                    <form action="{{ route('admin.achievements.update', $ach) }}" method="POST" class="grid gap-3 sm:grid-cols-3">
                        @csrf
                        @method('PUT')
                        <input type="text" name="title" value="{{ $ach->title }}" required class="form-field-input !min-h-[40px] !py-1.5 text-sm sm:col-span-2">
                        <input type="text" name="year" value="{{ $ach->year }}" placeholder="Year" class="form-field-input !min-h-[40px] !py-1.5 text-sm">
                        <input type="text" name="issuer" value="{{ $ach->issuer }}" placeholder="Issuer" class="form-field-input !min-h-[40px] !py-1.5 text-sm">
                        <input type="text" name="badge_text" value="{{ $ach->badge_text }}" placeholder="Badge text" class="form-field-input !min-h-[40px] !py-1.5 text-sm sm:col-span-2">
                        <textarea name="description" rows="2" required class="form-field-input !py-2 text-sm sm:col-span-3">{{ $ach->description }}</textarea>
                        <div class="sm:col-span-3">
                            <button type="submit" class="rounded-lg border border-[#8657F5]/40 bg-[#8657F5]/20 px-4 py-1.5 text-xs font-semibold text-white">Update</button>
                        </div>
                    </form>
                    <form action="{{ route('admin.achievements.destroy', $ach) }}" method="POST" class="mt-2" onsubmit="return confirm('Delete this achievement?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-lg border border-red-400/25 bg-red-500/10 px-3 py-1 text-xs font-medium text-red-200">Delete</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
</x-admin-layout>
