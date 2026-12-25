<x-layouts.app :title="$artwork->title . ' — Galeri Karya ISB Nusantara'">
    @php
        $paragraphs = preg_split('/\R{2,}/', trim((string) $artwork->description)) ?: [];
    @endphp

    <section class="max-w-[1240px] w-full mx-auto px-page-mobile lg:px-page-desktop py-gutter-xl lg:py-section-lg flex flex-col gap-gutter-lg lg:gap-gutter-xl">
        <div>
            <a
                href="{{ route('artworks.index') }}"
                class="inline-flex items-center gap-gutter-xs text-primary hover:underline font-body text-label-lg min-h-[44px]"
            >
                <x-icon name="arrow-left" />
                <span>Kembali ke Galeri Karya</span>
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-start">
            <div class="lg:col-span-7">
                <div class="bg-surface-container-lowest border border-outline-variant p-gutter-sm lg:p-gutter-lg rounded-sm">
                    @if ($artwork->image_path)
                        <img
                            src="{{ image_url($artwork->image_path) }}"
                            alt="{{ $artwork->title }} oleh {{ $artwork->artist_name }}"
                            class="w-full aspect-[4/3] object-cover rounded-sm"
                        />
                    @else
                        <div class="w-full aspect-[4/3] flex items-center justify-center bg-surface-container-low text-on-surface-variant">
                            Tidak ada gambar
                        </div>
                    @endif
                </div>
            </div>

            <div class="lg:col-span-5 flex flex-col gap-gutter-lg lg:pl-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-body text-label-md text-secondary uppercase tracking-widest">
                        {{ $artwork->category }} • <span class="font-mono tabular-nums">{{ $artwork->year }}</span>
                    </span>
                    <h1 class="font-headline text-display-md-mobile lg:text-display-md text-on-surface text-balance">
                        {{ $artwork->title }}
                    </h1>
                </div>

                <dl class="border-y border-outline-variant py-gutter-lg grid grid-cols-2 gap-gutter-md">
                    <div>
                        <dt class="font-body text-label-sm text-on-surface-variant uppercase">Seniman</dt>
                        <dd class="font-body text-title-md text-on-surface">{{ $artwork->artist_name }}</dd>
                    </div>
                    <div>
                        <dt class="font-body text-label-sm text-on-surface-variant uppercase">Tahun</dt>
                        <dd class="font-mono text-mono-md text-on-surface tabular-nums">{{ $artwork->year }}</dd>
                    </div>
                    <div class="col-span-2">
                        <dt class="font-body text-label-sm text-on-surface-variant uppercase">Medium &amp; Dimensi</dt>
                        <dd class="font-body text-body-md text-on-surface">{{ $artwork->medium }}</dd>
                    </div>
                </dl>

                <div class="flex flex-col gap-gutter-sm">
                    <h2 class="font-body text-title-lg text-on-surface">Deskripsi Kuratorial</h2>
                    @foreach ($paragraphs as $paragraph)
                        <p class="font-body text-body-md text-on-surface-variant max-w-prose text-pretty">
                            {{ $paragraph }}
                        </p>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
