<x-layouts.app :title="($settings['site_name'] ?? 'Institut Seni dan Budaya Nusantara') . ' — Beranda'">
    @php
        $missionIcons = ['book', 'palette', 'museum', 'globe'];
        $facilityIcons = ['gallery', 'layers', 'grid', 'stage'];
    @endphp

    {{-- Hero Section --}}
    <section class="max-w-[1240px] mx-auto px-page-mobile lg:px-page-desktop py-gutter-xl lg:py-section-lg">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-center">
            <div class="lg:col-span-5 flex flex-col gap-gutter-md lg:gap-gutter-lg">
                <div class="flex items-center gap-gutter-sm">
                    <span class="w-6 lg:w-8 h-1 bg-gold-accent inline-block shrink-0"></span>
                    <span class="font-body text-label-md text-secondary uppercase tracking-widest">
                        {{ $settings['hero_eyebrow'] ?? 'Galeri & Akademi Seni' }}
                    </span>
                </div>

                <h1 class="font-headline text-display-lg-mobile lg:text-display-lg text-on-surface text-balance">
                    {{ $settings['hero_title'] ?? 'Merawat Warisan, Mencipta Masa Depan' }}
                </h1>

                <p class="font-body text-body-md lg:text-body-lg text-on-surface-variant max-w-prose text-pretty">
                    {{ $settings['hero_description'] ?? '' }}
                </p>

                <div class="flex flex-col sm:flex-row sm:items-center gap-gutter-sm lg:gap-gutter-md pt-gutter-xs lg:pt-gutter-sm">
                    <a
                        href="{{ route('artworks.index') }}"
                        class="inline-flex items-center justify-center gap-gutter-sm bg-primary text-on-primary px-gutter-lg py-gutter-md min-h-[48px] rounded-sm font-body text-label-lg hover:bg-primary-container transition-colors duration-state-change ease-state-change"
                    >
                        <span>Lihat Galeri</span>
                        <x-icon name="arrow-right" />
                    </a>
                    <a
                        href="{{ route('exhibitions.index') }}"
                        class="inline-flex items-center justify-center gap-gutter-sm bg-surface-container-lowest text-on-surface border border-outline-variant px-gutter-lg py-gutter-md min-h-[48px] rounded-sm font-body text-label-lg hover:border-primary hover:text-primary transition-colors duration-state-change ease-state-change"
                    >
                        <span>Agenda Pameran</span>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-7">
                <figure class="bg-surface-container-lowest border border-outline-variant p-gutter-sm lg:p-gutter-md rounded-sm">
                    @if (! empty($settings['hero_image']))
                        <img
                            src="{{ image_url($settings['hero_image']) }}"
                            alt="Ruang pamer utama Galeri {{ $settings['site_name'] ?? 'Institut Seni dan Budaya Nusantara' }}"
                            class="w-full aspect-[4/3] lg:aspect-[16/10] object-cover rounded-sm"
                        />
                    @endif
                    <figcaption class="pt-gutter-xs lg:pt-gutter-sm flex items-center justify-between gap-gutter-md text-on-surface-variant">
                        <span class="font-body text-body-md lg:text-body-sm">
                            {{ $settings['hero_caption'] ?? 'Galeri Utama Nusantara' }}
                        </span>
                        <span class="font-mono text-label-lg lg:text-mono-md tabular-nums shrink-0">
                            {{ $settings['hero_year'] ?? date('Y') }}
                        </span>
                    </figcaption>
                </figure>
            </div>
        </div>
    </section>

    {{-- Subtle Nusantara Kawung Divider --}}
    <div class="hidden lg:block max-w-[1240px] mx-auto px-page-desktop">
        <div class="flex items-center gap-gutter-md">
            <div class="h-px flex-1 bg-outline-variant"></div>
            <svg width="28" height="28" viewBox="0 0 28 28" fill="none" aria-hidden="true" class="text-gold-accent shrink-0">
                <path d="M14 2C16.5 7 21 11.5 26 14C21 16.5 16.5 21 14 26C11.5 21 7 16.5 2 14C7 11.5 11.5 7 14 2Z" stroke="currentColor" stroke-width="1.2" />
                <circle cx="14" cy="14" r="2.5" fill="#7E2416" />
            </svg>
            <div class="h-px flex-1 bg-outline-variant"></div>
        </div>
    </div>

    {{-- Sambutan Rektor --}}
    <section class="max-w-[1240px] mx-auto px-page-mobile lg:px-page-desktop py-gutter-xl lg:py-section-lg border-t border-outline-variant lg:border-t-0">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-md lg:gap-gutter-xl items-center">
            <div class="lg:col-span-4">
                <div class="bg-surface-container-low border border-outline-variant p-gutter-sm lg:p-gutter-md rounded-sm">
                    @if (! empty($settings['rector_photo']))
                        <img
                            src="{{ image_url($settings['rector_photo']) }}"
                            alt="Potret {{ $settings['rector_name'] ?? 'Rektor Institut Seni dan Budaya Nusantara' }}"
                            class="w-full aspect-[4/3] lg:aspect-[3/4] object-cover object-top rounded-sm"
                        />
                    @endif
                </div>
            </div>
            <div class="lg:col-span-8 flex flex-col gap-gutter-md lg:pl-gutter-lg">
                <span class="font-body text-label-md text-primary uppercase tracking-widest">Sambutan Rektor</span>
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface text-balance">
                    “{{ $settings['rector_quote'] ?? '' }}”
                </h2>
                <p class="font-body text-body-md text-on-surface-variant max-w-prose text-pretty">
                    {{ $settings['rector_message'] ?? '' }}
                </p>
                <div class="pt-gutter-sm border-t border-outline-variant max-w-md">
                    <p class="font-body text-title-md text-on-surface">{{ $settings['rector_name'] ?? '' }}</p>
                    <p class="font-body text-body-md lg:text-body-sm text-on-surface-variant">{{ $settings['rector_title'] ?? '' }}</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Berita Terbaru & Pengumuman --}}
    <section class="bg-surface-container-low border-y border-outline-variant py-gutter-xl lg:py-section-lg">
        <div class="max-w-[1240px] mx-auto px-page-mobile lg:px-page-desktop">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">
                {{-- Berita Terbaru --}}
                <div class="lg:col-span-8 flex flex-col gap-gutter-md lg:gap-gutter-lg">
                    <div class="flex items-end justify-between gap-gutter-md border-b border-outline-variant pb-gutter-md">
                        <div>
                            <span class="font-body text-label-md text-primary uppercase tracking-widest">Warta Kampus</span>
                            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface">Berita Terbaru</h2>
                        </div>
                        <a
                            href="{{ route('news.index') }}"
                            class="font-body text-label-lg text-primary hover:underline min-h-[44px] lg:min-h-0 inline-flex items-center whitespace-nowrap"
                        >
                            Semua Berita
                        </a>
                    </div>

                    @if ($latestNews->isNotEmpty())
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-stretch">
                            @foreach ($latestNews as $article)
                                <a
                                    href="{{ route('news.show', $article->slug) }}"
                                    class="group bg-surface-container-lowest border border-outline-variant rounded-sm overflow-hidden flex flex-col h-full hover:border-primary transition-colors duration-state-change ease-state-change"
                                >
                                    <div class="overflow-hidden bg-surface-container">
                                        @if ($article->image_path)
                                            <img
                                                src="{{ asset($article->image_path) }}"
                                                alt="{{ $article->title }}"
                                                class="w-full aspect-[16/10] object-cover transition-transform duration-image-hover ease-image-hover group-hover:scale-[1.03]"
                                            />
                                        @endif
                                    </div>
                                    <div class="p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-xs lg:gap-gutter-sm flex-1">
                                        <span class="font-mono text-label-lg lg:text-mono-md text-on-surface-variant tabular-nums">
                                            {{ $article->published_at?->copy()->locale('id')->translatedFormat('d F Y') }}
                                        </span>
                                        <h3 class="font-headline text-headline-sm text-on-surface group-hover:text-primary transition-colors duration-state-change ease-state-change">
                                            {{ $article->title }}
                                        </h3>
                                        <p class="font-body text-body-md lg:text-body-sm text-on-surface-variant text-pretty">
                                            {{ \Illuminate\Support\Str::limit(strip_tags($article->body), 115) }}
                                        </p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <p class="font-body text-body-md text-on-surface-variant">Belum ada berita yang diterbitkan.</p>
                    @endif
                </div>

                {{-- Pengumuman --}}
                <div class="lg:col-span-4 flex flex-col gap-gutter-md lg:gap-gutter-lg">
                    <div class="border-b border-outline-variant pb-gutter-md">
                        <span class="font-body text-label-md text-secondary uppercase tracking-widest">Informasi Resmi</span>
                        <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface">Pengumuman</h2>
                    </div>

                    @if ($announcements->isNotEmpty())
                        <div class="flex flex-col gap-gutter-md">
                            @foreach ($announcements as $announcement)
                                <article class="bg-surface-container-lowest border border-outline-variant rounded-sm p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-xs">
                                    <span class="font-mono text-label-sm text-primary tabular-nums">
                                        {{ $announcement->published_at?->copy()->locale('id')->translatedFormat('d F Y') }}
                                    </span>
                                    <h3 class="font-body text-title-md text-on-surface">
                                        {{ $announcement->title }}
                                    </h3>
                                    <p class="font-body text-body-sm text-on-surface-variant text-pretty">
                                        {{ $announcement->body }}
                                    </p>
                                </article>
                            @endforeach
                        </div>
                    @else
                        <p class="font-body text-body-md text-on-surface-variant">Belum ada pengumuman terbaru.</p>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- Visi & Misi --}}
    <section class="max-w-[1240px] mx-auto px-page-mobile lg:px-page-desktop py-gutter-xl lg:py-section-lg">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl">
            <div class="lg:col-span-5 flex flex-col gap-gutter-sm lg:gap-gutter-md">
                <span class="font-body text-label-md text-primary uppercase tracking-widest">Arah Lembaga</span>
                <h2 class="font-headline text-display-md-mobile lg:text-display-md text-on-surface text-balance">
                    Visi &amp; Misi Institut
                </h2>
                <p class="font-body text-body-md text-on-surface-variant max-w-prose text-pretty">
                    {{ $settings['vision'] ?? '' }}
                </p>
            </div>
            <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-gutter-md lg:gap-gutter-lg">
                @foreach ($missions as $index => $mission)
                    <div class="bg-surface-container-lowest border border-outline-variant p-gutter-md lg:p-gutter-lg rounded-sm flex flex-col gap-gutter-sm">
                        <x-icon :name="$missionIcons[$index % count($missionIcons)]" class="w-6 h-6 text-primary shrink-0" />
                        <h3 class="font-headline text-headline-sm text-on-surface">{{ $mission['title'] ?? '' }}</h3>
                        <p class="font-body text-body-sm text-on-surface-variant text-pretty">
                            {{ $mission['description'] ?? '' }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Program Studi & Fasilitas --}}
    <section id="program-studi" class="bg-surface-container-low border-y border-outline-variant py-gutter-xl lg:py-section-lg">
        <div class="max-w-[1240px] mx-auto px-page-mobile lg:px-page-desktop flex flex-col gap-gutter-xl lg:gap-section-sm">
            {{-- Program Studi --}}
            <div class="flex flex-col gap-gutter-md lg:gap-gutter-lg">
                <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-gutter-xs">
                    <div>
                        <span class="font-body text-label-md text-primary uppercase tracking-widest">Akademik</span>
                        <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface">Program Studi</h2>
                    </div>
                    <span class="font-body text-body-sm text-on-surface-variant">Jenjang Sarjana (S1) &amp; Magister (S2)</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md lg:gap-gutter-lg items-stretch">
                    @foreach ($studyPrograms as $program)
                        <article class="bg-surface-container-lowest border border-outline-variant rounded-sm p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-xs">
                            <span class="font-mono text-mono-md text-secondary">{{ $program->degree }}</span>
                            <h3 class="font-headline text-headline-sm text-on-surface">{{ $program->name }}</h3>
                            <p class="font-body text-body-sm text-on-surface-variant text-pretty">{{ $program->description }}</p>
                        </article>
                    @endforeach
                </div>
            </div>

            {{-- Fasilitas --}}
            <div class="flex flex-col gap-gutter-md lg:gap-gutter-lg pt-gutter-lg border-t border-outline-variant">
                <div>
                    <span class="font-body text-label-md text-secondary uppercase tracking-widest">Ruang Penciptaan</span>
                    <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface">Fasilitas Kampus &amp; Studio</h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-lg">
                    @foreach ($facilities as $index => $facility)
                        <div class="flex flex-col gap-gutter-xs">
                            <x-icon :name="$facilityIcons[$index % count($facilityIcons)]" class="w-6 h-6 text-primary shrink-0" />
                            <h3 class="font-body text-title-md text-on-surface">{{ $facility->name }}</h3>
                            <p class="font-body text-body-sm text-on-surface-variant text-pretty">{{ $facility->description }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Cuplikan Galeri Karya --}}
    <section class="max-w-[1240px] mx-auto px-page-mobile lg:px-page-desktop py-gutter-xl lg:py-section-lg">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-gutter-md mb-gutter-lg lg:mb-gutter-xl">
            <div>
                <span class="font-body text-label-md text-primary uppercase tracking-widest">Koleksi Pilihan</span>
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface">Cuplikan Galeri Karya</h2>
            </div>
            <a
                href="{{ route('artworks.index') }}"
                class="inline-flex items-center justify-center gap-gutter-sm bg-surface-container-lowest text-on-surface border border-outline-variant px-gutter-lg py-gutter-sm min-h-[44px] rounded-sm font-body text-label-lg hover:border-primary hover:text-primary transition-colors duration-state-change ease-state-change self-start sm:self-auto"
            >
                <span>Jelajahi Semua Karya</span>
                <x-icon name="arrow-right" />
            </a>
        </div>

        @if ($featuredArtworks->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg lg:gap-gutter-xl items-stretch">
                @foreach ($featuredArtworks as $artwork)
                    <x-artwork-card :artwork="$artwork" />
                @endforeach
            </div>
        @else
            <p class="font-body text-body-md text-on-surface-variant">Belum ada karya yang diterbitkan.</p>
        @endif
    </section>

    {{-- Agenda Pameran --}}
    <section class="bg-surface-container-low border-t border-outline-variant py-gutter-xl lg:py-section-lg">
        <div class="max-w-[1240px] mx-auto px-page-mobile lg:px-page-desktop">
            <div class="flex items-end justify-between gap-gutter-md mb-gutter-lg lg:mb-gutter-xl">
                <div>
                    <span class="font-body text-label-md text-secondary uppercase tracking-widest">Jadwal Galeri</span>
                    <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface">Agenda Pameran</h2>
                </div>
                <a
                    href="{{ route('exhibitions.index') }}"
                    class="font-body text-label-lg text-primary hover:underline min-h-[44px] lg:min-h-0 inline-flex items-center whitespace-nowrap"
                >
                    Lihat Semua Agenda
                </a>
            </div>

            @if ($exhibitions->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
                    @foreach ($exhibitions as $exhibition)
                        <article class="bg-surface-container-lowest border border-outline-variant rounded-sm p-gutter-md lg:p-gutter-lg flex flex-col justify-between gap-gutter-md">
                            <div class="flex flex-col gap-gutter-sm">
                                <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                                    <x-exhibition-badge :exhibition="$exhibition" />
                                    <span class="font-mono text-mono-md text-on-surface-variant tabular-nums">
                                        {{ $exhibition->formattedDateRange() }}
                                    </span>
                                </div>
                                <h3 class="font-headline text-headline-sm text-on-surface">{{ $exhibition->title }}</h3>
                                <p class="font-body text-body-sm text-on-surface-variant">{{ $exhibition->location }}</p>
                            </div>
                            <a
                                href="{{ route('exhibitions.show', $exhibition->slug) }}"
                                class="font-body text-label-lg text-primary hover:underline min-h-[44px] lg:min-h-0 inline-flex items-center gap-gutter-xs"
                            >
                                <span>{{ $exhibition->status === \App\Models\Exhibition::STATUS_COMPLETED ? 'Lihat Arsip Pameran' : 'Lihat Detail Pameran' }}</span>
                                <x-icon name="arrow-right" />
                            </a>
                        </article>
                    @endforeach
                </div>
            @else
                <p class="font-body text-body-md text-on-surface-variant">Belum ada agenda pameran yang diterbitkan.</p>
            @endif
        </div>
    </section>
</x-layouts.app>
