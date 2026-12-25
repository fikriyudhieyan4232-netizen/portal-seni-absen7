<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FacilityImageUploadTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->admin = User::query()->where('email', config('admin.email'))->firstOrFail();
        Storage::fake();
    }

    public function test_store_menyimpan_gambar_ke_disk_default(): void
    {
        $this->actingAs($this->admin);

        $response = $this->post(route('admin.facilities.store'), [
            'name' => 'Fasilitas Uji',
            'description' => 'Deskripsi fasilitas uji.',
            'image_path' => UploadedFile::fake()->image('fasilitas.jpg'),
        ]);

        $response->assertRedirect(route('admin.facilities.index'));

        $facility = Facility::query()->where('name', 'Fasilitas Uji')->firstOrFail();
        $this->assertNotNull($facility->image_path);
        $this->assertTrue(Storage::disk(config('filesystems.default'))->exists($facility->image_path));
    }

    public function test_update_ganti_gambar_menghapus_lama(): void
    {
        $this->actingAs($this->admin);

        $this->post(route('admin.facilities.store'), [
            'name' => 'Fasilitas Uji',
            'description' => 'Deskripsi fasilitas uji.',
            'image_path' => UploadedFile::fake()->image('fasilitas.jpg'),
        ]);

        $facility = Facility::query()->where('name', 'Fasilitas Uji')->firstOrFail();
        $lama = $facility->image_path;
        $this->assertTrue(Storage::disk(config('filesystems.default'))->exists($lama));

        $this->patch(route('admin.facilities.update', $facility), [
            'name' => 'Fasilitas Uji Diperbarui',
            'description' => 'Deskripsi diperbarui.',
            'image_path' => UploadedFile::fake()->image('baru.jpg'),
        ])->assertRedirect(route('admin.facilities.index'));

        $this->assertFalse(Storage::disk(config('filesystems.default'))->exists($lama));
        $facility->refresh();
        $this->assertNotNull($facility->image_path);
        $this->assertNotEquals($lama, $facility->image_path);
        $this->assertTrue(Storage::disk(config('filesystems.default'))->exists($facility->image_path));
    }

    public function test_destroy_menghapus_gambar(): void
    {
        $this->actingAs($this->admin);

        $this->post(route('admin.facilities.store'), [
            'name' => 'Fasilitas Uji',
            'description' => 'Deskripsi fasilitas uji.',
            'image_path' => UploadedFile::fake()->image('fasilitas.jpg'),
        ]);

        $facility = Facility::query()->where('name', 'Fasilitas Uji')->firstOrFail();
        $path = $facility->image_path;
        $this->assertTrue(Storage::disk(config('filesystems.default'))->exists($path));

        $this->delete(route('admin.facilities.destroy', $facility))
            ->assertRedirect(route('admin.facilities.index'));

        $this->assertFalse(Storage::disk(config('filesystems.default'))->exists($path));
        $this->assertDatabaseMissing('facilities', ['name' => 'Fasilitas Uji']);
    }
}
