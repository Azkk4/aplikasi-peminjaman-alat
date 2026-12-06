@extends('layouts.app')

@section('title', 'Peminjaman Saya — InVenta')
@section('header-title', 'Peminjaman Saya')

@section('content')
    <x-ui.page-header
        eyebrow="Aktivitas Peminjaman"
        title="Peminjaman Saya"
        subtitle="Pantau status persetujuan dan tenggat pengembalian alatmu.">
        <x-slot:actions>
            <x-ui.button :href="route('peminjam.katalog.index')" variant="primary" size="md">
                Ajukan Baru
            </x-ui.button>
        </x-slot:actions>
    </x-ui.page-header>

    <x-ui.table min-width="min-w-[700px]">
        @include('components.table-header', [
            'headers' => [
                'Tanggal Pinjam',
                'Alat',
                'Rencana Kembali',
                'Status',
                ['label' => '', 'align' => 'right'],
            ],
        ])

        <tbody>
            @forelse($peminjamans as $peminjaman)
                <tr>
                    <td class="whitespace-nowrap text-xs text-muted">{{ $peminjaman->tgl_pinjam?->format('d M Y') }}</td>
                    <td>
                        <p class="font-semibold text-ink">{{ $peminjaman->detailPinjam->pluck('alat.nama_alat')->filter()->join(', ') }}</p>
                        <p class="mt-0.5 text-xs text-muted">{{ $peminjaman->detailPinjam->sum('jumlah') }} unit</p>
                    </td>
                    <td class="whitespace-nowrap text-xs text-muted">{{ $peminjaman->tgl_kembali_plan?->format('d M Y') }}</td>
                    <td>@include('components.status-badge', ['status' => $peminjaman->display_status])</td>
                    <td class="text-right">
                        <x-ui.button :href="route('peminjam.peminjaman.show', $peminjaman)" variant="outline" size="xs">
                            Detail
                        </x-ui.button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="!p-0">
                        @include('components.empty-state', [
                            'title' => 'Belum ada pengajuan',
                            'message' => 'Pilih alat dari katalog untuk membuat pengajuan pertama.',
                            'action' => 'Buka katalog',
                            'actionUrl' => route('peminjam.katalog.index'),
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
