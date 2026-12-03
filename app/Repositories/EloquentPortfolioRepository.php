<?php

namespace App\Repositories;

use App\Contracts\PortfolioRepositoryInterface;
use App\Models\Achievement;
use App\Models\ContactMessage;
use App\Models\Education;
use App\Models\Post;
use App\Models\Profile;
use App\Models\Project;
use App\Models\SkillCategory;
use App\Models\SocialLink;
use Illuminate\Support\Collection;

class EloquentPortfolioRepository implements PortfolioRepositoryInterface
{
    public function getProfile(): ?Profile
    {
        return Profile::query()->first();
    }

    public function getSkillCategoriesWithSkills(): Collection
    {
        return SkillCategory::query()
            ->with('skills')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    public function getProjects(): Collection
    {
        return Project::query()
            ->orderBy('sort_order')
            ->orderByDesc('is_featured')
            ->orderBy('id')
            ->get();
    }

    public function getEducation(): Collection
    {
        return Education::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    public function getAchievements(): Collection
    {
        return Achievement::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    public function getActiveSocialLinks(): Collection
    {
        return SocialLink::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    public function getLatestPublishedPosts(int $limit = 3): Collection
    {
        return Post::query()
            ->published()
            ->orderByDesc('published_at')
            ->take($limit)
            ->get();
    }

    public function storeContactMessage(array $data): ContactMessage
    {
        return ContactMessage::query()->create($data);
    }
}
