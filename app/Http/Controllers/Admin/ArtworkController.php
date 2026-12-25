<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ArtworkRequest;
use App\Models\Artwork;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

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
