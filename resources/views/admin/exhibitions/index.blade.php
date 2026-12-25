<x-admin.layouts.app :title="'Pameran — Dasbor Admin'">

    <div class="max-w-[1240px] mx-auto">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-gutter-md mb-gutter-lg lg:mb-gutter-xl">
            <div>
                <span class="font-body text-label-md text-primary uppercase tracking-widest">Manajemen Pameran</span>
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface">Agenda Pameran</h2>
            </div>
            <a
                href="{{ route('admin.exhibitions.create') }}"
                class="inline-flex items-center justify-center gap-gutter-sm bg-primary text-on-primary px-gutter-lg py-gutter-md min-h-[48px] rounded-sm font-body text-label-lg hover:bg-primary-container transition-colors duration-state-change ease-state-change"
            >
                <span>Tambah Pameran</span>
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
                            <th class="px-gutter-md py-gutter-sm font-body text-label-sm text-on-surface-variant uppercase tracking-wider">Poster</th>
                            <th class="px-gutter-md py-gutter-sm font-body text-label-sm text-on-surface-variant uppercase tracking-wider">Judul</th>
                            <th class="px-gutter-md py-gutter-sm font-body text-label-sm text-on-surface-variant uppercase tracking-wider">Lokasi</th>
                            <th class="px-gutter-md py-gutter-sm font-body text-label-sm text-on-surface-variant uppercase tracking-wider text-nowrap">Tanggal</th>
                            <th class="px-gutter-md py-gutter-sm font-body text-label-sm text-on-surface-variant uppercase tracking-wider text-nowrap">Status</th>
                            <th class="px-gutter-md py-gutter-sm font-body text-label-sm text-on-surface-variant uppercase tracking-wider text-center">Karya</th>
                            <th class="px-gutter-md py-gutter-sm font-body text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @foreach ($exhibitions as $exhibition)
                            <tr class="bg-surface-container-lowest hover:bg-surface-container-low transition-colors">
                                <td class="px-gutter-md py-gutter-sm">
                                    @if ($exhibition->poster_path)
                                        <img
                                            src="{{ image_url($exhibition->poster_path) }}"
                                            alt="{{ $exhibition->title }}"
                                            class="w-16 h-16 object-cover rounded-sm"
                                        />
                                    @else
                                        <div class="w-16 h-16 bg-surface-container border border-outline-variant rounded-sm flex items-center justify-center">
                                            <x-icon name="calendar" class="w-5 h-5 text-on-surface-variant" />
                                        </div>
                                    @endif
                                </td>
                                <td class="px-gutter-md py-gutter-sm font-body text-body-sm text-on-surface">
                                    {{ $exhibition->title }}
                                </td>
                                <td class="px-gutter-md py-gutter-sm font-body text-body-sm text-on-surface-variant">
                                    {{ $exhibition->location }}
                                </td>
                                <td class="px-gutter-md py-gutter-sm font-mono text-mono-md text-on-surface tabular-nums">
                                    {{ $exhibition->formattedDateRange() }}
                                </td>
                                <td class="px-gutter-md py-gutter-sm">
                                    <span
                                        class="inline-flex items-center gap-gutter-xs rounded-sm px-gutter-xs py-gutter-xs font-body text-label-sm {{ $exhibition->status === \App\Models\Exhibition::STATUS_ONGOING ? 'bg-green-container text-on-green-container' : ($exhibition->status === \App\Models\Exhibition::STATUS_UPCOMING ? 'bg-secondary-container text-on-secondary-container' : 'bg-error-container text-on-error-container') }}"
                                    >
                                        {{ $exhibition->statusLabel }}
                                    </span>
                                </td>
                                <td class="px-gutter-md py-gutter-sm font-mono text-mono-md text-on-surface tabular-nums text-center">
                                    {{ $exhibition->artworks_count }}
                                </td>
                                <td class="px-gutter-md py-gutter-sm text-right">
                                    <a
                                        href="{{ route('admin.exhibitions.edit', $exhibition) }}"
                                        class="font-body text-label-sm text-primary hover:underline mr-gutter-md"
                                    >
                                        Sunting
                                    </a>
                                    <form
                                        method="POST"
                                        action="{{ route('admin.exhibitions.destroy', $exhibition) }}"
                                        class="inline"
                                        onsubmit="return confirm('Hapus pameran ini? Tindakan tidak dapat dibatalkan.')"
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
                {{ $exhibitions->links() }}
            </div>
        </div>
    </div>

</x-admin.layouts.app>
