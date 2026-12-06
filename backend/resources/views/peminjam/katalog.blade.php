@extends('layouts.app')

@section('title', 'Katalog Alat — InVenta')
@section('header-title', 'Katalog Alat')

@section('content')
    <x-ui.page-header
        eyebrow="Eksplorasi Inventaris"
        title="Katalog Alat"
        subtitle="Temukan alat yang tersedia dan ajukan peminjaman dengan cepat.">
        <x-slot:actions>
            <x-ui.button :href="route('peminjam.peminjaman.index')" variant="outline" size="sm">
                Peminjaman Saya &rarr;
            </x-ui.button>
        </x-slot:actions>
    </x-ui.page-header>

    <x-ui.card class="mb-6" padding="sm">
        <form method="GET" class="grid grid-cols-1 gap-3 sm:grid-cols-[1fr_220px_auto]">
            <div class="relative">
                <svg class="pointer-events-none absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-muted" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 1 0 0 11 5.5 5.5 0 0 0 0-11ZM2 9a7 7 0 1 1 12.452 4.391l3.328 3.329a.75.75 0 1 1-1.06 1.06l-3.329-3.328A7 7 0 0 1 2 9Z" clip-rule="evenodd" />
                </svg>
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari nama alat..." class="iv-input pl-9">
            </div>

            <x-ui.select name="kategori_id">
                <option value="">Semua kategori</option>
                @foreach($kategoris as $kategori)
                    <option value="{{ $kategori->id }}" {{ request('kategori_id') == $kategori->id ? 'selected' : '' }}>
                        {{ $kategori->nama_kategori }}
                    </option>
                @endforeach
            </x-ui.select>

            <div class="flex gap-2">
                <x-ui.button type="submit" variant="primary" size="md" class="flex-1 sm:flex-none">Cari</x-ui.button>
                @if(request('search') || request('kategori_id'))
                    <x-ui.button :href="route('peminjam.katalog.index')" variant="ghost" size="md">Reset</x-ui.button>
                @endif
            </div>
        </form>
    </x-ui.card>

    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">
        @forelse($alats as $alat)
            <x-ui.card as="article" padding="none" :interactive="true" class="flex h-full flex-col">
                <div class="aspect-[16/10] w-full overflow-hidden border-b border-line bg-slate-100">
                    <img src="{{ $alat->image_url }}" alt="{{ $alat->nama_alat }}" class="h-full w-full object-cover"
                        onerror="this.onerror=null;this.src='{{ asset('images/no-image.svg') }}';">
                </div>
                <div class="flex flex-1 flex-col p-5">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-xs font-semibold text-brand-600">{{ $alat->kategori->nama_kategori ?? 'Tanpa kategori' }}</p>
                            <h2 class="mt-1 break-words text-base font-semibold text-ink" style="display: -webkit-box; -webkit-box-orient: vertical; -webkit-line-clamp: 2; overflow: hidden;">
                                {{ $alat->nama_alat }}
                            </h2>
                        </div>
                        <span class="shrink-0 rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-600/20 whitespace-nowrap">
                            {{ $alat->stok }} tersedia
                        </span>
                    </div>

                    <div class="mt-auto flex flex-col gap-4 pt-4">
                        <div>@include('components.kondisi-badge', ['kondisi' => $alat->status_kondisi])</div>
                        <x-ui.button :href="route('peminjam.katalog.show', $alat)" variant="outline" size="md" class="w-full">
                            Lihat Detail
                        </x-ui.button>
                    </div>
                </div>
            </x-ui.card>
        @empty
            <x-ui.card class="col-span-full" padding="none">
                @include('components.empty-state', [
                    'title' => 'Alat tidak ditemukan',
                    'message' => 'Coba ubah kata kunci atau kategori pencarian.',
                ])
            </x-ui.card>
        @endforelse
    </div>

    <div class="mt-6">{{ $alats->links() }}</div>
@endsection
