@extends('layouts.app')

@section('title', 'Persetujuan Peminjaman — InVenta')
@section('header-title', 'Persetujuan Peminjaman Alat')

@php
    $totalPengajuan = $peminjamans->count();
    $totalUnitDiminta = $peminjamans->sum(fn ($item) => $item->detailPinjam->sum('jumlah'));
    $pengajuanHariIni = $peminjamans->filter(fn ($item) => $item->tgl_pinjam?->isToday())->count();
@endphp

@section('content')
    <x-ui.page-header
        eyebrow="Operasional Petugas"
        title="Persetujuan Peminjaman"
        subtitle="Tinjau pengajuan masuk, verifikasi ketersediaan alat, dan proses persetujuan.">
        <x-slot:actions>
            <x-ui.button :href="route('petugas.pengembalian.index')" variant="outline" size="sm">
                Pemantauan Pengembalian
            </x-ui.button>
            <x-ui.button :href="route('petugas.laporan.index')" variant="outline" size="sm">
                Cetak Laporan
            </x-ui.button>
        </x-slot:actions>
    </x-ui.page-header>

    <!-- Operational KPI Summary -->
    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <x-ui.stat-card label="Menunggu Verifikasi" :value="number_format($totalPengajuan, 0, ',', '.')" tone="warning" hint="Pengajuan berstatus diajukan">
            <x-slot:icon>
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
            </x-slot:icon>
        </x-ui.stat-card>

        <x-ui.stat-card label="Pengajuan Hari Ini" :value="number_format($pengajuanHariIni, 0, ',', '.')" tone="brand" hint="Masuk pada tanggal hari ini">
            <x-slot:icon>
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                </svg>
            </x-slot:icon>
        </x-ui.stat-card>

        <x-ui.stat-card label="Total Unit Diminta" :value="number_format($totalUnitDiminta, 0, ',', '.')" tone="neutral" hint="Akumulasi unit dari antrean">
            <x-slot:icon>
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                </svg>
            </x-slot:icon>
        </x-ui.stat-card>
    </div>

    <x-ui.table title="Menunggu Verifikasi Persetujuan" min-width="min-w-[820px]">
        <x-slot:toolbar>
            <x-ui.search-bar
                :action="route('petugas.peminjaman.index')"
                :reset-url="route('petugas.peminjaman.index')"
                placeholder="Cari nama peminjam..." />
        </x-slot:toolbar>

        @include('components.table-header', [
            'headers' => [
                'Peminjam',
                'Tanggal Pinjam',
                'Rencana Kembali',
                'Detail Alat',
                'Status',
                ['label' => 'Aksi', 'align' => 'center'],
            ],
        ])

        <tbody>
            @forelse($peminjamans as $item)
                <tr class="align-top">
                    <td class="font-medium text-ink">
                        {{ $item->user->name ?? 'User Dihapus' }}
                    </td>
                    <td class="whitespace-nowrap text-xs text-muted">{{ $item->tgl_pinjam?->format('d M Y, H:i') ?? $item->tgl_pinjam }}</td>
                    <td class="whitespace-nowrap text-xs text-muted">{{ $item->tgl_kembali_plan?->format('d M Y') ?? $item->tgl_kembali_plan }}</td>
                    <td>
                        <ul class="space-y-1 text-xs">
                            @foreach($item->detailPinjam as $detail)
                                <li class="flex items-center gap-1.5">
                                    <span class="font-medium text-ink">{{ $detail->alat->nama_alat ?? 'Alat Dihapus' }}</span>
                                    <span class="rounded bg-slate-100 px-1.5 py-0.5 text-muted">Jumlah: {{ $detail->jumlah }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </td>
                    <td>
                        @include('components.status-badge', ['status' => $item->display_status])
                    </td>
                    <td>
                        @if($item->status === 'diajukan')
                            <div class="flex flex-col gap-1.5 sm:flex-row sm:justify-center">
                                <form action="{{ route('petugas.peminjaman.setujui', $item->id) }}" method="POST"
                                    data-confirm="true"
                                    data-confirm-title="Setujui peminjaman?"
                                    data-confirm-message="Peminjam: {{ $item->user->name ?? 'User dihapus' }}. Stok akan dikurangi saat disetujui."
                                    data-confirm-accept="Setujui">
                                    @csrf
                                    <x-ui.button type="submit" variant="success" size="sm" class="w-full sm:w-auto">
                                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" />
                                        </svg>
                                        <span>Setujui</span>
                                    </x-ui.button>
                                </form>

                                <form action="{{ route('petugas.peminjaman.tolak', $item->id) }}" method="POST"
                                    data-confirm="true"
                                    data-confirm-title="Tolak peminjaman?"
                                    data-confirm-message="Pengajuan dari {{ $item->user->name ?? 'User dihapus' }} akan ditolak."
                                    data-confirm-accept="Tolak">
                                    @csrf
                                    <x-ui.button type="submit" variant="danger-outline" size="sm" class="w-full sm:w-auto">
                                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z" />
                                        </svg>
                                        <span>Tolak</span>
                                    </x-ui.button>
                                </form>
                            </div>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="!p-0">
                        @include('components.empty-state', [
                            'title' => 'Tidak ada pengajuan baru',
                            'message' => 'Semua pengajuan peminjaman alat sudah diproses.',
                        ])
                    </td>
                </tr>
            @endforelse
        </tbody>
    </x-ui.table>
@endsection
