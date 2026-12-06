@extends('layouts.app')

@section('title', 'Kelola Peminjaman — InVenta')
@section('header-title', 'Manajemen Transaksi Peminjaman')

@section('content')
    <x-ui.page-header
        eyebrow="Transaksi"
        title="Daftar Transaksi Peminjaman"
        subtitle="Pantau seluruh pengajuan dan transaksi peminjaman alat yang tercatat.">
        <x-slot:actions>
            <x-ui.button :href="route('admin.peminjaman.create')" variant="primary" size="md">
                + Tambah Peminjaman
            </x-ui.button>
        </x-slot:actions>
    </x-ui.page-header>

    <x-ui.table title="Transaksi Peminjaman">
        <x-slot:toolbar>
            <x-ui.search-bar
                :action="route('admin.peminjaman.index')"
                :reset-url="route('admin.peminjaman.index')"
                placeholder="Cari nama peminjam / status..." />
        </x-slot:toolbar>

        @include('components.table-header', [
            'headers' => ['Peminjam', 'Alat yang Dipinjam', 'Jadwal Peminjaman', 'Status'],
        ])

        <tbody>
            @forelse($peminjamans as $peminjaman)
                <tr class="align-top">
                    <td class="font-medium text-ink">
                        {{ $peminjaman->user->name ?? 'User Dihapus' }}
                    </td>
                    <td>
                        <ul class="space-y-1.5">
                            @foreach($peminjaman->detailPinjam as $detail)
                                <li class="flex items-center gap-2 text-sm">
                                    <span class="font-medium text-ink">{{ $detail->alat->nama_alat ?? 'Alat Dihapus' }}</span>
                                    <span class="rounded-md bg-slate-100 px-1.5 py-0.5 text-xs font-medium text-muted">{{ $detail->jumlah }} pcs</span>
                                </li>
                            @endforeach
                        </ul>
                    </td>
                    <td class="whitespace-nowrap text-xs text-muted">
                        <span class="block">Pinjam: <strong class="font-medium text-ink">{{ $peminjaman->tgl_pinjam?->format('d M Y') ?? $peminjaman->tgl_pinjam }}</strong></span>
                        <span class="mt-0.5 block">Rencana: <strong class="font-medium text-ink">{{ $peminjaman->tgl_kembali_plan?->format('d M Y') ?? $peminjaman->tgl_kembali_plan }}</strong></span>
                    </td>
                    <td>
                        @include('components.status-badge', ['status' => $peminjaman->display_status])
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="!p-0">
                        @include('components.empty-state', [
                            'title' => 'Belum ada peminjaman',
                            'message' => 'Tidak ada data transaksi peminjaman. Mulai dengan menambahkan peminjaman baru.',
                            'action' => '+ Tambah Peminjaman Baru',
                            'actionUrl' => route('admin.peminjaman.create'),
                        ])
                    </td>
                </tr>
            @endforelse
        </tbody>

        <x-slot:pagination>
            {{ $peminjamans->links() }}
        </x-slot:pagination>
    </x-ui.table>
@endsection
