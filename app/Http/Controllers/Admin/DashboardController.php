<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Artwork;
use App\Models\Exhibition;
use App\Models\News;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard with content counts.
     */
    public function index(): View
    {
        return view('admin.dashboard', [
            'newsCount' => News::count(),
            'announcementCount' => Announcement::count(),
            'artworkCount' => Artwork::count(),
            'exhibitionCount' => Exhibition::count(),
            'publishedArtworkCount' => Artwork::query()->published()->count(),
            'publishedExhibitionCount' => Exhibition::query()->published()->count(),
            'unpublishedArtworkCount' => Artwork::query()->where('is_published', false)->count(),
            'unpublishedExhibitionCount' => Exhibition::query()->where('is_published', false)->count(),
        ]);
    }
}
