@extends('layouts.guest')

@section('title', '403 Akses Ditolak — InVenta')

@php
    $message = isset($exception) && $exception->getMessage()
        ? $exception->getMessage()
        : 'Anda tidak memiliki izin untuk mengakses halaman atau melakukan tindakan ini.';

    $isAuthenticated = auth()->check();
    $user = auth()->user();
    $isActive = $isAuthenticated && ($user->is_active ?? true);

    $safeDashboardUrl = match ($isActive ? ($user->role ?? null) : null) {
        'admin' => route('admin.dashboard'),
        'petugas' => route('petugas.peminjaman.index'),
        'peminjam' => route('peminjam.dashboard'),
        default => url('/'),
    };
@endphp

@section('content')
    <div class="text-center">
        <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-2xl border border-red-200 bg-red-50 text-danger">
            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
            </svg>
        </div>

        <span class="inline-flex items-center rounded-full bg-red-50 px-2.5 py-0.5 text-xs font-semibold text-danger ring-1 ring-inset ring-red-600/20">
            Error 403
        </span>

        <h1 class="mt-3 text-xl font-semibold tracking-tight text-ink">Akses Ditolak</h1>
        <p class="mt-2 text-sm leading-relaxed text-muted">{{ $message }}</p>

        <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-center">
            @if($isActive)
                <x-ui.button :href="url('/')" variant="outline" size="md">
                    Beranda
                </x-ui.button>
                <x-ui.button :href="$safeDashboardUrl" variant="primary" size="md">
                    Kembali ke Dashboard
                </x-ui.button>
            @else
                <x-ui.button :href="url('/')" variant="outline" size="md">
                    Beranda
                </x-ui.button>
                @if(Route::has('login'))
                    <x-ui.button :href="route('login')" variant="primary" size="md">
                        Masuk ke Akun
                    </x-ui.button>
                @endif
            @endif
        </div>
    </div>
@endsection
