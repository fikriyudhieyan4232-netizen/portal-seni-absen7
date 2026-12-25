<x-layouts.app :title="$exhibition->title . ' — Agenda Pameran ISB Nusantara'">
    @php
        $paragraphs = preg_split('/\R{2,}/', trim((string) $exhibition->description)) ?: [];
    @endphp

    <section class="max-w-[1240px] w-full mx-auto px-page-mobile lg:px-page-desktop py-gutter-xl lg:py-section-lg flex flex-col gap-gutter-xl lg:gap-section-sm">
        <div>
            <a
                href="{{ route('exhibitions.index') }}"
                class="inline-flex items-center gap-gutter-xs text-primary hover:underline font-body text-label-lg min-h-[44px]"
            >
                <x-icon name="arrow-left" />
                <span>Kembali ke Agenda Pameran</span>
            </a>
        </div>

        {{-- Poster & Info --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-start pb-gutter-xl lg:pb-section-sm border-b border-outline-variant">
            @if ($exhibition->poster_path)
                <div class="lg:col-span-5">
                    <div class="bg-surface-container-lowest border border-outline-variant p-gutter-sm lg:p-gutter-md rounded-sm">
                        <img
                            src="{{ image_url($exhibition->poster_path) }}"
                            alt="Poster resmi pameran {{ $exhibition->title }}"
                            class="w-full aspect-[3/4] object-cover rounded-sm"
                        />
                    </div>
                </div>
            @endif

            <div class="{{ $exhibition->poster_path ? 'lg:col-span-7 lg:pl-gutter-md' : 'lg:col-span-12' }} flex flex-col gap-gutter-md lg:gap-gutter-lg">
                <div class="flex flex-wrap items-center gap-gutter-md">
                    <x-exhibition-badge :exhibition="$exhibition" />
                    <span class="font-body text-label-md text-secondary uppercase">Pameran Kuratorial</span>
                </div>

                <h1 class="font-headline text-display-md-mobile lg:text-display-md text-on-surface text-balance">
                    {{ $exhibition->title }}
                </h1>

                <dl class="bg-surface-container-low border border-outline-variant rounded-sm p-gutter-md lg:p-gutter-lg grid grid-cols-1 sm:grid-cols-2 gap-gutter-md lg:gap-gutter-lg">
                    <div>
                        <dt class="font-body text-label-sm text-on-surface-variant uppercase">Tanggal Pameran</dt>
                        <dd class="font-mono text-mono-md text-on-surface tabular-nums">{{ $exhibition->formattedDateRange() }}</dd>
                    </div>
                    <div>
                        <dt class="font-body text-label-sm text-on-surface-variant uppercase">Lokasi</dt>
                        <dd class="font-body text-body-md text-on-surface">{{ $exhibition->location }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="font-body text-label-sm text-on-surface-variant uppercase">Jam Kunjungan</dt>
                        <dd class="font-mono text-mono-md text-on-surface tabular-nums">{{ $galleryHours }}</dd>
                    </div>
                </dl>

                <div class="flex flex-col gap-gutter-sm">
                    @foreach ($paragraphs as $paragraph)
                        <p class="font-body text-body-md text-on-surface-variant max-w-prose text-pretty">
                            {{ $paragraph }}
                        </p>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Karya yang Dipamerkan --}}
        <div class="flex flex-col gap-gutter-md lg:gap-gutter-lg">
            <div>
                <span class="font-body text-label-md text-primary uppercase tracking-widest">Daftar Kuratorial</span>
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface">
                    Karya yang Dipamerkan
                </h2>
            </div>

            @if ($artworks->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg lg:gap-gutter-xl items-stretch">
                    @foreach ($artworks as $artwork)
                        <x-artwork-card :artwork="$artwork" :show-category="false" />
                    @endforeach
                </div>
            @else
                <div class="bg-surface-container-low border border-outline-variant rounded-sm p-gutter-xl text-center">
                    <p class="font-body text-body-md text-on-surface-variant">Daftar karya untuk pameran ini belum tersedia.</p>
                </div>
            @endif
        </div>
    </section>
</x-layouts.app>
