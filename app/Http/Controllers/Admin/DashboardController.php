<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\NewsPost;
use App\Models\Project;
use App\Models\Service;
use App\Models\Training;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('admin.dashboard', [
            'stats' => [
                'services' => Service::count(),
                'trainings' => Training::count(),
                'projects' => Project::count(),
                'posts' => NewsPost::count(),
                'messages' => ContactMessage::count(),
                'unread_messages' => ContactMessage::unread()->count(),
            ],
            'latestMessages' => ContactMessage::with('department')->latest()->limit(6)->get(),
            'latestPosts' => NewsPost::with('category')->latest()->limit(5)->get(),
        ]);
    }
}
