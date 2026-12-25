<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FacilityRequest;
use App\Models\Facility;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class FacilityController extends Controller
{
    /**
     * Display a listing of facilities.
     */
    public function index(): View
    {
        $facilities = Facility::query()
            ->orderBy('name')
            ->paginate(10);

        return view('admin.facilities.index', [
            'facilities' => $facilities,
        ]);
    }

    /**
     * Show the form for creating a new facility.
     */
    public function create(): View
    {
        return view('admin.facilities.create', [
            'facility' => new Facility,
        ]);
    }

    /**
     * Store a newly created facility.
     */
    public function store(FacilityRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image_path')) {
            $data['image_path'] = $this->uploadImage($request->file('image_path'));
        }

        Facility::query()->create($data);

        return redirect()
            ->route('admin.facilities.index')
            ->with('success', 'Fasilitas berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified facility.
     */
    public function edit(Facility $facility): View
    {
        return view('admin.facilities.edit', [
            'facility' => $facility,
        ]);
    }

    /**
     * Update the specified facility.
     */
    public function update(FacilityRequest $request, Facility $facility): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image_path')) {
            $this->deleteImage($facility->image_path);
            $data['image_path'] = $this->uploadImage($request->file('image_path'));
        }

        $facility->update($data);

        return redirect()
            ->route('admin.facilities.index')
            ->with('success', 'Fasilitas berhasil diperbarui.');
    }

    /**
     * Remove the specified facility.
     */
    public function destroy(Facility $facility): RedirectResponse
    {
        $this->deleteImage($facility->image_path);

        $facility->delete();

        return redirect()
            ->route('admin.facilities.index')
            ->with('success', 'Fasilitas berhasil dihapus.');
    }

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
