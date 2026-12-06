@extends('layouts.app')

@section('title', 'Tambah Kategori — InVenta')
@section('header-title', 'Tambah Kategori Alat')

@section('content')
    <div class="mx-auto max-w-xl">
        <x-ui.page-header
            eyebrow="Master Data"
            title="Tambah Kategori Alat"
            subtitle="Buat kategori baru untuk pengelompokan peralatan."
            :back-url="route('admin.kategori.index')"
            back-label="Kembali ke daftar kategori" />

        <x-ui.card>
            <form action="{{ route('admin.kategori.store') }}" method="POST" class="space-y-5">
                @csrf

                <x-ui.form-field label="Nama Kategori" for="nama_kategori" name="nama_kategori" :required="true">
                    <x-ui.input id="nama_kategori" type="text" name="nama_kategori" value="{{ old('nama_kategori') }}" maxlength="255" placeholder="Contoh: Alat Ukur Elektronik" required />
                </x-ui.form-field>

                <div class="flex flex-col-reverse gap-2 border-t border-line pt-5 sm:flex-row sm:justify-end">
                    <x-ui.button :href="route('admin.kategori.index')" variant="outline" size="md">Batal</x-ui.button>
                    <x-ui.button type="submit" variant="primary" size="md">Simpan Kategori</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </div>
@endsection
