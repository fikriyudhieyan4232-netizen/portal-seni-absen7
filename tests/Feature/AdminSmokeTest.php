<?php

namespace Tests\Feature;

use App\Models\Artwork;
use App\Models\Exhibition;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSmokeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->admin = User::query()->where('email', config('admin.email'))->firstOrFail();
    }

    public function test_login_page_loads(): void
    {
        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('Masuk Admin');
    }

    public function test_dashboard_redirects_when_not_authenticated(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_login_and_access_dashboard(): void
    {
        $this->post(route('admin.login.post'), [
            'email' => config('admin.email'),
            'password' => config('admin.password'),
        ])->assertRedirect(route('admin.dashboard'));

        $this->actingAs($this->admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dasbor Administrasi');
    }

    public function test_artwork_crud_flow(): void
    {
        $this->actingAs($this->admin);

        $this->get(route('admin.artworks.index'))->assertOk();

        $response = $this->post(route('admin.artworks.store'), [
            'title' => 'Karya Uji',
            'slug' => 'karya-uji',
            'artist_name' => 'Seniman Uji',
            'category' => 'Lukisan',
            'year' => 2026,
            'medium' => 'Kanvas',
            'description' => 'Deskripsi uji.',
            'image_path' => null,
            'is_published' => '1',
        ]);
        $response->assertRedirect(route('admin.artworks.index'));

        $artwork = Artwork::query()->where('slug', 'karya-uji')->firstOrFail();
        $this->assertTrue($artwork->is_published);

        $this->get(route('admin.artworks.edit', $artwork))->assertOk();

        $this->patch(route('admin.artworks.update', $artwork), [
            'title' => 'Karya Uji Diperbarui',
            'slug' => 'karya-uji',
            'artist_name' => 'Seniman Uji',
            'category' => 'Lukisan',
            'year' => 2026,
            'medium' => 'Kanvas',
            'description' => 'Diperbarui.',
            'is_published' => '1',
        ])->assertRedirect(route('admin.artworks.index'));

        $this->assertDatabaseHas('artworks', ['slug' => 'karya-uji', 'title' => 'Karya Uji Diperbarui']);

        $this->delete(route('admin.artworks.destroy', $artwork))
            ->assertRedirect(route('admin.artworks.index'));

        $this->assertDatabaseMissing('artworks', ['slug' => 'karya-uji']);
    }

    public function test_exhibition_with_artworks(): void
    {
        $this->actingAs($this->admin);

        $artwork = Artwork::query()->first();

        $this->post(route('admin.exhibitions.store'), [
            'title' => 'Pameran Uji',
            'slug' => 'pameran-uji',
            'description' => 'Deskripsi pameran.',
            'location' => 'Galeri Utama',
            'start_date' => '2026-12-26',
            'end_date' => '2026-12-30',
            'poster_path' => null,
            'is_published' => '1',
            'artwork_ids' => [$artwork->id],
        ])->assertRedirect(route('admin.exhibitions.index'));

        $exhibition = Exhibition::query()->where('slug', 'pameran-uji')->firstOrFail();
        $this->assertTrue($exhibition->artworks()->where('artworks.id', $artwork->id)->exists());
    }

    public function test_settings_update(): void
    {
        $this->actingAs($this->admin);

        $this->get(route('admin.settings.edit'))->assertOk();

        $this->put(route('admin.settings.update'), [
            'rector_quote' => 'Seni abadi.',
            'rector_message' => 'Pesan baru.',
            'vision' => 'Visi baru.',
            'mission' => [],
            'contact_address' => 'Jl. Contoh 1',
            'contact_phone' => '0812345678',
            'contact_email' => 'contoh@isb.ac.id',
            'gallery_hours' => 'Senin – Jumat: 08.00 – 16.00',
            'gallery_closed' => 'Sabtu & Minggu',
            'social_instagram' => 'https://instagram.com/isb',
            'social_youtube' => 'https://youtube.com/@isb',
            'social_facebook' => 'https://facebook.com/isb',
        ])->assertRedirect(route('admin.settings.edit'));

        $this->assertDatabaseHas('settings', ['key' => 'rector_quote', 'value' => 'Seni abadi.']);
    }
}
