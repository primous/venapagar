@props([
    'universe' => 'lena',
    'cartCount' => 0,
    'categories' => [],
])

@php
    $isPs5 = $universe === 'ps5';
    $home = $isPs5 ? url('/ps5') : url('/');
    $searchUrl = $isPs5 ? url('/ps5/buscar') : url('/buscar');

    $navLinks = $isPs5
        ? [
            ['label' => 'Inicio', 'href' => url('/ps5'), 'active' => request()->is('ps5')],
            ['label' => 'Consolas', 'href' => url('/ps5/c/consolas'), 'active' => request()->is('ps5/c/consolas*')],
            ['label' => 'Juegos', 'href' => url('/ps5/c/juegos'), 'active' => request()->is('ps5/c/juegos*')],
            ['label' => 'Accesorios', 'href' => url('/ps5/c/accesorios-ps5'), 'active' => request()->is('ps5/c/accesorios*')],
            ['label' => 'Mandos', 'href' => url('/ps5/buscar?q=DualSense'), 'active' => false],
            ['label' => 'Top 10', 'href' => url('/ps5#top10'), 'active' => false],
            ['label' => 'Arma tu pack', 'href' => url('/ps5#pack'), 'active' => false],
            ['label' => 'Contacto', 'href' => url('/contacto'), 'active' => request()->is('contacto')],
        ]
        : [
            ['label' => 'Inicio', 'href' => url('/'), 'active' => request()->is('/')],
            ['label' => 'Leña', 'href' => url('/c/lena'), 'active' => request()->is('c/lena*')],
            ['label' => 'Pellets', 'href' => url('/c/pellets'), 'active' => request()->is('c/pellets*')],
            ['label' => 'Estufas', 'href' => url('/c/estufas'), 'active' => request()->is('c/estufas*')],
            ['label' => 'Briquetas', 'href' => url('/c/briquetas'), 'active' => request()->is('c/briquetas*')],
            ['label' => 'Troncos', 'href' => url('/c/troncos'), 'active' => request()->is('c/troncos*')],
            ['label' => 'Accesorios', 'href' => url('/c/accesorios'), 'active' => request()->is('c/accesorios*')],
            ['label' => 'Plan Invierno', 'href' => url('/plan-invierno'), 'active' => request()->is('plan-invierno')],
            ['label' => 'Contacto', 'href' => url('/contacto'), 'active' => request()->is('contacto')],
        ];
@endphp

<header
    x-data="{ mobileOpen: false }"
    @keydown.escape.window="mobileOpen = false"
    class="sticky top-0 z-40"
