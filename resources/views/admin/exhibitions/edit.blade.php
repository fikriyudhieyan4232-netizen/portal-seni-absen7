<x-admin.layouts.app :title="'Sunting Pameran — Dasbor Admin'">

    <div class="max-w-2xl mx-auto">
        <div class="mb-gutter-lg lg:mb-gutter-xl">
            <span class="font-body text-label-md text-primary uppercase tracking-widest">Manajemen Pameran</span>
            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface">Sunting Pameran</h2>
            <p class="font-body text-body-sm text-on-surface-variant max-w-prose text-pretty">
                Perbarui data pameran dan karya yang dipamerkan.
            </p>
        </div>

        <div class="bg-surface-container-low border border-outline-variant rounded-sm p-gutter-md lg:p-gutter-lg">
            <form method="POST" action="{{ route('admin.exhibitions.update', $exhibition) }}" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-2 gap-gutter-lg">
                @csrf
                @method('PUT')

                <div class="lg:col-span-2 flex flex-col gap-gutter-sm">
                    <label for="title" class="font-body text-label-md text-on-surface">Judul Pameran <span class="text-error">*</span></label>
                    <input
                        id="title"
                        name="title"
                        type="text"
                        required
                        value="{{ old('title', $exhibition->title) }}"
                        class="w-full px-gutter-md py-gutter-sm rounded-sm border border-outline-variant bg-surface-container-lowest text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-colors"
                    />
                    @error('title')
                        <p class="mt-gutter-xs font-body text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="lg:col-span-2 flex flex-col gap-gutter-sm">
                    <label for="slug" class="font-body text-label-md text-on-surface">Slug <span class="text-error">*</span></label>
                    <input
                        id="slug"
                        name="slug"
                        type="text"
                        required
                        value="{{ old('slug', $exhibition->slug) }}"
                        class="w-full px-gutter-md py-gutter-sm rounded-sm border border-outline-variant bg-surface-container-lowest text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-colors"
                    />
                    @error('slug')
                        <p class="mt-gutter-xs font-body text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="lg:col-span-2 flex flex-col gap-gutter-sm">
                    <label for="description" class="font-body text-label-md text-on-surface">Deskripsi <span class="text-error">*</span></label>
                    <textarea
                        id="description"
                        name="description"
                        required
                        rows="4"
                        class="w-full px-gutter-md py-gutter-sm rounded-sm border border-outline-variant bg-surface-container-lowest text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-colors">{{ old('description', $exhibition->description) }}</textarea>
                    @error('description')
                        <p class="mt-gutter-xs font-body text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="location" class="font-body text-label-md text-on-surface">Lokasi <span class="text-error">*</span></label>
                    <input
                        id="location"
                        name="location"
                        type="text"
                        required
                        value="{{ old('location', $exhibition->location) }}"
                        class="w-full px-gutter-md py-gutter-sm rounded-sm border border-outline-variant bg-surface-container-lowest text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-colors"
                    />
                    @error('location')
                        <p class="mt-gutter-xs font-body text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="start_date" class="font-body text-label-md text-on-surface">Tanggal Mulai <span class="text-error">*</span></label>
                    <input
                        id="start_date"
                        name="start_date"
                        type="date"
                        required
                        value="{{ old('start_date', $exhibition->start_date?->format('Y-m-d')) }}"
                        class="w-full px-gutter-md py-gutter-sm rounded-sm border border-outline-variant bg-surface-container-lowest text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-colors"
                    />
                    @error('start_date')
                        <p class="mt-gutter-xs font-body text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="end_date" class="font-body text-label-md text-on-surface">Tanggal Akhir <span class="text-error">*</span></label>
                    <input
                        id="end_date"
                        name="end_date"
                        type="date"
                        required
                        value="{{ old('end_date', $exhibition->end_date?->format('Y-m-d')) }}"
                        class="w-full px-gutter-md py-gutter-sm rounded-sm border border-outline-variant bg-surface-container-lowest text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-colors"
                    />
                    @error('end_date')
                        <p class="mt-gutter-xs font-body text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col gap-gutter-sm">
                    <label for="poster_path" class="font-body text-label-md text-on-surface">Ganti Poster Pameran</label>
                    <input
                        id="poster_path"
                        name="poster_path"
                        type="file"
                        accept="image/jpeg,image/png,image/webp"
                        class="w-full px-gutter-md py-gutter-sm rounded-sm border border-outline-variant bg-surface-container-lowest text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-colors"
                    />
                    <p class="mt-gutter-xs font-body text-body-sm text-on-surface-variant">Biarkan kosong untuk tetap menggunakan poster saat ini. Format JPG, PNG, atau WebP. Maksimal 2 MB.</p>
                    @if ($exhibition->poster_path)
                        <div class="mt-gutter-sm">
                            <label class="font-body text-label-md text-on-surface">Poster Saat Ini</label>
                            <img
                                src="{{ image_url($exhibition->poster_path) }}"
                                alt="{{ $exhibition->title }}"
                                class="w-48 h-32 object-cover rounded-sm border border-outline-variant mt-gutter-xs"
                            />
                        </div>
                    @endif
                    @error('poster_path')
                        <p class="mt-gutter-xs font-body text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="lg:col-span-2">
                    <div class="flex items-center gap-gutter-sm mb-gutter-sm">
                        <input
                            id="is_published"
                            name="is_published"
                            type="checkbox"
                            {{ old('is_published', $exhibition->is_published) ? 'checked' : '' }}
                            class="rounded-sm border border-outline-variant text-primary focus:ring-primary"
                        />
                        <label for="is_published" class="font-body text-label-md text-on-surface">Terbitkan</label>
                        @error('is_published')
                            <p class="mt-gutter-xs font-body text-body-sm text-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <label class="font-body text-label-md text-on-surface mb-gutter-sm block">Karya yang Dipamerkan</label>
                    <div class="max-h-64 overflow-y-auto border border-outline-variant rounded-sm p-gutter-sm bg-surface-container-lowest">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-xs">
                            @foreach ($artworks as $artwork)
                                <label class="flex items-center gap-gutter-sm rounded-sm border border-transparent p-gutter-xs hover:bg-surface-container-low cursor-pointer">
                                    <input
                                        type="checkbox"
                                        name="artwork_ids[]"
                                        value="{{ $artwork->id }}"
                                        {{ $selectedArtworkIds->contains($artwork->id) ? 'checked' : '' }}
                                        class="rounded-sm border border-outline-variant text-primary focus:ring-primary shrink-0"
                                    />
                                    <span class="font-body text-body-sm text-on-surface truncate">{{ $artwork->title }}</span>
                                    <span class="ml-auto font-mono text-mono-md text-on-surface-variant">{{ $artwork->category }}</span>
                                </label>
                            @endforeach
                        </div>
                        @if ($artworks->isEmpty())
                            <p class="font-body text-body-sm text-on-surface-variant text-center py-gutter-sm">Belum ada karya yang tersedia.</p>
                        @endif
                    </div>
                </div>

                <div class="lg:col-span-2 pt-gutter-sm">
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center gap-gutter-sm bg-primary text-on-primary px-gutter-lg py-gutter-md min-h-[48px] rounded-sm font-body text-label-lg hover:bg-primary-container transition-colors duration-state-change ease-state-change"
                    >
                        Perbarui Pameran
                        <x-icon name="arrow-right" />
                    </button>
                    <a
                        href="{{ route('admin.exhibitions.index') }}"
                        class="inline-flex items-center justify-center gap-gutter-sm border border-outline-variant px-gutter-lg py-gutter-md min-h-[48px] rounded-sm font-body text-label-lg text-on-surface hover:border-primary hover:text-primary transition-colors duration-state-change ease-state-change"
                    >
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

</x-admin.layouts.app>
