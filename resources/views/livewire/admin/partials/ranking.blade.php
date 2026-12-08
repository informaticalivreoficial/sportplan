<div class="ga-card">
    <div class="flex items-center justify-between px-6 py-6">
        <div>
            <h3 class="ga-section-title">{{ $title }}</h3>
            @if (! empty($subtitle))
                <p class="ga-section-subtitle">{{ $subtitle }}</p>
            @endif
        </div>
        <span class="ga-badge">{{ count($items) }}</span>
    </div>

    <div class="px-6 pb-6">
        @forelse ($items as $item)
            <div class="py-2">
                <div class="flex items-center justify-between gap-4">
                    <span class="truncate text-sm text-slate-600">{{ $item['label'] }}</span>
                    <span class="shrink-0 text-xs font-semibold text-slate-500">
                        {{ number_format($item['value'], 0, ',', '.') }}
                    </span>
                </div>
                <div class="ga-progress mt-1">
                    <div class="ga-progress-bar" style="width: {{ $item['percent'] }}%"></div>
                </div>
            </div>
        @empty
            <p class="ga-empty">Sem dados no período selecionado.</p>
        @endforelse
    </div>
</div>
