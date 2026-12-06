@extends('layouts.app')

@section('title', 'Edit Alat — InVenta')
@section('header-title', 'Edit Data Alat')

@section('content')
    <div class="mx-auto max-w-2xl">
        <x-ui.page-header
            eyebrow="Master Data"
            title="Edit Data Alat"
            subtitle="Perbarui informasi stok, kondisi, atau gambar untuk {{ $alat->nama_alat }}."
            :back-url="route('admin.alat.index')"
            back-label="Kembali ke daftar alat" />

        <x-ui.card>
            <form action="{{ route('admin.alat.update', $alat->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PUT')

                <x-ui.form-field label="Nama Alat" for="nama_alat" name="nama_alat" :required="true">
                    <x-ui.input id="nama_alat" type="text" name="nama_alat" value="{{ old('nama_alat', $alat->nama_alat) }}" required />
                </x-ui.form-field>

                <x-ui.form-field label="Kategori" for="kategori_id" name="kategori_id" :required="true">
                    <x-ui.select id="kategori_id" name="kategori_id" required>
                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->id }}" {{ old('kategori_id', $alat->kategori_id) == $kategori->id ? 'selected' : '' }}>
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </x-ui.select>
                </x-ui.form-field>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <x-ui.form-field label="Stok" for="stok" name="stok" :required="true">
                        <x-ui.input id="stok" type="number" name="stok" value="{{ old('stok', $alat->stok) }}" min="0" required />
                    </x-ui.form-field>

                    <x-ui.form-field label="Status Kondisi" for="status_kondisi" name="status_kondisi" :required="true">
                        <x-ui.input id="status_kondisi" type="text" name="status_kondisi" value="{{ old('status_kondisi', $alat->status_kondisi) }}" required />
                    </x-ui.form-field>
                </div>

                <x-ui.form-field label="Deskripsi" for="deskripsi" name="deskripsi">
                    <x-ui.textarea id="deskripsi" name="deskripsi" rows="3">{{ old('deskripsi', $alat->deskripsi) }}</x-ui.textarea>
                </x-ui.form-field>

                <x-ui.form-field label="Gambar Alat" for="gambar" name="gambar" hint="Biarkan kosong jika tidak ingin mengubah gambar saat ini.">
                    <div class="mb-2 flex items-center gap-3">
                        <img src="{{ $alat->image_url }}" data-crop-preview="gambar" alt="Preview {{ $alat->nama_alat }}"
                            class="h-16 w-16 rounded-xl border border-line bg-slate-50 object-cover"
                            onerror="this.onerror=null;this.src='{{ asset('images/no-image.svg') }}';">
                        <span class="text-xs text-muted">Pratinjau gambar saat ini</span>
                    </div>
                    <input id="gambar" type="file" name="gambar" accept="image/jpeg,image/jpg,image/png,image/webp" data-crop-input="gambar"
                        class="block w-full rounded-lg border border-dashed border-line bg-canvas p-2.5 text-sm text-muted file:mr-4 file:rounded-lg file:border-0 file:bg-brand-50 file:px-3.5 file:py-1.5 file:text-xs file:font-semibold file:text-brand-700 hover:file:bg-brand-100">
                </x-ui.form-field>

                <div class="flex flex-col-reverse gap-2 border-t border-line pt-5 sm:flex-row sm:justify-end">
                    <x-ui.button :href="route('admin.alat.index')" variant="outline" size="md">Batal</x-ui.button>
                    <x-ui.button type="submit" variant="primary" size="md">Perbarui Alat</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </div>
@endsection
