<?php

namespace App\Http\Controllers;

use App\Contracts\PortfolioRepositoryInterface;
use App\Http\Requests\StoreContactMessageRequest;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PortfolioController extends Controller
{
    public function __construct(
        private readonly PortfolioRepositoryInterface $portfolio,
    ) {
    }

    public function index(): View
    {
        return view('portfolio.index', [
            'profile' => $this->portfolio->getProfile(),
            'skillCategories' => $this->portfolio->getSkillCategoriesWithSkills(),
            'projects' => $this->portfolio->getProjects(),
            'educations' => $this->portfolio->getEducation(),
            'achievements' => $this->portfolio->getAchievements(),
            'socialLinks' => $this->portfolio->getActiveSocialLinks(),
            'posts' => $this->portfolio->getLatestPublishedPosts(3),
        ]);
    }

    public function downloadCv(): BinaryFileResponse|StreamedResponse|RedirectResponse
    {
        $profile = $this->portfolio->getProfile();

        if ($profile?->cv_path && Storage::disk('public')->exists($profile->cv_path)) {
            return Storage::disk('public')->download(
                $profile->cv_path,
                'Hari-Singh-Thagunna-CV.pdf'
            );
        }

        $fallbackPath = public_path('files/Hari-Singh-Thagunna-CV.pdf');
        if (file_exists($fallbackPath)) {
            return response()->download($fallbackPath, 'Hari-Singh-Thagunna-CV.pdf');
        }

        return redirect()->route('home')->with('contact_success', 'CV is being updated. Please check back shortly.');
    }

    public function storeContact(StoreContactMessageRequest $request): JsonResponse|RedirectResponse
    {
        $validated = $request->safe()->only(['name', 'email', 'subject', 'message']);

        $this->portfolio->storeContactMessage([
            'name' => strip_tags(trim($validated['name'])),
            'email' => trim($validated['email']),
            'subject' => strip_tags(trim($validated['subject'])),
            'message' => strip_tags(trim($validated['message'])),
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 255),
            'is_read' => false,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Thank you! Your message has been sent successfully. I will get back to you soon.',
            ], 201);
        }

        return redirect()
            ->to(route('home') . '#contact')
            ->with('contact_success', 'Thank you! Your message has been sent successfully. I will get back to you soon.');
    }

    public function sitemap(): Response
    {
        $posts = Post::query()
            ->published()
            ->orderByDesc('published_at')
            ->get();

        $content = view('seo.sitemap', [
            'lastModified' => now()->toAtomString(),
            'posts' => $posts,
        ])->render();

        return response($content, 200, [
            'Content-Type' => 'application/xml; charset=utf-8',
        ]);
    }
}
