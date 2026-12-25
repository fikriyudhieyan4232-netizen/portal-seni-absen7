<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\NewsRequest;
use App\Models\News;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class NewsController extends Controller
{
    /**
     * Display a listing of news articles.
     */
    public function index(): View
    {
        $articles = News::query()
            ->orderByDesc('published_at')
            ->paginate(10);

        return view('admin.news.index', [
            'articles' => $articles,
        ]);
    }

    /**
     * Show the form for creating a new news article.
     */
    public function create(): View
    {
        return view('admin.news.create', [
            'article' => new News,
        ]);
    }

    /**
     * Store a newly created news article.
     */
    public function store(NewsRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image_path')) {
            $data['image_path'] = $this->uploadImage($request->file('image_path'));
        }

        News::query()->create($data);

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Berita berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified news article.
     */
    public function edit(News $news): View
    {
        return view('admin.news.edit', [
            'article' => $news,
        ]);
    }

    /**
     * Update the specified news article.
     */
    public function update(NewsRequest $request, News $news): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image_path')) {
            $this->deleteImage($news->image_path);
            $data['image_path'] = $this->uploadImage($request->file('image_path'));
        }

        $news->update($data);

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Berita berhasil diperbarui.');
    }

    /**
     * Remove the specified news article.
     */
    public function destroy(News $news): RedirectResponse
    {
        $this->deleteImage($news->image_path);

        $news->delete();

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Berita berhasil dihapus.');
    }

    /**
     * Unggah gambar ke disk FILESYSTEM_DISK dan kembalikan jalur penyimpanan.
     */
    private function uploadImage(UploadedFile $file): string
    {
        $filename = 'img_'.Str::uuid().'.'.$file->getClientOriginalExtension();

        return Storage::disk(config('filesystems.default'))
            ->putFileAs('uploads/images', $file, $filename);
    }

    /**
     * Hapus gambar dari disk FILESYSTEM_DISK jika ada.
     */
    private function deleteImage(?string $path): void
    {
        if (! blank($path)) {
            Storage::disk(config('filesystems.default'))->delete($path);
        }
    }
}
