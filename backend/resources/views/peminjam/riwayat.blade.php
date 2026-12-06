@extends('layouts.app')

@section('title', 'Riwayat Peminjaman — InVenta')
@section('header-title', 'Riwayat Peminjaman')

@section('content')
    <x-ui.page-header
        eyebrow="Catatan Aktivitasmu"
        title="Riwayat Peminjaman"
        subtitle="Daftar transaksi peminjaman yang sudah selesai." />

    <div class="space-y-3">
        @forelse($peminjamans as $peminjaman)
            <a href="{{ route('peminjam.peminjaman.show', [$peminjaman, 'from' => 'riwayat']) }}"
               class="iv-card iv-card-interactive flex flex-col gap-3 p-5 sm:flex-row sm:items-center sm:justify-between">
                <div class="min-w-0">
                    <p class="font-semibold text-ink">{{ $peminjaman->detailPinjam->pluck('alat.nama_alat')->filter()->join(', ') }}</p>
                    <p class="mt-1 text-xs text-muted">
                        {{ $peminjaman->tgl_pinjam?->format('d M Y') }} &middot; rencana kembali {{ $peminjaman->tgl_kembali_plan?->format('d M Y') }}
                    </p>
                </div>
                <div class="flex shrink-0 items-center gap-3">
                    @include('components.status-badge', ['status' => $peminjaman->status])
                    <svg class="h-4 w-4 text-muted" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M8.22 5.22a.75.75 0 0 1 1.06 0l4.25 4.25a.75.75 0 0 1 0 1.06l-4.25 4.25a.75.75 0 0 1-1.06-1.06L11.94 10 8.22 6.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                    </svg>
                </div>
            </a>
        @empty
            <x-ui.card padding="none">
                @include('components.empty-state', [
                    'title' => 'Belum ada riwayat',
                    'message' => 'Riwayat peminjaman selesai akan muncul di sini.',
                ])
            </x-ui.card>
        @endforelse
    </div>

    <div class="mt-5">{{ $peminjamans->links() }}</div>
@endsection
