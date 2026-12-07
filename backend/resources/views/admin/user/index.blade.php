@extends('layouts.app')

@section('title', 'Kelola User — InVenta')
@section('header-title', 'Manajemen Pengguna Sistem')

@section('content')
    <x-ui.page-header
        eyebrow="Master Data"
        title="Daftar Pengguna Sistem"
        subtitle="Kelola akun admin, petugas, dan peminjam beserta status keaktifan akses.">
        <x-slot:actions>
            <x-ui.button :href="route('admin.user.create')" variant="primary" size="md">
                + Tambah User
            </x-ui.button>
        </x-slot:actions>
    </x-ui.page-header>

    <x-ui.table title="Pengguna Terdaftar">
        <x-slot:toolbar>
            <x-ui.search-bar
                :action="route('admin.user.index')"
                :reset-url="route('admin.user.index')"
                placeholder="Cari nama, email, role..." />
        </x-slot:toolbar>

        @include('components.table-header', [
            'headers' => [
                'Pengguna',
                'Email',
                'Role / Hak Akses',
                'No. HP',
                'Status',
                ['label' => 'Aksi', 'align' => 'right'],
            ],
        ])

        <tbody>
            @forelse($users as $user)
                <tr>
                    <td>
                        <div class="flex items-center gap-3">
                            <img src="{{ $user->profile_photo_url }}" alt="Foto profil {{ $user->name }}"
                                class="h-9 w-9 shrink-0 rounded-full border border-line object-cover">
                            <span class="font-medium text-ink">{{ $user->name }}</span>
                        </div>
                    </td>
                    <td class="text-muted">{{ $user->email }}</td>
                    <td>
                        <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium ring-1 ring-inset whitespace-nowrap
                        @if($user->isSuperAdmin())
                            bg-amber-50 text-amber-800 ring-amber-600/20
                        @elseif($user->role == 'admin')
                            bg-brand-50 text-brand-700 ring-brand-600/20
                        @elseif($user->role == 'petugas')
                            bg-sky-50 text-sky-700 ring-sky-600/20
                        @else
                            bg-emerald-50 text-emerald-700 ring-emerald-600/20
                        @endif">
                            {{ $user->isSuperAdmin() ? 'Super Admin' : ucfirst($user->role) }}
                        </span>
                    </td>
                    <td class="text-muted whitespace-nowrap">{{ $user->no_hp ?? '-' }}</td>
                    <td>
                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium ring-1 ring-inset whitespace-nowrap {{ $user->is_active ? 'bg-emerald-50 text-emerald-700 ring-emerald-600/20' : 'bg-slate-100 text-slate-600 ring-slate-600/15' }}">
                            <span class="h-1.5 w-1.5 rounded-full {{ $user->is_active ? 'bg-emerald-600' : 'bg-slate-400' }}" aria-hidden="true"></span>
                            {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td class="text-right">
                        <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                            @if(! $user->isSuperAdmin() || auth()->user()->isSuperAdmin())
                                <x-ui.button :href="route('admin.user.edit', $user->id)" variant="outline" size="xs">
                                    Edit
                                </x-ui.button>
                            @endif
                            @if($user->id !== auth()->id() && ! $user->isSuperAdmin())
                                <form action="{{ route('admin.user.status', $user->id) }}" method="POST"
                                    data-confirm="true"
                                    data-confirm-title="{{ $user->is_active ? 'Nonaktifkan user?' : 'Aktifkan user?' }}"
                                    data-confirm-message="{{ $user->is_active ? 'Akun ' . $user->name . ' tidak dapat login atau menggunakan fitur sampai diaktifkan kembali.' : 'Akun ' . $user->name . ' akan dapat menggunakan aplikasi kembali.' }}"
                                    data-confirm-accept="{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="is_active" value="{{ $user->is_active ? 0 : 1 }}">
                                    <x-ui.button type="submit" :variant="$user->is_active ? 'danger-outline' : 'success'" size="xs">
                                        {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </x-ui.button>
                                </form>
                            @else
                                <span class="inline-flex items-center rounded-md bg-slate-100 px-2 py-1 text-xs font-medium text-muted">
                                    Dilindungi
                                </span>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="!p-0">
                        @include('components.empty-state', [
                            'title' => 'Belum ada data pengguna',
                            'message' => 'Tidak ada akun pengguna yang sesuai dengan filter pencarian.',
                            'action' => '+ Tambah User',
                            'actionUrl' => route('admin.user.create'),
                        ])
                    </td>
                </tr>
            @endforelse
        </tbody>

        <x-slot:pagination>
            {{ $users->links() }}
        </x-slot:pagination>
    </x-ui.table>
@endsection
