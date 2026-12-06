{{-- Empty State Component --}}
{{-- Usage: @include('components.empty-state', ['title' => 'No Data', 'message' => 'Belum ada data tersedia', 'action' => 'Create New', 'actionUrl' => '#']) --}}
<div class="px-6 py-12 text-center">
    <div class="mx-auto mb-3.5 flex h-12 w-12 items-center justify-center rounded-xl border border-line bg-canvas text-muted">
        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
        </svg>
    </div>
    <h3 class="text-sm font-semibold text-ink">{{ $title ?? 'Tidak ada data' }}</h3>
    <p class="mx-auto mt-1 max-w-sm text-sm text-muted">{{ $message ?? 'Belum ada data yang sesuai dengan kriteria filter Anda.' }}</p>
    @if(isset($action) && isset($actionUrl))
        <div class="mt-5">
            <x-ui.button :href="$actionUrl" variant="primary" size="sm">
                <span>{{ $action }}</span>
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M3 10a.75.75 0 0 1 .75-.75h10.638L10.23 5.29a.75.75 0 1 1 1.04-1.08l5.5 5.25a.75.75 0 0 1 0 1.08l-5.5 5.25a.75.75 0 1 1-1.04-1.08l4.158-3.96H3.75A.75.75 0 0 1 3 10Z" clip-rule="evenodd" />
                </svg>
            </x-ui.button>
        </div>
    @endif
</div>
