@extends('layouts.app')

@section('title', 'Kelola Kategori — InVenta')
@section('header-title', 'Manajemen Kategori Alat')

@section('content')
    <x-ui.page-header
        eyebrow="Master Data"
        title="Daftar Kategori Alat"
        subtitle="Kelompokkan alat inventaris berdasarkan kategori agar mudah dicari.">
        <x-slot:actions>
            <x-ui.button :href="route('admin.kategori.create')" variant="primary" size="md">
                + Tambah Kategori
            </x-ui.button>
        </x-slot:actions>
    </x-ui.page-header>

    <x-ui.table title="Kategori Alat">
        <x-slot:toolbar>
            <x-ui.search-bar
                :action="route('admin.kategori.index')"
                :reset-url="route('admin.kategori.index')"
                placeholder="Cari nama kategori..." />
        </x-slot:toolbar>

        @include('components.table-header', [
            'headers' => [
                ['label' => 'No', 'align' => 'center', 'class' => 'w-16'],
                'Nama Kategori',
                ['label' => 'Aksi', 'align' => 'right', 'class' => 'w-48'],
            ],
        ])

        <tbody>
            @forelse($kategoris as $index => $kategori)
                <tr>
                    <td class="text-center text-xs text-muted">{{ $kategoris->firstItem() + $index }}</td>
                    <td class="font-medium text-ink">{{ $kategori->nama_kategori }}</td>
                    <td class="text-right">
                        <div class="inline-flex items-center justify-end gap-1.5">
                            <x-ui.button :href="route('admin.kategori.edit', $kategori->id)" variant="outline" size="xs">
                                Edit
                            </x-ui.button>
                            <form action="{{ route('admin.kategori.destroy', $kategori->id) }}" method="POST"
                                data-confirm="true"
                                data-confirm-title="Hapus kategori?"
                                data-confirm-message="Kategori {{ $kategori->nama_kategori }} akan dihapus jika tidak digunakan.">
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
                    <td colspan="3" class="!p-0">
                        @include('components.empty-state', [
                            'title' => 'Belum ada data kategori',
                            'message' => request('search') ? 'Kategori tidak ditemukan untuk pencarian ini.' : 'Tambahkan kategori baru untuk mengelompokkan alat.',
                            'action' => '+ Tambah Kategori',
                            'actionUrl' => route('admin.kategori.create'),
                        ])
                    </td>
                </tr>
            @endforelse
        </tbody>

        <x-slot:pagination>
            {{ $kategoris->links() }}
        </x-slot:pagination>
    </x-ui.table>
@endsection
