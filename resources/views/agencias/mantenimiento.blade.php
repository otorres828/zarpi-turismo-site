<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $nombre }} | En mantenimiento</title>
    {{-- Independiente del layout público: no carga catálogo, sesión de Livewire ni navegación de compra. --}}
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; min-height: 100svh; display: grid; place-items: center; padding: 24px; background: #f5f8fc; color: #091c3b; font-family: system-ui, sans-serif; }
        main { width: 100%; max-width: 560px; padding: clamp(28px, 6vw, 52px); border: 1px solid #dfe8f3; border-radius: 24px; background: #fff; text-align: center; box-shadow: 0 16px 48px #091c3b08; }
        .logo { display: block; width: auto; max-width: min(100%, 240px); height: 80px; object-fit: contain; margin: 0 auto 28px; }
        .agencia { margin: 0 0 24px; font-size: 20px; font-weight: 700; }
        .icono { display: grid; place-items: center; width: 64px; height: 64px; margin: 0 auto 24px; border-radius: 50%; background: #eaf5ff; color: #0877d1; }
        h1 { margin: 0 0 16px; font-size: clamp(25px, 5vw, 34px); line-height: 1.2; letter-spacing: -.8px; }
        p { margin: 0; color: #637189; line-height: 1.7; }
        .aviso { margin-top: 12px; font-size: 14px; }
    </style>
</head>
<body>

    <main>

        @if ($logo)

            <img class="logo" src="{{ $logo }}" alt="{{ $nombre }}">

        @else

            <p class="agencia">{{ $nombre }}</p>

        @endif

        <div class="icono" aria-hidden="true">

            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 8v4l3 2"/><circle cx="12" cy="12" r="9"/>
            </svg>

        </div>

        <h1>Estamos en mantenimiento</h1>
        <p>La tienda de {{ $nombre }} no está disponible temporalmente.</p>
        <p class="aviso">Por favor, vuelve a intentarlo más tarde.</p>

    </main>

</body>
</html>
