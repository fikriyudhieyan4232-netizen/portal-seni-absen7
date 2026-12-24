<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Artwork;
use App\Models\Exhibition;
use App\Models\Facility;
use App\Models\News;
use App\Models\Setting;
use App\Models\StudyProgram;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display the public home page using published database records.
     */
    public function index(): View
    {
        $settings = Setting::getValues([
            'site_name',
            'hero_eyebrow',
            'hero_title',
            'hero_description',
            'hero_image',
            'hero_caption',
            'hero_year',
            'rector_name',
            'rector_title',
            'rector_quote',
            'rector_message',
            'rector_photo',
            'vision',
            'mission',
        ]);

        $missions = json_decode($settings['mission'] ?? '[]', true);
        if (! is_array($missions)) {
            $missions = [];
        }

        $latestNews = News::query()
            ->published()
            ->orderByDesc('published_at')
            ->limit(2)
            ->get();

        $announcements = Announcement::query()
            ->published()
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        $studyPrograms = StudyProgram::query()
            ->orderBy('id')
            ->get();

        $facilities = Facility::query()
            ->orderBy('id')
            ->get();

        $featuredArtworks = Artwork::query()
            ->published()
            ->orderBy('id')
            ->limit(3)
            ->get();

        $exhibitions = Exhibition::query()
            ->published()
            ->orderByDesc('start_date')
            ->limit(3)
            ->get()
            ->sortBy(fn (Exhibition $exhibition) => match ($exhibition->status) {
                Exhibition::STATUS_ONGOING => 0,
                Exhibition::STATUS_UPCOMING => 1,
                default => 2,
            })
            ->values();

        return view('home', [
            'settings' => $settings,
            'missions' => $missions,
            'latestNews' => $latestNews,
            'announcements' => $announcements,
            'studyPrograms' => $studyPrograms,
            'facilities' => $facilities,
            'featuredArtworks' => $featuredArtworks,
            'exhibitions' => $exhibitions,
        ]);
    }
}
