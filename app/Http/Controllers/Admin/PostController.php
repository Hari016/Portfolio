<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(): View
    {
        $posts = Post::query()
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(10);

        return view('admin.posts.index', compact('posts'));
    }

    public function create(): View
    {
        return view('admin.posts.form', [
            'post' => new Post(['is_published' => true, 'published_at' => now()]),
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatePost($request);

        if ($request->hasFile('cover_image_file')) {
            $data['cover_image'] = $request->file('cover_image_file')->store('blog', 'public');
        }

        Post::query()->create($data);

        return redirect()->route('admin.posts.index')->with('success', 'Blog post created successfully.');
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.form', [
            'post' => $post,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $data = $this->validatePost($request, $post->id);

        if ($request->hasFile('cover_image_file')) {
            if ($post->cover_image && ! str_starts_with($post->cover_image, 'images/') && Storage::disk('public')->exists($post->cover_image)) {
                Storage::disk('public')->delete($post->cover_image);
            }
            $data['cover_image'] = $request->file('cover_image_file')->store('blog', 'public');
        }

        $post->update($data);

        return redirect()->route('admin.posts.index')->with('success', 'Blog post updated successfully.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        if ($post->cover_image && ! str_starts_with($post->cover_image, 'images/') && Storage::disk('public')->exists($post->cover_image)) {
            Storage::disk('public')->delete($post->cover_image);
        }

        $post->delete();

        return redirect()->route('admin.posts.index')->with('success', 'Blog post deleted successfully.');
    }

    private function validatePost(Request $request, ?int $ignoreId = null): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:220'],
            'category' => ['nullable', 'string', 'max:80'],
            'excerpt' => ['required', 'string', 'max:600'],
            'content' => ['required', 'string'],
            'tags_text' => ['nullable', 'string', 'max:400'],
            'is_published' => ['nullable', 'boolean'],
            'published_at' => ['nullable', 'date'],
            'meta_title' => ['nullable', 'string', 'max:180'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'meta_keywords' => ['nullable', 'string', 'max:300'],
            'canonical_url' => ['nullable', 'url', 'max:255'],
            'cover_image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:3072'],
        ]);

        $baseSlug = Str::slug(($validated['slug'] ?? '') ?: $validated['title']);
        $slug = $baseSlug;
        $counter = 2;
        while (
            Post::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        $tags = array_values(array_filter(array_map(
            'trim',
            explode(',', (string) ($validated['tags_text'] ?? ''))
        )));

        $isPublished = $request->boolean('is_published');

        return [
            'title' => $validated['title'],
            'slug' => $slug,
            'category' => ($validated['category'] ?? null) ?: 'Web Development',
            'excerpt' => $validated['excerpt'],
            'content' => $validated['content'],
            'tags' => $tags,
            'reading_time_minutes' => Post::estimateReadingTime($validated['content']),
            'is_published' => $isPublished,
            'published_at' => ($validated['published_at'] ?? null) ?: ($isPublished ? now() : null),
            'meta_title' => ($validated['meta_title'] ?? null) ?: null,
            'meta_description' => ($validated['meta_description'] ?? null) ?: null,
            'meta_keywords' => ($validated['meta_keywords'] ?? null) ?: null,
            'canonical_url' => ($validated['canonical_url'] ?? null) ?: null,
        ];
    }
}
