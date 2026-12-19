@php
    $card = $this->getStatusCard();
    $business = $this->getBusiness();
    $tones = [
        'success' => [
            'bg' => 'linear-gradient(135deg, #ecfdf5 0%, #f0fdfa 55%, #ffffff 100%)',
            'border' => '#99f6e4',
            'title' => '#0f766e',
            'text' => '#115e59',
            'btn' => '#0f766e',
            'chip' => '#ccfbf1',
        ],
        'warning' => [
            'bg' => 'linear-gradient(135deg, #fffbeb 0%, #fff7ed 55%, #ffffff 100%)',
            'border' => '#fde68a',
            'title' => '#b45309',
            'text' => '#92400e',
            'btn' => '#b45309',
            'chip' => '#fef3c7',
        ],
        'danger' => [
            'bg' => 'linear-gradient(135deg, #fff1f2 0%, #fff7ed 55%, #ffffff 100%)',
            'border' => '#fecdd3',
            'title' => '#be123c',
            'text' => '#9f1239',
            'btn' => '#e11d48',
            'chip' => '#ffe4e6',
        ],
    ];
    $tone = $tones[$card['tone']] ?? $tones['warning'];
@endphp

<x-filament-widgets::widget>
    <div style="border:1px solid {{ $tone['border'] }};background:{{ $tone['bg'] }};border-radius:20px;padding:22px 24px;display:flex;gap:18px;align-items:center;justify-content:space-between;flex-wrap:wrap;box-shadow:0 10px 30px -18px rgba(15,23,42,.35)">
        <div style="display:flex;gap:16px;align-items:center;min-width:240px;flex:1">
            @if ($business)
                <div style="position:relative">
                    <img
                        src="{{ $business->logoUrl() }}"
                        alt="{{ $business->name }}"
                        style="width:64px;height:64px;border-radius:16px;object-fit:cover;background:#fff;border:1px solid rgba(15,23,42,.08);box-shadow:0 8px 18px -10px rgba(15,23,42,.45)"
                    >
                    <span style="position:absolute;right:-4px;bottom:-4px;width:16px;height:16px;border-radius:999px;background:{{ $tone['btn'] }};border:2px solid #fff"></span>
                </div>
            @endif
            <div>
                <span style="display:inline-flex;align-items:center;gap:6px;margin:0;padding:4px 10px;border-radius:999px;background:{{ $tone['chip'] }};font-size:0.7rem;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:{{ $tone['title'] }}">
                    Estado de la cuenta
                </span>
                <h3 style="margin:10px 0 0;font-size:1.25rem;font-weight:800;color:#0f172a;line-height:1.25">
                    {{ $card['title'] }}
                </h3>
                <p style="margin:6px 0 0;font-size:0.95rem;color:{{ $tone['text'] }};max-width:46rem;line-height:1.5">
                    {{ $card['body'] }}
                </p>
            </div>
        </div>

        @if ($card['cta_url'] && $card['cta_label'])
            <a
                href="{{ $card['cta_url'] }}"
                style="display:inline-flex;align-items:center;justify-content:center;gap:8px;background:{{ $tone['btn'] }};color:#fff;font-weight:700;font-size:0.92rem;padding:12px 18px;border-radius:14px;text-decoration:none;white-space:nowrap;box-shadow:0 12px 24px -14px {{ $tone['btn'] }}"
            >
                {{ $card['cta_label'] }}
                <span aria-hidden="true">→</span>
            </a>
        @endif
    </div>
</x-filament-widgets::widget>
