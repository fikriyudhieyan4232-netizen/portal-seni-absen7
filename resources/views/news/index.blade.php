<x-layouts.app title="Daftar Berita — Institut Seni dan Budaya Nusantara">
    <section class="max-w-[1240px] w-full mx-auto px-page-mobile lg:px-page-desktop py-gutter-xl lg:py-section-lg flex flex-col gap-gutter-lg lg:gap-gutter-xl">
        <div class="flex flex-col gap-gutter-sm lg:gap-gutter-md border-b border-outline-variant pb-gutter-lg lg:pb-gutter-xl">
            <div class="flex items-center gap-gutter-sm">
                <span class="w-6 lg:w-8 h-1 bg-gold-accent inline-block shrink-0"></span>
                <span class="font-body text-label-md text-secondary uppercase tracking-widest">Warta &amp; Kajian Budaya</span>
            </div>
            <h1 class="font-headline text-display-md-mobile lg:text-display-md text-on-surface">
                Berita &amp; Artikel Kampus
            </h1>
        </div>

        @if ($featured)
            {{-- Featured News --}}
            <a
                href="{{ route('news.show', $featured->slug) }}"
                class="group bg-surface-container-lowest border border-outline-variant rounded-sm overflow-hidden grid grid-cols-1 lg:grid-cols-12 hover:border-primary transition-colors duration-state-change ease-state-change"
            >
                @if ($featured->image_path)
                    <div class="lg:col-span-7 overflow-hidden bg-surface-container">
                        <img
                                    src="{{ image_url($featured->image_path) }}"
                            alt="{{ $featured->title }}"
                            class="w-full h-full aspect-[16/10] object-cover transition-transform duration-image-hover ease-image-hover group-hover:scale-[1.03]"
                        />
                    </div>
                @endif

                <div class="{{ $featured->image_path ? 'lg:col-span-5' : 'lg:col-span-12' }} p-gutter-md lg:p-gutter-xl flex flex-col justify-between gap-gutter-md">
                    <div class="flex flex-col gap-gutter-sm">
                        <div class="flex flex-wrap items-center gap-gutter-md">
                            <span class="font-body text-label-sm text-primary uppercase">Sorotan Utama</span>
                            <span class="font-mono text-mono-md text-on-surface-variant tabular-nums">
                                {{ $featured->published_at?->copy()->locale('id')->translatedFormat('d F Y') }}
                            </span>
                        </div>
                        <h2 class="font-headline text-headline-sm lg:text-headline-lg text-on-surface group-hover:text-primary transition-colors duration-state-change ease-state-change">
                            {{ $featured->title }}
                        </h2>
                        <p class="font-body text-body-md text-on-surface-variant text-pretty">
                            {{ \Illuminate\Support\Str::limit(strip_tags($featured->body), 190) }}
                        </p>
                    </div>
                    <span class="font-body text-label-lg text-primary inline-flex items-center gap-gutter-xs">
                        <span>Baca Selengkapnya</span>
                        <x-icon name="arrow-right" />
                    </span>
                </div>
            </a>

            {{-- News Grid --}}
            @if ($articles->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg lg:gap-gutter-xl items-stretch">
                    @foreach ($articles as $article)
                        <a
                            href="{{ route('news.show', $article->slug) }}"
                            class="group bg-surface-container-lowest border border-outline-variant rounded-sm overflow-hidden flex flex-col h-full hover:border-primary transition-colors duration-state-change ease-state-change"
                        >
                            @if ($article->image_path)
                                <div class="overflow-hidden bg-surface-container">
                                    <img
                                        src="{{ image_url($article->image_path) }}"
                                        alt="{{ $article->title }}"
                                        class="w-full aspect-[16/10] object-cover transition-transform duration-image-hover ease-image-hover group-hover:scale-[1.03]"
                                    />
                                </div>
                            @endif
                            <div class="p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-xs lg:gap-gutter-sm flex-1">
                                <span class="font-mono text-label-lg lg:text-mono-md text-on-surface-variant tabular-nums">
                                    {{ $article->published_at?->copy()->locale('id')->translatedFormat('d F Y') }}
                                </span>
                                <h3 class="font-headline text-headline-sm text-on-surface group-hover:text-primary transition-colors duration-state-change ease-state-change">
                                    {{ $article->title }}
                                </h3>
                                <p class="font-body text-body-md lg:text-body-sm text-on-surface-variant text-pretty">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($article->body), 120) }}
                                </p>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        @else
            <div class="bg-surface-container-low border border-outline-variant rounded-sm p-gutter-xl text-center">
                <p class="font-body text-body-md text-on-surface-variant">Belum ada berita yang diterbitkan.</p>
            </div>
        @endif
    </section>
</x-layouts.app>
