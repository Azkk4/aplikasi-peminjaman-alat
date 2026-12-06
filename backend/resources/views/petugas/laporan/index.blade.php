@extends('layouts.app')

@section('title', 'Laporan Transaksi Peminjaman — InVenta')
@section('header-title', 'Laporan Peminjaman & Pengembalian Alat')
@section('body-class', 'report-page')

@push('head')
    @include('components.report-styles')
@endpush

@section('content')
<div class="report-screen space-y-6">
    <x-ui.page-header
        eyebrow="Operasional Petugas"
        title="Laporan Peminjaman & Pengembalian"
        subtitle="Saring riwayat transaksi berdasarkan rentang tanggal atau status untuk keperluan rekap dan cetak.">
        <x-slot:actions>
            <x-ui.button type="button" onclick="window.print()" variant="primary" size="md">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Zm-3 0h.008v.008H15V10.5Z" />
                </svg>
                <span>Cetak / Print Laporan</span>
            </x-ui.button>
        </x-slot:actions>
    </x-ui.page-header>

    <x-ui.card padding="none">
        <div class="border-b border-line px-5 py-4">
            <h2 class="text-base font-semibold text-ink">Filter Laporan</h2>
        </div>
        <form action="{{ route('petugas.laporan.index') }}" method="GET" class="grid grid-cols-1 gap-4 p-5 sm:grid-cols-2 xl:grid-cols-4 xl:items-end">
            <x-ui.form-field label="Status Peminjaman" for="status">
                <x-ui.select id="status" name="status">
                    <option value="">Semua Status</option>
                    @foreach(['diajukan', 'dipinjam', 'telat', 'selesai', 'ditolak'] as $option)
                        <option value="{{ $option }}" {{ $status === $option ? 'selected' : '' }}>{{ ucfirst($option) }}</option>
                    @endforeach
                </x-ui.select>
            </x-ui.form-field>

            <x-ui.form-field label="Tanggal Mulai" for="tgl_mulai">
                <x-ui.input id="tgl_mulai" type="date" name="tgl_mulai" value="{{ $tglMulai }}" />
            </x-ui.form-field>

            <x-ui.form-field label="Tanggal Selesai" for="tgl_selesai">
                <x-ui.input id="tgl_selesai" type="date" name="tgl_selesai" value="{{ $tglSelesai }}" />
            </x-ui.form-field>

            <div class="flex gap-2">
                <x-ui.button type="submit" variant="primary" size="md" class="flex-1">Filter</x-ui.button>
                <x-ui.button :href="route('petugas.laporan.index')" variant="outline" size="md">Reset</x-ui.button>
            </div>
        </form>
    </x-ui.card>

    <x-ui.table title="Hasil Rekap Laporan" :description="number_format($laporans->count(), 0, ',', '.') . ' transaksi'" min-width="min-w-[780px]">
        @include('components.table-header', [
            'headers' => [
                ['label' => 'No.', 'align' => 'center', 'class' => 'w-14'],
                'Peminjam',
                'Tgl Pinjam',
                'Rencana Kembali',
                'Status',
                'Detail Alat',
                ['label' => 'Denda', 'align' => 'right'],
            ],
        ])

        <tbody>
            @forelse($laporans as $index => $item)
                <tr class="align-top">
                    <td class="text-center text-xs text-muted">{{ $index + 1 }}</td>
                    <td class="font-medium text-ink">{{ $item->user->name ?? 'User tidak tersedia' }}</td>
                    <td class="whitespace-nowrap text-xs text-muted">{{ $item->tgl_pinjam?->format('d/m/Y H:i') ?? '-' }}</td>
                    <td class="whitespace-nowrap text-xs text-muted">{{ $item->tgl_kembali_plan?->format('d/m/Y') ?? '-' }}</td>
                    <td>@include('components.status-badge', ['status' => $item->display_status])</td>
                    <td>
                        <ul class="space-y-1 text-xs">
                            @forelse($item->detailPinjam as $detail)
                                <li>
                                    <span class="font-medium text-ink">{{ $detail->alat->nama_alat ?? 'Alat tidak tersedia' }}</span>
                                    <span class="text-muted">({{ number_format($detail->jumlah, 0, ',', '.') }} unit)</span>
                                </li>
                            @empty
                                <li class="text-muted">Detail alat tidak tersedia</li>
                            @endforelse
                        </ul>
                    </td>
                    <td class="whitespace-nowrap text-right font-medium text-ink">
                        {{ $item->pengembalian ? 'Rp ' . number_format($item->pengembalian->denda ?? 0, 0, ',', '.') : '-' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="!p-0">
                        @include('components.empty-state', [
                            'title' => 'Tidak ada data transaksi',
                            'message' => 'Tidak ada data transaksi untuk filter laporan yang dipilih.',
                        ])
                    </td>
                </tr>
            @endforelse
        </tbody>
    </x-ui.table>
</div>

@include('components.report-document')
@endsection
