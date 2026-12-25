<x-admin.layouts.app :title="'Fasilitas — Dasbor Admin'">

    <div class="max-w-[1240px] mx-auto">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-gutter-md mb-gutter-lg lg:mb-gutter-xl">
            <div>
                <span class="font-body text-label-md text-primary uppercase tracking-widest">Manajemen Fasilitas</span>
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface">Ruang Penciptaan</h2>
            </div>
            <a
                href="{{ route('admin.facilities.create') }}"
                class="inline-flex items-center justify-center gap-gutter-sm bg-primary text-on-primary px-gutter-lg py-gutter-md min-h-[48px] rounded-sm font-body text-label-lg hover:bg-primary-container transition-colors duration-state-change ease-state-change"
            >
                <span>Tambah Fasilitas</span>
                <x-icon name="plus" class="w-5 h-5" />
            </a>
        </div>

        @if (session('success'))
            <div class="mb-gutter-lg lg:mb-gutter-xl p-gutter-md rounded-sm bg-green-container text-on-green-container font-body text-body-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-surface-container-low border border-outline-variant rounded-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low border-b border-outline-variant">
                            <th class="px-gutter-md py-gutter-sm font-body text-label-sm text-on-surface-variant uppercase tracking-wider">Gambar</th>
                            <th class="px-gutter-md py-gutter-sm font-body text-label-sm text-on-surface-variant uppercase tracking-wider">Nama</th>
                            <th class="px-gutter-md py-gutter-sm font-body text-label-sm text-on-surface-variant uppercase tracking-wider">Deskripsi</th>
                            <th class="px-gutter-md py-gutter-sm font-body text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @foreach ($facilities as $facility)
                            <tr class="bg-surface-container-lowest hover:bg-surface-container-low transition-colors">
                                <td class="px-gutter-md py-gutter-sm">
                                    @if ($facility->image_path)
                                        <img
                                            src="{{ image_url($facility->image_path) }}"
                                            alt="{{ $facility->name }}"
                                            class="w-16 h-16 object-cover rounded-sm"
                                        />
                                    @else
                                        <div class="w-16 h-16 bg-surface-container border border-outline-variant rounded-sm flex items-center justify-center">
                                            <x-icon name="building" class="w-5 h-5 text-on-surface-variant" />
                                        </div>
                                    @endif
                                </td>
                                <td class="px-gutter-md py-gutter-sm font-body text-body-sm text-on-surface">
                                    {{ $facility->name }}
                                </td>
                                <td class="px-gutter-md py-gutter-sm font-body text-body-sm text-on-surface-variant">
                                    {{ \Illuminate\Support\Str::limit($facility->description, 90) }}
                                </td>
                                <td class="px-gutter-md py-gutter-sm text-right">
                                    <a
                                        href="{{ route('admin.facilities.edit', $facility) }}"
                                        class="font-body text-label-sm text-primary hover:underline mr-gutter-md"
                                    >
                                        Sunting
                                    </a>
                                    <form
                                        method="POST"
                                        action="{{ route('admin.facilities.destroy', $facility) }}"
                                        class="inline"
                                        onsubmit="return confirm('Hapus fasilitas ini? Tindakan tidak dapat dibatalkan.')"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="font-body text-label-sm text-error hover:underline"
                                        >
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-gutter-md py-gutter-sm border-t border-outline-variant bg-surface-container-low">
                {{ $facilities->links() }}
            </div>
        </div>
    </div>

</x-admin.layouts.app>
