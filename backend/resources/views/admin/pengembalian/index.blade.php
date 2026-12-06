@extends('layouts.app')

@section('title', 'Kelola Pengembalian — InVenta')
@section('header-title', 'Manajemen Data Pengembalian Alat')

@section('content')
    <x-ui.page-header
        eyebrow="Transaksi"
        title="Daftar Pengembalian Alat"
        subtitle="Audit riwayat pengembalian, kondisi akhir alat, serta revisi denda apabila diperlukan." />

    <x-ui.table title="Riwayat Pengembalian" min-width="min-w-[920px]">
        <x-slot:toolbar>
            <x-ui.search-bar
                :action="route('admin.pengembalian.index')"
                :reset-url="route('admin.pengembalian.index')"
                placeholder="Cari nama peminjam / alat / status..." />
        </x-slot:toolbar>

        @include('components.table-header', [
            'headers' => [
                'Peminjam',
                'Alat yang Dipinjam',
                'Jadwal Pinjam',
                'Tgl Kembali Aktual',
                'Kondisi',
                ['label' => 'Denda', 'align' => 'right'],
                'Petugas',
                'Status',
                ['label' => 'Aksi', 'align' => 'right'],
            ],
        ])

        <tbody>
            @forelse($peminjamans as $peminjaman)
                <tr class="align-top">
                    <td class="font-medium text-ink">
                        {{ $peminjaman->user->name ?? 'User Dihapus' }}
                    </td>
                    <td>
                        <ul class="space-y-1">
                            @foreach($peminjaman->detailPinjam as $detail)
                                <li class="flex items-center gap-1.5 text-sm">
                                    <span class="font-medium text-ink">{{ $detail->alat->nama_alat ?? 'Alat Dihapus' }}</span>
                                    <span class="rounded bg-slate-100 px-1.5 py-0.5 text-xs text-muted">{{ $detail->jumlah }} pcs</span>
                                </li>
                            @endforeach
                        </ul>
                    </td>
                    <td class="whitespace-nowrap text-xs text-muted">
                        <span class="block">Pinjam: <strong class="font-medium text-ink">{{ $peminjaman->tgl_pinjam?->format('d M Y') ?? $peminjaman->tgl_pinjam }}</strong></span>
                        <span class="mt-0.5 block">Rencana: <strong class="font-medium text-ink">{{ $peminjaman->tgl_kembali_plan?->format('d M Y') ?? $peminjaman->tgl_kembali_plan }}</strong></span>
                    </td>
                    <td class="whitespace-nowrap text-xs">
                        @if($peminjaman->pengembalian)
                            <span class="font-semibold text-emerald-700">{{ $peminjaman->pengembalian->tgl_kembali?->format('d M Y, H:i') ?? $peminjaman->pengembalian->tgl_kembali }}</span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        @if($peminjaman->pengembalian)
                            @include('components.kondisi-badge', ['kondisi' => $peminjaman->pengembalian->kondisi_kembali])
                        @else
                            <span class="text-xs text-muted">-</span>
                        @endif
                    </td>
                    <td class="whitespace-nowrap text-right text-sm font-medium text-ink">
                        @if($peminjaman->pengembalian)
                            Rp {{ number_format($peminjaman->pengembalian->denda ?? 0, 0, ',', '.') }}
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td class="text-xs text-muted">
                        @if($peminjaman->pengembalian && $peminjaman->pengembalian->petugas)
                            <span class="font-medium text-ink">{{ $peminjaman->pengembalian->petugas->name }}</span>
                        @else
                            <span>-</span>
                        @endif
                    </td>
                    <td>
                        @include('components.status-badge', ['status' => $peminjaman->status])
                    </td>
                    <td class="text-right">
                        @if($peminjaman->pengembalian)
                            <x-ui.button :href="route('admin.pengembalian.edit', $peminjaman->pengembalian)" variant="outline" size="xs">
                                Edit Kondisi/Denda
                            </x-ui.button>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="!p-0">
                        @include('components.empty-state', [
                            'title' => 'Belum ada data pengembalian',
                            'message' => 'Riwayat pengembalian alat akan muncul setelah transaksi diselesaikan.'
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
