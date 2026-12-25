<x-admin.layouts.app :title="'Sunting Karya — Dasbor Admin'">

    <div class="max-w-xl mx-auto">
        <div class="mb-gutter-lg lg:mb-gutter-xl">
            <span class="font-body text-label-md text-primary uppercase tracking-widest">Manajemen Karya</span>
            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface">Sunting Karya</h2>
            <p class="font-body text-body-sm text-on-surface-variant max-w-prose text-pretty">
                Perbarui data karya dan ganti gambar jika diperlukan.
            </p>
        </div>

        <div class="bg-surface-container-low border border-outline-variant rounded-sm p-gutter-md lg:p-gutter-lg">
            <form method="POST" action="{{ route('admin.artworks.update', $artwork) }}" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-2 gap-gutter-lg">
                @csrf
                @method('PUT')

                <div class="lg:col-span-2 flex flex-col gap-gutter-sm">
                    <label for="title" class="font-body text-label-md text-on-surface">Judul Karya <span class="text-error">*</span></label>
                    <input
                        id="title"
                        name="title"
                        type="text"
                        required
                        value="{{ old('title', $artwork->title) }}"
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
                        value="{{ old('slug', $artwork->slug) }}"
                        placeholder="contoh: senja-di-pelabuhan-sunda"
                        class="w-full px-gutter-md py-gutter-sm rounded-sm border border-outline-variant bg-surface-container-lowest text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-colors"
                    />
                    @error('slug')
                        <p class="mt-gutter-xs font-body text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="artist_name" class="font-body text-label-md text-on-surface">Nama Penulis <span class="text-error">*</span></label>
                    <input
                        id="artist_name"
                        name="artist_name"
                        type="text"
                        required
                        value="{{ old('artist_name', $artwork->artist_name) }}"
                        class="w-full px-gutter-md py-gutter-sm rounded-sm border border-outline-variant bg-surface-container-lowest text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-colors"
                    />
                    @error('artist_name')
                        <p class="mt-gutter-xs font-body text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="category" class="font-body text-label-md text-on-surface">Kategori <span class="text-error">*</span></label>
                    <input
                        id="category"
                        name="category"
                        type="text"
                        required
                        value="{{ old('category', $artwork->category) }}"
                        class="w-full px-gutter-md py-gutter-sm rounded-sm border border-outline-variant bg-surface-container-lowest text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-colors"
                    />
                    @error('category')
                        <p class="mt-gutter-xs font-body text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="year" class="font-body text-label-md text-on-surface">Tahun <span class="text-error">*</span></label>
                    <input
                        id="year"
                        name="year"
                        type="number"
                        required
                        value="{{ old('year', $artwork->year) }}"
                        class="w-full px-gutter-md py-gutter-sm rounded-sm border border-outline-variant bg-surface-container-lowest text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-colors"
                    />
                    @error('year')
                        <p class="mt-gutter-xs font-body text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="lg:col-span-2 flex flex-col gap-gutter-sm">
                    <label for="medium" class="font-body text-label-md text-on-surface">Medium <span class="text-error">*</span></label>
                    <textarea
                        id="medium"
                        name="medium"
                        required
                        rows="3"
                        class="w-full px-gutter-md py-gutter-sm rounded-sm border border-outline-variant bg-surface-container-lowest text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-colors">{{ old('medium', $artwork->medium) }}</textarea>
                    @error('medium')
                        <p class="mt-gutter-xs font-body text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="lg:col-span-2 flex flex-col gap-gutter-sm">
                    <label for="description" class="font-body text-label-md text-on-surface">Deskripsi <span class="text-error">*</span></label>
                    <textarea
                        id="description"
                        name="description"
                        required
                        rows="5"
                        class="w-full px-gutter-md py-gutter-sm rounded-sm border border-outline-variant bg-surface-container-lowest text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-colors">{{ old('description', $artwork->description) }}</textarea>
                    @error('description')
                        <p class="mt-gutter-xs font-body text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col gap-gutter-sm">
                    <label for="image_path" class="font-body text-label-md text-on-surface">Ganti Gambar Karya</label>
                    <input
                        id="image_path"
                        name="image_path"
                        type="file"
                        accept="image/jpeg,image/png,image/webp"
                        class="w-full px-gutter-md py-gutter-sm rounded-sm border border-outline-variant bg-surface-container-lowest text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-colors"
                    />
                    <p class="mt-gutter-xs font-body text-body-sm text-on-surface-variant">Biarkan kosong untuk tetap menggunakan gambar saat ini. Format JPG, PNG, atau WebP. Maksimal 2 MB.</p>
                    @if ($artwork->image_path)
                        <div class="mt-gutter-sm">
                            <label class="font-body text-label-md text-on-surface">Gambar Saat Ini</label>
                            <img
                                src="{{ image_url($artwork->image_path) }}"
                                alt="{{ $artwork->title }}"
                                class="w-32 h-32 object-cover rounded-sm border border-outline-variant mt-gutter-xs"
                            />
                        </div>
                    @endif
                    @error('image_path')
                        <p class="mt-gutter-xs font-body text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center gap-gutter-sm">
                    <input
                        id="is_published"
                        name="is_published"
                        type="checkbox"
                        {{ old('is_published', $artwork->is_published) ? 'checked' : '' }}
                        class="rounded-sm border border-outline-variant text-primary focus:ring-primary"
                    />
                    <label for="is_published" class="font-body text-label-md text-on-surface">Terbitkan</label>
                    @error('is_published')
                        <p class="mt-gutter-xs font-body text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="lg:col-span-2 pt-gutter-sm">
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center gap-gutter-sm bg-primary text-on-primary px-gutter-lg py-gutter-md min-h-[48px] rounded-sm font-body text-label-lg hover:bg-primary-container transition-colors duration-state-change ease-state-change"
                    >
                        Perbarui Karya
                        <x-icon name="arrow-right" />
                    </button>
                    <a
                        href="{{ route('admin.artworks.index') }}"
                        class="inline-flex items-center justify-center gap-gutter-sm border border-outline-variant px-gutter-lg py-gutter-md min-h-[48px] rounded-sm font-body text-label-lg text-on-surface hover:border-primary hover:text-primary transition-colors duration-state-change ease-state-change"
                    >
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

</x-admin.layouts.app>
