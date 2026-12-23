@props([
    'universe' => null,
    'title' => 'VenaPagar — Leña seca, Pellets certificados y Estufas en España',
    'description' => 'Compra leña seca, pellets certificados, briquetas y estufas con entrega programada con cita en toda España.',
    'canonical' => null,
    'jsonLd' => null,
    'cartCount' => 0,
    'categories' => [],
])

@php
    $resolvedUniverse = $universe ?? \App\Support\CurrentUniverse::get()->value;
@endphp

<!DOCTYPE html>
<html lang="es" data-universe="{{ $resolvedUniverse }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=AW-18642806044"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());

      gtag('config', 'AW-18642806044');
    </script>

    <x-layout.seo
        :title="$title"
        :description="$description"
        :canonical="$canonical"
        :json-ld="$jsonLd"
    />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

</head>
<body class="min-h-screen flex flex-col bg-bg text-ink antialiased">
    <a
        href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:px-4 focus:py-2.5 focus:rounded-[var(--radius-control)] focus:bg-primary focus:text-on-primary focus:font-semibold"
    >
        Saltar al contenido principal
    </a>

    <x-layout.store-header :universe="$resolvedUniverse" :cart-count="$cartCount" :categories="$categories" />

    @if (session('status') || session('error'))
        <x-layout.container class="pt-4">
            @if (session('status'))
                <x-ui.alert variant="success">{{ session('status') }}</x-ui.alert>
            @endif
            @if (session('error'))
                <x-ui.alert variant="danger">{{ session('error') }}</x-ui.alert>
            @endif
        </x-layout.container>
    @endif

    <main id="main-content" class="flex-1">
        {{ $slot }}
    </main>

    <x-layout.store-footer :universe="$resolvedUniverse" />

    {{-- Slide-over Cart Drawer Shell (wired to Livewire CartDrawer in backend step) --}}
    <div
        x-data="{ open: false }"
        @open-cart.window="open = true"
        @close-cart.window="open = false"
        @keydown.escape.window="open = false"
        x-show="open"
        x-trap.inert.noscroll="open"
        x-cloak
        role="dialog"
        aria-modal="true"
        aria-label="Carrito de compra"
        class="fixed inset-0 z-50 flex justify-end"
    >
        <div
            x-show="open"
            x-transition.opacity
            @click="open = false"
            class="fixed inset-0 bg-black/50"
            aria-hidden="true"
        ></div>

        <div
            x-show="open"
            x-transition:enter="transition ease-out duration-250"
            x-transition:enter-start="translate-x-full"
            x-transition:enter-end="translate-x-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="translate-x-0"
            x-transition:leave-end="translate-x-full"
            class="relative w-full max-w-md bg-bg h-full flex flex-col justify-between border-l border-line p-6 overflow-y-auto"
            style="box-shadow: var(--shadow-float);"
        >
            <div class="flex items-center justify-between pb-4 border-b border-line/60">
                <h2 class="text-lg font-extrabold text-ink">Tu carrito VenaPagar</h2>
                <button
                    type="button"
                    @click="open = false"
                    aria-label="Cerrar carrito"
                    class="inline-flex items-center justify-center w-11 h-11 rounded-[var(--radius-control)] border border-line/70 text-ink hover:bg-surface cursor-pointer"
                >
                    <x-ui.icon name="x" class="w-5 h-5" />
                </button>
            </div>

            <div class="flex-1 py-6">
                @if (isset($cartDrawer))
                    {{ $cartDrawer }}
                @else
                    <livewire:cart-drawer />
                @endif
            </div>

            <div class="pt-4 border-t border-line/60 space-y-2">
                <x-ui.button :href="url('/carrito')" variant="secondary" :full-width="true">Ver carrito completo</x-ui.button>
                <x-ui.button :href="url('/checkout')" variant="primary" :full-width="true">Finalizar pedido</x-ui.button>
            </div>
        </div>
    </div>

    @livewireScripts
</body>
</html>
