<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'full_name',
        'brand_name',
        'headline',
        'availability_badge',
        'typing_titles',
        'hero_intro',
        'hero_tech_badges',
        'about_heading',
        'about_subtitle',
        'bio',
        'profile_image',
        'cv_path',
        'email',
        'phone',
        'location',
        'meta_title',
        'meta_description',
    ];

    protected function casts(): array
    {
        return [
            'typing_titles' => 'array',
            'hero_tech_badges' => 'array',
        ];
    }

    public function getProfileImageUrlAttribute(): ?string
    {
        if (! $this->profile_image) {
            return null;
        }

        if (str_starts_with($this->profile_image, 'http') || str_starts_with($this->profile_image, '/')) {
            return $this->profile_image;
        }

        return asset('storage/' . ltrim($this->profile_image, '/'));
    }

    public function getCvUrlAttribute(): ?string
    {
        if (! $this->cv_path) {
            return null;
        }

        if (str_starts_with($this->cv_path, 'http') || str_starts_with($this->cv_path, '/')) {
            return $this->cv_path;
        }

        return asset('storage/' . ltrim($this->cv_path, '/'));
    }
}
