<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\View\View;

class NewsController extends Controller
{
    /**
     * Display the public list of published news articles.
     */
    public function index(): View
    {
        $articles = News::query()
            ->published()
            ->orderByDesc('published_at')
            ->get();

        return view('news.index', [
            'featured' => $articles->first(),
            'articles' => $articles->slice(1)->values(),
        ]);
    }

    /**
     * Display a single published news article.
     */
    public function show(News $news): View
    {
        abort_if($news->published_at === null || $news->published_at->isFuture(), 404);

        return view('news.show', [
            'article' => $news,
        ]);
    }
}
