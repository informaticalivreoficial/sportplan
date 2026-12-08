<div class="ga-shell" wire:key="ga-dashboard">
    {{-- Cabeçalho --}}
    <div class="ga-card">
        <div class="ga-header">
            <div class="flex items-start gap-3">
                <span class="ga-icon" aria-hidden="true">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 19V5" />
                        <path d="M4 19h16" />
                        <path d="M8 15v-4" />
                        <path d="M12 15V7" />
                        <path d="M16 15v-6" />
                    </svg>
                </span>
                <div>
                    <h2 class="ga-title">Google Analytics</h2>
                    <p class="ga-subtitle">
                        GA4 &middot; propriedade {{ $propertyId !== '' ? $propertyId : 'não configurada' }}
                        @if ($updatedAt !== '')
                            <span class="text-slate-300">&middot;</span> atualizado em {{ $updatedAt }}
                        @endif
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                @foreach ([7 => '7 dias', 30 => '30 dias', 90 => '90 dias'] as $value => $label)
                    <button type="button" wire:click="setDays({{ $value }})"
                        class="{{ $days === $value ? 'ga-btn ga-btn-active' : 'ga-btn' }}">
                        {{ $label }}
                    </button>
                @endforeach

                <button type="button" wire:click="load" wire:loading.attr="disabled" class="ga-btn">
                    <svg wire:loading.remove class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 12a9 9 0 1 1-2.64-6.36" />
                        <path d="M21 3v6h-6" />
                    </svg>
                    <svg wire:loading class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" stroke-opacity="0.25" />
                        <path d="M21 12a9 9 0 0 0-9-9" stroke-linecap="round" />
                    </svg>
                    <span wire:loading.remove>Atualizar</span>
                    <span wire:loading>Atualizando…</span>
                </button>
            </div>
        </div>
    </div>

    @if ($error)
        <div class="ga-alert" role="alert">{{ $error }}</div>
    @endif

    {{-- Indicadores --}}
    <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
        <div class="ga-kpi">
            <p class="ga-kpi-label">Usuários ativos</p>
            <p class="ga-kpi-value">{{ number_format($totalUsers, 0, ',', '.') }}</p>
            <p class="ga-kpi-hint">
                Novos: {{ number_format($newUsers, 0, ',', '.') }}
                &middot; Recorrentes: {{ number_format($returningUsers, 0, ',', '.') }}
            </p>
        </div>

        <div class="ga-kpi">
            <p class="ga-kpi-label">Visualizações</p>
            <p class="ga-kpi-value">{{ number_format($totalViews, 0, ',', '.') }}</p>
            <p class="ga-kpi-hint">Média de {{ number_format($averageViews, 1, ',', '.') }} por dia</p>
        </div>

        <div class="ga-kpi">
            <p class="ga-kpi-label">Melhor dia</p>
            <p class="ga-kpi-value">{{ number_format($bestDayViews, 0, ',', '.') }}</p>
            <p class="ga-kpi-hint">{{ $bestDayDate !== null && $bestDayDate !== '' ? $bestDayDate : 'Sem dados' }}</p>
        </div>

        <div class="ga-kpi">
            <p class="ga-kpi-label">Período analisado</p>
            <p class="ga-kpi-value">{{ $days }} dias</p>
            <p class="ga-kpi-hint">{{ count($timeline) }} dia(s) com dados</p>
        </div>
    </div>

    {{-- Evolução diária --}}
    <div class="ga-card">
        <div class="flex flex-col gap-2 px-6 py-6 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h3 class="ga-section-title">Evolução de acessos</h3>
                <p class="ga-section-subtitle">Visualizações de página por dia</p>
            </div>
            <div class="flex items-center gap-6 text-xs text-slate-500">
                <span class="inline-flex items-center gap-2">
                    <span class="h-2 w-2 rounded-full bg-indigo-500"></span>
                    Visualizações
                </span>
                <span class="inline-flex items-center gap-2">
                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                    Usuários
                </span>
            </div>
        </div>

        <div class="px-6 pb-6">
            @if (count($timeline) > 0)
                <svg viewBox="0 0 100 {{ $chart['height'] }}" preserveAspectRatio="none" class="h-56 w-full" role="img"
                    aria-label="Gráfico de visualizações por dia">
                    <defs>
                        <linearGradient id="ga-area" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#6366f1" stop-opacity="0.25" />
                            <stop offset="100%" stop-color="#6366f1" stop-opacity="0" />
                        </linearGradient>
                    </defs>

                    @foreach ([8, 16, 24] as $y)
                        <line x1="0" y1="{{ $y }}" x2="100" y2="{{ $y }}" stroke="#e2e8f0"
                            stroke-width="1" vector-effect="non-scaling-stroke" />
                    @endforeach

                    <polygon points="{{ $chart['area'] }}" fill="url(#ga-area)" />
                    <polyline points="{{ $chart['line'] }}" fill="none" stroke="#6366f1" stroke-width="2"
                        vector-effect="non-scaling-stroke" stroke-linejoin="round" stroke-linecap="round" />
                </svg>

                <div class="mt-2 flex items-center justify-between text-xs text-slate-400">
                    @foreach ($chart['labels'] as $label)
                        <span>{{ $label }}</span>
                    @endforeach
                </div>
            @else
                <p class="ga-empty">Sem dados no período selecionado.</p>
            @endif
        </div>
    </div>

    {{-- Páginas + origens --}}
    <div class="grid gap-6 xl:grid-cols-3">
        <div class="ga-card xl:col-span-2">
            <div class="flex items-center justify-between px-6 py-6">
                <div>
                    <h3 class="ga-section-title">Páginas mais visitadas</h3>
                    <p class="ga-section-subtitle">Top {{ count($topPages) }} no período</p>
                </div>
                <span class="ga-badge">{{ count($topPages) }}</span>
            </div>

            <div class="overflow-x-auto px-6 pb-6">
                <table class="ga-table">
                    <thead>
                        <tr>
                            <th class="ga-th">Página</th>
                            <th class="ga-th text-right">Views</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($topPages as $page)
                            <tr>
                                <td class="ga-td">
                                    <div class="flex items-center justify-between gap-4">
                                        <div class="min-w-0">
                                            <p class="truncate font-medium text-slate-700">{{ $page['label'] }}</p>
                                            @if ($page['url'] !== '')
                                                <p class="truncate text-xs text-slate-400">{{ $page['url'] }}</p>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="ga-progress mt-2">
                                        <div class="ga-progress-bar" style="width: {{ $page['percent'] }}%"></div>
                                    </div>
                                </td>
                                <td class="ga-td text-right font-semibold text-slate-700">
                                    {{ number_format($page['value'], 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="ga-td" colspan="2">
                                    <p class="ga-empty">Sem dados no período selecionado.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @include('livewire.admin.partials.ranking', [
            'title' => 'Origem do tráfego',
            'subtitle' => 'Principais referenciadores',
            'items' => $topReferrers,
        ])
    </div>

    {{-- Tecnologia e localização --}}
    <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
        @include('livewire.admin.partials.ranking', [
            'title' => 'Navegadores',
            'subtitle' => 'Participação nas visualizações',
            'items' => $browsers,
        ])

        @include('livewire.admin.partials.ranking', [
            'title' => 'Países',
            'subtitle' => 'Origem dos acessos',
            'items' => $countries,
        ])

        @include('livewire.admin.partials.ranking', [
            'title' => 'Sistemas operacionais',
            'subtitle' => 'Distribuição dos acessos',
            'items' => $operatingSystems,
        ])
    </div>
</div>
