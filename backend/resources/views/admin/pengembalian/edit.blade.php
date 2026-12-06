@extends('layouts.app')

@section('title', 'Edit Pengembalian — InVenta')
@section('header-title', 'Koreksi Data Pengembalian')

@section('content')
    <div class="mx-auto max-w-xl">
        <x-ui.page-header
            eyebrow="Transaksi"
            title="Koreksi Data Pengembalian"
            subtitle="Perbarui catatan kondisi akhir alat dan nominal denda jika terjadi kekeliruan."
            :back-url="route('admin.pengembalian.index')"
            back-label="Kembali ke daftar pengembalian" />

        <x-ui.card class="space-y-5">
            <div class="rounded-xl border border-line bg-canvas p-4">
                <p class="text-xs font-medium uppercase tracking-wider text-muted">Peminjam</p>
                <p class="mt-0.5 text-sm font-semibold text-ink">{{ $pengembalian->peminjaman->user->name ?? 'User dihapus' }}</p>
                <p class="mt-2 text-xs text-muted">
                    {{ $pengembalian->peminjaman->detailPinjam->map(fn ($detail) => ($detail->alat->nama_alat ?? 'Alat dihapus') . ' (' . $detail->jumlah . ' unit)')->join(', ') }}
                </p>
            </div>

            <form action="{{ route('admin.pengembalian.update', $pengembalian) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <x-ui.form-field label="Kondisi Kembali" for="kondisi_kembali" name="kondisi_kembali" :required="true">
                    <x-ui.select id="kondisi_kembali" name="kondisi_kembali" required>
                        @foreach(['Baik', 'Rusak Ringan', 'Rusak Berat'] as $condition)
                            <option value="{{ $condition }}" {{ old('kondisi_kembali', $pengembalian->kondisi_kembali) === $condition ? 'selected' : '' }}>
                                {{ $condition }}
                            </option>
                        @endforeach
                    </x-ui.select>
                </x-ui.form-field>

                <x-ui.form-field label="Denda (Rupiah)" for="denda" name="denda" :required="true">
                    <div class="flex items-center rounded-lg border border-line bg-white px-3 shadow-2xs transition focus-within:border-brand-600 focus-within:ring-3 focus-within:ring-brand-600/15">
                        <span class="text-sm font-medium text-muted">Rp</span>
                        <input id="denda" type="number" name="denda" min="0" step="1" inputmode="numeric"
                            value="{{ old('denda', $pengembalian->denda) }}" required
                            class="w-full border-0 bg-transparent px-2 py-2 text-sm text-ink focus:outline-none focus:ring-0">
                    </div>
                </x-ui.form-field>

                <div class="flex flex-col-reverse gap-2 border-t border-line pt-5 sm:flex-row sm:justify-end">
                    <x-ui.button :href="route('admin.pengembalian.index')" variant="outline" size="md">Batal</x-ui.button>
                    <x-ui.button type="submit" variant="primary" size="md">Simpan Perubahan</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </div>
@endsection
