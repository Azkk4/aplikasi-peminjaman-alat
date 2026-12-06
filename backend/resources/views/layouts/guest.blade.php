<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'InVenta — Sistem Manajemen Inventaris')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-canvas font-sans text-ink antialiased">
    <div class="flex min-h-screen flex-col justify-between px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto flex w-full max-w-md items-center justify-between">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-600 text-sm font-bold text-white shadow-xs">IV</span>
                <div class="leading-tight">
                    <span class="block text-sm font-bold tracking-tight text-ink">InVenta</span>
                    <span class="block text-[11px] font-medium text-muted">Manajemen Inventaris</span>
                </div>
            </a>
            <a href="{{ url('/') }}" class="text-xs font-medium text-muted transition hover:text-ink">Beranda</a>
        </div>

        <main class="mx-auto my-8 w-full max-w-md">
            <div class="iv-card p-6 sm:p-8 shadow-sm">
                @yield('content')
            </div>
        </main>

        <footer class="mx-auto w-full max-w-md text-center text-xs text-muted">
            &copy; {{ date('Y') }} InVenta &middot; Sistem Manajemen Inventaris &amp; Peminjaman Alat
        </footer>
    </div>
</body>
</html>
