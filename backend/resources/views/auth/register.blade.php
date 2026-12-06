@extends('layouts.guest')

@section('title', 'Daftar Akun — InVenta')

@section('content')
    <div class="mb-6">
        <h1 class="text-xl font-semibold tracking-tight text-ink">Buat Akun Peminjam</h1>
        <p class="mt-1 text-sm text-muted">Daftarkan diri Anda untuk mulai mengajukan peminjaman alat.</p>
    </div>

    @if(session('error'))
        <x-ui.alert type="danger" class="mb-5">
            {{ session('error') }}
        </x-ui.alert>
    @endif

    @if($errors->any())
        <x-ui.alert type="danger" class="mb-5">
            Terdapat kesalahan. Silakan periksa kembali data yang dimasukkan.
        </x-ui.alert>
    @endif

    <form action="{{ route('register.store') }}" method="POST" class="space-y-4">
        @csrf

        <x-ui.form-field label="Nama Lengkap" for="name" name="name" :required="true">
            <x-ui.input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap" autocomplete="name" maxlength="255" required />
        </x-ui.form-field>

        <x-ui.form-field label="Email" for="email" name="email" :required="true">
            <x-ui.input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email" autocomplete="email" maxlength="255" required />
        </x-ui.form-field>

        <x-ui.form-field label="Password" for="password" name="password" :required="true" hint="Gunakan minimal 8 karakter.">
            <div class="relative">
                <x-ui.input id="password" type="password" name="password" placeholder="Minimal 8 karakter" autocomplete="new-password" minlength="8" class="pr-10" required />
                <button type="button" data-password-toggle="password" aria-label="Tampilkan atau sembunyikan password" aria-pressed="false"
                    class="absolute inset-y-0 right-0 flex items-center px-3 text-muted transition hover:text-ink">
                    <svg data-eye-open class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    </svg>
                    <svg data-eye-closed class="hidden h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                    </svg>
                </button>
            </div>
        </x-ui.form-field>

        <x-ui.form-field label="Konfirmasi Password" for="password_confirmation" :required="true">
            <div class="relative">
                <x-ui.input id="password_confirmation" type="password" name="password_confirmation" placeholder="Ulangi password" autocomplete="new-password" minlength="8" class="pr-10" required />
                <button type="button" data-password-toggle="password_confirmation" aria-label="Tampilkan atau sembunyikan konfirmasi password" aria-pressed="false"
                    class="absolute inset-y-0 right-0 flex items-center px-3 text-muted transition hover:text-ink">
                    <svg data-eye-open class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    </svg>
                    <svg data-eye-closed class="hidden h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                    </svg>
                </button>
            </div>
        </x-ui.form-field>

        <div class="pt-1">
            <x-ui.button type="submit" variant="primary" size="lg" class="w-full">
                Daftar
            </x-ui.button>
        </div>
    </form>

    <div class="mt-6 border-t border-line pt-5 text-center text-sm text-muted">
        Sudah memiliki akun?
        <a href="{{ route('login') }}" class="font-semibold text-brand-600 transition hover:text-brand-700">
            Masuk di sini
        </a>
    </div>
@endsection
