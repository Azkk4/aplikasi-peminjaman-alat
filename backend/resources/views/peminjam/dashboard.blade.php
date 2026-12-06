@extends('layouts.app')

@section('title', 'Dashboard Peminjam — InVenta')
@section('header-title', 'Dashboard Peminjam')

@section('content')
    <x-ui.page-header
        eyebrow="Selamat datang kembali"
        :title="auth()->user()->name"
        subtitle="Temukan alat yang kamu perlukan dan pantau seluruh pengajuanmu.">
        <x-slot:actions>
            <x-ui.button :href="route('peminjam.katalog.index')" variant="primary" size="md">
                Cari Alat
            </x-ui.button>
        </x-slot:actions>
    </x-ui.page-header>

    @if ($peminjamanJatuhTempo->isNotEmpty())
        <x-ui.alert type="warning" title="Pengingat Pengembalian Hari Ini" class="mb-6" role="alert">
            <p class="text-sm">
                Kamu memiliki {{ $peminjamanJatuhTempo->count() }} transaksi peminjaman yang harus dikembalikan hari ini.
                Silakan segera lakukan pengajuan pengembalian.
            </p>
            <ul class="mt-2.5 space-y-1.5">
                @foreach ($peminjamanJatuhTempo as $peminjaman)
                    <li class="text-sm">
                        <span class="font-semibold">
                            {{ $peminjaman->detailPinjam->pluck('alat.nama_alat')->filter()->join(', ') ?: 'Detail alat tidak tersedia' }}
                        </span>
                        <span class="text-amber-800/80">
                            &mdash; Rencana kembali: {{ $peminjaman->tgl_kembali_plan?->format('d M Y') }}
                        </span>
                        <a href="{{ route('peminjam.peminjaman.show', $peminjaman) }}"
                           class="ml-1 inline-block font-semibold underline hover:text-amber-950">
                            Lihat detail
                        </a>
                    </li>
                @endforeach
            </ul>
        </x-ui.alert>
    @endif

    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <x-ui.stat-card label="Menunggu Persetujuan" :value="number_format($peminjamananMenunggu, 0, ',', '.')" tone="warning">
            <x-slot:icon>
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
            </x-slot:icon>
        </x-ui.stat-card>

        <x-ui.stat-card label="Sedang Dipinjam" :value="number_format($peminjamanBerlangsung, 0, ',', '.')" tone="brand">
            <x-slot:icon>
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75Z" />
                </svg>
            </x-slot:icon>
        </x-ui.stat-card>

        <x-ui.stat-card label="Peminjaman Selesai" :value="number_format($peminjamanSelesai, 0, ',', '.')" tone="success">
            <x-slot:icon>
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
            </x-slot:icon>
        </x-ui.stat-card>
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-5">
        <x-ui.card as="section" padding="none" class="xl:col-span-3">
            <div class="flex items-center justify-between border-b border-line px-5 py-4">
                <h2 class="text-base font-semibold text-ink">Peminjaman Terbaru</h2>
                <a href="{{ route('peminjam.peminjaman.index') }}" class="text-xs font-semibold text-brand-600 transition hover:text-brand-700">
                    Lihat semua &rarr;
                </a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($peminjamanTerbaru as $peminjaman)
                    <a href="{{ route('peminjam.peminjaman.show', $peminjaman) }}" class="flex items-center justify-between gap-4 px-5 py-4 transition hover:bg-slate-50/80">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-ink">
                                {{ $peminjaman->detailPinjam->pluck('alat.nama_alat')->filter()->join(', ') ?: 'Detail alat tidak tersedia' }}
                            </p>
                            <p class="mt-1 text-xs text-muted">
                                {{ $peminjaman->tgl_pinjam?->format('d M Y') }} &middot; kembali {{ $peminjaman->tgl_kembali_plan?->format('d M Y') }}
                            </p>
                        </div>
                        @include('components.status-badge', ['status' => $peminjaman->display_status])
                    </a>
                @empty
                    @include('components.empty-state', [
                        'title' => 'Belum ada peminjaman',
                        'message' => 'Pengajuan yang kamu buat akan tampil di sini.',
                        'action' => 'Lihat katalog',
                        'actionUrl' => route('peminjam.katalog.index'),
                    ])
                @endforelse
            </div>
        </x-ui.card>

        <x-ui.card as="section" padding="none" class="xl:col-span-2">
            <div class="flex items-center justify-between border-b border-line px-5 py-4">
                <h2 class="text-base font-semibold text-ink">Alat Tersedia</h2>
                <a href="{{ route('peminjam.katalog.index') }}" class="text-xs font-semibold text-brand-600 transition hover:text-brand-700">
                    Katalog &rarr;
                </a>
            </div>
            <div class="space-y-2.5 p-5">
                @forelse($alatTersedia as $alat)
                    <a href="{{ route('peminjam.katalog.show', $alat) }}" class="block rounded-xl border border-line bg-canvas/50 p-3.5 transition hover:border-brand-200 hover:bg-brand-50/50">
                        <div class="flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-ink">{{ $alat->nama_alat }}</p>
                                <p class="mt-0.5 truncate text-xs text-muted">{{ $alat->kategori->nama_kategori ?? 'Tanpa kategori' }}</p>
                            </div>
                            <span class="shrink-0 rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                                {{ $alat->stok }} tersedia
                            </span>
                        </div>
                    </a>
                @empty
                    <p class="py-8 text-center text-sm text-muted">Belum ada alat tersedia.</p>
                @endforelse
            </div>
        </x-ui.card>
    </div>
@endsection
