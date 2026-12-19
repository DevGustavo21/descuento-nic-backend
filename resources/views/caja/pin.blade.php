@extends('caja.layout')

@section('title', $business->name)

@section('content')
    <header class="caja-head">
        <img class="caja-logo" src="{{ $business->logoUrl() }}" alt="{{ $business->name }}">
        <h1>{{ $business->name }}</h1>
        <p>Ingresá tu PIN de 4 dígitos</p>
    </header>

    <form method="POST" action="{{ route('caja.login', ['code' => $business->team_code]) }}" class="caja-form" id="pin-form" novalidate>
        @csrf

        <label for="pin" class="caja-sr">PIN</label>
        <input
            id="pin"
            name="pin"
            type="password"
            inputmode="numeric"
            pattern="[0-9]{4}"
            maxlength="4"
            autocomplete="off"
            class="caja-pin-input"
            autofocus
            required
        >

        <div class="caja-dots @error('pin') is-invalid @enderror" aria-hidden="true">
            <span></span><span></span><span></span><span></span>
        </div>

        @error('pin')
            <p class="caja-error caja-error-center" role="alert">{{ $message }}</p>
        @enderror

        <div class="caja-pad" role="group" aria-label="Teclado numérico">
            @foreach ([1, 2, 3, 4, 5, 6, 7, 8, 9] as $digit)
                <button type="button" data-digit="{{ $digit }}">{{ $digit }}</button>
            @endforeach
            <span></span>
            <button type="button" data-digit="0">0</button>
            <button type="button" data-action="delete" aria-label="Borrar">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 5H9l-6 7 6 7h12a1 1 0 0 0 1-1V6a1 1 0 0 0-1-1z"/><path d="m16 9-5 6M11 9l5 6"/></svg>
            </button>
        </div>
    </form>
@endsection

@push('scripts')
    <script>
        (() => {
            const form = document.getElementById('pin-form');
            const input = document.getElementById('pin');
            const dots = form.querySelectorAll('.caja-dots span');
            let submitting = false;

            const render = () => {
                dots.forEach((dot, i) => dot.classList.toggle('is-filled', i < input.value.length));
                if (input.value.length === 4 && ! submitting) {
                    submitting = true;
                    form.classList.add('is-submitting');
                    setTimeout(() => form.submit(), 120);
                }
            };

            input.addEventListener('input', () => {
                input.value = input.value.replace(/\D/g, '').slice(0, 4);
                render();
            });

            form.querySelectorAll('[data-digit]').forEach((btn) => btn.addEventListener('click', () => {
                if (input.value.length < 4) {
                    input.value += btn.dataset.digit;
                    render();
                }
            }));

            form.querySelector('[data-action="delete"]').addEventListener('click', () => {
                input.value = input.value.slice(0, -1);
                render();
            });
        })();
    </script>
@endpush
