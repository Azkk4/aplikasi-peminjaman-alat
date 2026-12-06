@extends('layouts.app')

@section('title', 'Pemantauan Pengembalian — InVenta')
@section('header-title', 'Pemantauan & Pengembalian Alat')

@php
    $totalAktif = $peminjamans->count();
    $siapDiperiksa = $peminjamans->whereNotNull('pengembalian_diajukan_at')->count();
    $terlambat = $peminjamans->filter(fn ($item) => $item->display_status === 'telat')->count();
@endphp

@section('content')
    <x-ui.page-header
        eyebrow="Operasional Petugas"
        title="Pemantauan Pengembalian"
        subtitle="Pantau alat yang sedang dipinjam dan proses pengajuan pengembalian dari peminjam." />

    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <x-ui.stat-card label="Peminjaman Aktif" :value="number_format($totalAktif, 0, ',', '.')" tone="brand" />
        <x-ui.stat-card label="Siap Diperiksa" :value="number_format($siapDiperiksa, 0, ',', '.')" tone="warning" hint="Sudah diajukan pengembalian" />
        <x-ui.stat-card label="Melewati Tenggat" :value="number_format($terlambat, 0, ',', '.')" tone="danger" hint="Perlu tindak lanjut pengembalian" />
    </div>

    <x-ui.table title="Daftar Peminjaman Aktif (Belum Kembali)" min-width="min-w-[860px]">
        <x-slot:toolbar>
            <x-ui.search-bar
                :action="route('petugas.pengembalian.index')"
                :reset-url="route('petugas.pengembalian.index')"
                placeholder="Cari nama peminjam..." />
        </x-slot:toolbar>

        @include('components.table-header', [
            'headers' => [
                'Peminjam',
                'Tanggal Pinjam',
                'Tenggat Kembali',
                'Alat yang Dipinjam',
                'Status',
                ['label' => 'Aksi', 'align' => 'center'],
            ],
        ])

        <tbody>
            @forelse($peminjamans as $item)
                @php($returnRequested = (bool) $item->pengembalian_diajukan_at)
                @php($isOldReturn = (string) old('_return_id') === (string) $item->id)
                <tr class="align-top">
                    <td class="font-medium text-ink">{{ $item->user->name ?? 'User Dihapus' }}</td>
                    <td class="whitespace-nowrap text-xs text-muted">{{ $item->tgl_pinjam?->format('d M Y') }}</td>
                    <td class="whitespace-nowrap text-xs text-muted">{{ $item->tgl_kembali_plan?->format('d M Y') }}</td>
                    <td>
                        <ul class="space-y-1 text-xs">
                            @foreach($item->detailPinjam as $detail)
                                <li class="flex items-center gap-1.5">
                                    <span class="font-medium text-ink">{{ $detail->alat->nama_alat ?? 'Alat dihapus' }}</span>
                                    <span class="rounded bg-slate-100 px-1.5 py-0.5 text-muted">{{ $detail->jumlah }} unit</span>
                                </li>
                            @endforeach
                        </ul>
                    </td>
                    <td>@include('components.status-badge', ['status' => $item->display_status])</td>
                    <td>
                        <details name="return-details" class="min-w-44" @if((string) old('_return_id') === (string) $item->id) open @endif>
                            <summary class="inline-flex w-full cursor-pointer list-none items-center justify-center rounded-lg border border-line bg-white px-3 py-1.5 text-xs font-semibold text-ink shadow-2xs transition hover:bg-slate-50">
                                <span class="detail-open-label">Lihat Detail</span>
                                <span class="detail-close-label">Tutup Detail</span>
                            </summary>
                            <div class="mt-2.5 min-w-64 rounded-xl border border-line bg-canvas p-3.5 text-left shadow-xs">
                                <p class="text-xs font-semibold text-ink">{{ $item->user->name ?? 'User dihapus' }}</p>
                                <ul class="mt-1 space-y-1 text-xs text-muted">
                                    @foreach($item->detailPinjam as $detail)
                                        <li>{{ $detail->alat->nama_alat ?? 'Alat dihapus' }} &middot; {{ $detail->jumlah }} unit</li>
                                    @endforeach
                                </ul>

                                @if($returnRequested)
                                    <form action="{{ route('petugas.pengembalian.proses', $item->id) }}" method="POST" class="mt-3 space-y-3 border-t border-line pt-3"
                                        data-confirm="true"
                                        data-confirm-title="Terima pengembalian alat ini?"
                                        data-confirm-message="Peminjam: {{ $item->user->name ?? 'User dihapus' }}. Alat: {{ $item->detailPinjam->map(fn ($detail) => ($detail->alat->nama_alat ?? 'Alat dihapus') . ' (' . $detail->jumlah . ' unit)')->join(', ') }}."
                                        data-confirm-accept="Terima Pengembalian">
                                        @csrf
                                        <input type="hidden" name="_return_id" value="{{ $item->id }}">

                                        <div>
                                            <label for="kondisi_kembali_{{ $item->id }}" class="block text-xs font-semibold text-ink">Kondisi Kembali</label>
                                            <select id="kondisi_kembali_{{ $item->id }}" name="kondisi_kembali" data-confirm-detail="Kondisi Kembali" required
                                                class="iv-select mt-1">
                                                @foreach(['Baik', 'Rusak Ringan', 'Rusak Berat'] as $condition)
                                                    <option value="{{ $condition }}" {{ old('kondisi_kembali', $isOldReturn ? 'Baik' : null) === $condition ? 'selected' : '' }}>
                                                        {{ $condition }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @if($isOldReturn)
                                                @include('components.field-error', ['field' => 'kondisi_kembali'])
                                            @endif
                                        </div>

                                        <div>
                                            <label for="denda_{{ $item->id }}" class="block text-xs font-semibold text-ink">Denda</label>
                                            <div class="mt-1 flex items-center rounded-lg border border-line bg-white px-2.5 focus-within:border-brand-600 focus-within:ring-3 focus-within:ring-brand-600/15">
                                                <span class="text-xs font-medium text-muted">Rp</span>
                                                <input id="denda_{{ $item->id }}" type="number" name="denda" data-confirm-detail="Denda" data-confirm-format="rupiah" min="0" step="1" inputmode="numeric" value="{{ old('denda', 0) }}"
                                                    class="w-full border-0 bg-transparent px-2 py-1.5 text-sm text-ink focus:outline-none focus:ring-0">
                                            </div>
                                            @if($isOldReturn)
                                                @include('components.field-error', ['field' => 'denda'])
                                            @endif
                                        </div>

                                        <x-ui.button type="submit" variant="primary" size="sm" class="w-full">
                                            Terima Pengembalian
                                        </x-ui.button>
                                    </form>
                                @else
                                    <p class="mt-3 border-t border-line pt-2.5 text-xs text-muted">
                                        Belum ada pengajuan pengembalian dari peminjam. Stok belum dipulihkan.
                                    </p>
                                @endif
                            </div>
                        </details>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="!p-0">
                        @include('components.empty-state', [
                            'title' => 'Tidak ada peminjaman aktif',
                            'message' => 'Tidak ada alat yang sedang dipinjam saat ini.',
                        ])
                    </td>
                </tr>
            @endforelse
        </tbody>
    </x-ui.table>
@endsection
