@php
    $url = $business->teamAccessUrl();
@endphp

<div class="dn-team-access" x-data="{ copied: false }">
    <div class="dn-team-access-main">
        <span class="dn-team-access-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <rect x="5" y="2.5" width="14" height="19" rx="3"/>
                <path d="M9.5 18h5"/>
                <circle cx="9" cy="8.5" r="0.9" fill="currentColor"/><circle cx="12" cy="8.5" r="0.9" fill="currentColor"/><circle cx="15" cy="8.5" r="0.9" fill="currentColor"/>
                <circle cx="9" cy="12" r="0.9" fill="currentColor"/><circle cx="12" cy="12" r="0.9" fill="currentColor"/><circle cx="15" cy="12" r="0.9" fill="currentColor"/>
            </svg>
        </span>
        <div>
            <p class="dn-team-access-kicker">Acceso de tu equipo</p>
            <p class="dn-team-access-title">Abrí este link en el teléfono de caja y entrá con el PIN</p>
            <div class="dn-team-access-link">
                <code>{{ $url }}</code>
                <button
                    type="button"
                    class="dn-team-access-copy"
                    x-on:click="navigator.clipboard.writeText(@js($url)); copied = true; setTimeout(() => copied = false, 1800)"
                >
                    <span x-show="! copied">Copiar link</span>
                    <span x-show="copied" x-cloak>¡Copiado!</span>
                </button>
            </div>
        </div>
    </div>
    <div class="dn-team-access-code">
        <span>Código del negocio</span>
        <strong>{{ $business->team_code }}</strong>
        <em>Por si entran desde {{ url('/caja') }}</em>
    </div>
</div>
