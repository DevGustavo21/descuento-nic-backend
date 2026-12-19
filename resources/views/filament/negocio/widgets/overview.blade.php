@php
    $o = $this->getOverview();
    $barMax = max(1, ...array_column($o['weekBars'], 'value'));
    $deltaPositive = $o['deltaPct'] >= 0;
    $donutParts = [];
    $offset = 0;
    foreach ($o['channels'] as $ch) {
        $pct = ($ch['value'] / max(1, $o['channelTotal'])) * 100;
        $donutParts[] = $ch['color'].' '.$offset.'% '.($offset + $pct).'%';
        $offset += $pct;
    }
    if ($offset < 100) {
        $donutParts[] = '#e5e7eb '.$offset.'% 100%';
    }
    $donut = 'conic-gradient('.implode(', ', $donutParts).')';
@endphp

<x-filament-widgets::widget>
    <div class="dn-ov">
        <div class="dn-ov-grid">
            {{-- Highlight metric (Spectra “Profit”) --}}
            <a class="dn-ov-card dn-ov-hero" href="{{ url('/negocio/redemptions') }}">
                <div class="dn-ov-hero-top">
                    <span class="dn-ov-kicker">Canjes del mes</span>
                    <span class="dn-ov-chip {{ $deltaPositive ? 'up' : 'down' }}">
                        {{ $deltaPositive ? '+' : '' }}{{ $o['deltaPct'] }}% vs mes ant.
                    </span>
                </div>
                <div class="dn-ov-hero-art" aria-hidden="true">
                    <svg viewBox="0 0 120 80" fill="none">
                        <rect x="8" y="18" width="44" height="52" rx="10" fill="rgba(255,255,255,.55)"/>
                        <rect x="60" y="8" width="48" height="62" rx="10" fill="rgba(255,255,255,.72)"/>
                        <path d="M70 28h28M70 40h20M70 52h24" stroke="#be123c" stroke-width="3" stroke-linecap="round" opacity=".55"/>
                        <circle cx="30" cy="38" r="10" fill="#e11d48" opacity=".85"/>
                        <path d="M26 38l3 3 6-7" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <div class="dn-ov-hero-value">{{ number_format($o['month']) }}</div>
                <p class="dn-ov-hero-sub">{{ $o['total'] }} canjes totales · {{ $o['remaining'] }} cupos libres</p>
            </a>

            {{-- Weekly bars --}}
            <div class="dn-ov-card dn-ov-bars">
                <div class="dn-ov-card-head">
                    <div>
                        <h3>Semana</h3>
                        <p>Canjes por día</p>
                    </div>
                </div>
                <div class="dn-ov-bar-row">
                    @foreach ($o['weekBars'] as $bar)
                        @php
                            $height = $bar['value'] > 0
                                ? max(18, (int) round(($bar['value'] / $barMax) * 100))
                                : 10;
                        @endphp
                        <div class="dn-ov-bar-col">
                            <b class="dn-ov-bar-val">{{ $bar['value'] }}</b>
                            <div
                                class="dn-ov-bar {{ $bar['peak'] && $bar['value'] > 0 ? 'peak' : '' }} {{ $bar['value'] === 0 ? 'empty' : '' }}"
                                style="--h: {{ $height }}%"
                            ></div>
                            <span>{{ $bar['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Sparkline trend --}}
            <div class="dn-ov-card dn-ov-spark">
                <div class="dn-ov-card-head">
                    <div>
                        <h3>Ritmo 14 días</h3>
                        <p>Tendencia de canjes</p>
                    </div>
                    <span class="dn-ov-mini">Hoy · {{ end($o['spark']) }}</span>
                </div>
                <div class="dn-ov-spark-total">
                    <strong>{{ array_sum($o['spark']) }}</strong>
                    <span>canjes en 14 días</span>
                </div>
                <div
                    wire:ignore
                    class="dn-ov-spark-chart"
                    x-data="{
                        chart: null,
                        init() {
                            const values = @js($o['spark']);
                            const labels = @js($o['sparkLabels']);
                            const mount = () => {
                                if (! window.ApexCharts) {
                                    return setTimeout(mount, 60);
                                }
                                const max = Math.max(...values, 1);
                                this.chart = new window.ApexCharts(this.$el, {
                                    chart: {
                                        type: 'area',
                                        height: 96,
                                        sparkline: { enabled: true },
                                        fontFamily: 'DM Sans, sans-serif',
                                        animations: { enabled: true, speed: 700 },
                                    },
                                    series: [{ name: 'Canjes', data: values }],
                                    labels: labels,
                                    colors: ['#e11d48'],
                                    stroke: { curve: 'smooth', width: 2.5, lineCap: 'round' },
                                    fill: {
                                        type: 'gradient',
                                        gradient: { shadeIntensity: 1, opacityFrom: 0.35, opacityTo: 0.02, stops: [0, 95] },
                                    },
                                    markers: {
                                        size: 0,
                                        strokeWidth: 0,
                                        hover: { size: 5 },
                                        strokeColors: '#fff',
                                        discrete: [{
                                            seriesIndex: 0,
                                            dataPointIndex: values.length - 1,
                                            fillColor: '#e11d48',
                                            strokeColor: '#fff',
                                            size: 5,
                                        }],
                                    },
                                    yaxis: { min: 0, max: Math.ceil(max * 1.25) },
                                    tooltip: {
                                        theme: 'dark',
                                        x: { show: true },
                                        y: { formatter: (v) => v + (v === 1 ? ' canje' : ' canjes'), title: { formatter: () => '' } },
                                        marker: { show: false },
                                    },
                                });
                                this.chart.render();
                            };
                            mount();
                        },
                        destroy() { this.chart?.destroy(); },
                    }"
                ></div>
                <div class="dn-ov-spark-axis" aria-hidden="true">
                    <span>{{ $o['sparkLabels'][0] }}</span>
                    <span>{{ end($o['sparkLabels']) }}</span>
                </div>
            </div>

            {{-- Stat tiles --}}
            <a class="dn-ov-card dn-ov-stat" href="{{ url('/negocio/coupons?tableFilters[status][value]=active') }}">
                <span class="dn-ov-stat-label">Cupones activos</span>
                <strong>{{ $o['active'] }}</strong>
                <em>Publicados y vigentes</em>
            </a>
            <a class="dn-ov-card dn-ov-stat warn" href="{{ url('/negocio/coupons') }}">
                <span class="dn-ov-stat-label">Por vencer</span>
                <strong>{{ $o['expiring'] }}</strong>
                <em>Caducan en 7 días</em>
            </a>

            {{-- Activity donut --}}
            <div class="dn-ov-card dn-ov-activity">
                <div class="dn-ov-card-head">
                    <div>
                        <h3>Canales</h3>
                        <p>Origen de tus canjes</p>
                    </div>
                </div>
                <div class="dn-ov-donut-wrap">
                    <div class="dn-ov-donut" style="background: {{ $donut }}">
                        <div class="dn-ov-donut-hole">
                            <strong>{{ $deltaPositive ? '+' : '' }}{{ $o['deltaPct'] }}%</strong>
                            <em>vs mes ant.</em>
                        </div>
                    </div>
                    <ul class="dn-ov-legend">
                        @foreach ($o['channels'] as $ch)
                            <li>
                                <i style="background:{{ $ch['color'] }}"></i>
                                <span>{{ $ch['label'] }}</span>
                                <b>{{ $ch['value'] }}</b>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-filament-widgets::widget>
