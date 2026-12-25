<x-admin.layouts.app :title="'Sunting Berita — Dasbor Admin'">

    <div class="max-w-xl mx-auto">
        <div class="mb-gutter-lg lg:mb-gutter-xl">
            <span class="font-body text-label-md text-primary uppercase tracking-widest">Manajemen Berita</span>
            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface">Sunting Berita</h2>
            <p class="font-body text-body-sm text-on-surface-variant max-w-prose text-pretty">
                Perbarui judul, isi, gambar, dan tanggal terbit berita.
            </p>
        </div>

        <div class="bg-surface-container-low border border-outline-variant rounded-sm p-gutter-md lg:p-gutter-lg">
            <form method="POST" action="{{ route('admin.news.update', $article) }}" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-2 gap-gutter-lg">
                @csrf
                @method('PUT')

                <div class="lg:col-span-2 flex flex-col gap-gutter-sm">
                    <label for="title" class="font-body text-label-md text-on-surface">Judul Berita <span class="text-error">*</span></label>
                    <input
                        id="title"
                        name="title"
                        type="text"
                        required
                        value="{{ old('title', $article->title) }}"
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
                        value="{{ old('slug', $article->slug) }}"
                        class="w-full px-gutter-md py-gutter-sm rounded-sm border border-outline-variant bg-surface-container-lowest text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-colors"
                    />
                    @error('slug')
                        <p class="mt-gutter-xs font-body text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="lg:col-span-2 flex flex-col gap-gutter-sm">
                    <label for="body" class="font-body text-label-md text-on-surface">Isi Berita <span class="text-error">*</span></label>
                    <textarea
                        id="body"
                        name="body"
                        required
                        rows="6"
                        class="w-full px-gutter-md py-gutter-sm rounded-sm border border-outline-variant bg-surface-container-lowest text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-colors">{{ old('body', $article->body) }}</textarea>
                    @error('body')
                        <p class="mt-gutter-xs font-body text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col gap-gutter-sm">
                    <label for="image_path" class="font-body text-label-md text-on-surface">Ganti Gambar Berita</label>
                    <input
                        id="image_path"
                        name="image_path"
                        type="file"
                        accept="image/jpeg,image/png,image/webp"
                        class="w-full px-gutter-md py-gutter-sm rounded-sm border border-outline-variant bg-surface-container-lowest text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-colors"
                    />
                    <p class="mt-gutter-xs font-body text-body-sm text-on-surface-variant">Biarkan kosong untuk tetap menggunakan gambar saat ini. Format JPG, PNG, atau WebP. Maksimal 2 MB.</p>
                    @if ($article->image_path)
                        <div class="mt-gutter-sm">
                            <label class="font-body text-label-md text-on-surface">Gambar Saat Ini</label>
                            <img
                                src="{{ image_url($article->image_path) }}"
                                alt="{{ $article->title }}"
                                class="w-48 h-32 object-cover rounded-sm border border-outline-variant mt-gutter-xs"
                            />
                        </div>
                    @endif
                    @error('image_path')
                        <p class="mt-gutter-xs font-body text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="lg:col-span-2">
                    <label for="published_at" class="font-body text-label-md text-on-surface">Tanggal Terbit <span class="text-error">*</span></label>
                    <input
                        id="published_at"
                        name="published_at"
                        type="datetime-local"
                        required
                        value="{{ old('published_at', $article->published_at?->format('Y-m-d\H:i')) }}"
                        class="w-full px-gutter-md py-gutter-sm rounded-sm border border-outline-variant bg-surface-container-lowest text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-colors"
                    />
                    @error('published_at')
                        <p class="mt-gutter-xs font-body text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="lg:col-span-2 pt-gutter-sm">
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center gap-gutter-sm bg-primary text-on-primary px-gutter-lg py-gutter-md min-h-[48px] rounded-sm font-body text-label-lg hover:bg-primary-container transition-colors duration-state-change ease-state-change"
                    >
                        Perbarui Berita
                        <x-icon name="arrow-right" />
                    </button>
                    <a
                        href="{{ route('admin.news.index') }}"
                        class="inline-flex items-center justify-center gap-gutter-sm border border-outline-variant px-gutter-lg py-gutter-md min-h-[48px] rounded-sm font-body text-label-lg text-on-surface hover:border-primary hover:text-primary transition-colors duration-state-change ease-state-change"
                    >
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

</x-admin.layouts.app>
