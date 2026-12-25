<x-admin.layouts.app :title="'Pengaturan — Dasbor Admin'">

    <div class="max-w-2xl mx-auto">
        <div class="mb-gutter-lg lg:mb-gutter-xl">
            <span class="font-body text-label-md text-primary uppercase tracking-widest">Pengaturan Institut</span>
            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface">Sambutan, Visi, dan Misi</h2>
            <p class="font-body text-body-sm text-on-surface-variant max-w-prose text-pretty">
                Perbarui sambutan rektor, visi, misi, kontak, dan media sosial institusi.
            </p>
        </div>

        @if (session('success'))
            <div class="mb-gutter-lg lg:mb-gutter-xl p-gutter-md rounded-sm bg-green-container text-on-green-container font-body text-body-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-surface-container-low border border-outline-variant rounded-sm p-gutter-md lg:p-gutter-lg">
            <form method="POST" action="{{ route('admin.settings.update') }}" class="grid grid-cols-1 lg:grid-cols-2 gap-gutter-lg">
                @csrf
                @method('PUT')

                <!-- Sambutan Rektor -->
                <div class="lg:col-span-2 flex flex-col gap-gutter-sm">
                    <label for="rector_quote" class="font-body text-label-md text-on-surface">Kutipan Sambutan Rektor <span class="text-error">*</span></label>
                    <textarea
                        id="rector_quote"
                        name="rector_quote"
                        required
                        rows="2"
                        class="w-full px-gutter-md py-gutter-sm rounded-sm border border-outline-variant bg-surface-container-lowest text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-colors">{{ old('rector_quote', $settings['rector_quote'] ?? '') }}</textarea>
                    @error('rector_quote')
                        <p class="mt-gutter-xs font-body text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="lg:col-span-2 flex flex-col gap-gutter-sm">
                    <label for="rector_message" class="font-body text-label-md text-on-surface">Pesan Sambutan Rektor <span class="text-error">*</span></label>
                    <textarea
                        id="rector_message"
                        name="rector_message"
                        required
                        rows="5"
                        class="w-full px-gutter-md py-gutter-sm rounded-sm border border-outline-variant bg-surface-container-lowest text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-colors">{{ old('rector_message', $settings['rector_message'] ?? '') }}</textarea>
                    @error('rector_message')
                        <p class="mt-gutter-xs font-body text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Visi -->
                <div class="lg:col-span-2 flex flex-col gap-gutter-sm">
                    <label for="vision" class="font-body text-label-md text-on-surface">Visi Institut <span class="text-error">*</span></label>
                    <textarea
                        id="vision"
                        name="vision"
                        required
                        rows="4"
                        class="w-full px-gutter-md py-gutter-sm rounded-sm border border-outline-variant bg-surface-container-lowest text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-colors">{{ old('vision', $settings['vision'] ?? '') }}</textarea>
                    @error('vision')
                        <p class="mt-gutter-xs font-body text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Misi -->
                <div class="lg:col-span-2">
                    <div class="flex items-center justify-between gap-gutter-sm mb-gutter-sm">
                        <label class="font-body text-label-md text-on-surface">Misi Institut</label>
                        <button
                            type="button"
                            x-data="{ count: {{ count($missions) }}}"
                            @click="count++"
                            x-ref="addMission"
                            class="inline-flex items-center gap-gutter-xs rounded-sm border border-outline-variant px-gutter-sm py-gutter-xs text-label-sm text-on-surface hover:border-primary hover:text-primary transition-colors"
                        >
                            <x-icon name="plus" class="w-4 h-4" />
                            Tambah Misi
                        </button>
                    </div>

                    <div
                        x-data="{ rows: {{ json_encode($missions) }}, count: {{ count($missions) }} }"
                        x-init="
                            rows.forEach((row, i) => {
                                count = i + 1;
                            });
                        "
                    >
                        <template x-for="(row, index) in rows" :key="index">
                            <div class="flex items-center gap-gutter-sm mb-gutter-sm p-gutter-sm rounded-sm border border-outline-variant bg-surface-container-lowest">
                                <input
                                    type="text"
                                    name="mission[index][title]"
                                    x-model="row.title"
                                    placeholder="Judul misi"
                                    class="w-1/3 px-gutter-sm py-gutter-xs rounded-sm border border-outline-variant bg-surface-container-lowest text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none"
                                />
                                <textarea
                                    name="mission[index][description]"
                                    x-model="row.description"
                                    placeholder="Deskripsi"
                                    rows="2"
                                    class="w-full px-gutter-sm py-gutter-xs rounded-sm border border-outline-variant bg-surface-container-lowest text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none"
                                ></textarea>
                                <button
                                    type="button"
                                    @click="rows.splice(index, 1)"
                                    class="rounded-sm border border-outline-variant px-gutter-xs py-gutter-xs text-error hover:bg-error-container hover:text-on-error transition-colors shrink-0"
                                    aria-label="Hapus misi"
                                >
                                    <x-icon name="trash" class="w-4 h-4" />
                                </button>
                            </div>
                        </template>
                        <template x-if="rows.length === 0">
                            <p class="font-body text-body-sm text-on-surface-variant">Belum ada misi yang ditambahkan.</p>
                        </template>
                    </div>
                    @error('mission')
                        <p class="mt-gutter-xs font-body text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="lg:col-span-2 border-t border-outline-variant pt-gutter-md">
                    <h3 class="font-body text-label-md text-primary uppercase tracking-wider mb-gutter-sm">Kontak &amp; Media Sosial</h3>

                    <div>
                        <label for="contact_address" class="font-body text-label-md text-on-surface">Alamat</label>
                        <input
                            id="contact_address"
                            name="contact_address"
                            type="text"
                            value="{{ old('contact_address', $settings['contact_address'] ?? '') }}"
                            class="w-full px-gutter-md py-gutter-sm rounded-sm border border-outline-variant bg-surface-container-lowest text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-colors"
                        />
                    </div>

                    <div>
                        <label for="contact_phone" class="font-body text-label-md text-on-surface">Telepon</label>
                        <input
                            id="contact_phone"
                            name="contact_phone"
                            type="tel"
                            value="{{ old('contact_phone', $settings['contact_phone'] ?? '') }}"
                            class="w-full px-gutter-md py-gutter-sm rounded-sm border border-outline-variant bg-surface-container-lowest text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-colors"
                        />
                    </div>

                    <div>
                        <label for="contact_email" class="font-body text-label-md text-on-surface">Email</label>
                        <input
                            id="contact_email"
                            name="contact_email"
                            type="email"
                            value="{{ old('contact_email', $settings['contact_email'] ?? '') }}"
                            class="w-full px-gutter-md py-gutter-sm rounded-sm border border-outline-variant bg-surface-container-lowest text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-colors"
                        />
                        @error('contact_email')
                            <p class="mt-gutter-xs font-body text-body-sm text-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="gallery_hours" class="font-body text-label-md text-on-surface">Jam Buka Galeri</label>
                        <input
                            id="gallery_hours"
                            name="gallery_hours"
                            type="text"
                            value="{{ old('gallery_hours', $settings['gallery_hours'] ?? '') }}"
                            class="w-full px-gutter-md py-gutter-sm rounded-sm border border-outline-variant bg-surface-container-lowest text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-colors"
                        />
                    </div>

                    <div>
                        <label for="gallery_closed" class="font-body text-label-md text-on-surface">Tanggal Tutup</label>
                        <input
                            id="gallery_closed"
                            name="gallery_closed"
                            type="text"
                            value="{{ old('gallery_closed', $settings['gallery_closed'] ?? '') }}"
                            class="w-full px-gutter-md py-gutter-sm rounded-sm border border-outline-variant bg-surface-container-lowest text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-colors"
                        />
                    </div>

                    <div>
                        <label for="social_instagram" class="font-body text-label-md text-on-surface">Instagram</label>
                        <input
                            id="social_instagram"
                            name="social_instagram"
                            type="url"
                            value="{{ old('social_instagram', $settings['social_instagram'] ?? '') }}"
                            class="w-full px-gutter-md py-gutter-sm rounded-sm border border-outline-variant bg-surface-container-lowest text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-colors"
                        />
                        @error('social_instagram')
                            <p class="mt-gutter-xs font-body text-body-sm text-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="social_youtube" class="font-body text-label-md text-on-surface">YouTube</label>
                        <input
                            id="social_youtube"
                            name="social_youtube"
                            type="url"
                            value="{{ old('social_youtube', $settings['social_youtube'] ?? '') }}"
                            class="w-full px-gutter-md py-gutter-sm rounded-sm border border-outline-variant bg-surface-container-lowest text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-colors"
                        />
                        @error('social_youtube')
                            <p class="mt-gutter-xs font-body text-body-sm text-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="social_facebook" class="font-body text-label-md text-on-surface">Facebook</label>
                        <input
                            id="social_facebook"
                            name="social_facebook"
                            type="url"
                            value="{{ old('social_facebook', $settings['social_facebook'] ?? '') }}"
                            class="w-full px-gutter-md py-gutter-sm rounded-sm border border-outline-variant bg-surface-container-lowest text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-colors"
                        />
                        @error('social_facebook')
                            <p class="mt-gutter-xs font-body text-body-sm text-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="lg:col-span-2 pt-gutter-sm">
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center gap-gutter-sm bg-primary text-on-primary px-gutter-lg py-gutter-md min-h-[48px] rounded-sm font-body text-label-lg hover:bg-primary-container transition-colors duration-state-change ease-state-change"
                    >
                        Simpan Pengaturan
                        <x-icon name="arrow-right" />
                    </button>
                    <a
                        href="{{ route('admin.dashboard') }}"
                        class="inline-flex items-center justify-center gap-gutter-sm border border-outline-variant px-gutter-lg py-gutter-md min-h-[48px] rounded-sm font-body text-label-lg text-on-surface hover:border-primary hover:text-primary transition-colors duration-state-change ease-state-change"
                    >
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

</x-admin.layouts.app>
