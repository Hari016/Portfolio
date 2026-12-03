<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\Education;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EducationController extends Controller
{
    public function index(): View
    {
        $educations = Education::query()->orderBy('sort_order')->orderBy('id')->get();
        $achievements = Achievement::query()->orderBy('sort_order')->orderBy('id')->get();

        return view('admin.education.index', compact('educations', 'achievements'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateEducation($request);
        Education::query()->create($validated);

        return redirect()->route('admin.education.index')->with('success', 'Education entry added successfully.');
    }

    public function update(Request $request, Education $education): RedirectResponse
    {
        $validated = $this->validateEducation($request);
        $education->update($validated);

        return redirect()->route('admin.education.index')->with('success', 'Education entry updated successfully.');
    }

    public function destroy(Education $education): RedirectResponse
    {
        $education->delete();

        return redirect()->route('admin.education.index')->with('success', 'Education entry deleted successfully.');
    }

    public function storeAchievement(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'issuer' => ['nullable', 'string', 'max:150'],
            'year' => ['nullable', 'string', 'max:20'],
            'badge_text' => ['nullable', 'string', 'max:60'],
            'description' => ['required', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);

        Achievement::query()->create([
            ...$validated,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        return redirect()->route('admin.education.index')->with('success', 'Achievement added successfully.');
    }

    public function updateAchievement(Request $request, Achievement $achievement): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'issuer' => ['nullable', 'string', 'max:150'],
            'year' => ['nullable', 'string', 'max:20'],
            'badge_text' => ['nullable', 'string', 'max:60'],
            'description' => ['required', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);

        $achievement->update([
            ...$validated,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        return redirect()->route('admin.education.index')->with('success', 'Achievement updated successfully.');
    }

    public function destroyAchievement(Achievement $achievement): RedirectResponse
    {
        $achievement->delete();

        return redirect()->route('admin.education.index')->with('success', 'Achievement deleted successfully.');
    }

    private function validateEducation(Request $request): array
    {
        $validated = $request->validate([
            'degree' => ['required', 'string', 'max:180'],
            'institution' => ['required', 'string', 'max:180'],
            'board_university' => ['required', 'string', 'max:120'],
            'status' => ['nullable', 'string', 'max:60'],
            'gpa' => ['nullable', 'string', 'max:30'],
            'completion_year' => ['nullable', 'string', 'max:20'],
            'highlight' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);

        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);

        return $validated;
    }
}
