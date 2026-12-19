@php
    $panel = filament()->getCurrentPanel()?->getId();
    $isNegocio = $panel === 'negocio';
@endphp
<aside class="dn-login-hero" aria-hidden="true">
    <div class="dn-login-hero-rays"></div>

    <div class="dn-login-hero-copy">
        <h1>{{ $isNegocio
            ? 'Tus cupones, listos desde cualquier caja.'
            : 'El catálogo de Nicaragua, bajo control.' }}</h1>
        <p>{{ $isNegocio
            ? 'Publicá ofertas, canjeá en el mostrador y seguí el ritmo de tu negocio sin planillas.'
            : 'Aprobá comercios, vigilá cupones y mirá los canjes de todo el país en un solo panel.' }}</p>
    </div>

    <div class="dn-login-stage">
        {{-- Activity / canjes --}}
        <div class="dn-mock dn-mock-back">
            <div class="dn-mock-status">
                <span>9:41</span>
                <i></i>
            </div>
            <div class="dn-mock-head">
                <strong>{{ $isNegocio ? 'Canjes de hoy' : 'Pendientes' }}</strong>
                <em>{{ $isNegocio ? 'En vivo' : '3 nuevos' }}</em>
            </div>
            <ul class="dn-mock-feed">
                @if ($isNegocio)
                    <li>
                        <span class="dn-mock-avatar" style="--a:#fecdd3">M</span>
                        <div>
                            <strong>María · 15% OFF</strong>
                            <em>hace 2 min</em>
                        </div>
                        <b>✓ OK</b>
                    </li>
                    <li>
                        <span class="dn-mock-avatar" style="--a:#bbf7d0">J</span>
                        <div>
                            <strong>José · 2x1 café</strong>
                            <em>hace 18 min</em>
                        </div>
                        <b>✓ OK</b>
                    </li>
                    <li>
                        <span class="dn-mock-avatar" style="--a:#fde68a">A</span>
                        <div>
                            <strong>Ana · DEMO15</strong>
                            <em>hace 41 min</em>
                        </div>
                        <b>✓ OK</b>
                    </li>
                @else
                    <li>
                        <span class="dn-mock-avatar" style="--a:#fecdd3">P</span>
                        <div>
                            <strong>Panadería Luna</strong>
                            <em>solicitud</em>
                        </div>
                        <b>Ver</b>
                    </li>
                    <li>
                        <span class="dn-mock-avatar" style="--a:#bbf7d0">C</span>
                        <div>
                            <strong>Café Centro</strong>
                            <em>cupón nuevo</em>
                        </div>
                        <b>Ver</b>
                    </li>
                    <li>
                        <span class="dn-mock-avatar" style="--a:#fde68a">T</span>
                        <div>
                            <strong>Tacos El Sol</strong>
                            <em>solicitud</em>
                        </div>
                        <b>Ver</b>
                    </li>
                @endif
            </ul>
        </div>

        {{-- Cupón ticket --}}
        <div class="dn-mock dn-mock-mid">
            <div class="dn-mock-status">
                <span>9:41</span>
                <i></i>
            </div>
            <div class="dn-mock-ticket">
                <div class="dn-mock-ticket-brand">
                    <span class="dn-mock-logo">D%</span>
                    <em>{{ $isNegocio ? 'Tu oferta' : 'Destacado' }}</em>
                </div>
                <strong class="dn-mock-ticket-off">{{ $isNegocio ? '15% OFF' : '24h' }}</strong>
                <p class="dn-mock-ticket-desc">{{ $isNegocio ? 'En tu próxima compra' : 'Cupones en revisión' }}</p>
                <div class="dn-mock-ticket-dash"></div>
                <div class="dn-mock-ticket-foot">
                    <div>
                        <em>Código</em>
                        <strong>{{ $isNegocio ? 'DEMO15' : 'MODERA' }}</strong>
                    </div>
                    <div class="dn-mock-qr" aria-hidden="true">
                        <span></span><span></span><span></span><span></span>
                        <span></span><span></span><span></span><span></span>
                        <span></span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Panel stats --}}
        <div class="dn-mock dn-mock-front">
            <div class="dn-mock-status">
                <span>9:41</span>
                <i></i>
            </div>
            <div class="dn-mock-panel-top">
                <div>
                    <em>{{ $isNegocio ? 'Tu comercio' : 'Admin' }}</em>
                    <strong>{{ $isNegocio ? 'Panel' : 'Control' }}</strong>
                </div>
                <span class="dn-mock-logo sm">D%</span>
            </div>
            <div class="dn-mock-stats">
                <div class="dn-mock-stat">
                    <em>{{ $isNegocio ? 'Activos' : 'Comercios' }}</em>
                    <strong>{{ $isNegocio ? '12' : '86' }}</strong>
                    <span class="dn-mock-up">+3</span>
                    <div class="dn-mock-bars" aria-hidden="true">
                        <i style="--h:40%"></i><i style="--h:55%"></i><i style="--h:35%"></i>
                        <i style="--h:70%"></i><i style="--h:85%"></i><i style="--h:60%"></i>
                    </div>
                </div>
                <div class="dn-mock-stat accent">
                    <em>{{ $isNegocio ? 'Canjes' : 'Canjes hoy' }}</em>
                    <strong>{{ $isNegocio ? '48' : '312' }}</strong>
                    <span class="dn-mock-up">+12%</span>
                    <div class="dn-mock-bars rose" aria-hidden="true">
                        <i style="--h:30%"></i><i style="--h:45%"></i><i style="--h:50%"></i>
                        <i style="--h:65%"></i><i style="--h:80%"></i><i style="--h:95%"></i>
                    </div>
                </div>
            </div>
            <div class="dn-mock-cta">{{ $isNegocio ? 'Canjear cupón' : 'Revisar cola' }}</div>
        </div>
    </div>

    <div class="dn-login-checks">
        @if ($isNegocio)
            <div><span>✓</span> Cupón con código y QR en minutos</div>
            <div><span>✓</span> Canje con el teléfono del cliente</div>
            <div><span>✓</span> Tendencia y cupones por vencer</div>
        @else
            <div><span>✓</span> Moderación de solicitudes de negocios</div>
            <div><span>✓</span> Control de cupones activos y vencidos</div>
            <div><span>✓</span> Reportes de canjes por comercio</div>
        @endif
    </div>
</aside>
