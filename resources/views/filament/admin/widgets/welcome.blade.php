<x-filament-widgets::widget>
    <div class="dn-welcome">
        <span class="dn-welcome-kicker">DescuentoNic Admin</span>
        <h2>Hola, {{ auth()->user()?->name ?? 'equipo' }}</h2>
        <p>
            @if ($this->getPendingCount() > 0)
                Hay {{ $this->getPendingCount() }} {{ $this->getPendingCount() === 1 ? 'negocio esperando' : 'negocios esperando' }} aprobación.
            @else
                No hay solicitudes pendientes. El catálogo está al día.
            @endif
        </p>
        <div class="dn-welcome-actions">
            <a class="primary" href="{{ url('/admin/businesses?tableFilters[status][value]=pending') }}">Revisar negocios</a>
            <a class="ghost" href="{{ url('/admin/reports') }}">Ver reportes</a>
            <a class="ghost" href="{{ url('/admin/coupons') }}">Cupones</a>
        </div>
    </div>
</x-filament-widgets::widget>
