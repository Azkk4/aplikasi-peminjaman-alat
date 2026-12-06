@extends('layouts.app')

@section('title', 'Tambah User — InVenta')
@section('header-title', 'Tambah Pengguna Baru')

@section('content')
    <div class="mx-auto max-w-2xl">
        <x-ui.page-header
            eyebrow="Master Data"
            title="Tambah Pengguna Baru"
            subtitle="Buat akun pengguna baru dengan role dan informasi kontak yang sesuai."
            :back-url="route('admin.user.index')"
            back-label="Kembali ke daftar pengguna" />

        <x-ui.card>
            <form action="{{ route('admin.user.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <x-ui.form-field label="Nama Lengkap" for="name" name="name" :required="true">
                        <x-ui.input id="name" type="text" name="name" value="{{ old('name') }}" required />
                    </x-ui.form-field>

                    <x-ui.form-field label="Email" for="email" name="email" :required="true">
                        <x-ui.input id="email" type="email" name="email" value="{{ old('email') }}" required />
                    </x-ui.form-field>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <x-ui.form-field label="Password" for="password" name="password" :required="true" hint="Minimal 8 karakter dengan huruf dan angka.">
                        <x-ui.input id="password" type="password" name="password" required />
                    </x-ui.form-field>

                    <x-ui.form-field label="Role / Hak Akses" for="role" name="role" :required="true">
                        <x-ui.select id="role" name="role" required>
                            <option value="peminjam" {{ old('role') === 'peminjam' ? 'selected' : '' }}>Peminjam</option>
                            <option value="petugas" {{ old('role') === 'petugas' ? 'selected' : '' }}>Petugas</option>
                            @if(auth()->user()->isSuperAdmin())
                                <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                            @endif
                        </x-ui.select>
                    </x-ui.form-field>
                </div>

                <x-ui.form-field label="No. HP (Opsional)" for="no_hp" name="no_hp" hint="Gunakan 11 sampai 13 digit angka.">
                    <x-ui.input id="no_hp" type="text" name="no_hp" inputmode="numeric" value="{{ old('no_hp') }}" />
                </x-ui.form-field>

                <x-ui.form-field label="Alamat" for="alamat" name="alamat">
                    <x-ui.textarea id="alamat" name="alamat" maxlength="1000" rows="3">{{ old('alamat') }}</x-ui.textarea>
                </x-ui.form-field>

                <x-ui.form-field label="Foto Profil" for="foto_profile" name="foto_profile" hint="Opsional — format JPEG, PNG, atau WebP maksimal 2 MB.">
                    <input id="foto_profile" type="file" name="foto_profile" accept="image/jpeg,image/jpg,image/png,image/webp" data-crop-input="foto_profile" data-crop-aspect="square"
                        class="block w-full rounded-lg border border-dashed border-line bg-canvas p-2.5 text-sm text-muted file:mr-4 file:rounded-lg file:border-0 file:bg-brand-50 file:px-3.5 file:py-1.5 file:text-xs file:font-semibold file:text-brand-700 hover:file:bg-brand-100">
                    <img data-crop-preview="foto_profile" alt="Pratinjau foto profil" class="mt-3 hidden h-20 w-20 rounded-full border border-line object-cover">
                </x-ui.form-field>

                <div class="flex flex-col-reverse gap-2 border-t border-line pt-5 sm:flex-row sm:justify-end">
                    <x-ui.button :href="route('admin.user.index')" variant="outline" size="md">Batal</x-ui.button>
                    <x-ui.button type="submit" variant="primary" size="md">Simpan User</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </div>
@endsection
