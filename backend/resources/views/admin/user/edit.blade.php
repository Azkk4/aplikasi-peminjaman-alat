@extends('layouts.app')

@section('title', 'Edit User — InVenta')
@section('header-title', 'Edit Data Pengguna')

@section('content')
    <div class="mx-auto max-w-2xl">
        <x-ui.page-header
            eyebrow="Master Data"
            title="Edit Data Pengguna"
            subtitle="Perbarui informasi akun dan hak akses untuk {{ $user->name }}."
            :back-url="route('admin.user.index')"
            back-label="Kembali ke daftar pengguna" />

        <x-ui.card>
            <form action="{{ route('admin.user.update', $user->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <x-ui.form-field label="Nama Lengkap" for="name" name="name" :required="true">
                        <x-ui.input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required />
                    </x-ui.form-field>

                    <x-ui.form-field label="Email" for="email" name="email" :required="true">
                        <x-ui.input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required />
                    </x-ui.form-field>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <x-ui.form-field label="Password Baru" for="password" name="password" hint="Kosongkan jika tidak ingin mengubah password.">
                        <x-ui.input id="password" type="password" name="password" />
                    </x-ui.form-field>

                    <x-ui.form-field label="Role / Hak Akses" for="role" name="role" :required="true">
                        <x-ui.select id="role" name="role" required>
                            <option value="peminjam" {{ old('role', $user->role) == 'peminjam' ? 'selected' : '' }}>Peminjam</option>
                            <option value="petugas" {{ old('role', $user->role) == 'petugas' ? 'selected' : '' }}>Petugas</option>
                            @if(auth()->user()->isSuperAdmin())
                                <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                            @endif
                        </x-ui.select>
                    </x-ui.form-field>
                </div>

                <x-ui.form-field label="No. HP" for="no_hp" name="no_hp" hint="Gunakan 11 sampai 13 digit angka.">
                    <x-ui.input id="no_hp" type="text" name="no_hp" inputmode="numeric" value="{{ old('no_hp', $user->no_hp) }}" />
                </x-ui.form-field>

                <x-ui.form-field label="Alamat" for="alamat" name="alamat">
                    <x-ui.textarea id="alamat" name="alamat" maxlength="1000" rows="3">{{ old('alamat', $user->alamat) }}</x-ui.textarea>
                </x-ui.form-field>

                <x-ui.form-field label="Foto Profil" for="foto_profile" name="foto_profile" hint="Kosongkan jika tidak ingin mengganti foto saat ini.">
                    <div class="mb-2 flex items-center gap-3">
                        <img src="{{ $user->profile_photo_url }}" data-crop-preview="foto_profile" alt="Foto profil {{ $user->name }}"
                            class="h-14 w-14 rounded-full border border-line object-cover">
                        <span class="text-xs text-muted">Foto profil saat ini</span>
                    </div>
                    <input id="foto_profile" type="file" name="foto_profile" accept="image/jpeg,image/jpg,image/png,image/webp" data-crop-input="foto_profile" data-crop-aspect="square"
                        class="block w-full rounded-lg border border-dashed border-line bg-canvas p-2.5 text-sm text-muted file:mr-4 file:rounded-lg file:border-0 file:bg-brand-50 file:px-3.5 file:py-1.5 file:text-xs file:font-semibold file:text-brand-700 hover:file:bg-brand-100">
                </x-ui.form-field>

                <div class="flex flex-col-reverse gap-2 border-t border-line pt-5 sm:flex-row sm:justify-end">
                    <x-ui.button :href="route('admin.user.index')" variant="outline" size="md">Batal</x-ui.button>
                    <x-ui.button type="submit" variant="primary" size="md">Perbarui User</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </div>
@endsection
