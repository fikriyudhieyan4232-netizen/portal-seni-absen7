<?php

namespace App\Http\Controllers;

use App\Models\Exhibition;
use App\Models\Setting;
use Illuminate\View\View;

class ExhibitionController extends Controller
{
    /**
     * Display the public exhibition agenda ordered by status priority.
     */
    public function index(): View
    {
        $exhibitions = Exhibition::query()
            ->published()
            ->orderByDesc('start_date')
            ->get()
            ->sortBy(fn (Exhibition $exhibition) => [
                match ($exhibition->status) {
                    Exhibition::STATUS_ONGOING => 0,
                    Exhibition::STATUS_UPCOMING => 1,
                    default => 2,
                },
                $exhibition->status === Exhibition::STATUS_COMPLETED
                    ? -$exhibition->end_date->timestamp
                    : $exhibition->start_date->timestamp,
            ])
            ->values();

        return view('exhibitions.index', [
            'exhibitions' => $exhibitions,
        ]);
    }

    /**
     * Display a single published exhibition detail page and its published artworks.
     */
    public function show(Exhibition $exhibition): View
    {
        abort_unless($exhibition->is_published, 404);

        $artworks = $exhibition->artworks()
            ->published()
            ->orderBy('artworks.id')
            ->get();

        $galleryHours = Setting::getValue('gallery_hours', 'Selasa – Minggu: 09.00 – 17.00 WIB');

        return view('exhibitions.show', [
            'exhibition' => $exhibition,
            'artworks' => $artworks,
            'galleryHours' => $galleryHours,
        ]);
    }
}
