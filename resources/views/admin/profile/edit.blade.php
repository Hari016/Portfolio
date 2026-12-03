<x-admin-layout title="Profile & Social Links">
    <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" class="glass-card space-y-6 rounded-2xl p-6 sm:p-8">
        @csrf
        @method('PUT')

        <h2 class="border-b border-white/10 pb-3 text-lg font-bold font-display text-white">Profile &amp; Hero Settings</h2>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="full_name" class="mb-1.5 block text-sm font-medium text-[#E2E8F0]">Full Name *</label>
                <input type="text" id="full_name" name="full_name" value="{{ old('full_name', $profile->full_name) }}" required class="form-field-input">
            </div>
            <div>
                <label for="brand_name" class="mb-1.5 block text-sm font-medium text-[#E2E8F0]">Navbar Logo Name *</label>
                <input type="text" id="brand_name" name="brand_name" value="{{ old('brand_name', $profile->brand_name) }}" required class="form-field-input">
            </div>
            <div>
                <label for="headline" class="mb-1.5 block text-sm font-medium text-[#E2E8F0]">Hero Main Headline *</label>
                <input type="text" id="headline" name="headline" value="{{ old('headline', $profile->headline) }}" required class="form-field-input">
            </div>
            <div>
                <label for="availability_badge" class="mb-1.5 block text-sm font-medium text-[#E2E8F0]">Availability Badge *</label>
                <input type="text" id="availability_badge" name="availability_badge" value="{{ old('availability_badge', $profile->availability_badge) }}" required class="form-field-input">
            </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="typing_titles_text" class="mb-1.5 block text-sm font-medium text-[#E2E8F0]">Typing Effect Titles (one per line) *</label>
                <textarea id="typing_titles_text" name="typing_titles_text" rows="4" required class="form-field-input">{{ old('typing_titles_text', implode("\n", $profile->typing_titles ?? [])) }}</textarea>
            </div>
            <div>
                <label for="hero_tech_badges_text" class="mb-1.5 block text-sm font-medium text-[#E2E8F0]">Hero Tech Badges (comma-separated) *</label>
                <input type="text" id="hero_tech_badges_text" name="hero_tech_badges_text" value="{{ old('hero_tech_badges_text', implode(', ', $profile->hero_tech_badges ?? [])) }}" required class="form-field-input">
                <label for="hero_intro" class="mt-4 mb-1.5 block text-sm font-medium text-[#E2E8F0]">Hero Introduction *</label>
                <textarea id="hero_intro" name="hero_intro" rows="2" required class="form-field-input">{{ old('hero_intro', $profile->hero_intro) }}</textarea>
            </div>
        </div>

        <h2 class="border-b border-white/10 pt-2 pb-3 text-lg font-bold font-display text-white">About &amp; Contact Information</h2>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="about_heading" class="mb-1.5 block text-sm font-medium text-[#E2E8F0]">About Heading *</label>
                <input type="text" id="about_heading" name="about_heading" value="{{ old('about_heading', $profile->about_heading) }}" required class="form-field-input">
            </div>
            <div>
                <label for="about_subtitle" class="mb-1.5 block text-sm font-medium text-[#E2E8F0]">About Subtitle *</label>
                <input type="text" id="about_subtitle" name="about_subtitle" value="{{ old('about_subtitle', $profile->about_subtitle) }}" required class="form-field-input">
            </div>
        </div>

        <div>
            <label for="bio" class="mb-1.5 block text-sm font-medium text-[#E2E8F0]">Biography *</label>
            <textarea id="bio" name="bio" rows="5" required class="form-field-input">{{ old('bio', $profile->bio) }}</textarea>
        </div>

        <div class="grid gap-5 sm:grid-cols-3">
            <div>
                <label for="email" class="mb-1.5 block text-sm font-medium text-[#E2E8F0]">Email *</label>
                <input type="email" id="email" name="email" value="{{ old('email', $profile->email) }}" required class="form-field-input">
            </div>
            <div>
                <label for="phone" class="mb-1.5 block text-sm font-medium text-[#E2E8F0]">Phone *</label>
                <input type="text" id="phone" name="phone" value="{{ old('phone', $profile->phone) }}" required class="form-field-input">
            </div>
            <div>
                <label for="location" class="mb-1.5 block text-sm font-medium text-[#E2E8F0]">Location *</label>
                <input type="text" id="location" name="location" value="{{ old('location', $profile->location) }}" required class="form-field-input">
            </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="profile_image_file" class="mb-1.5 block text-sm font-medium text-[#E2E8F0]">Upload Profile Photograph</label>
                <input type="file" id="profile_image_file" name="profile_image_file" accept="image/*" class="form-field-input !py-2.5 text-sm">
                @if($profile->profile_image_url)
                    <img src="{{ $profile->profile_image_url }}" alt="Current profile" class="mt-3 h-20 w-20 rounded-xl border border-white/10 object-cover">
                @endif
            </div>
            <div>
                <label for="cv_file" class="mb-1.5 block text-sm font-medium text-[#E2E8F0]">Upload / Replace CV (PDF)</label>
                <input type="file" id="cv_file" name="cv_file" accept="application/pdf,.pdf" class="form-field-input !py-2.5 text-sm">
                <p class="mt-2 text-xs text-[#A5A5B8]">
                    Active CV: <a href="{{ route('cv.download') }}" class="text-[#B05CFF] underline">Download current CV</a>
                </p>
            </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="meta_title" class="mb-1.5 block text-sm font-medium text-[#E2E8F0]">SEO Meta Title</label>
                <input type="text" id="meta_title" name="meta_title" value="{{ old('meta_title', $profile->meta_title) }}" class="form-field-input">
            </div>
            <div>
                <label for="meta_description" class="mb-1.5 block text-sm font-medium text-[#E2E8F0]">SEO Meta Description</label>
                <input type="text" id="meta_description" name="meta_description" value="{{ old('meta_description', $profile->meta_description) }}" class="form-field-input">
            </div>
        </div>

        <div class="flex justify-end border-t border-white/10 pt-5">
            <button type="submit" class="btn-primary-glow !rounded-xl">Save Profile Changes</button>
        </div>
    </form>

    <!-- Social Media Links Management -->
    <div class="mt-8 glass-card rounded-2xl p-6 sm:p-8">
        <h2 class="border-b border-white/10 pb-3 text-lg font-bold font-display text-white">Social Media Links</h2>

        <form action="{{ route('admin.social-links.store') }}" method="POST" class="mt-5 grid gap-3 sm:grid-cols-4">
            @csrf
            <input type="text" name="platform" required placeholder="Platform (e.g., GitHub)" class="form-field-input !min-h-[42px] text-sm">
            <input type="url" name="url" required placeholder="https://..." class="form-field-input !min-h-[42px] text-sm sm:col-span-2">
            <div class="flex gap-2">
                <input type="text" name="icon_key" required placeholder="github" class="form-field-input !min-h-[42px] text-sm">
                <button type="submit" class="btn-primary-glow !rounded-xl !px-4 !py-2 !text-xs">Add</button>
            </div>
        </form>

        <div class="mt-6 space-y-3">
            @foreach($socialLinks as $social)
                <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-white/10 bg-[#070817]/60 p-3.5">
                    <form action="{{ route('admin.social-links.update', $social) }}" method="POST" class="flex flex-1 flex-wrap items-center gap-3">
                        @csrf
                        @method('PUT')
                        <input type="text" name="platform" value="{{ $social->platform }}" required class="w-32 rounded-lg border border-white/15 bg-[#070817] px-3 py-1.5 text-xs text-white">
                        <input type="url" name="url" value="{{ $social->url }}" required class="min-w-[220px] flex-1 rounded-lg border border-white/15 bg-[#070817] px-3 py-1.5 text-xs text-white">
                        <input type="text" name="icon_key" value="{{ $social->icon_key }}" required class="w-24 rounded-lg border border-white/15 bg-[#070817] px-3 py-1.5 text-xs text-white">
                        <label class="inline-flex items-center gap-1.5 text-xs text-[#A5A5B8]">
                            <input type="checkbox" name="is_active" value="1" @checked($social->is_active) class="accent-[#8657F5]">
                            Active
                        </label>
                        <button type="submit" class="rounded-lg border border-[#8657F5]/40 bg-[#8657F5]/20 px-3 py-1.5 text-xs font-semibold text-white">Save</button>
                    </form>
                    <form action="{{ route('admin.social-links.destroy', $social) }}" method="POST" onsubmit="return confirm('Remove this social link?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-lg border border-red-400/25 bg-red-500/10 px-3 py-1.5 text-xs font-medium text-red-200">Delete</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
</x-admin-layout>
