@php
    $card = $this->getStatusCard();
    $business = $this->getBusiness();
    $tones = [
        'success' => [
            'class' => 'ok',
            'btn' => '#0f766e',
        ],
        'warning' => [
            'class' => 'wait',
            'btn' => '#b45309',
        ],
        'danger' => [
            'class' => 'bad',
            'btn' => '#e11d48',
        ],
    ];
    $tone = $tones[$card['tone']] ?? $tones['warning'];
@endphp

<x-filament-widgets::widget>
    <div class="dn-status dn-status-{{ $tone['class'] }}">
        <div class="dn-status-main">
            @if ($business)
                <div class="dn-status-logo">
                    <img src="{{ $business->logoUrl() }}" alt="{{ $business->name }}">
                    <span></span>
                </div>
            @endif
            <div>
                <span class="dn-status-chip">Estado de la cuenta</span>
                <h3>{{ $card['title'] }}</h3>
                <p>{{ $card['body'] }}</p>
            </div>
        </div>

        @if ($card['cta_url'] && $card['cta_label'])
            <a href="{{ $card['cta_url'] }}" class="dn-status-cta" style="background:{{ $tone['btn'] }}">
                {{ $card['cta_label'] }}
                <span aria-hidden="true">→</span>
            </a>
        @endif
    </div>
</x-filament-widgets::widget>
