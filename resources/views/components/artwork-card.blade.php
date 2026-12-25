@props(['artwork', 'showCategory' => true])

<a
    href="{{ route('artworks.show', $artwork->slug) }}"
    class="group bg-surface-container-lowest border border-outline-variant rounded-sm overflow-hidden flex flex-col h-full hover:border-primary transition-colors duration-state-change ease-state-change"
>
    <div class="overflow-hidden bg-surface-container-low">
        @if ($artwork->image_path)
            <img
                src="{{ image_url($artwork->image_path) }}"
                alt="{{ $artwork->title }} oleh {{ $artwork->artist_name }}"
                class="w-full aspect-[4/3] object-cover transition-transform duration-image-hover ease-image-hover group-hover:scale-[1.03]"
            />
        @else
            <div class="w-full aspect-[4/3] flex items-center justify-center text-on-surface-variant text-label-md">
                Tidak ada gambar
            </div>
        @endif
    </div>

    <div class="p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-xs flex-1 justify-between">
        <div class="flex flex-col gap-gutter-xs">
            <h3 class="font-headline text-headline-sm text-on-surface group-hover:text-primary transition-colors duration-state-change ease-state-change">
                {{ $artwork->title }}
            </h3>
            <p class="font-body text-body-md lg:text-body-sm text-on-surface-variant">
                {{ $artwork->artist_name }}
                @if (! $showCategory)
                    • <span class="font-mono tabular-nums">{{ $artwork->year }}</span>
                @endif
            </p>
        </div>

        @if ($showCategory)
            <div class="pt-gutter-sm mt-gutter-xs flex items-center justify-between border-t border-outline-variant">
                <span class="font-mono text-label-lg lg:text-mono-md text-on-surface-variant tabular-nums">
                    {{ $artwork->year }}
                </span>
                <span class="font-body text-label-lg lg:text-label-md text-primary">
                    {{ $artwork->category }}
                </span>
            </div>
        @endif
    </div>
</a>
