{{-- Kondisi Badge Component for Alat Condition Status --}}
{{-- Usage: @include('components.kondisi-badge', ['kondisi' => $alat->status_kondisi]) --}}
@php
    $normalizedKondisi = strtolower((string) $kondisi);
@endphp
<span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium ring-1 ring-inset whitespace-nowrap
@if($normalizedKondisi == 'baik')
    bg-emerald-50 text-emerald-700 ring-emerald-600/20
@elseif($normalizedKondisi == 'rusak ringan' || $normalizedKondisi == 'rusak_ringan')
    bg-amber-50 text-amber-700 ring-amber-600/20
@elseif($normalizedKondisi == 'rusak berat' || $normalizedKondisi == 'rusak_berat')
    bg-red-50 text-red-700 ring-red-600/20
@else
    bg-slate-100 text-slate-700 ring-slate-600/15
@endif">
    @if($normalizedKondisi == 'baik')
        <span class="h-1.5 w-1.5 rounded-full bg-emerald-600" aria-hidden="true"></span>
    @elseif($normalizedKondisi == 'rusak ringan' || $normalizedKondisi == 'rusak_ringan')
        <span class="h-1.5 w-1.5 rounded-full bg-amber-600" aria-hidden="true"></span>
    @elseif($normalizedKondisi == 'rusak berat' || $normalizedKondisi == 'rusak_berat')
        <span class="h-1.5 w-1.5 rounded-full bg-red-600" aria-hidden="true"></span>
    @else
        <span class="h-1.5 w-1.5 rounded-full bg-slate-500" aria-hidden="true"></span>
    @endif

    <span>{{ ucfirst($kondisi) }}</span>
</span>
