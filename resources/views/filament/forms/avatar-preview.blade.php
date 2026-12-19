@php
    $url = $url ?? null;
    $name = $name ?? 'Usuario';
    $initial = mb_strtoupper(mb_substr(trim($name), 0, 1) ?: 'U');
@endphp

<div class="dn-avatar-preview">
    @if ($url)
        <img src="{{ $url }}" alt="{{ $name }}">
    @else
        <span class="dn-avatar-preview-initial">{{ $initial }}</span>
    @endif
    <div>
        <p class="dn-avatar-preview-name">{{ $name }}</p>
        <p class="dn-avatar-preview-meta">{{ $url ? 'Tu foto de perfil' : 'Subí una foto para que tu equipo te reconozca' }}</p>
    </div>
</div>
