@if ($feedback)
    @php
        $isSuccess = ($feedback['type'] ?? '') === 'success';
        $iconBg = $isSuccess ? '#ecfdf5' : '#fff1f2';
        $iconColor = $isSuccess ? '#047857' : '#be123c';
        $titleColor = $isSuccess ? '#065f46' : '#9f1239';
        $btnBg = $isSuccess ? '#059669' : '#e11d48';
    @endphp

    <div
        wire:key="canjear-feedback-{{ $feedback['type'] }}-{{ md5($feedback['title'].($feedback['body'] ?? '')) }}"
        style="position:fixed;inset:0;z-index:80;display:flex;align-items:center;justify-content:center;padding:1.25rem;background:rgba(15,23,42,.55);"
        wire:click="dismissFeedback"
        role="dialog"
        aria-modal="true"
        aria-labelledby="canjear-feedback-title"
    >
        <div
            wire:click.stop
            style="width:min(100%,420px);border-radius:20px;background:#fff;box-shadow:0 25px 50px -12px rgba(15,23,42,.35);padding:1.75rem 1.5rem 1.5rem;text-align:center;"
        >
            <div
                style="margin:0 auto 1rem;width:3.5rem;height:3.5rem;border-radius:999px;display:grid;place-items:center;background:{{ $iconBg }};color:{{ $iconColor }};"
                aria-hidden="true"
            >
                @if ($isSuccess)
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                    </svg>
                @else
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                @endif
            </div>

            <h2
                id="canjear-feedback-title"
                style="margin:0;font-size:1.25rem;font-weight:800;line-height:1.3;color:{{ $titleColor }};"
            >
                {{ $feedback['title'] }}
            </h2>

            @if (! empty($feedback['body']))
                <p style="margin:.75rem 0 0;font-size:.95rem;line-height:1.45;color:#475569;">
                    {{ $feedback['body'] }}
                </p>
            @endif

            <button
                type="button"
                wire:click="dismissFeedback"
                style="margin-top:1.35rem;width:100%;border:0;border-radius:12px;padding:.85rem 1rem;background:{{ $btnBg }};color:#fff;font-weight:700;font-size:.95rem;cursor:pointer;"
            >
                Entendido
            </button>
        </div>
    </div>
@endif
