<x-layouts.app :title="$article->title . ' — Berita ISB Nusantara'">
    @php
        $paragraphs = preg_split('/\R{2,}/', trim((string) $article->body)) ?: [];
    @endphp

    <section class="max-w-[920px] w-full mx-auto px-page-mobile lg:px-page-desktop py-gutter-xl lg:py-section-lg flex flex-col gap-gutter-lg lg:gap-gutter-xl">
        <div>
            <a
                href="{{ route('news.index') }}"
                class="inline-flex items-center gap-gutter-xs text-primary hover:underline font-body text-label-lg min-h-[44px]"
            >
                <x-icon name="arrow-left" />
                <span>Kembali ke Daftar Berita</span>
            </a>
        </div>

        <article class="flex flex-col gap-gutter-lg">
            <header class="flex flex-col gap-gutter-sm lg:gap-gutter-md">
                <div class="flex flex-wrap items-center gap-gutter-md">
                    <span class="font-body text-label-md text-primary uppercase">Warta Akademik</span>
                    <span class="font-mono text-mono-md text-on-surface-variant tabular-nums">
                        {{ $article->published_at?->copy()->locale('id')->translatedFormat('d F Y') }}
                    </span>
                </div>
                <h1 class="font-headline text-display-md-mobile lg:text-display-md text-on-surface text-balance">
                    {{ $article->title }}
                </h1>
                <p class="font-body text-body-sm text-on-surface-variant">
                    Tim Redaksi Humas Institut Seni dan Budaya Nusantara
                </p>
            </header>

            @if ($article->image_path)
                <figure class="bg-surface-container-lowest border border-outline-variant p-gutter-sm lg:p-gutter-md rounded-sm">
                    <img
                        src="{{ image_url($article->image_path) }}"
                        alt="{{ $article->title }}"
                        class="w-full aspect-[16/9] object-cover rounded-sm"
                    />
                </figure>
            @endif

            <div class="flex flex-col gap-gutter-md max-w-prose">
                @foreach ($paragraphs as $index => $paragraph)
                    <p class="font-body {{ $index === 0 ? 'text-body-lg text-on-surface' : 'text-body-md text-on-surface-variant' }} text-pretty">
                        {{ $paragraph }}
                    </p>
                @endforeach
            </div>
        </article>
    </section>
</x-layouts.app>
