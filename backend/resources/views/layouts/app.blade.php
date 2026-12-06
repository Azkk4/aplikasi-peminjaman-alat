<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'InVenta — Manajemen Inventaris')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>

@php
    $user = auth()->user();
    $roleLabel = $user->isSuperAdmin() ? 'Super Admin' : ucfirst($user->role);
    $panelLabel = match ($user->role) {
        'admin' => 'Panel Admin',
        'petugas' => 'Panel Petugas',
        default => 'Portal Peminjam',
    };
    $homeRoute = match ($user->role) {
        'admin' => route('admin.dashboard'),
        'petugas' => route('petugas.peminjaman.index'),
        default => route('peminjam.dashboard'),
    };
@endphp

<body class="min-h-screen overflow-x-hidden bg-canvas font-sans text-ink antialiased @yield('body-class')">

    <div id="app-shell" class="min-h-screen">

        <!-- SIDEBAR (DESKTOP) -->
        <aside class="fixed inset-y-0 left-0 z-30 hidden h-screen w-64 flex-col border-r border-line bg-surface print-hidden md:flex">
            <div class="flex h-16 shrink-0 items-center justify-between border-b border-line px-5">
                <a href="{{ $homeRoute }}" class="flex items-center gap-2.5">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-brand-600 text-sm font-bold text-white shadow-xs">
                        IV
                    </span>
                    <div class="leading-tight">
                        <span class="block text-sm font-bold tracking-tight text-ink">InVenta</span>
                        <span class="block text-[11px] font-medium text-muted">{{ $panelLabel }}</span>
                    </div>
                </a>
            </div>

            <nav class="flex-1 overflow-y-auto overscroll-contain px-3 py-4" aria-label="Navigasi utama">
                @include('layouts.partials.nav-items')
            </nav>

            <div class="border-t border-line p-3">
                <a href="{{ route($user->role . '.profil') }}" class="flex items-center gap-3 rounded-xl p-2 transition hover:bg-slate-50">
                    <img src="{{ $user->profile_photo_url }}" alt="Foto profil {{ $user->name }}" class="h-9 w-9 shrink-0 rounded-full border border-line object-cover">
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-semibold text-ink">{{ $user->name }}</p>
                        <p class="truncate text-xs text-muted">{{ $roleLabel }}</p>
                    </div>
                    <svg class="h-4 w-4 shrink-0 text-slate-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M8.22 5.22a.75.75 0 0 1 1.06 0l4.25 4.25a.75.75 0 0 1 0 1.06l-4.25 4.25a.75.75 0 0 1-1.06-1.06L11.94 10 8.22 6.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                    </svg>
                </a>
            </div>
        </aside>

        <!-- MAIN CONTENT CONTAINER -->
        <div id="app-content" class="min-h-screen min-w-0 md:ml-64">

            <!-- TOPBAR -->
            <header class="fixed inset-x-0 top-0 z-30 flex h-16 items-center justify-between border-b border-line bg-surface/95 px-4 backdrop-blur-xs print-hidden sm:px-6 md:left-64">
                <div class="flex min-w-0 items-center gap-3">
                    <button type="button" id="mobile-menu-toggle" aria-controls="mobile-menu" aria-expanded="false" aria-label="Buka menu"
                        class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-line bg-white text-ink transition hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-600 md:hidden">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>

                    <div class="min-w-0">
                        <div class="hidden items-center gap-1.5 text-xs text-muted sm:flex">
                            <span>InVenta</span>
                            <span aria-hidden="true">/</span>
                            <span>{{ $roleLabel }}</span>
                        </div>
                        <div class="truncate text-sm font-semibold text-ink sm:text-base">
                            @yield('header-title', 'Dashboard')
                        </div>
                    </div>
                </div>

                <div class="ml-3 flex shrink-0 items-center gap-2 sm:gap-3">
                    <a href="{{ route($user->role . '.profil') }}"
                       class="inline-flex items-center gap-2 rounded-lg border border-line bg-white px-2.5 py-1.5 text-xs font-medium text-ink transition hover:border-slate-300 hover:bg-slate-50 sm:px-3 sm:text-sm">
                        <img src="{{ $user->profile_photo_url }}" alt="" class="hidden h-5 w-5 rounded-full object-cover sm:block">
                        <span>Profil</span>
                    </a>

                    <form action="{{ route('logout') }}" method="POST" data-confirm="true" data-confirm-title="Keluar dari aplikasi?" data-confirm-message="Apakah Anda yakin ingin keluar dari sesi saat ini?" data-confirm-accept="Logout">
                        @csrf
                        <x-ui.button type="submit" variant="outline" size="sm" class="text-danger border-red-200 hover:bg-red-50 hover:border-red-300">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                            </svg>
                            <span>Logout</span>
                        </x-ui.button>
                    </form>
                </div>
            </header>

            <div id="app-main-region" class="min-h-screen pt-16">
                <!-- MOBILE DRAWER -->
                <div id="mobile-menu-backdrop" class="fixed inset-0 z-40 hidden bg-slate-900/40 backdrop-blur-xs md:hidden print-hidden" aria-hidden="true"></div>
                <aside id="mobile-menu" class="fixed inset-y-0 left-0 z-50 hidden w-72 max-w-[85vw] border-r border-line bg-surface shadow-xl md:hidden print-hidden" aria-label="Menu navigasi mobile">
                    <div class="flex h-full flex-col">
                    <div class="flex h-16 shrink-0 items-center justify-between border-b border-line px-5">
                        <div class="flex items-center gap-2.5">
                            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-brand-600 text-sm font-bold text-white">IV</span>
                            <div class="leading-tight">
                                <span class="block text-sm font-bold text-ink">InVenta</span>
                                <span class="block text-[11px] font-medium text-muted">{{ $panelLabel }}</span>
                            </div>
                        </div>
                        <button type="button" id="mobile-menu-close" aria-label="Tutup menu"
                            class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-muted transition hover:bg-slate-100 hover:text-ink">
                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z" />
                            </svg>
                        </button>
                    </div>
                    <nav class="flex-1 overflow-y-auto px-3 py-4">
                        @include('layouts.partials.nav-items')
                    </nav>
                    <div class="border-t border-line p-4">
                        <div class="flex items-center gap-3">
                            <img src="{{ $user->profile_photo_url }}" alt="Foto profil {{ $user->name }}" class="h-9 w-9 rounded-full border border-line object-cover">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-ink">{{ $user->name }}</p>
                                <p class="truncate text-xs text-muted">{{ $roleLabel }}</p>
                            </div>
                        </div>
                    </div>
                    </div>
                </aside>

                @if(session('success') || session('error') || session('info') || session('warning'))
                    @php
                        $notifType = session('error') ? 'danger' : (session('warning') ? 'warning' : (session('info') ? 'info' : 'success'));
                        $notifText = session('error') ?? session('warning') ?? session('info') ?? session('success');
                    @endphp
                    <div id="global-notification" class="mx-auto max-w-7xl px-4 pt-4 sm:px-6 lg:px-8 print-hidden" role="status">
                        <x-ui.alert :type="$notifType" class="shadow-xs">
                            <div class="flex items-start justify-between gap-4">
                                <span>{{ $notifText }}</span>
                                <button type="button" data-dismiss-notification class="shrink-0 rounded p-0.5 text-current/70 transition hover:text-current" aria-label="Tutup notifikasi">
                                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z" />
                                    </svg>
                                </button>
                            </div>
                        </x-ui.alert>
                    </div>
                @endif

                <!-- KONTEN UTAMA HALAMAN -->
                <main class="relative mx-auto max-w-7xl flex-1 p-4 sm:p-6 lg:p-8">
                    <div id="page-loading-skeleton" class="pointer-events-none absolute inset-0 z-20 hidden bg-canvas/85 p-4 backdrop-blur-xs sm:p-6 lg:p-8" aria-hidden="true">
                        <div class="animate-pulse space-y-4">
                            <div class="h-7 w-48 rounded-lg bg-slate-200"></div>
                            <div class="iv-card p-5 space-y-3">
                                <div class="h-10 rounded-lg bg-slate-100"></div>
                                <div class="h-10 rounded-lg bg-slate-100"></div>
                                <div class="h-10 rounded-lg bg-slate-100"></div>
                                <div class="h-10 rounded-lg bg-slate-100"></div>
                            </div>
                        </div>
                    </div>
                    @yield('content')
                </main>
            </div>

        </div>
    </div>

    <!-- CONFIRMATION MODAL -->
    <div id="confirmation-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/45 p-4 opacity-0 backdrop-blur-xs transition-opacity duration-200" aria-hidden="true">
        <section class="confirmation-panel w-full max-w-md scale-95 rounded-2xl border border-line bg-surface p-6 shadow-xl transition-transform duration-200" role="dialog" aria-modal="true" aria-labelledby="confirmation-title" aria-describedby="confirmation-message">
            <div class="flex items-start gap-3.5">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-red-50 text-danger ring-1 ring-red-100" aria-hidden="true">
                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495ZM10 5a.75.75 0 0 1 .75.75v3.5a.75.75 0 0 1-1.5 0v-3.5A.75.75 0 0 1 10 5Zm0 9a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="min-w-0 flex-1">
                    <h2 id="confirmation-title" class="text-base font-semibold text-ink">Konfirmasi</h2>
                    <p id="confirmation-message" class="mt-1.5 whitespace-pre-line text-sm leading-relaxed text-muted"></p>
                </div>
            </div>
            <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                <x-ui.button id="confirmation-cancel" type="button" variant="outline" size="md">Batal</x-ui.button>
                <x-ui.button id="confirmation-accept" type="button" variant="danger" size="md">
                    <span data-confirm-label>Konfirmasi</span>
                </x-ui.button>
            </div>
        </section>
    </div>

    <!-- IMAGE CROP MODAL -->
    <div id="image-crop-modal" class="fixed inset-0 z-[60] hidden items-center justify-center bg-slate-950/65 p-4 backdrop-blur-xs" role="dialog" aria-modal="true" aria-labelledby="image-crop-title">
        <section class="w-full max-w-3xl rounded-2xl border border-line bg-surface p-5 shadow-xl sm:p-6">
            <div class="mb-4 flex items-center justify-between gap-4">
                <div>
                    <h2 id="image-crop-title" class="text-base font-semibold text-ink">Potong Gambar</h2>
                    <p class="text-xs text-muted">Sesuaikan area gambar sebelum diunggah.</p>
                </div>
                <x-ui.button id="image-crop-cancel" type="button" variant="outline" size="sm">Batal</x-ui.button>
            </div>
            <div class="max-h-[65vh] overflow-hidden rounded-xl border border-line bg-slate-100">
                <img id="image-crop-source" alt="Pratinjau area crop" class="block max-h-[65vh] max-w-full">
            </div>
            <div class="mt-4 flex justify-end">
                <x-ui.button id="image-crop-apply" type="button" variant="primary" size="md">Gunakan Hasil Crop</x-ui.button>
            </div>
        </section>
    </div>

</body>
</html>
