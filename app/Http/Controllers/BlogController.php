<?php

namespace App\Http\Controllers;

use App\Contracts\PortfolioRepositoryInterface;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function __construct(
        private readonly PortfolioRepositoryInterface $portfolio,
    ) {
    }

    public function index(Request $request): View
    {
        $searchQuery = trim((string) $request->query('q', ''));
        $activeCategory = trim((string) $request->query('category', ''));

        $posts = Post::query()
            ->published()
            ->when($searchQuery !== '', function ($query) use ($searchQuery): void {
                $query->where(function ($sub) use ($searchQuery): void {
                    $sub->where('title', 'like', "%{$searchQuery}%")
                        ->orWhere('excerpt', 'like', "%{$searchQuery}%")
                        ->orWhere('content', 'like', "%{$searchQuery}%");
                });
            })
            ->when($activeCategory !== '', fn ($query) => $query->where('category', $activeCategory))
            ->orderByDesc('published_at')
            ->paginate(9)
            ->withQueryString();

        $categories = Post::query()
            ->published()
            ->whereNotNull('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('blog.index', [
            'profile' => $this->portfolio->getProfile(),
            'socialLinks' => $this->portfolio->getActiveSocialLinks(),
            'posts' => $posts,
            'categories' => $categories,
            'searchQuery' => $searchQuery,
            'activeCategory' => $activeCategory,
        ]);
    }

    public function show(Post $post): View
    {
        $isAdmin = auth()->check() && auth()->user()->is_admin;
        if ((! $post->is_published || ! $post->published_at || $post->published_at->isFuture()) && ! $isAdmin) {
            abort(404);
        }

        $relatedPosts = Post::query()
            ->published()
            ->where('id', '!=', $post->id)
            ->when($post->category, fn ($q) => $q->where('category', $post->category))
            ->orderByDesc('published_at')
            ->take(2)
            ->get();

        return view('blog.show', [
            'profile' => $this->portfolio->getProfile(),
            'socialLinks' => $this->portfolio->getActiveSocialLinks(),
            'post' => $post,
            'relatedPosts' => $relatedPosts,
        ]);
    }

    public function feed(): Response
    {
        $profile = $this->portfolio->getProfile();
        $posts = Post::query()
            ->published()
            ->orderByDesc('published_at')
            ->take(20)
            ->get();

        $xml = view('seo.rss', compact('profile', 'posts'))->render();

        return response($xml, 200, [
            'Content-Type' => 'application/rss+xml; charset=utf-8',
        ]);
    }
}
