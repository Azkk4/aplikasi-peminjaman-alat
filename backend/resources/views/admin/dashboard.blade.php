@extends('layouts.app')

@section('title', 'Dashboard Admin — InVenta')
@section('header-title', 'Ringkasan Aktivitas Sistem')

@section('content')
    <x-ui.page-header
        eyebrow="Ringkasan Sistem"
        title="Selamat datang, {{ auth()->user()->name }}"
        subtitle="Pantau inventaris alat, status peminjaman aktif, dan log aktivitas sistem terbaru.">
        <x-slot:actions>
            <x-ui.button :href="route('admin.alat.create')" variant="outline" size="sm">
                + Tambah Alat
            </x-ui.button>
            <x-ui.button :href="route('admin.peminjaman.create')" variant="primary" size="sm">
                + Tambah Peminjaman
            </x-ui.button>
        </x-slot:actions>
    </x-ui.page-header>

    <!-- Statistics Cards -->
    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">
        <x-ui.stat-card label="Total Alat" :value="number_format($totalAlat, 0, ',', '.')" tone="brand">
            <x-slot:icon>
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                </svg>
            </x-slot:icon>
        </x-ui.stat-card>

        <x-ui.stat-card label="Total Peminjaman" :value="number_format($totalPeminjaman, 0, ',', '.')" tone="warning">
            <x-slot:icon>
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                </svg>
            </x-slot:icon>
        </x-ui.stat-card>

        <x-ui.stat-card label="Sedang Dipinjam" :value="number_format($peminjamananAktif, 0, ',', '.')" tone="brand">
            <x-slot:icon>
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75Z" />
                </svg>
            </x-slot:icon>
        </x-ui.stat-card>

        <x-ui.stat-card label="Menunggu Kembali" :value="number_format($pengembalianPending, 0, ',', '.')" tone="danger">
            <x-slot:icon>
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
            </x-slot:icon>
        </x-ui.stat-card>

        <x-ui.stat-card label="Total User" :value="number_format($totalUser, 0, ',', '.')" tone="success">
            <x-slot:icon>
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                </svg>
            </x-slot:icon>
        </x-ui.stat-card>
    </div>

    <!-- Tabel Log Aktivitas -->
    <x-ui.table title="Log Aktivitas Terbaru" description="10 aktivitas terakhir yang tercatat di sistem.">
        @include('components.table-header', ['headers' => ['Waktu', 'User', 'Aktivitas']])

        <tbody>
            @forelse($logs as $log)
                <tr>
                    <td class="whitespace-nowrap text-xs text-muted">{{ $log->created_at->format('d M Y, H:i') }}</td>
                    <td class="font-medium text-ink">{{ $log->user->name ?? 'Sistem' }}</td>
                    <td class="text-muted">{{ $log->display_activity }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="!p-0">
                        @include('components.empty-state', [
                            'title' => 'Belum ada aktivitas',
                            'message' => 'Tidak ada log aktivitas untuk ditampilkan saat ini.'
                        ])
                    </td>
                </tr>
            @endforelse
        </tbody>
    </x-ui.table>
@endsection
