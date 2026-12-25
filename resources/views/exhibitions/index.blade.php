<x-layouts.app title="Agenda Pameran — Institut Seni dan Budaya Nusantara">
    <section class="max-w-[1240px] w-full mx-auto px-page-mobile lg:px-page-desktop py-gutter-xl lg:py-section-lg flex flex-col gap-gutter-lg lg:gap-gutter-xl">
        <div class="flex flex-col gap-gutter-sm lg:gap-gutter-md border-b border-outline-variant pb-gutter-lg lg:pb-gutter-xl">
            <div class="flex items-center gap-gutter-sm">
                <span class="w-6 lg:w-8 h-1 bg-gold-accent inline-block shrink-0"></span>
                <span class="font-body text-label-md text-secondary uppercase tracking-widest">Kalender Kuratorial</span>
            </div>
            <h1 class="font-headline text-display-md-mobile lg:text-display-md text-on-surface">Agenda Pameran</h1>
            <p class="font-body text-body-md lg:text-body-lg text-on-surface-variant max-w-prose">
                Rangkaian pameran seni rupa, kriya, dan arsip budaya yang diselenggarakan di lingkungan galeri kampus dan terbuka untuk umum.
            </p>
        </div>

        @if ($exhibitions->isNotEmpty())
            <div class="flex flex-col gap-gutter-lg">
                @foreach ($exhibitions as $exhibition)
                    @php
                        $isOngoing = $exhibition->status === \App\Models\Exhibition::STATUS_ONGOING;
                        $isCompleted = $exhibition->status === \App\Models\Exhibition::STATUS_COMPLETED;
                        $firstParagraph = preg_split('/\R{2,}/', trim((string) $exhibition->description))[0] ?? '';
                    @endphp
                    <article class="bg-surface-container-lowest border border-outline-variant rounded-sm p-gutter-md lg:p-gutter-xl grid grid-cols-1 lg:grid-cols-12 gap-gutter-md lg:gap-gutter-xl items-center">
                        @if ($exhibition->poster_path)
                            <div class="lg:col-span-3">
                                <img
                                    src="{{ image_url($exhibition->poster_path) }}"
                                    alt="Poster Pameran {{ $exhibition->title }}"
                                    class="w-full aspect-[4/3] lg:aspect-[3/4] object-cover rounded-sm border border-outline-variant"
                                />
                            </div>
                        @endif

                        <div class="{{ $exhibition->poster_path ? 'lg:col-span-6' : 'lg:col-span-9' }} flex flex-col gap-gutter-sm">
                            <div class="flex flex-wrap items-center justify-between lg:justify-start gap-gutter-sm">
                                <x-exhibition-badge :exhibition="$exhibition" />
                                <span class="lg:hidden font-mono text-label-lg text-on-surface-variant tabular-nums">
                                    {{ $exhibition->formattedDateRange() }}
                                </span>
                            </div>

                            <h2 class="font-headline text-headline-sm lg:text-headline-lg text-on-surface">
                                {{ $exhibition->title }}
                            </h2>

                            <p class="font-body text-body-md text-on-surface-variant text-pretty">
                                {{ $firstParagraph }}
                            </p>

                            <div class="flex flex-wrap items-center gap-x-gutter-xl gap-y-gutter-xs pt-gutter-xs text-on-surface-variant">
                                <span class="hidden lg:inline font-mono text-mono-md tabular-nums">
                                    {{ $exhibition->formattedDateRange() }}
                                </span>
                                <span class="font-body text-body-md lg:text-body-sm">{{ $exhibition->location }}</span>
                            </div>
                        </div>

                        <div class="lg:col-span-3 flex lg:justify-end">
                            <a
                                href="{{ route('exhibitions.show', $exhibition->slug) }}"
                                class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-md min-h-[44px] rounded-sm font-body text-label-lg whitespace-nowrap transition-colors duration-state-change ease-state-change w-full lg:w-auto {{ $isOngoing ? 'bg-primary text-on-primary hover:bg-primary-container' : 'bg-surface-container-lowest text-on-surface border border-outline-variant hover:border-primary hover:text-primary' }}"
                            >
                                <span>{{ $isCompleted ? 'Lihat Arsip' : 'Lihat Detail Pameran' }}</span>
                                <x-icon name="arrow-right" />
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="bg-surface-container-low border border-outline-variant rounded-sm p-gutter-xl text-center">
                <p class="font-body text-body-md text-on-surface-variant">Belum ada agenda pameran yang diterbitkan.</p>
            </div>
        @endif
    </section>
</x-layouts.app>
