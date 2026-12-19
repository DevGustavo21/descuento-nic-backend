@php
    $panel = filament()->getCurrentPanel()?->getId();
@endphp
<div class="dn-sidebar-foot">
    <strong>{{ $panel === 'negocio' ? 'Mostrador DescuentoNic' : 'Sala de control' }}</strong>
    {{ $panel === 'negocio'
        ? 'Publicá ofertas y canjeá códigos en caja, sin vueltas.'
        : 'Moderá comercios, cupones y canjes de todo el país.' }}
</div>
