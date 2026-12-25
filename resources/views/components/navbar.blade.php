@php
    $navItems = [
        [
            'label' => 'Beranda',
            'href' => Route::has('home') ? route('home') : url('/'),
            'active' => Route::has('home') ? request()->routeIs('home') : request()->is('/'),
        ],
        [
            'label' => 'Galeri Karya',
            'href' => Route::has('artworks.index') ? route('artworks.index') : url('/#galeri-karya'),
            'active' => Route::has('artworks.index') && request()->routeIs('artworks.*'),
        ],
        [
            'label' => 'Agenda Pameran',
            'href' => Route::has('exhibitions.index') ? route('exhibitions.index') : url('/#agenda-pameran'),
            'active' => Route::has('exhibitions.index') && request()->routeIs('exhibitions.*'),
        ],
        [
            'label' => 'Berita',
            'href' => Route::has('news.index') ? route('news.index') : url('/#berita'),
            'active' => Route::has('news.index') && request()->routeIs('news.*'),
        ],
    ];

    if (auth()->check()) {
        $navItems[] = [
            'label' => 'Admin',
            'href' => route('admin.dashboard'),
            'active' => request()->routeIs('admin.*'),
        ];
    }
@endphp

<header
    x-data="{ open: false }"
    @click.outside="open = false"
    @keydown.escape.window="if (open) { open = false; $refs.menuToggle.focus(); }"
    class="sticky top-0 z-40 bg-surface border-b border-outline-variant"
>
    <div class="max-w-[1240px] mx-auto px-page-mobile lg:px-page-desktop h-16 lg:h-20 flex items-center justify-between gap-gutter-md lg:gap-gutter-lg">
        <a
            href="{{ $navItems[0]['href'] }}"
            class="min-h-[44px] inline-flex items-center gap-gutter-sm lg:gap-gutter-md rounded-sm"
        >
            <svg
                viewBox="0 0 32 32"
                fill="none"
                aria-hidden="true"
                class="w-[26px] h-[26px] lg:w-8 lg:h-8 text-primary shrink-0"
            >
                <rect x="2" y="2" width="28" height="28" rx="2" stroke="currentColor" stroke-width="1.5" />
                <circle cx="16" cy="16" r="5" stroke="#C29B38" stroke-width="1.5" />
                <path d="M16 4V11M16 21V28M4 16H11M21 16H28" stroke="currentColor" stroke-width="1.5" />
            </svg>
            <span class="flex flex-col">
                <span class="font-body text-title-md text-on-surface leading-tight md:hidden">ISB Nusantara</span>
                <span class="font-body text-title-md text-on-surface leading-tight hidden md:inline">Institut Seni &amp; Budaya Nusantara</span>
                <span class="font-body text-label-sm text-on-surface-variant hidden md:inline">Portal Akademik &amp; Galeri</span>
            </span>
        </a>

        <nav aria-label="Navigasi utama" class="hidden md:flex items-center gap-gutter-xl">
            @foreach ($navItems as $item)
                <a
                    href="{{ $item['href'] }}"
                    @if ($item['active']) aria-current="page" @endif
                    class="font-body text-label-lg whitespace-nowrap transition-colors duration-state-change ease-state-change {{ $item['active'] ? 'text-primary border-b-2 border-primary pb-1' : 'text-on-surface-variant hover:text-primary' }}"
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <button
            x-ref="menuToggle"
            type="button"
            @click="open = !open"
            :aria-expanded="open.toString()"
            :aria-label="open ? 'Tutup menu navigasi' : 'Buka menu navigasi'"
            aria-controls="mobile-menu"
            class="md:hidden inline-flex items-center justify-center w-11 h-11 rounded-sm border border-outline-variant bg-surface-container-lowest text-on-surface hover:border-primary hover:text-primary transition-colors duration-state-change ease-state-change shrink-0"
        >
            <svg
                x-show="!open"
                width="22"
                height="22"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linecap="round"
                aria-hidden="true"
            >
                <path d="M4 6h16M4 12h16M4 18h16" />
            </svg>
            <svg
                x-show="open"
                x-cloak
                width="22"
                height="22"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linecap="round"
                aria-hidden="true"
            >
                <path d="M6 6l12 12M18 6L6 18" />
            </svg>
        </button>
    </div>

    <nav
        id="mobile-menu"
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-surface-enter duration-surface-enter"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-state-change duration-state-change"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        aria-label="Menu navigasi mobile"
        class="md:hidden bg-surface-container-low border-t border-outline-variant px-page-mobile py-gutter-lg flex flex-col gap-gutter-xs"
    >
        @foreach ($navItems as $item)
            <a
                href="{{ $item['href'] }}"
                @click="open = false"
                @if ($item['active']) aria-current="page" @endif
                class="font-body text-title-md min-h-[44px] flex items-center rounded-sm transition-colors duration-state-change ease-state-change {{ $item['active'] ? 'text-primary' : 'text-on-surface hover:text-primary' }}"
            >
                {{ $item['label'] }}
            </a>
        @endforeach
    </nav>
</header>
