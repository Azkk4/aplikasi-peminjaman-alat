{{-- Table Header Component --}}
{{-- Usage: @include('components.table-header', ['headers' => ['Name', 'Email', 'Action']]) --}}
<thead>
    <tr class="border-b border-line bg-slate-50">
        @foreach($headers as $header)
            @php
                $label = is_array($header) ? ($header['label'] ?? '') : $header;
                $align = is_array($header) ? ($header['align'] ?? 'left') : 'left';
                $width = is_array($header) ? ($header['class'] ?? '') : '';
                $alignClass = match ($align) {
                    'center' => 'text-center',
                    'right' => 'text-right',
                    default => 'text-left',
                };
            @endphp
            <th class="px-5 py-3 text-[11px] font-semibold uppercase tracking-wider text-muted {{ $alignClass }} {{ $width }}">
                {{ $label }}
            </th>
        @endforeach
    </tr>
</thead>
