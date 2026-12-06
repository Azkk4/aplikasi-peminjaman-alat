@extends('layouts.app')

@section('title', (request('from') === 'riwayat' ? 'Detail Riwayat Peminjaman' : 'Detail Peminjaman') . ' — InVenta')
@section('header-title', request('from') === 'riwayat' ? 'Riwayat Peminjaman' : 'Detail Peminjaman')

@section('content')
    <x-ui.page-header
        eyebrow="Informasi Transaksi"
        :title="'Pengajuan #' . $peminjaman->id"
        :subtitle="'Dibuat ' . ($peminjaman->tgl_pinjam?->format('d M Y, H:i') ?? '-')"
        :back-url="request('from') === 'riwayat' ? route('peminjam.riwayat') : route('peminjam.peminjaman.index')"
        :back-label="request('from') === 'riwayat' ? 'Kembali ke riwayat' : 'Kembali ke peminjaman saya'">
        <x-slot:actions>
            @include('components.status-badge', ['status' => $peminjaman->display_status])
        </x-slot:actions>
    </x-ui.page-header>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <x-ui.card as="section" class="lg:col-span-2">
            <h2 class="mb-4 text-base font-semibold text-ink">Alat yang dipinjam</h2>
            <div class="divide-y divide-slate-100">
                @foreach($peminjaman->detailPinjam as $detail)
                    <div class="flex items-center justify-between gap-4 py-3.5 first:pt-0 last:pb-0">
                        <div class="min-w-0">
                            <p class="font-medium text-ink">{{ $detail->alat->nama_alat ?? 'Alat dihapus' }}</p>
                            <p class="mt-0.5 text-xs text-muted">{{ $detail->alat->kategori->nama_kategori ?? 'Tanpa kategori' }}</p>
                        </div>
                        <span class="shrink-0 rounded-md bg-slate-100 px-2.5 py-1 text-xs font-semibold text-ink">
                            {{ $detail->jumlah }} unit
                        </span>
                    </div>
                @endforeach
            </div>
        </x-ui.card>

        <x-ui.card as="section">
            <h2 class="mb-4 text-base font-semibold text-ink">Jadwal &amp; Pengembalian</h2>
            <dl class="space-y-3.5 text-sm">
                <div class="flex items-center justify-between gap-2">
                    <dt class="text-muted">Tanggal pinjam</dt>
                    <dd class="font-semibold text-ink">{{ $peminjaman->tgl_pinjam?->format('d M Y') }}</dd>
                </div>
                <div class="flex items-center justify-between gap-2">
                    <dt class="text-muted">Rencana kembali</dt>
                    <dd class="font-semibold text-ink">{{ $peminjaman->tgl_kembali_plan?->format('d M Y') }}</dd>
                </div>
            </dl>

            @if($peminjaman->pengembalian)
                <div class="mt-5 space-y-2 border-t border-line pt-4">
                    <h3 class="text-sm font-semibold text-ink">Pengembalian</h3>
                    <p class="text-xs text-muted">Dikembalikan {{ $peminjaman->pengembalian->tgl_kembali?->format('d M Y, H:i') }}</p>
                    <p class="text-xs text-muted">Kondisi: <strong class="font-semibold text-ink">{{ $peminjaman->pengembalian->kondisi_kembali }}</strong></p>
                    <p class="text-xs text-muted">Denda: <strong class="font-semibold text-ink">Rp {{ number_format($peminjaman->pengembalian->denda, 0, ',', '.') }}</strong></p>
                </div>
            @elseif($peminjaman->pengembalian_diajukan_at)
                <div class="mt-5 rounded-xl border border-amber-200 bg-amber-50/70 p-3.5" role="status">
                    <p class="text-xs font-semibold text-amber-800">Menunggu Pengembalian</p>
                    <p class="mt-1 text-xs text-amber-900/80">Petugas akan memeriksa kondisi alat dan menentukan denda jika diperlukan.</p>
                </div>
            @elseif(in_array($peminjaman->status, ['dipinjam', 'telat'], true))
                <form action="{{ route('peminjam.peminjaman.return', $peminjaman) }}" method="POST"
                    class="mt-5 border-t border-line pt-4"
                    data-confirm="true"
                    data-confirm-title="Ajukan pengembalian?"
                    data-confirm-message="Peminjaman akan dikirim kepada petugas untuk diperiksa. Stok belum dikembalikan sampai petugas menerima pengajuan ini."
                    data-confirm-accept="Kembalikan">
                    @csrf
                    <x-ui.button type="submit" variant="primary" size="md" class="w-full">
                        Kembalikan
                    </x-ui.button>
                </form>
            @endif
        </x-ui.card>
    </div>
@endsection
