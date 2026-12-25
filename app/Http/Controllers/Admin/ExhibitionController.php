<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ExhibitionRequest;
use App\Models\Artwork;
use App\Models\Exhibition;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class ExhibitionController extends Controller
{
    /**
     * Display a listing of exhibitions.
     */
    public function index(): View
    {
        $exhibitions = Exhibition::query()
            ->withCount('artworks')
            ->orderByDesc('id')
            ->paginate(10);

        return view('admin.exhibitions.index', [
            'exhibitions' => $exhibitions,
        ]);
    }

    /**
     * Show the form for creating a new exhibition.
     */
    public function create(): View
    {
        $artworks = Artwork::query()
            ->orderBy('title')
            ->get();

        return view('admin.exhibitions.create', [
            'exhibition' => new Exhibition,
            'artworks' => $artworks,
        ]);
    }

    /**
     * Store a newly created exhibition.
     */
    public function store(ExhibitionRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $artworkIds = $request->validated('artwork_ids', []);

        if ($request->hasFile('poster_path')) {
            $data['poster_path'] = $this->uploadImage($request->file('poster_path'));
        }

        $data['is_published'] = $request->boolean('is_published');

        $exhibition = Exhibition::query()->create($data);
        $exhibition->artworks()->sync($artworkIds);

        return redirect()
            ->route('admin.exhibitions.index')
            ->with('success', 'Pameran berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified exhibition.
     */
    public function edit(Exhibition $exhibition): View
    {
        $artworks = Artwork::query()
            ->orderBy('title')
            ->get();

        return view('admin.exhibitions.edit', [
            'exhibition' => $exhibition,
            'artworks' => $artworks,
            'selectedArtworkIds' => $exhibition->artworks()->pluck('artworks.id'),
        ]);
    }

    /**
     * Update the specified exhibition.
     */
    public function update(ExhibitionRequest $request, Exhibition $exhibition): RedirectResponse
    {
        $data = $request->validated();
        $artworkIds = $request->validated('artwork_ids', []);

        if ($request->hasFile('poster_path')) {
            $this->deleteImage($exhibition->poster_path);
            $data['poster_path'] = $this->uploadImage($request->file('poster_path'));
        }

        $data['is_published'] = $request->boolean('is_published');

        $exhibition->update($data);
        $exhibition->artworks()->sync($artworkIds);

        return redirect()
            ->route('admin.exhibitions.index')
            ->with('success', 'Pameran berhasil diperbarui.');
    }

    /**
     * Remove the specified exhibition.
     */
    public function destroy(Exhibition $exhibition): RedirectResponse
    {
        $this->deleteImage($exhibition->poster_path);

        $exhibition->delete();

        return redirect()
            ->route('admin.exhibitions.index')
            ->with('success', 'Pameran berhasil dihapus.');
    }

    /**
     * Upload an image to public/images and return its public path.
     */
    private function uploadImage(UploadedFile $file): string
    {
        $directory = public_path('images');

        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $filename = uniqid('img_', true).'.'.$file->getClientOriginalExtension();

        $file->move($directory, $filename);

        return 'images/'.$filename;
    }

    /**
     * Delete an image from public storage if it exists.
     */
    private function deleteImage(?string $path): void
    {
        if (! blank($path) && str_starts_with($path, 'images/')) {
            $fullPath = public_path($path);

            if (file_exists($fullPath)) {
                unlink($fullPath);
            }
        }
    }
}
