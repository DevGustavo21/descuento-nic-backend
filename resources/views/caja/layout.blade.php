<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="robots" content="noindex">
    <title>@yield('title', 'Caja') · DescuentoNic</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700;9..40,800&display=swap">
    <link rel="stylesheet" href="{{ asset('css/caja.css') }}?v=1">
</head>
<body>
    <main class="caja">
        <a class="caja-brand" href="{{ url('/caja') }}">
            <span class="caja-brand-mark">D%</span>
            <span>Descuento<b>Nic</b></span>
        </a>

        <section class="caja-card">
            @yield('content')
        </section>

        <p class="caja-foot">¿Sos el dueño? <a href="{{ url('/negocio/login') }}">Entrá con tu correo</a></p>
    </main>
    @stack('scripts')
</body>
</html>
