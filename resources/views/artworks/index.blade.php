<x-layouts.app title="Galeri Karya — Institut Seni dan Budaya Nusantara">
    <section class="max-w-[1240px] w-full mx-auto px-page-mobile lg:px-page-desktop py-gutter-xl lg:py-section-lg flex flex-col gap-gutter-lg lg:gap-gutter-xl">
        <div class="flex flex-col gap-gutter-sm lg:gap-gutter-md border-b border-outline-variant pb-gutter-lg lg:pb-gutter-xl">
            <div class="flex items-center gap-gutter-sm">
                <span class="w-6 lg:w-8 h-1 bg-gold-accent inline-block shrink-0"></span>
                <span class="font-body text-label-md text-secondary uppercase tracking-widest">Arsip &amp; Koleksi Tetap</span>
            </div>
            <h1 class="font-headline text-display-md-mobile lg:text-display-md text-on-surface">
                Galeri Karya Nusantara
            </h1>
            <p class="font-body text-body-md lg:text-body-lg text-on-surface-variant max-w-prose">
                Menghimpun karya pilihan mahasiswa, dosen, dan seniman residensi dalam ragam medium lukisan, patung terakota, tekstil tradisional, dan instalasi.
            </p>

            {{-- Category Filter Chips --}}
            <nav aria-label="Filter kategori karya" class="flex flex-wrap items-center gap-gutter-sm lg:gap-gutter-md pt-gutter-sm">
                <a
                    href="{{ route('artworks.index') }}"
                    @if ($selectedCategory === '') aria-current="true" @endif
                    class="min-h-[44px] inline-flex items-center px-gutter-md lg:px-gutter-lg py-gutter-sm rounded-full font-body text-label-md transition-colors duration-state-change ease-state-change {{ $selectedCategory === '' ? 'bg-primary text-on-primary' : 'bg-surface-container-lowest text-on-surface border border-outline-variant hover:border-primary hover:text-primary' }}"
                >
                    Semua Karya ({{ $totalCount }})
                </a>

                @foreach ($categories as $category)
                    <a
                        href="{{ route('artworks.index', ['kategori' => $category]) }}"
                        @if ($selectedCategory === $category) aria-current="true" @endif
                        class="min-h-[44px] inline-flex items-center px-gutter-md lg:px-gutter-lg py-gutter-sm rounded-full font-body text-label-md transition-colors duration-state-change ease-state-change {{ $selectedCategory === $category ? 'bg-primary text-on-primary' : 'bg-surface-container-lowest text-on-surface border border-outline-variant hover:border-primary hover:text-primary' }}"
                    >
                        {{ $category }}
                    </a>
                @endforeach
            </nav>
        </div>

        @if ($artworks->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg lg:gap-gutter-xl items-stretch">
                @foreach ($artworks as $artwork)
                    <x-artwork-card :artwork="$artwork" />
                @endforeach
            </div>
        @else
            <div class="bg-surface-container-low border border-outline-variant rounded-sm p-gutter-xl text-center">
                <p class="font-body text-body-md text-on-surface-variant">Belum ada karya yang diterbitkan pada kategori ini.</p>
            </div>
        @endif
    </section>
</x-layouts.app>
