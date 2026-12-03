<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $table): void {
            $table->id();
            $table->string('full_name');
            $table->string('brand_name')->default('Hari');
            $table->string('headline');
            $table->string('availability_badge')->default('Available for Opportunities');
            $table->json('typing_titles')->nullable();
            $table->text('hero_intro');
            $table->json('hero_tech_badges')->nullable();
            $table->string('about_heading')->default('About Me');
            $table->string('about_subtitle')->default('Get to Know Me');
            $table->text('bio');
            $table->string('profile_image')->nullable();
            $table->string('cv_path')->nullable();
            $table->string('email');
            $table->string('phone');
            $table->string('location');
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
