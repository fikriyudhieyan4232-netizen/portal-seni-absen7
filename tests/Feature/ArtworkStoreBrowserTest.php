<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ArtworkStoreBrowserTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->admin = User::query()->where('email', config('admin.email'))->firstOrFail();
    }

    public function test_browser_submission_with_on_checkbox_and_image_is_saved(): void
    {
        $this->actingAs($this->admin);

        $response = $this->from(route('admin.artworks.create'))
            ->post(route('admin.artworks.store'), [
                'title' => 'Karya Browser Uji',
                'slug' => 'karya-browser-uji',
                'artist_name' => 'Seniman Browser',
                'category' => 'Lukisan',
                'year' => 2026,
                'medium' => 'Kanvas',
                'description' => 'Deskripsi uji dari browser.',
                'image_path' => UploadedFile::fake()->image('karya.jpg')->size(100),
                'is_published' => 'on',
            ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect(route('admin.artworks.index'));

        $this->assertDatabaseHas('artworks', [
            'slug' => 'karya-browser-uji',
            'is_published' => true,
        ]);
    }
}
