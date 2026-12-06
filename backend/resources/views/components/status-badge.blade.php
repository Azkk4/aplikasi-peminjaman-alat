{{-- Status Badge Component for Peminjaman Status --}}
{{-- Usage: @include('components.status-badge', ['status' => $peminjaman->status]) --}}
<span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium ring-1 ring-inset whitespace-nowrap
@if($status == 'diajukan')
    bg-amber-50 text-amber-700 ring-amber-600/20
@elseif($status == 'dipinjam')
    bg-brand-50 text-brand-700 ring-brand-600/20
@elseif($status == 'selesai')
    bg-emerald-50 text-emerald-700 ring-emerald-600/20
@elseif($status == 'telat')
    bg-red-50 text-red-700 ring-red-600/20
@elseif($status == 'menunggu_pengembalian')
    bg-amber-50 text-amber-800 ring-amber-600/25
@elseif($status == 'ditolak')
    bg-slate-100 text-slate-700 ring-slate-600/15
@else
    bg-slate-100 text-slate-700 ring-slate-600/15
@endif">
    @if($status == 'diajukan')
        <span class="h-1.5 w-1.5 rounded-full bg-amber-500" aria-hidden="true"></span>
    @elseif($status == 'dipinjam')
        <span class="h-1.5 w-1.5 rounded-full bg-brand-600" aria-hidden="true"></span>
    @elseif($status == 'selesai')
        <span class="h-1.5 w-1.5 rounded-full bg-emerald-600" aria-hidden="true"></span>
    @elseif($status == 'telat')
        <span class="h-1.5 w-1.5 rounded-full bg-red-600" aria-hidden="true"></span>
    @elseif($status == 'menunggu_pengembalian')
        <span class="h-1.5 w-1.5 rounded-full bg-amber-600" aria-hidden="true"></span>
    @else
        <span class="h-1.5 w-1.5 rounded-full bg-slate-500" aria-hidden="true"></span>
    @endif

    <span>{{ $status === 'menunggu_pengembalian' ? 'Menunggu Pengembalian' : ucfirst($status) }}</span>
</span>
