<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EducationController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\SkillController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

// Public Portfolio Routes
Route::get('/', [PortfolioController::class, 'index'])->name('home');
Route::get('/cv/download', [PortfolioController::class, 'downloadCv'])->name('cv.download');
Route::post('/contact', [PortfolioController::class, 'storeContact'])
    ->middleware('throttle:5,1')
    ->name('contact.store');

// Public Blog Routes
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/feed.xml', [BlogController::class, 'feed'])->name('blog.feed');
Route::get('/blog/{post:slug}', [BlogController::class, 'show'])->name('blog.show');

// SEO Sitemap
Route::get('/sitemap.xml', [PortfolioController::class, 'sitemap'])->name('sitemap');

// Admin Authentication Routes
Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');

    // Protected Admin Dashboard Routes
    Route::middleware(['auth', 'admin'])->group(function (): void {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Projects CRUD
        Route::resource('projects', ProjectController::class)->except(['show']);

        // Blog Posts CRUD
        Route::resource('posts', PostController::class)->except(['show']);

        // Skills & Categories CRUD
        Route::get('/skills', [SkillController::class, 'index'])->name('skills.index');
        Route::post('/skills', [SkillController::class, 'store'])->name('skills.store');
        Route::put('/skills/{skill}', [SkillController::class, 'update'])->name('skills.update');
        Route::delete('/skills/{skill}', [SkillController::class, 'destroy'])->name('skills.destroy');
        Route::post('/skill-categories', [SkillController::class, 'storeCategory'])->name('skill-categories.store');
        Route::delete('/skill-categories/{category}', [SkillController::class, 'destroyCategory'])->name('skill-categories.destroy');

        // Education & Achievements CRUD
        Route::get('/education', [EducationController::class, 'index'])->name('education.index');
        Route::post('/education', [EducationController::class, 'store'])->name('education.store');
        Route::put('/education/{education}', [EducationController::class, 'update'])->name('education.update');
        Route::delete('/education/{education}', [EducationController::class, 'destroy'])->name('education.destroy');
        Route::post('/achievements', [EducationController::class, 'storeAchievement'])->name('achievements.store');
        Route::put('/achievements/{achievement}', [EducationController::class, 'updateAchievement'])->name('achievements.update');
        Route::delete('/achievements/{achievement}', [EducationController::class, 'destroyAchievement'])->name('achievements.destroy');

        // Profile & Social Links
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::post('/social-links', [ProfileController::class, 'storeSocial'])->name('social-links.store');
        Route::put('/social-links/{socialLink}', [ProfileController::class, 'updateSocial'])->name('social-links.update');
        Route::delete('/social-links/{socialLink}', [ProfileController::class, 'destroySocial'])->name('social-links.destroy');

        // Contact Messages Management
        Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
        Route::get('/messages/{message}', [MessageController::class, 'show'])->name('messages.show');
        Route::patch('/messages/{message}/toggle-read', [MessageController::class, 'toggleRead'])->name('messages.toggle-read');
        Route::delete('/messages/{message}', [MessageController::class, 'destroy'])->name('messages.destroy');
    });
});
