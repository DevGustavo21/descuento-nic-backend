@php
    $panel = filament()->getCurrentPanel();
    $hasRegistration = $panel?->hasRegistration() ?? false;
@endphp
<div class="dn-login-after">
    @if ($hasRegistration)
        <p class="dn-login-signup">
            ¿Nuevo en DescuentoNic?
            <a href="{{ $panel->getRegistrationUrl() }}" class="dn-login-link">Crear una cuenta</a>
        </p>
    @endif
    <p class="dn-login-legal">© {{ date('Y') }} · DescuentoNic · Hecho para Nicaragua</p>
</div>
