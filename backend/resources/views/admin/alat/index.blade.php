@extends('layouts.app')

@section('title', 'Kelola Alat — InVenta')
@section('header-title', 'Manajemen Data Alat')

@section('content')
    <x-ui.page-header
        eyebrow="Master Data"
        title="Daftar Alat"
        subtitle="Kelola inventaris peralatan, kategori, jumlah stok, dan kondisi terkini.">
        <x-slot:actions>
            <x-ui.button :href="route('admin.alat.create')" variant="primary" size="md">
                + Tambah Alat
            </x-ui.button>
        </x-slot:actions>
    </x-ui.page-header>

    <x-ui.table title="Inventaris Alat" description="Menampilkan seluruh peralatan yang terdaftar.">
        <x-slot:toolbar>
            <x-ui.search-bar
                :action="route('admin.alat.index')"
                :reset-url="route('admin.alat.index')"
                placeholder="Cari nama alat, kategori..." />
        </x-slot:toolbar>

        @include('components.table-header', [
            'headers' => [
                'Alat',
                'Kategori',
                'Stok',
                'Kondisi',
                ['label' => 'Aksi', 'align' => 'right'],
            ],
        ])

        <tbody>
            @forelse($alats as $alat)
                <tr>
                    <td>
                        <div class="flex items-center gap-3">
                            <img src="{{ $alat->image_url }}" alt="{{ $alat->nama_alat }}"
                                class="h-11 w-11 shrink-0 rounded-lg border border-line bg-slate-50 object-cover"
                                onerror="this.onerror=null;this.src='{{ asset('images/no-image.svg') }}';">
                            <span class="font-medium text-ink">{{ $alat->nama_alat }}</span>
                        </div>
                    </td>
                    <td class="text-muted">{{ $alat->kategori->nama_kategori ?? '-' }}</td>
                    <td>
                        <span class="inline-flex items-center rounded-md bg-slate-100 px-2 py-0.5 text-xs font-semibold text-ink">
                            {{ $alat->stok }} unit
                        </span>
                    </td>
                    <td>
                        @include('components.kondisi-badge', ['kondisi' => $alat->status_kondisi])
                    </td>
                    <td class="text-right">
                        <div class="inline-flex items-center justify-end gap-1.5">
                            <x-ui.button :href="route('admin.alat.edit', $alat->id)" variant="outline" size="xs">
                                Edit
                            </x-ui.button>
                            <form action="{{ route('admin.alat.destroy', $alat->id) }}" method="POST"
                                data-confirm="true"
                                data-confirm-title="Hapus alat?"
                                data-confirm-message="Data {{ $alat->nama_alat }} akan dihapus jika tidak digunakan dalam riwayat.">
                                @csrf
                                @method('DELETE')
                                <x-ui.button type="submit" variant="danger-outline" size="xs">
                                    Hapus
                                </x-ui.button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="!p-0">
                        @include('components.empty-state', [
                            'title' => 'Belum ada data alat',
                            'message' => request('search') ? 'Tidak ada alat yang sesuai dengan pencarian Anda.' : 'Tambahkan alat pertama untuk mulai mengelola inventaris.',
                            'action' => '+ Tambah Alat',
                            'actionUrl' => route('admin.alat.create'),
                        ])
                    </td>
                </tr>
            @endforelse
        </tbody>

        <x-slot:pagination>
            {{ $alats->links() }}
        </x-slot:pagination>
    </x-ui.table>
@endsection
