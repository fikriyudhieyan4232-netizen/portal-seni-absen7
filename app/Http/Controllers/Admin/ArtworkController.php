<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ArtworkRequest;
use App\Models\Artwork;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class ArtworkController extends Controller
{
    /**
     * Display a listing of published and unpublished artworks.
     */
    public function index(): View
    {
        $artworks = Artwork::query()
            ->orderByDesc('id')
            ->paginate(10);

        return view('admin.artworks.index', [
            'artworks' => $artworks,
        ]);
    }

    /**
     * Show the form for creating a new artwork.
     */
    public function create(): View
    {
        return view('admin.artworks.create', [
            'artwork' => new Artwork,
        ]);
    }

    /**
     * Store a newly created artwork.
     */
    public function store(ArtworkRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image_path')) {
            $data['image_path'] = $this->uploadImage($request->file('image_path'));
        }

        $data['is_published'] = $request->boolean('is_published');

        Artwork::query()->create($data);

        return redirect()
            ->route('admin.artworks.index')
            ->with('success', 'Karya berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified artwork.
     */
    public function edit(Artwork $artwork): View
    {
        return view('admin.artworks.edit', [
            'artwork' => $artwork,
        ]);
    }

    /**
     * Update the specified artwork.
     */
    public function update(ArtworkRequest $request, Artwork $artwork): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image_path')) {
            $this->deleteImage($artwork->image_path);
            $data['image_path'] = $this->uploadImage($request->file('image_path'));
        }

        $data['is_published'] = $request->boolean('is_published');

        $artwork->update($data);

        return redirect()
            ->route('admin.artworks.index')
            ->with('success', 'Karya berhasil diperbarui.');
    }

    /**
     * Remove the specified artwork.
     */
    public function destroy(Artwork $artwork): RedirectResponse
    {
        $this->deleteImage($artwork->image_path);

        $artwork->delete();

        return redirect()
            ->route('admin.artworks.index')
            ->with('success', 'Karya berhasil dihapus.');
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
