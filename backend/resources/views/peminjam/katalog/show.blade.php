@extends('layouts.app')

@section('title', $alat->nama_alat . ' — InVenta')
@section('header-title', 'Detail Alat')

@section('content')
    <x-ui.page-header
        :eyebrow="$alat->kategori->nama_kategori ?? 'Tanpa kategori'"
        :title="$alat->nama_alat"
        :back-url="route('peminjam.katalog.index')"
        back-label="Kembali ke katalog" />

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-5">
        <x-ui.card padding="none" class="lg:col-span-2">
            <div class="flex aspect-[4/3] items-center justify-center bg-slate-100">
                <img src="{{ $alat->image_url }}" alt="{{ $alat->nama_alat }}" class="h-full w-full object-cover"
                    onerror="this.onerror=null;this.src='{{ asset('images/no-image.svg') }}';">
            </div>
        </x-ui.card>

        <x-ui.card class="flex flex-col justify-between lg:col-span-3">
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    @include('components.kondisi-badge', ['kondisi' => $alat->status_kondisi])
                    <span class="inline-flex items-center rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                        {{ $alat->stok }} tersedia
                    </span>
                </div>

                @if($alat->deskripsi)
                    <div class="mt-6 border-t border-line pt-5">
                        <h2 class="text-xs font-semibold uppercase tracking-wider text-muted">Deskripsi</h2>
                        <p class="mt-2 text-sm leading-relaxed text-ink/90">{{ $alat->deskripsi }}</p>
                    </div>
                @endif
            </div>

            <div class="mt-7 border-t border-line pt-5">
                @if($alat->stok > 0 && $alat->status_kondisi === 'Baik')
                    <x-ui.button :href="route('peminjam.peminjaman.create', ['alat_id' => $alat->id])" variant="primary" size="lg" class="w-full">
                        Ajukan Peminjaman
                    </x-ui.button>
                @else
                    <span class="inline-flex w-full cursor-not-allowed items-center justify-center rounded-lg border border-line bg-slate-100 px-4 py-2.5 text-sm font-semibold text-muted">
                        Stok sedang habis
                    </span>
                @endif
            </div>
        </x-ui.card>
    </div>
@endsection
