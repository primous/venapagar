@props([
    'code',
    'title',
    'message',
])
<!DOCTYPE html>
@php
    try { $errorUniverse = \App\Support\CurrentUniverse::get()->value; } catch (\Throwable $e) { $errorUniverse = 'lena'; }
@endphp
<html lang="es" data-universe="{{ $errorUniverse }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $code }} — {{ $title }} | VenaPagar</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-surface text-ink flex items-center justify-center p-4">
    <main class="max-w-lg w-full rounded-xl border border-line/50 bg-bg p-8 sm:p-10 text-center space-y-4">
        <p class="text-xs font-bold uppercase tracking-wider text-muted tabular-nums">Error {{ $code }}</p>
        <h1 class="heading-section text-ink">{{ $title }}</h1>
        <p class="text-sm md:text-base text-muted">{{ $message }}</p>
        <div class="flex justify-center pt-2">
            <a href="{{ url($errorUniverse === 'ps5' ? '/ps5' : '/') }}" class="inline-flex items-center justify-center px-6 py-3 rounded-lg bg-primary text-on-primary hover:bg-primary-hover text-sm font-bold min-h-[44px]">
                Volver al inicio
            </a>
        </div>
    </main>
</body>
</html>
