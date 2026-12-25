<x-admin.layouts.app :title="'Dasbor — ' . config('app.name')">

    <div class="max-w-[1240px] mx-auto">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-gutter-md mb-gutter-lg lg:mb-gutter-xl">
            <div>
                <span class="font-body text-label-md text-primary uppercase tracking-widest">Dasbor Administrasi</span>
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface">Ringkasan Konten</h2>
            </div>
        </div>

        <!-- Statistik -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-lg mb-gutter-xl lg:mb-gutter-xl">
            <div class="bg-surface-container-low border border-outline-variant rounded-sm p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <span class="font-mono text-mono-md text-on-surface-variant">Berita</span>
                        <p class="font-headline text-headline-sm text-on-surface">{{ $newsCount }}</p>
                    </div>
                    <x-icon name="newspaper" class="w-6 h-6 text-primary shrink-0" />
                </div>
            </div>
            <div class="bg-surface-container-low border border-outline-variant rounded-sm p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <span class="font-mono text-mono-md text-on-surface-variant">Pengumuman</span>
                        <p class="font-headline text-headline-sm text-on-surface">{{ $announcementCount }}</p>
                    </div>
                    <x-icon name="megaphone" class="w-6 h-6 text-primary shrink-0" />
                </div>
            </div>
            <div class="bg-surface-container-low border border-outline-variant rounded-sm p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <span class="font-mono text-mono-md text-on-surface-variant">Karya Terbit</span>
                        <p class="font-headline text-headline-sm text-on-surface">{{ $publishedArtworkCount }}</p>
                    </div>
                    <x-icon name="image" class="w-6 h-6 text-primary shrink-0" />
                </div>
            </div>
            <div class="bg-surface-container-low border border-outline-variant rounded-sm p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <span class="font-mono text-mono-md text-on-surface-variant">Pameran Terbit</span>
                        <p class="font-headline text-headline-sm text-on-surface">{{ $publishedExhibitionCount }}</p>
                    </div>
                    <x-icon name="calendar" class="w-6 h-6 text-primary shrink-0" />
                </div>
            </div>
        </div>

        <!-- Tindakan cepat -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter-lg">
            <a
                href="{{ route('admin.artworks.index') }}"
                class="bg-surface-container-low border border-outline-variant rounded-sm p-gutter-md lg:p-gutter-lg hover:border-primary hover:text-primary transition-colors duration-state-change ease-state-change flex flex-col gap-gutter-md"
            >
                <div class="flex items-center justify-between">
                    <span class="font-mono text-mono-md text-secondary">Kelola Karya</span>
                    <x-icon name="arrow-right" class="w-5 h-5 text-on-surface-variant" />
                </div>
                <h3 class="font-headline text-headline-sm text-on-surface">Tambah & ubah karya galeri</h3>
                <p class="font-body text-body-sm text-on-surface-variant text-pretty">
                    Unggah gambar (JPG, PNG, WebP) hingga 2 MB dan atur status terbit.
                </p>
            </a>
            <a
                href="{{ route('admin.exhibitions.index') }}"
                class="bg-surface-container-low border border-outline-variant rounded-sm p-gutter-md lg:p-gutter-lg hover:border-primary hover:text-primary transition-colors duration-state-change ease-state-change flex flex-col gap-gutter-md"
            >
                <div class="flex items-center justify-between">
                    <span class="font-mono text-mono-md text-secondary">Kelola Pameran</span>
                    <x-icon name="arrow-right" class="w-5 h-5 text-on-surface-variant" />
                </div>
                <h3 class="font-headline text-headline-sm text-on-surface">Atur agenda pameran</h3>
                <p class="font-body text-body-sm text-on-surface-variant text-pretty">
                    Tentukan tanggal, lokasi, dan pilih karya yang dipamerkan.
                </p>
            </a>
            <a
                href="{{ route('admin.settings.edit') }}"
                class="bg-surface-container-low border border-outline-variant rounded-sm p-gutter-md lg:p-gutter-lg hover:border-primary hover:text-primary transition-colors duration-state-change ease-state-change flex flex-col gap-gutter-md"
            >
                <div class="flex items-center justify-between">
                    <span class="font-mono text-mono-md text-secondary">Pengaturan</span>
                    <x-icon name="arrow-right" class="w-5 h-5 text-on-surface-variant" />
                </div>
                <h3 class="font-headline text-headline-sm text-on-surface">Ubah sambutan & visi-misi</h3>
                <p class="font-body text-body-sm text-on-surface-variant text-pretty">
                    Perbarui sambutan rektor, visi, misi, dan kontak institusi.
                </p>
            </a>
        </div>
    </div>

</x-admin.layouts.app>
