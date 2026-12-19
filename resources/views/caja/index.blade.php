@extends('caja.layout')

@section('title', 'Acceso de equipo')

@section('content')
    <header class="caja-head">
        <h1>Acceso de equipo</h1>
        <p>Ingresá el código del negocio que te dio el dueño.</p>
    </header>

    <form method="POST" action="{{ route('caja.find') }}" class="caja-form" novalidate>
        @csrf
        <label for="code" class="caja-label">Código del negocio</label>
        <input
            id="code"
            name="code"
            type="text"
            value="{{ old('code') }}"
            class="caja-input caja-input-code @error('code') is-invalid @enderror"
            placeholder="Ej. FWFRRI"
            maxlength="12"
            autocomplete="off"
            autocapitalize="characters"
            autofocus
            required
        >
        @error('code')
            <p class="caja-error" role="alert">{{ $message }}</p>
        @enderror

        <button type="submit" class="caja-btn">Continuar</button>
    </form>
@endsection
