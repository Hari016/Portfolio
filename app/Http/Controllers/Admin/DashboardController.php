<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Education;
use App\Models\Post;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'projects' => Project::query()->count(),
                'posts' => Post::query()->count(),
                'skills' => Skill::query()->count(),
                'messages' => ContactMessage::query()->count(),
                'unreadMessages' => ContactMessage::query()->where('is_read', false)->count(),
                'education' => Education::query()->count(),
            ],
            'recentMessages' => ContactMessage::query()
                ->latest()
                ->take(5)
                ->get(),
            'recentProjects' => Project::query()
                ->orderBy('sort_order')
                ->latest()
                ->take(4)
                ->get(),
        ]);
    }
}
