<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Service;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'serviceCount' => Service::query()->count(),
            'availableServiceCount' => Service::query()->where('status', 'Tersedia')->count(),
            'unavailableServiceCount' => Service::query()->where('status', 'Tidak Tersedia')->count(),
            'articleCount' => Article::query()->count(),
            'galleryCount' => Gallery::query()->count(),
            'profileCount' => CompanyProfile::query()->count(),
            'recentServices' => Service::query()->latest()->limit(5)->get(),
        ]);
    }
}
