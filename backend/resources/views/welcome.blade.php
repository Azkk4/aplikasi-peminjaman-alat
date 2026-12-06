<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>InVenta — Manajemen Inventaris &amp; Peminjaman Alat</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-canvas font-sans text-ink antialiased">
    <header class="border-b border-line bg-surface/90 backdrop-blur-xs">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4 sm:px-6">
            <a href="{{ url('/') }}" class="flex items-center gap-2.5">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-600 text-sm font-bold text-white shadow-xs">IV</span>
                <div class="leading-tight">
                    <span class="block text-sm font-bold tracking-tight text-ink">InVenta</span>
                    <span class="block text-[11px] font-medium text-muted">Inventory &amp; Borrowing</span>
                </div>
            </a>

            @if (Route::has('login'))
                <nav class="flex items-center gap-2.5" aria-label="Navigasi utama">
                    @auth
                        <x-ui.button :href="url('/dashboard')" variant="primary" size="sm">
                            Buka Dashboard
                        </x-ui.button>
                    @else
                        <x-ui.button :href="route('login')" variant="ghost" size="sm">
                            Masuk
                        </x-ui.button>
                        @if (Route::has('register'))
                            <x-ui.button :href="route('register')" variant="primary" size="sm">
                                Daftar
                            </x-ui.button>
                        @endif
                    @endauth
                </nav>
            @endif
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-4 py-14 sm:px-6 lg:py-20">
        <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12">
            <div class="lg:col-span-7">
                <span class="inline-flex items-center gap-2 rounded-full border border-brand-200 bg-brand-50 px-3 py-1 text-xs font-semibold text-brand-700">
                    <span class="h-1.5 w-1.5 rounded-full bg-brand-600"></span>
                    Sistem Manajemen Inventaris Terpadu
                </span>
                <h1 class="mt-4 text-3xl font-bold tracking-tight text-ink sm:text-4xl lg:text-5xl">
                    Kelola inventaris dan peminjaman alat dalam satu alur yang tertata.
                </h1>
                <p class="mt-4 max-w-2xl text-base leading-relaxed text-muted">
                    InVenta membantu admin, petugas, dan peminjam memantau ketersediaan stok, menyetujui pengajuan, mencatat pengembalian beserta kondisi alat, serta menyusun laporan transaksi secara real-time.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3">
                    @auth
                        <x-ui.button :href="url('/dashboard')" variant="primary" size="lg">
                            Masuk ke Dashboard
                        </x-ui.button>
                    @else
                        <x-ui.button :href="route('login')" variant="primary" size="lg">
                            Masuk ke Sistem
                        </x-ui.button>
                        @if (Route::has('register'))
                            <x-ui.button :href="route('register')" variant="outline" size="lg">
                                Daftar Akun Peminjam
                            </x-ui.button>
                        @endif
                    @endauth
                </div>
            </div>

            <div class="lg:col-span-5">
                <div class="iv-card p-6 sm:p-7 shadow-sm space-y-4">
                    <div class="flex items-center justify-between border-b border-line pb-4">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-muted">Peran Sistem</p>
                            <h2 class="mt-0.5 text-base font-semibold text-ink">Alur Kerja Terstruktur</h2>
                        </div>
                        <span class="rounded-lg bg-brand-50 px-2.5 py-1 text-xs font-semibold text-brand-700">3 Role</span>
                    </div>

                    <div class="space-y-3">
                        <div class="rounded-xl border border-line bg-canvas/70 p-3.5">
                            <p class="text-sm font-semibold text-ink">Admin</p>
                            <p class="mt-0.5 text-xs text-muted">Kelola data alat, kategori, akun pengguna, serta audit riwayat pengembalian.</p>
                        </div>
                        <div class="rounded-xl border border-line bg-canvas/70 p-3.5">
                            <p class="text-sm font-semibold text-ink">Petugas</p>
                            <p class="mt-0.5 text-xs text-muted">Verifikasi pengajuan peminjaman, periksa kondisi pengembalian, dan cetak laporan.</p>
                        </div>
                        <div class="rounded-xl border border-line bg-canvas/70 p-3.5">
                            <p class="text-sm font-semibold text-ink">Peminjam</p>
                            <p class="mt-0.5 text-xs text-muted">Jelajahi katalog alat tersedia, ajukan peminjaman, dan pantau jadwal kembali.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
