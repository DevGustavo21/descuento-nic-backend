@if (filament()->getCurrentPanel()?->getId() === 'negocio')
    <a href="{{ url('/negocio/coupons/create') }}" class="dn-topbar-plus" title="Crear cupón" aria-label="Crear cupón">
        <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
            <path d="M10 4.5v11M4.5 10h11" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
        </svg>
    </a>
@endif
