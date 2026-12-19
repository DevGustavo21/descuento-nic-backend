<div class="dn-canje-top">
    <div class="dn-canje-steps" role="list">
        <div class="dn-canje-step" role="listitem">
            <span>1</span>
            <div>
                <strong>Mostrar</strong>
                <em>Código o QR del cliente</em>
            </div>
        </div>
        <div class="dn-canje-step" role="listitem">
            <span>2</span>
            <div>
                <strong>Capturar</strong>
                <em>Escaneá o escribí el código</em>
            </div>
        </div>
        <div class="dn-canje-step" role="listitem">
            <span>3</span>
            <div>
                <strong>Confirmar</strong>
                <em>Teléfono y registrar canje</em>
            </div>
        </div>
    </div>

    @if ($preview)
        <div class="dn-canje-preview">
            <div>
                <p class="dn-canje-preview-kicker">Cupón detectado</p>
                <p class="dn-canje-preview-title">{{ $preview['title'] }}</p>
                <p class="dn-canje-preview-meta">{{ $preview['discount'] }} · quedan {{ $preview['remaining'] }} de {{ $preview['max'] }}</p>
            </div>
            <span class="dn-canje-preview-pill">Listo</span>
        </div>
    @endif
</div>
