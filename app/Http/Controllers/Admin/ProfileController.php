<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use App\Models\SocialLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(): View
    {
        $profile = Profile::query()->firstOrFail();
        $socialLinks = SocialLink::query()->orderBy('sort_order')->orderBy('id')->get();

        return view('admin.profile.edit', compact('profile', 'socialLinks'));
    }

    public function update(Request $request): RedirectResponse
    {
        $profile = Profile::query()->firstOrFail();

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'brand_name' => ['required', 'string', 'max:50'],
            'headline' => ['required', 'string', 'max:120'],
            'availability_badge' => ['required', 'string', 'max:100'],
            'typing_titles_text' => ['required', 'string', 'max:600'],
            'hero_intro' => ['required', 'string', 'max:600'],
            'hero_tech_badges_text' => ['required', 'string', 'max:400'],
            'about_heading' => ['required', 'string', 'max:100'],
            'about_subtitle' => ['required', 'string', 'max:120'],
            'bio' => ['required', 'string', 'max:3000'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:50'],
            'location' => ['required', 'string', 'max:150'],
            'meta_title' => ['nullable', 'string', 'max:180'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'profile_image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:3072'],
            'cv_file' => ['nullable', 'file', 'mimes:pdf', 'max:5120'],
        ]);

        $updateData = [
            'full_name' => $validated['full_name'],
            'brand_name' => $validated['brand_name'],
            'headline' => $validated['headline'],
            'availability_badge' => $validated['availability_badge'],
            'typing_titles' => array_values(array_filter(array_map(
                'trim',
                preg_split('/\r\n|\r|\n/', $validated['typing_titles_text'])
            ))),
            'hero_intro' => $validated['hero_intro'],
            'hero_tech_badges' => array_values(array_filter(array_map(
                'trim',
                explode(',', $validated['hero_tech_badges_text'])
            ))),
            'about_heading' => $validated['about_heading'],
            'about_subtitle' => $validated['about_subtitle'],
            'bio' => $validated['bio'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'location' => $validated['location'],
            'meta_title' => $validated['meta_title'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
        ];

        if ($request->hasFile('profile_image_file')) {
            if ($profile->profile_image && ! str_starts_with($profile->profile_image, 'images/') && Storage::disk('public')->exists($profile->profile_image)) {
                Storage::disk('public')->delete($profile->profile_image);
            }
            $updateData['profile_image'] = $request->file('profile_image_file')->store('profile', 'public');
        }

        if ($request->hasFile('cv_file')) {
            if ($profile->cv_path && Storage::disk('public')->exists($profile->cv_path)) {
                Storage::disk('public')->delete($profile->cv_path);
            }
            $updateData['cv_path'] = $request->file('cv_file')->store('cv', 'public');
        }

        $profile->update($updateData);

        return redirect()->route('admin.profile.edit')->with('success', 'Profile updated successfully.');
    }

    public function storeSocial(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'platform' => ['required', 'string', 'max:60'],
            'url' => ['required', 'url', 'max:255'],
            'icon_key' => ['required', 'string', 'max:40'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        SocialLink::query()->create([
            'platform' => $validated['platform'],
            'url' => $validated['url'],
            'icon_key' => $validated['icon_key'],
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.profile.edit')->with('success', 'Social link added successfully.');
    }

    public function updateSocial(Request $request, SocialLink $socialLink): RedirectResponse
    {
        $validated = $request->validate([
            'platform' => ['required', 'string', 'max:60'],
            'url' => ['required', 'url', 'max:255'],
            'icon_key' => ['required', 'string', 'max:40'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $socialLink->update([
            'platform' => $validated['platform'],
            'url' => $validated['url'],
            'icon_key' => $validated['icon_key'],
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.profile.edit')->with('success', 'Social link updated successfully.');
    }

    public function destroySocial(SocialLink $socialLink): RedirectResponse
    {
        $socialLink->delete();

        return redirect()->route('admin.profile.edit')->with('success', 'Social link deleted successfully.');
    }
}
