@extends('layouts.app')

@section('title', 'Edit Kategori — InVenta')
@section('header-title', 'Edit Kategori Alat')

@section('content')
    <div class="mx-auto max-w-xl">
        <x-ui.page-header
            eyebrow="Master Data"
            title="Edit Kategori Alat"
            subtitle="Perbarui nama kategori yang dipilih."
            :back-url="route('admin.kategori.index')"
            back-label="Kembali ke daftar kategori" />

        <x-ui.card>
            <form action="{{ route('admin.kategori.update', $kategori->id) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <x-ui.form-field label="Nama Kategori" for="nama_kategori" name="nama_kategori" :required="true">
                    <x-ui.input id="nama_kategori" type="text" name="nama_kategori" value="{{ old('nama_kategori', $kategori->nama_kategori) }}" maxlength="255" required />
                </x-ui.form-field>

                <div class="flex flex-col-reverse gap-2 border-t border-line pt-5 sm:flex-row sm:justify-end">
                    <x-ui.button :href="route('admin.kategori.index')" variant="outline" size="md">Batal</x-ui.button>
                    <x-ui.button type="submit" variant="primary" size="md">Perbarui Kategori</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </div>
@endsection
