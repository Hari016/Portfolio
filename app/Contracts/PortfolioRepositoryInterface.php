<?php

namespace App\Contracts;

use App\Models\ContactMessage;
use App\Models\Profile;
use Illuminate\Support\Collection;

interface PortfolioRepositoryInterface
{
    public function getProfile(): ?Profile;

    public function getSkillCategoriesWithSkills(): Collection;

    public function getProjects(): Collection;

    public function getEducation(): Collection;

    public function getAchievements(): Collection;

    public function getActiveSocialLinks(): Collection;

    public function getLatestPublishedPosts(int $limit = 3): Collection;

    public function storeContactMessage(array $data): ContactMessage;
}
