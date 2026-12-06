@extends('layouts.app')

@section('title', 'Tambah Peminjaman — InVenta')
@section('header-title', 'Form Tambah Transaksi Peminjaman')

@section('content')
    <div class="mx-auto max-w-2xl">
        <x-ui.page-header
            eyebrow="Transaksi"
            title="Tambah Transaksi Peminjaman"
            subtitle="Buat pengajuan peminjaman baru atas nama peminjam beserta daftar alat."
            :back-url="route('admin.peminjaman.index')"
            back-label="Kembali ke daftar peminjaman" />

        <x-ui.card>
            <form action="{{ route('admin.peminjaman.store') }}" method="POST" class="space-y-5">
                @csrf

                <x-ui.form-field label="Pilih Peminjam (User)" for="user_id" name="user_id" :required="true">
                    <x-ui.select id="user_id" name="user_id" required>
                        <option value="">-- Pilih User --</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }} ({{ $user->email }})
                            </option>
                        @endforeach
                    </x-ui.select>
                </x-ui.form-field>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <x-ui.form-field label="Tanggal Pinjam" for="tgl_pinjam" name="tgl_pinjam" :required="true">
                        <x-ui.input id="tgl_pinjam" type="date" name="tgl_pinjam" value="{{ old('tgl_pinjam', date('Y-m-d')) }}" required />
                    </x-ui.form-field>

                    <x-ui.form-field label="Rencana Tanggal Kembali" for="tgl_kembali_plan" name="tgl_kembali_plan" :required="true">
                        <x-ui.input id="tgl_kembali_plan" type="date" name="tgl_kembali_plan" value="{{ old('tgl_kembali_plan', date('Y-m-d', strtotime('+3 days'))) }}" required />
                    </x-ui.form-field>
                </div>

                <!-- Bagian Daftar Alat yang Dipinjam -->
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <label class="block text-sm font-medium text-ink">
                            Daftar Alat yang Dipinjam <span class="text-danger" aria-hidden="true">*</span>
                        </label>
                        <x-ui.button id="add-alat-row" type="button" variant="outline" size="xs">
                            + Tambah Alat Lain
                        </x-ui.button>
                    </div>

                    <div id="alat-container" class="space-y-2.5">
                        @php
                            $oldAlatIds = old('alat_id', [null]);
                            $oldJumlah = old('jumlah', [1]);
                            $oldAlatIds = is_array($oldAlatIds) && $oldAlatIds !== [] ? $oldAlatIds : [null];
                            $oldJumlah = is_array($oldJumlah) ? $oldJumlah : [];
                        @endphp
                        @foreach($oldAlatIds as $index => $oldAlatId)
                            <div class="alat-row rounded-xl border border-line bg-canvas/70 p-3">
                                <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
                                    <select name="alat_id[]" required class="iv-select flex-1">
                                        <option value="">-- Pilih Alat --</option>
                                        @foreach($alats as $alat)
                                            <option value="{{ $alat->id }}" {{ (string) $oldAlatId === (string) $alat->id ? 'selected' : '' }}>
                                                {{ $alat->nama_alat }} (Stok: {{ $alat->stok }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="flex items-center gap-2">
                                        <input type="number" name="jumlah[]" value="{{ $oldJumlah[$index] ?? '' }}" min="1" placeholder="Jumlah" required class="iv-input w-24">
                                        <x-ui.button type="button" data-remove-alat-row variant="danger-outline" size="sm" icon-only="true" class="iv-tooltip" data-tooltip="Hapus baris" aria-label="Hapus baris alat">
                                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                <path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z" />
                                            </svg>
                                        </x-ui.button>
                                    </div>
                                </div>
                                @include('components.field-error', ['field' => "alat_id.{$index}"])
                                @include('components.field-error', ['field' => "jumlah.{$index}"])
                            </div>
                        @endforeach
                    </div>

                    <p id="alat-repeater-alert" class="hidden text-xs font-medium text-warning" role="alert"></p>
                    @include('components.field-error', ['field' => 'alat_id'])
                    @include('components.field-error', ['field' => 'jumlah'])
                </div>

                <div class="flex flex-col-reverse gap-2 border-t border-line pt-5 sm:flex-row sm:justify-end">
                    <x-ui.button :href="route('admin.peminjaman.index')" variant="outline" size="md">Batal</x-ui.button>
                    <x-ui.button type="submit" variant="primary" size="md">Simpan Peminjaman</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </div>
@endsection
