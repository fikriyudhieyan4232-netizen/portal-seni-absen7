<x-admin.layouts.app :title="'Sunting Program Studi — Dasbor Admin'">

    <div class="max-w-xl mx-auto">
        <div class="mb-gutter-lg lg:mb-gutter-xl">
            <span class="font-body text-label-md text-primary uppercase tracking-widest">Manajemen Program Studi</span>
            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface">Sunting Program Studi</h2>
            <p class="font-body text-body-sm text-on-surface-variant max-w-prose text-pretty">
                Perbarui nama, jenjang, dan deskripsi program studi.
            </p>
        </div>

        <div class="bg-surface-container-low border border-outline-variant rounded-sm p-gutter-md lg:p-gutter-lg">
            <form method="POST" action="{{ route('admin.study-programs.update', $program) }}" class="grid grid-cols-1 lg:grid-cols-2 gap-gutter-lg">
                @csrf
                @method('PUT')

                <div class="lg:col-span-2 flex flex-col gap-gutter-sm">
                    <label for="name" class="font-body text-label-md text-on-surface">Nama Program Studi <span class="text-error">*</span></label>
                    <input
                        id="name"
                        name="name"
                        type="text"
                        required
                        value="{{ old('name', $program->name) }}"
                        class="w-full px-gutter-md py-gutter-sm rounded-sm border border-outline-variant bg-surface-container-lowest text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-colors"
                    />
                    @error('name')
                        <p class="mt-gutter-xs font-body text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="degree" class="font-body text-label-md text-on-surface">Jenjang <span class="text-error">*</span></label>
                    <input
                        id="degree"
                        name="degree"
                        type="text"
                        required
                        value="{{ old('degree', $program->degree) }}"
                        class="w-full px-gutter-md py-gutter-sm rounded-sm border border-outline-variant bg-surface-container-lowest text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-colors"
                    />
                    @error('degree')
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
                        class="w-full px-gutter-md py-gutter-sm rounded-sm border border-outline-variant bg-surface-container-lowest text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-colors">{{ old('description', $program->description) }}</textarea>
                    @error('description')
                        <p class="mt-gutter-xs font-body text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="lg:col-span-2 pt-gutter-sm">
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center gap-gutter-sm bg-primary text-on-primary px-gutter-lg py-gutter-md min-h-[48px] rounded-sm font-body text-label-lg hover:bg-primary-container transition-colors duration-state-change ease-state-change"
                    >
                        Perbarui Program Studi
                        <x-icon name="arrow-right" />
                    </button>
                    <a
                        href="{{ route('admin.study-programs.index') }}"
                        class="inline-flex items-center justify-center gap-gutter-sm border border-outline-variant px-gutter-lg py-gutter-md min-h-[48px] rounded-sm font-body text-label-lg text-on-surface hover:border-primary hover:text-primary transition-colors duration-state-change ease-state-change"
                    >
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

</x-admin.layouts.app>
