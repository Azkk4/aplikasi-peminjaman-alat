@extends('layouts.app')

@section('title', 'Profil Saya — InVenta')
@section('header-title', 'Profil Saya')

@section('content')
    <div class="mx-auto max-w-2xl">
        <x-ui.page-header
            :eyebrow="'Akun ' . (auth()->user()->isSuperAdmin() ? 'Super Admin' : ucfirst(auth()->user()->role))"
            title="Profil Saya"
            subtitle="Perbarui informasi pribadi, foto profil, dan detail kontak akun Anda." />

        <x-ui.card>
            <form
                action="{{ route(auth()->user()->role . '.profil.update') }}"
                method="POST"
                enctype="multipart/form-data"
                class="space-y-5">
                @csrf
                @method('PUT')

                <div class="flex flex-col gap-4 rounded-xl border border-line bg-canvas/60 p-4 sm:flex-row sm:items-center">
                    <img src="{{ auth()->user()->profile_photo_url }}" data-crop-preview="foto_profile"
                        alt="Foto profil {{ auth()->user()->name }}"
                        class="h-20 w-20 shrink-0 rounded-full border border-line object-cover ring-2 ring-brand-100">
                    <div class="min-w-0 flex-1 space-y-1.5">
                        <label for="foto_profile" class="block text-sm font-medium text-ink">Foto Profil</label>
                        <input id="foto_profile" name="foto_profile" type="file" accept="image/jpeg,image/png,image/webp"
                            data-crop-input="foto_profile" data-crop-aspect="square"
                            class="block w-full text-xs text-muted file:mr-3 file:rounded-lg file:border-0 file:bg-brand-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-brand-700 hover:file:bg-brand-100">
                        <p class="text-xs text-muted">Format JPEG, PNG, atau WebP maksimal 2 MB.</p>
                        @include('components.field-error', ['field' => 'foto_profile'])
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <x-ui.form-field label="Nama" for="name" name="name" :required="true">
                        <x-ui.input id="name" name="name" type="text" value="{{ old('name', auth()->user()->name) }}" required />
                    </x-ui.form-field>

                    <x-ui.form-field label="Email" for="email" name="email" :required="true">
                        <x-ui.input id="email" name="email" type="email" value="{{ old('email', auth()->user()->email) }}" required />
                    </x-ui.form-field>
                </div>

                <x-ui.form-field label="Nomor HP" for="no_hp" name="no_hp" hint="Opsional — 11 sampai 13 digit angka.">
                    <x-ui.input id="no_hp" name="no_hp" type="text" inputmode="numeric" value="{{ old('no_hp', auth()->user()->no_hp) }}" />
                </x-ui.form-field>

                <x-ui.form-field label="Alamat" for="alamat" name="alamat">
                    <x-ui.textarea id="alamat" name="alamat" rows="3" maxlength="1000">{{ old('alamat', auth()->user()->alamat) }}</x-ui.textarea>
                </x-ui.form-field>

                <div class="flex justify-end border-t border-line pt-5">
                    <x-ui.button type="submit" variant="primary" size="md">
                        Simpan Perubahan
                    </x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </div>
@endsection
