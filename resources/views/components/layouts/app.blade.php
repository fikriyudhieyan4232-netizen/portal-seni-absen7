@props([
    'title' => 'Institut Seni dan Budaya Nusantara',
    'description' => 'Portal resmi Institut Seni dan Budaya Nusantara: profil, berita, pengumuman, galeri karya sivitas akademika, dan agenda pameran.',
])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $description }}">
    <title>{{ $title }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair:wght@500;600&family=Poppins:wght@400;500;600&family=Spline+Sans+Mono:wght@400;500&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="bg-surface text-on-surface font-body min-h-screen flex flex-col overflow-x-hidden antialiased">
    <a
        href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:bg-primary focus:text-on-primary focus:px-gutter-md focus:py-gutter-sm focus:rounded-sm focus:text-label-lg"
    >
        Langsung ke konten utama
    </a>

    <x-navbar />

    <main id="main-content" class="flex-1">
        {{ $slot }}
    </main>

    <x-footer />

    @stack('scripts')
</body>
</html>
