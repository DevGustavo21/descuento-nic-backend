@php
    $url = $url ?? null;
    $name = $name ?? 'Negocio';
    $status = $status ?? 'pending';
    $statusLabel = match ($status) {
        'approved' => 'Aprobado',
        'rejected' => 'Rechazado',
        default => 'En revisión',
    };
    $statusColor = match ($status) {
        'approved' => '#0f766e',
        'rejected' => '#e11d48',
        default => '#b45309',
    };
@endphp

<div class="dn-avatar-preview">
    <img src="{{ $url }}" alt="{{ $name }}" class="is-square">
    <div>
        <p class="dn-avatar-preview-name">{{ $name }}</p>
        <p class="dn-avatar-preview-meta" style="color:{{ $statusColor }};font-weight:700">Estado: {{ $statusLabel }}</p>
    </div>
</div>
