<?php

namespace App\Http\Controllers;

use App\Models\Artwork;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArtworkController extends Controller
{
    /**
     * Display the public artwork gallery with optional category filtering.
     */
    public function index(Request $request): View
    {
        $selectedCategory = trim((string) $request->query('kategori', ''));

        $categories = Artwork::query()
            ->published()
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $totalCount = Artwork::query()->published()->count();

        if ($selectedCategory !== '' && ! $categories->contains($selectedCategory)) {
            $selectedCategory = '';
        }

        $artworks = Artwork::query()
            ->published()
            ->category($selectedCategory !== '' ? $selectedCategory : null)
            ->orderBy('id')
            ->get();

        return view('artworks.index', [
            'artworks' => $artworks,
            'categories' => $categories,
            'selectedCategory' => $selectedCategory,
            'totalCount' => $totalCount,
        ]);
    }

    /**
     * Display a single published artwork detail page.
     */
    public function show(Artwork $artwork): View
    {
        abort_unless($artwork->is_published, 404);

        return view('artworks.show', [
            'artwork' => $artwork,
        ]);
    }
}
