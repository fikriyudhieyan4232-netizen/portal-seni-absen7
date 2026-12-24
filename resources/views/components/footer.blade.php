@props([
    'address' => 'Jl. Kawung Raya No. 18, Yogyakarta 55141. Pusat pendidikan seni tinggi dan galeri pamer publik.',
    'phone' => '(0274) 551-820',
    'email' => 'humas@isb.ac.id',
    'hoursPrimary' => 'Selasa – Minggu: 09.00 – 17.00 WIB',
    'hoursClosed' => 'Senin & Hari Libur Nasional Tutup',
    'instagramUrl' => '#instagram',
    'youtubeUrl' => '#youtube',
    'facebookUrl' => '#facebook',
])

@php
    $footerLinks = [
        [
            'label' => 'Beranda',
            'href' => Route::has('home') ? route('home') : url('/'),
        ],
        [
            'label' => 'Galeri Karya',
            'href' => Route::has('artworks.index') ? route('artworks.index') : url('/#galeri-karya'),
        ],
        [
            'label' => 'Agenda Pameran',
            'href' => Route::has('exhibitions.index') ? route('exhibitions.index') : url('/#agenda-pameran'),
        ],
        [
            'label' => 'Berita Kampus',
            'href' => Route::has('news.index') ? route('news.index') : url('/#berita'),
        ],
    ];
@endphp

<footer class="bg-inverse-surface text-inverse-on-surface border-t border-outline-variant">
    <div class="max-w-[1240px] mx-auto px-page-mobile lg:px-page-desktop py-section-sm flex flex-col">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter-xl pb-gutter-xl border-b border-outline">
            <div class="md:col-span-5 flex flex-col gap-gutter-sm">
                <h2 class="font-headline text-headline-sm text-inverse-on-surface">
                    Institut Seni dan Budaya Nusantara
                </h2>
                <p class="font-body text-body-md lg:text-body-sm text-inverse-on-surface opacity-80 max-w-sm">
                    {{ $address }}
                </p>
                <p class="font-mono text-label-lg lg:text-mono-md text-inverse-on-surface opacity-80 tabular-nums">
                    {{ $phone }} • {{ $email }}
                </p>
            </div>

            <div class="md:col-span-3 flex flex-col gap-gutter-xs">
                <span class="font-body text-label-lg lg:text-label-md text-gold-accent uppercase">Navigasi</span>
                @foreach ($footerLinks as $link)
                    <a
                        href="{{ $link['href'] }}"
                        class="font-body text-body-md lg:text-body-sm min-h-[44px] lg:min-h-0 inline-flex items-center hover:underline transition-colors duration-state-change ease-state-change"
                    >
                        {{ $link['label'] }}
                    </a>
                @endforeach
            </div>

            <div class="md:col-span-4 flex flex-col gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-body text-label-lg lg:text-label-md text-gold-accent uppercase">Jam Kunjungan Galeri</span>
                    <p class="font-body text-body-md lg:text-body-sm">{{ $hoursPrimary }}</p>
                    <p class="font-body text-body-md lg:text-body-sm opacity-80">{{ $hoursClosed }}</p>
                </div>

                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-body text-label-lg lg:text-label-md text-gold-accent uppercase">Media Sosial</span>
                    <div class="flex items-center gap-gutter-sm">
                        <a
                            href="{{ $instagramUrl }}"
                            aria-label="Instagram ISB Nusantara"
                            class="w-11 h-11 inline-flex items-center justify-center rounded-sm border border-outline text-inverse-on-surface hover:border-gold-accent hover:text-gold-accent transition-colors duration-state-change ease-state-change"
                        >
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <rect x="2" y="2" width="20" height="20" rx="5" />
                                <circle cx="12" cy="12" r="4" />
                                <circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none" />
                            </svg>
                        </a>
                        <a
                            href="{{ $youtubeUrl }}"
                            aria-label="YouTube ISB Nusantara"
                            class="w-11 h-11 inline-flex items-center justify-center rounded-sm border border-outline text-inverse-on-surface hover:border-gold-accent hover:text-gold-accent transition-colors duration-state-change ease-state-change"
                        >
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <rect x="2" y="5" width="20" height="14" rx="4" />
                                <polygon points="10,9 16,12 10,15" fill="currentColor" stroke="none" />
                            </svg>
                        </a>
                        <a
                            href="{{ $facebookUrl }}"
                            aria-label="Facebook ISB Nusantara"
                            class="w-11 h-11 inline-flex items-center justify-center rounded-sm border border-outline text-inverse-on-surface hover:border-gold-accent hover:text-gold-accent transition-colors duration-state-change ease-state-change"
                        >
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path d="M15 3h-3a4 4 0 0 0-4 4v3H5v4h3v7h4v-7h3l1-4h-4V7a1 1 0 0 1 1-1h2V3z" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="pt-gutter-lg flex flex-col md:flex-row md:items-center md:justify-between gap-gutter-xs">
            <p class="font-body text-body-md lg:text-body-sm opacity-80">
                © {{ date('Y') }} Institut Seni dan Budaya Nusantara. Seluruh hak cipta dilindungi.
            </p>
            <p class="font-mono text-label-lg lg:text-mono-md opacity-80">
                {{ $email }}
            </p>
        </div>
    </div>
</footer>
