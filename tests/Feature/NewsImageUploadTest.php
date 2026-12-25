<?php

namespace Tests\Feature;

use App\Models\News;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class NewsImageUploadTest extends TestCase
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

        $response = $this->post(route('admin.news.store'), [
            'title' => 'Berita Uji',
            'slug' => 'berita-uji',
            'body' => 'Isi berita uji.',
            'image_path' => UploadedFile::fake()->image('berita.jpg'),
            'published_at' => now(),
        ]);

        $response->assertRedirect(route('admin.news.index'));

        $news = News::query()->where('slug', 'berita-uji')->firstOrFail();
        $this->assertNotNull($news->image_path);
        $this->assertTrue(Storage::disk(config('filesystems.default'))->exists($news->image_path));
    }

    public function test_update_ganti_gambar_menghapus_lama(): void
    {
        $this->actingAs($this->admin);

        $this->post(route('admin.news.store'), [
            'title' => 'Berita Uji',
            'slug' => 'berita-uji',
            'body' => 'Isi berita uji.',
            'image_path' => UploadedFile::fake()->image('berita.jpg'),
            'published_at' => now(),
        ]);

        $news = News::query()->where('slug', 'berita-uji')->firstOrFail();
        $lama = $news->image_path;
        $this->assertTrue(Storage::disk(config('filesystems.default'))->exists($lama));

        $this->patch(route('admin.news.update', $news), [
            'title' => 'Berita Uji Diperbarui',
            'slug' => 'berita-uji',
            'body' => 'Isi diperbarui.',
            'image_path' => UploadedFile::fake()->image('baru.jpg'),
            'published_at' => now(),
        ])->assertRedirect(route('admin.news.index'));

        $this->assertFalse(Storage::disk(config('filesystems.default'))->exists($lama));
        $news->refresh();
        $this->assertNotNull($news->image_path);
        $this->assertNotEquals($lama, $news->image_path);
        $this->assertTrue(Storage::disk(config('filesystems.default'))->exists($news->image_path));
    }

    public function test_destroy_menghapus_gambar(): void
    {
        $this->actingAs($this->admin);

        $this->post(route('admin.news.store'), [
            'title' => 'Berita Uji',
            'slug' => 'berita-uji',
            'body' => 'Isi berita uji.',
            'image_path' => UploadedFile::fake()->image('berita.jpg'),
            'published_at' => now(),
        ]);

        $news = News::query()->where('slug', 'berita-uji')->firstOrFail();
        $path = $news->image_path;
        $this->assertTrue(Storage::disk(config('filesystems.default'))->exists($path));

        $this->delete(route('admin.news.destroy', $news))
            ->assertRedirect(route('admin.news.index'));

        $this->assertFalse(Storage::disk(config('filesystems.default'))->exists($path));
        $this->assertDatabaseMissing('news', ['slug' => 'berita-uji']);
    }
}
