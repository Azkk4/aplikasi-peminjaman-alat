@extends('layouts.app')

@section('title', 'Ajukan Peminjaman — InVenta')
@section('header-title', 'Ajukan Peminjaman')

@section('content')
    <div class="mx-auto max-w-2xl">
        <x-ui.page-header
            eyebrow="Katalog Alat"
            title="Buat Pengajuan Baru"
            subtitle="Pilih alat dan tentukan tanggal rencana pengembalian."
            :back-url="route('peminjam.katalog.index')"
            back-label="Kembali ke katalog" />

        <x-ui.card>
            <form action="{{ route('peminjam.peminjaman.store') }}" method="POST" class="space-y-5">
                @csrf

                <x-ui.form-field label="Alat yang dipinjam" for="alat_id" name="alat_id" :required="true">
                    <x-ui.select id="alat_id" name="alat_id" required>
                        <option value="">Pilih alat</option>
                        @foreach($alats as $alat)
                            <option value="{{ $alat->id }}" {{ old('alat_id', $selectedAlat?->id) == $alat->id ? 'selected' : '' }}>
                                {{ $alat->nama_alat }} ({{ $alat->stok }} tersedia)
                            </option>
                        @endforeach
                    </x-ui.select>
                </x-ui.form-field>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <x-ui.form-field label="Jumlah" for="jumlah" name="jumlah" :required="true">
                        <x-ui.input id="jumlah" name="jumlah" type="number" min="1" value="{{ old('jumlah', 1) }}" required />
                    </x-ui.form-field>

                    <x-ui.form-field label="Rencana tanggal kembali" for="tgl_kembali_plan" name="tgl_kembali_plan" :required="true">
                        <x-ui.input id="tgl_kembali_plan" name="tgl_kembali_plan" type="date" min="{{ now()->format('Y-m-d') }}" value="{{ old('tgl_kembali_plan') }}" required />
                    </x-ui.form-field>
                </div>

                <div class="flex flex-col-reverse gap-2 border-t border-line pt-5 sm:flex-row sm:justify-end">
                    <x-ui.button :href="route('peminjam.katalog.index')" variant="outline" size="md">Batal</x-ui.button>
                    <x-ui.button type="submit" variant="primary" size="md">Kirim Pengajuan</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </div>
@endsection