>
    {{-- 1. Utility bar --}}
    <div class="hidden md:block bg-hero text-white/80 text-xs border-b border-white/10">
        <x-layout.container class="flex items-center justify-between h-9">
            <p class="flex items-center gap-2">
                <x-ui.icon name="zap" class="w-3.5 h-3.5 text-secondary" />
                @if ($isPs5)
                    <span>Arma tu pack de 3 artículos o más y ahorra un <span class="font-bold text-secondary">10 %</span> · Envío 24/48 h</span>
                @else
                    <span>10 % de descuento en pedidos desde 150 € · Código: <span class="font-bold text-secondary">INVIERNO10</span></span>
                @endif
            </p>
            <div class="flex items-center gap-6">
                <a href="{{ url('/cuenta') }}" class="inline-flex items-center gap-1.5 hover:text-white transition-colors">
                    <x-ui.icon name="truck" class="w-3.5 h-3.5" /> Seguir pedido
                </a>
                <a href="{{ url('/faq') }}" class="inline-flex items-center gap-1.5 hover:text-white transition-colors">
                    <x-ui.icon name="help-circle" class="w-3.5 h-3.5" /> Ayuda
                </a>
                <a href="{{ $isPs5 ? url('/') : url('/ps5') }}" class="inline-flex items-center gap-1.5 hover:text-white transition-colors">
                    <x-ui.icon name="{{ $isPs5 ? 'flame' : 'gamepad' }}" class="w-3.5 h-3.5" /> {{ $isPs5 ? 'Leña & Calor' : 'PlayStation' }}
                </a>
                <span class="inline-flex items-center gap-1.5 text-white/80">
                    <x-ui.icon name="globe" class="w-3.5 h-3.5" /> España (EUR)
                </span>
            </div>
        </x-layout.container>
    </div>

    {{-- 2. Main bar: logo · search · actions --}}
    <div class="bg-hero text-white">
        <x-layout.container class="flex items-center gap-4 lg:gap-10 h-16 lg:h-[76px]">
            <button
                type="button"
                @click="mobileOpen = true"
                :aria-expanded="mobileOpen.toString()"
                aria-controls="store-mobile-drawer"
                aria-label="Abrir menú de navegación"
                class="lg:hidden inline-flex items-center justify-center w-11 h-11 -ml-2 rounded-[var(--radius-control)] text-white hover:bg-white/10 cursor-pointer"
            >
                <x-ui.icon name="menu" class="w-6 h-6" />
            </button>

            <a href="{{ $home }}" class="shrink-0" aria-label="VenaPagar — inicio">
                <x-ui.logo tone="light" :tagline="$isPs5 ? 'PlayStation 5' : 'Leña · Pellets · Estufas'" />
            </a>

            <form action="{{ $searchUrl }}" method="GET" role="search" class="hidden lg:flex flex-1 max-w-[560px] h-11 rounded-[var(--radius-control)] bg-white overflow-hidden">
                <label for="store-search" class="sr-only">Buscar productos</label>
                <input
                    id="store-search"
                    type="search"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="{{ $isPs5 ? 'Buscar consolas, juegos, mandos o accesorios...' : 'Buscar leña, pellets, estufas o briquetas...' }}"
                    class="flex-1 px-4 text-sm text-ink placeholder:text-muted bg-transparent focus:outline-none"
                >
                <button type="submit" aria-label="Buscar" class="w-14 bg-primary text-on-primary hover:bg-primary-hover transition-colors inline-flex items-center justify-center cursor-pointer">
                    <x-ui.icon name="search" class="w-5 h-5" />
                </button>
            </form>

            <div class="ml-auto flex items-center gap-2 sm:gap-6">
                <a href="{{ url('/cuenta') }}" class="hidden sm:flex items-center gap-2.5 hover:text-secondary transition-colors min-h-[44px]">
                    <x-ui.icon name="user" class="w-6 h-6" />
                    <span class="hidden xl:flex flex-col leading-tight">
                        <span class="text-xs font-semibold">Mi cuenta</span>
                        <span class="text-[11px] text-white/60">{{ auth()->check() ? 'Pedidos y facturas' : 'Iniciar sesión' }}</span>
                    </span>
                </a>

                <a href="{{ $isPs5 ? url('/ps5#pack') : url('/plan-invierno') }}" class="hidden md:flex items-center gap-2.5 hover:text-secondary transition-colors min-h-[44px]">
                    <x-ui.icon name="{{ $isPs5 ? 'package' : 'calendar' }}" class="w-6 h-6" />
                    <span class="hidden xl:block text-xs font-semibold">{{ $isPs5 ? 'Arma tu pack' : 'Plan Invierno' }}</span>
                </a>

                <button
                    type="button"
                    @click="$dispatch('open-cart')"
                    aria-label="Abrir carrito"
                    class="flex items-center gap-2.5 hover:text-secondary transition-colors min-h-[44px] min-w-[44px] cursor-pointer"
                >
                    <span class="relative">
                        <x-ui.icon name="shopping-cart" class="w-6 h-6" />
                        <span
                            x-data="{ count: {{ (int) $cartCount }} }"
                            @cart-updated.window="count = $event.detail.count"
                            x-text="count"
                            class="absolute -top-2 -right-2.5 inline-flex items-center justify-center min-w-[18px] h-[18px] px-1 rounded-full bg-primary text-on-primary text-[10px] font-bold tabular-nums"
                        >{{ (int) $cartCount }}</span>
                    </span>
                    <span class="hidden xl:block text-xs font-semibold">Carrito</span>
                </button>
            </div>
        </x-layout.container>
    </div>

    {{-- 3. Navigation bar --}}
    <div class="hidden lg:block bg-bg border-b border-line/50">
        <x-layout.container class="flex items-stretch h-12">
            <a href="{{ $isPs5 ? url('/ps5/buscar') : url('/c/lena') }}" class="w-[248px] shrink-0 flex items-center gap-3 pr-6 border-r border-line/50 text-sm font-bold text-ink hover:text-primary transition-colors">
                <x-ui.icon name="menu" class="w-5 h-5" />
                Todas las categorías
            </a>

            <nav aria-label="Navegación principal" class="flex items-stretch gap-6 pl-6">
                @foreach ($navLinks as $item)
                    <a
                        href="{{ $item['href'] }}"
                        @if ($item['active']) aria-current="page" @endif
                        class="relative flex items-center text-sm font-semibold transition-colors {{ $item['active'] ? 'text-primary' : 'text-ink hover:text-primary' }}"
                    >
                        {{ $item['label'] }}
                        @if ($item['active'])
                            <span class="absolute inset-x-0 bottom-0 h-0.5 bg-primary" aria-hidden="true"></span>
                        @endif
                    </a>
                @endforeach
            </nav>

            <a href="{{ $isPs5 ? url('/ps5#pack') : url('/asesoramiento-estufas') }}" class="ml-auto pl-6 hidden 2xl:flex items-center text-sm font-bold text-primary hover:text-primary-hover">
                {{ $isPs5 ? 'Ahorra un 10 % en pack' : 'Asesoramiento gratuito' }}
            </a>
        </x-layout.container>
    </div>

    {{-- Mobile drawer --}}
    <div
        id="store-mobile-drawer"
        x-show="mobileOpen"
        x-trap.inert.noscroll="mobileOpen"
        x-cloak
        role="dialog"
        aria-modal="true"
        aria-label="Menú"
        class="fixed inset-0 z-50 lg:hidden flex"
    >
        <div x-show="mobileOpen" x-transition.opacity @click="mobileOpen = false" class="fixed inset-0 bg-black/50" aria-hidden="true"></div>

        <div
            x-show="mobileOpen"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="-translate-x-full"
            x-transition:enter-end="translate-x-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="translate-x-0"
            x-transition:leave-end="-translate-x-full"
            class="relative w-full max-w-xs bg-bg h-full flex flex-col overflow-y-auto"
        >
            <div class="flex items-center justify-between px-5 h-16 bg-hero text-white">
                <x-ui.logo tone="light" size="sm" />
                <button type="button" @click="mobileOpen = false" aria-label="Cerrar menú" class="inline-flex items-center justify-center w-11 h-11 -mr-2 rounded-[var(--radius-control)] hover:bg-white/10 cursor-pointer">
                    <x-ui.icon name="x" class="w-5 h-5" />
                </button>
            </div>

            <div class="p-5 space-y-5">
                <form action="{{ $searchUrl }}" method="GET" role="search" class="flex h-11 rounded-[var(--radius-control)] border border-line overflow-hidden">
                    <label for="store-mobile-search" class="sr-only">Buscar</label>
                    <input id="store-mobile-search" type="search" name="q" placeholder="Buscar..." class="flex-1 px-3 text-sm text-ink focus:outline-none">
                    <button type="submit" aria-label="Buscar" class="w-12 bg-primary text-on-primary inline-flex items-center justify-center">
                        <x-ui.icon name="search" class="w-4 h-4" />
                    </button>
                </form>

                <nav aria-label="Menú móvil" class="divide-y divide-line/40">
                    @foreach ($navLinks as $item)
                        <a
                            href="{{ $item['href'] }}"
                            @if ($item['active']) aria-current="page" @endif
                            class="flex items-center justify-between py-3 text-sm font-semibold min-h-[44px] {{ $item['active'] ? 'text-primary' : 'text-ink' }}"
                        >
                            {{ $item['label'] }}
                            <x-ui.icon name="chevron-right" class="w-4 h-4 text-muted" />
                        </a>
                    @endforeach
                </nav>

                <div class="pt-2 space-y-1 text-sm">
                    <a href="{{ url('/cuenta') }}" class="flex items-center gap-3 py-2.5 font-semibold text-ink"><x-ui.icon name="user" class="w-5 h-5" /> Mi cuenta</a>
                    <a href="{{ url('/faq') }}" class="flex items-center gap-3 py-2.5 font-semibold text-ink"><x-ui.icon name="help-circle" class="w-5 h-5" /> Ayuda</a>
                    <a href="{{ $isPs5 ? url('/') : url('/ps5') }}" class="flex items-center gap-3 py-2.5 font-semibold text-ink"><x-ui.icon name="{{ $isPs5 ? 'flame' : 'gamepad' }}" class="w-5 h-5" /> {{ $isPs5 ? 'Leña & Calor' : 'PlayStation' }}</a>
                </div>
            </div>
        </div>
    </div>
</header>
