<x-admin.layouts.app :title="'Sunting Fasilitas — Dasbor Admin'">

    <div class="max-w-xl mx-auto">
        <div class="mb-gutter-lg lg:mb-gutter-xl">
            <span class="font-body text-label-md text-primary uppercase tracking-widest">Manajemen Fasilitas</span>
            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface">Sunting Fasilitas</h2>
            <p class="font-body text-body-sm text-on-surface-variant max-w-prose text-pretty">
                Perbarui nama, deskripsi, dan gambar fasilitas.
            </p>
        </div>

        <div class="bg-surface-container-low border border-outline-variant rounded-sm p-gutter-md lg:p-gutter-lg">
            <form method="POST" action="{{ route('admin.facilities.update', $facility) }}" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-2 gap-gutter-lg">
                @csrf
                @method('PUT')

                <div class="lg:col-span-2 flex flex-col gap-gutter-sm">
                    <label for="name" class="font-body text-label-md text-on-surface">Nama Fasilitas <span class="text-error">*</span></label>
                    <input
                        id="name"
                        name="name"
                        type="text"
                        required
                        value="{{ old('name', $facility->name) }}"
                        class="w-full px-gutter-md py-gutter-sm rounded-sm border border-outline-variant bg-surface-container-lowest text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-colors"
                    />
                    @error('name')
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
                        class="w-full px-gutter-md py-gutter-sm rounded-sm border border-outline-variant bg-surface-container-lowest text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-colors">{{ old('description', $facility->description) }}</textarea>
                    @error('description')
                        <p class="mt-gutter-xs font-body text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col gap-gutter-sm">
                    <label for="image_path" class="font-body text-label-md text-on-surface">Ganti Gambar Fasilitas</label>
                    <input
                        id="image_path"
                        name="image_path"
                        type="file"
                        accept="image/jpeg,image/png,image/webp"
                        class="w-full px-gutter-md py-gutter-sm rounded-sm border border-outline-variant bg-surface-container-lowest text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-colors"
                    />
                    <p class="mt-gutter-xs font-body text-body-sm text-on-surface-variant">Biarkan kosong untuk tetap menggunakan gambar saat ini. Format JPG, PNG, atau WebP. Maksimal 2 MB.</p>
                    @if ($facility->image_path)
                        <div class="mt-gutter-sm">
                            <label class="font-body text-label-md text-on-surface">Gambar Saat Ini</label>
                            <img
                                src="{{ image_url($facility->image_path) }}"
                                alt="{{ $facility->name }}"
                                class="w-48 h-32 object-cover rounded-sm border border-outline-variant mt-gutter-xs"
                            />
                        </div>
                    @endif
                    @error('image_path')
                        <p class="mt-gutter-xs font-body text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="lg:col-span-2 pt-gutter-sm">
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center gap-gutter-sm bg-primary text-on-primary px-gutter-lg py-gutter-md min-h-[48px] rounded-sm font-body text-label-lg hover:bg-primary-container transition-colors duration-state-change ease-state-change"
                    >
                        Perbarui Fasilitas
                        <x-icon name="arrow-right" />
                    </button>
                    <a
                        href="{{ route('admin.facilities.index') }}"
                        class="inline-flex items-center justify-center gap-gutter-sm border border-outline-variant px-gutter-lg py-gutter-md min-h-[48px] rounded-sm font-body text-label-lg text-on-surface hover:border-primary hover:text-primary transition-colors duration-state-change ease-state-change"
                    >
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

</x-admin.layouts.app>
