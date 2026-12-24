<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Artwork;
use App\Models\Exhibition;
use App\Models\News;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow('2026-12-25 10:00:00');
        $this->seed();
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_home_page_displays_published_database_content(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('Merawat Warisan, Mencipta Masa Depan')
            ->assertSee('Prof. Dr. Ratna Kusumawardhani, M.Sn.')
            ->assertSee('Simposium Keramik & Tanah Liat Nusantara Digelar di Studio Utama')
            ->assertSee('Jadwal Uji Portofolio Tahun 2027')
            ->assertSee('Seni Rupa Murni')
            ->assertSee('Galeri Pamer Utama')
            ->assertSee('Senja di Pelabuhan Sunda')
            ->assertSee('Jejak Terakota: Dialog Tanah & Api');
    }

    public function test_gallery_displays_published_artworks_and_filters_by_category(): void
    {
        Artwork::query()->create([
            'title' => 'Karya Draf Rahasia',
            'slug' => 'karya-draf-rahasia',
            'artist_name' => 'Anonim',
            'category' => 'Lukisan',
            'year' => 2026,
            'medium' => 'Kanvas',
            'description' => 'Belum terbit.',
            'image_path' => 'images/karya_senja_sunda.jpg',
            'is_published' => false,
        ]);

        $allResponse = $this->get(route('artworks.index'));
        $allResponse->assertOk()
            ->assertSee('Semua Karya (6)')
            ->assertSee('Senja di Pelabuhan Sunda')
            ->assertSee('Kidung Tanah Merah')
            ->assertDontSee('Karya Draf Rahasia');

        $filteredResponse = $this->get(route('artworks.index', ['kategori' => 'Lukisan']));
        $filteredResponse->assertOk()
            ->assertSee('Senja di Pelabuhan Sunda')
            ->assertSee('Ritme Kawung & Emas')
            ->assertDontSee('Kidung Tanah Merah')
            ->assertDontSee('Karya Draf Rahasia');
    }

    public function test_artwork_detail_shows_published_and_returns_404_for_unpublished(): void
    {
        $this->get(route('artworks.show', 'senja-di-pelabuhan-sunda'))
            ->assertOk()
            ->assertSee('Senja di Pelabuhan Sunda')
            ->assertSee('Raden Kusuma')
            ->assertSee('Cat minyak dan pigmen tanah liat');

        Artwork::query()->create([
            'title' => 'Karya Tersembunyi',
            'slug' => 'karya-tersembunyi',
            'artist_name' => 'Anonim',
            'category' => 'Patung',
            'year' => 2026,
            'medium' => 'Terakota',
            'description' => 'Draf.',
            'is_published' => false,
        ]);

        $this->get(route('artworks.show', 'karya-tersembunyi'))
            ->assertNotFound();
    }

    public function test_exhibitions_page_shows_computed_statuses_and_hides_unpublished(): void
    {
        Exhibition::query()->create([
            'title' => 'Pameran Draf',
            'slug' => 'pameran-draf',
            'description' => 'Belum terbit.',
            'location' => 'Ruang Tertutup',
            'start_date' => '2026-12-20',
            'end_date' => '2026-12-30',
            'is_published' => false,
        ]);

        $this->get(route('exhibitions.index'))
            ->assertOk()
            ->assertSee('Berlangsung')
            ->assertSee('Akan Datang')
            ->assertSee('Selesai')
            ->assertSee('Jejak Terakota: Dialog Tanah & Api')
            ->assertSee('Benang Merah: Retrospektif Tenun Nusantara')
            ->assertSee('Pameran Tugas Akhir Angkatan LXII')
            ->assertDontSee('Pameran Draf');
    }

    public function test_exhibition_detail_shows_only_published_artworks_and_404_for_unpublished(): void
    {
        $exhibition = Exhibition::query()->where('slug', 'jejak-terakota-dialog-tanah-dan-api')->firstOrFail();

        $unpublishedArtwork = Artwork::query()->create([
            'title' => 'Patung Belum Terbit',
            'slug' => 'patung-belum-terbit',
            'artist_name' => 'Anonim',
            'category' => 'Patung',
            'year' => 2026,
            'medium' => 'Tanah liat',
            'description' => 'Draf.',
            'is_published' => false,
        ]);
        $exhibition->artworks()->attach($unpublishedArtwork->id);

        $this->get(route('exhibitions.show', $exhibition->slug))
            ->assertOk()
            ->assertSee('Jejak Terakota: Dialog Tanah & Api')
            ->assertSee('Kidung Tanah Merah')
            ->assertDontSee('Patung Belum Terbit');

        Exhibition::query()->create([
            'title' => 'Pameran Rahasia',
            'slug' => 'pameran-rahasia',
            'description' => 'Draf.',
            'location' => 'Gudang',
            'start_date' => '2026-12-20',
            'end_date' => '2026-12-30',
            'is_published' => false,
        ]);

        $this->get(route('exhibitions.show', 'pameran-rahasia'))
            ->assertNotFound();
    }

    public function test_news_and_announcements_hide_unpublished_and_future_items(): void
    {
        News::query()->create([
            'title' => 'Berita Draf',
            'slug' => 'berita-draf',
            'body' => 'Belum terbit.',
            'published_at' => null,
        ]);

        News::query()->create([
            'title' => 'Berita Terjadwal Masa Depan',
            'slug' => 'berita-masa-depan',
            'body' => 'Akan terbit.',
            'published_at' => now()->addDays(5),
        ]);

        Announcement::query()->create([
            'title' => 'Pengumuman Belum Terbit',
            'body' => 'Draf.',
            'published_at' => null,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('Pengumuman Belum Terbit')
            ->assertDontSee('Berita Draf');

        $this->get(route('news.index'))
            ->assertOk()
            ->assertSee('Simposium Keramik & Tanah Liat Nusantara Digelar di Studio Utama')
            ->assertDontSee('Berita Draf')
            ->assertDontSee('Berita Terjadwal Masa Depan');

        $this->get(route('news.show', 'simposium-keramik-tanah-liat-nusantara-digelar-di-studio-utama'))
            ->assertOk()
            ->assertSee('14 perupa keramik');

        $this->get(route('news.show', 'berita-draf'))->assertNotFound();
        $this->get(route('news.show', 'berita-masa-depan'))->assertNotFound();
    }
}
