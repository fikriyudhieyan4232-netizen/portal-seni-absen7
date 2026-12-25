@props([
    'title' => 'Administrasi — Institut Seni dan Budaya Nusantara',
])

@php
    $adminNavItems = [
        [
            'label' => 'Dasbor',
            'href' => route('admin.dashboard'),
            'icon' => 'gauge',
            'active' => request()->routeIs('admin.dashboard'),
        ],
        [
            'label' => 'Karya',
            'href' => route('admin.artworks.index'),
            'icon' => 'image',
            'active' => request()->routeIs('admin.artworks.*'),
        ],
        [
            'label' => 'Pameran',
            'href' => route('admin.exhibitions.index'),
            'icon' => 'calendar',
            'active' => request()->routeIs('admin.exhibitions.*'),
        ],
        [
            'label' => 'Berita',
            'href' => route('admin.news.index'),
            'icon' => 'newspaper',
            'active' => request()->routeIs('admin.news.*'),
        ],
        [
            'label' => 'Pengumuman',
            'href' => route('admin.announcements.index'),
            'icon' => 'megaphone',
            'active' => request()->routeIs('admin.announcements.*'),
        ],
        [
            'label' => 'Program Studi',
            'href' => route('admin.study-programs.index'),
            'icon' => 'school',
            'active' => request()->routeIs('admin.study-programs.*'),
        ],
        [
            'label' => 'Fasilitas',
            'href' => route('admin.facilities.index'),
            'icon' => 'building',
            'active' => request()->routeIs('admin.facilities.*'),
        ],
        [
            'label' => 'Pengaturan',
            'href' => route('admin.settings.edit'),
            'icon' => 'gear',
            'active' => request()->routeIs('admin.settings.*'),
        ],
    ];
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair:wght@500;600&family=Poppins:wght@400;500;600&family=Spline+Sans+Mono:wght@400;500&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="bg-surface text-on-surface font-body min-h-screen flex overflow-x-hidden antialiased">
    <a
        href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:bg-primary focus:text-on-primary focus:px-gutter-md focus:py-gutter-sm focus:rounded-sm focus:text-label-lg"
    >
        Langsung ke konten utama
    </a>

    <aside
        x-data="{ open: false }"
        @click.outside="open = false"
        @keydown.escape.window="open = false"
        class="hidden lg:flex lg:flex-col lg:w-64 lg:flex-shrink-0 border-r border-outline-variant bg-surface-container-low z-30"
    >
        <div class="h-16 lg:h-20 flex items-center justify-between px-gutter-md lg:px-gutter-lg border-b border-outline-variant">
            <a
                href="{{ route('admin.dashboard') }}"
                class="flex items-center gap-gutter-sm"
            >
                <svg
                    viewBox="0 0 32 32"
                    fill="none"
                    aria-hidden="true"
                    class="w-6 h-6 text-primary shrink-0"
                >
                    <rect x="2" y="2" width="28" height="28" rx="2" stroke="currentColor" stroke-width="1.5" />
                    <circle cx="16" cy="16" r="5" stroke="#C29B38" stroke-width="1.5" />
                    <path d="M16 4V11M16 21V28M4 16H11M21 16H28" stroke="currentColor" stroke-width="1.5" />
                </svg>
                <span class="font-body text-title-md text-on-surface leading-tight hidden lg:inline">ISB Admin</span>
            </a>
            <button
                x-show="open"
                x-cloak
                @click="open = false"
                class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded-sm border border-outline-variant bg-surface-container-lowest text-on-surface hover:border-primary hover:text-primary"
            >
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                    <path d="M6 6l12 12M18 6L6 18" />
                </svg>
            </button>
        </div>

        <nav aria-label="Navigasi admin" class="flex-1 py-gutter-md overflow-y-auto">
            <ul class="space-y-gutter-xs px-gutter-sm">
                @foreach ($adminNavItems as $item)
                    <li>
                        <a
                            href="{{ $item['href'] }}"
                            @if ($item['active']) aria-current="page" @endif
                            class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded-sm text-on-surface-variant hover:bg-surface-container-low hover:text-primary transition-colors duration-state-change ease-state-change {{ $item['active'] ? 'bg-surface-container-low text-primary' : '' }}"
                        >
                            <x-icon :name="$item['icon']" class="w-5 h-5 shrink-0" />
                            <span class="font-body text-label-lg whitespace-nowrap">{{ $item['label'] }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>

        <div class="border-t border-outline-variant p-gutter-md lg:p-gutter-lg">
            <form
                action="{{ route('admin.logout') }}"
                method="POST"
                class="block flex items-center gap-gutter-sm w-full px-gutter-md py-gutter-sm rounded-sm text-error hover:bg-error-container hover:text-on-error transition-colors duration-state-change ease-state-change"
            >
                @csrf
                <button type="submit" class="font-body text-label-lg flex items-center gap-gutter-sm w-full">
                    <x-icon name="logout" class="w-5 h-5 shrink-0" />
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    <!-- Mobile overlay -->
    <div
        x-show="open"
        x-cloak
        @click="open = false"
        class="lg:hidden fixed inset-0 z-20 bg-black/40 backdrop-blur-sm"
    ></div>

    <div class="flex-1 flex flex-col min-w-0">
        <header class="h-16 lg:h-20 border-b border-outline-variant bg-surface-container-low flex items-center justify-between px-gutter-md lg:px-gutter-lg">
            <button
                @click="open = !open"
                class="lg:hidden inline-flex items-center justify-center w-11 h-11 rounded-sm border border-outline-variant bg-surface-container-lowest text-on-surface hover:border-primary hover:text-primary"
                aria-label="Buka navigasi admin"
            >
                <svg
                    x-show="!open"
                    width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"
                >
                    <path d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <svg
                    x-show="open"
                    x-cloak
                    width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"
                >
                    <path d="M6 6l12 12M18 6L6 18" />
                </svg>
            </button>

            <div class="flex items-center gap-gutter-md">
                <span class="hidden lg:inline font-body text-label-sm text-on-surface-variant">
                    Masuk sebagai {{ Auth::user()->name }}
                </span>
                <a
                    href="{{ route('home') }}"
                    target="_blank"
                    rel="noopener"
                    class="hidden lg:inline-flex items-center justify-center gap-gutter-sm border border-outline-variant px-gutter-md py-gutter-xs rounded-sm text-label-md text-on-surface hover:border-primary hover:text-primary transition-colors"
                >
                    Lihat Situs
                    <x-icon name="arrow-right" class="w-4 h-4" />
                </a>
            </div>
        </header>

        <main id="main-content" class="flex-1 p-gutter-md lg:p-gutter-lg overflow-y-auto">
            {{ $slot }}
        </main>
    </div>

    @stack('scripts')
</body>
</html>
