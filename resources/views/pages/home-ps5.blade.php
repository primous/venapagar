@php
    $catIcons = ['consolas' => 'gamepad', 'juegos' => 'star', 'accesorios-ps5' => 'sliders'];
    $catSlug = fn ($c) => basename(parse_url($c['href'], PHP_URL_PATH));
    $percent = (int) ($packDiscountPercent ?? 10);
    $minItems = (int) ($packMinItems ?? 3);

    $sideExtra = [
        ['icon' => 'gamepad', 'label' => 'Mandos DualSense', 'href' => url('/ps5/buscar?q=DualSense')],
        ['icon' => 'zap', 'label' => 'Realidad virtual', 'href' => url('/ps5/buscar?q=VR2')],
        ['icon' => 'download', 'label' => 'Soportes y carga', 'href' => url('/ps5/buscar?q=Soporte')],
        ['icon' => 'headset', 'label' => 'Auriculares', 'href' => url('/ps5/buscar?q=Auriculares')],
    ];

    $slides = [
        [
            'kicker' => isset($ps5ProPrice) ? 'PS5 Pro · '.number_format($ps5ProPrice, 2, ',', '.').' €' : 'PS5 Pro',
            'title' => 'Más potencia, más juego',
            'text' => 'La PS5 más potente, con envío en 24/48 h y garantía oficial en España.',
            'cta' => 'Ver consolas',
            'href' => url('/ps5/c/consolas'),
            'image' => 'images/products/ps5-pro.jpg',
            'alt' => 'Consola PlayStation 5',
        ],
        [
            'kicker' => 'Juegos PS5',
            'title' => 'Los juegos del momento',
            'text' => 'Ghost of Yōtei, Death Stranding 2, Marvel: Lobezno, 007 First Light y más, con envío gratis.',
            'cta' => 'Ver juegos',
            'href' => url('/ps5/c/juegos'),
            'image' => 'images/products/banner-ps5-juegos-lobezno.jpg',
            'alt' => 'Juegos de PlayStation 5',
        ],
        [
            'kicker' => "−{$percent} % desde {$minItems} artículos",
            'title' => 'Arma tu pack y ahorra',
            'text' => 'Consola, juegos y mando en un mismo pedido. El descuento se aplica solo.',
            'cta' => 'Configurar pack',
            'href' => '#pack',
            'image' => 'images/products/ps5-dualsense-edge.jpg',
            'alt' => 'Mando DualSense',
        ],
    ];

    $trust = [
        ['icon' => 'truck', 'title' => 'Envío 24/48 h', 'text' => 'Con seguimiento del pedido'],
        ['icon' => 'badge-check', 'title' => 'Producto oficial', 'text' => 'Precintado y con factura'],
        ['icon' => 'shield-check', 'title' => 'Garantía España', 'text' => 'Garantía oficial del fabricante'],
        ['icon' => 'rotate-ccw', 'title' => 'Devoluciones', 'text' => '14 días para cambiar de opinión'],
    ];

    $tiles = [
        ['label' => 'Consolas', 'href' => url('/ps5/c/consolas'), 'image' => 'images/products/ps5-slim-standard.jpg'],
        ['label' => 'Juegos', 'href' => url('/ps5/c/juegos'), 'image' => 'images/products/banner-ps5-juegos-lobezno.jpg'],
        ['label' => 'Mandos', 'href' => url('/ps5/buscar?q=DualSense'), 'image' => 'images/products/real-mando-dualsense-edge-blanco-ps5-08.jpg'],
        ['label' => 'Realidad virtual', 'href' => url('/ps5/buscar?q=VR2'), 'image' => 'images/products/real-playstation-vr2-07.jpg'],
        ['label' => 'Soportes', 'href' => url('/ps5/buscar?q=Soporte'), 'image' => 'images/products/real-soporte-vertical-oficial-ps5-08.jpg'],
        ['label' => 'Accesorios', 'href' => url('/ps5/c/accesorios-ps5'), 'image' => 'images/products/real-pack-auriculares-pulse-elite-midnight-black-tarjeta-psn-50-07.jpg'],
    ];

    $banners = [
        ['title' => 'Juegos PS5', 'text' => 'Ghost of Yōtei, Lobezno y más', 'cta' => 'Ver juegos', 'href' => url('/ps5/c/juegos'), 'image' => 'images/products/banner-ps5-juegos-ghost.jpg', 'panel' => 'bg-primary text-white', 'muted' => 'text-white', 'btn' => 'bg-hero text-white hover:bg-black'],
        ['title' => 'DualSense Edge', 'text' => 'Mandos pro y ediciones limitadas', 'cta' => 'Ver mandos', 'href' => url('/ps5/buscar?q=DualSense'), 'image' => 'images/products/real-mando-dualsense-edicion-limitada-007-first-light-ps5-08.jpg', 'panel' => 'bg-hero text-white', 'muted' => 'text-white/80', 'btn' => 'bg-primary text-on-primary hover:bg-primary-hover'],
        ['title' => 'Sube de nivel', 'text' => 'PS VR2, auriculares, soportes y más', 'cta' => 'Ver accesorios', 'href' => url('/ps5/c/accesorios-ps5'), 'image' => 'images/products/ps5-portal.jpg', 'panel' => 'bg-surface text-ink', 'muted' => 'text-muted', 'btn' => 'bg-primary text-on-primary hover:bg-primary-hover'],
    ];

    $guides = [
        ['title' => '¿PS5 Slim, Digital o Pro?', 'text' => 'Compara lector de discos, potencia y precio de las 4 consolas.', 'cta' => 'Comparar consolas', 'href' => url('/ps5/c/consolas'), 'image' => 'images/products/ps5-digital.jpg'],
        ['title' => 'Cómo funciona el pack', 'text' => "Elige tu consola, completa {$minItems} artículos o más y el {$percent} % se aplica solo.", 'cta' => 'Armar mi pack', 'href' => '#pack', 'image' => 'images/products/ps5-dualsense-black.jpg'],
        ['title' => 'Envíos, garantía y devoluciones', 'text' => 'Todo lo que necesitas saber antes de comprar tu PS5.', 'cta' => 'Leer las respuestas', 'href' => url('/faq'), 'image' => 'images/products/ps5-disc-drive.jpg'],
    ];
@endphp

<x-layout.app
    universe="ps5"
    title="VenaPagar PlayStation — Consolas PS5, Juegos y Accesorios en España"
    description="PS5 Pro, PS5 Slim, juegos de PS5, mandos DualSense y packs configurables con descuento automático y envío 24/48 h."
    :cart-count="$cartCount ?? 0"
    :categories="$navCategories ?? []"
    :json-ld="$jsonLd ?? null"
>
    {{-- 1. Categories · hero · service row --}}
    <section class="bg-bg">
        <x-layout.container class="grid lg:grid-cols-[248px_1fr]">
            <aside class="hidden lg:flex flex-col border-r border-line/50 py-4 pr-6" aria-label="Categorías">
                <ul>
                    @foreach ($categories as $cat)
                        <li>
                            <a href="{{ $cat['href'] }}" class="flex items-center gap-3.5 py-2.5 text-sm text-ink hover:text-primary transition-colors">
                                <x-ui.icon :name="$catIcons[$catSlug($cat)] ?? 'gamepad'" class="w-5 h-5" />
                                <span class="flex-1">{{ $cat['name'] }}</span>
                                <span class="text-xs text-muted tabular-nums">{{ $cat['count'] }}</span>
                            </a>
                        </li>
                    @endforeach
                    <li class="mt-2 pt-2 border-t border-line/50"></li>
                    @foreach ($sideExtra as $x)
                        <li>
                            <a href="{{ $x['href'] }}" class="flex items-center gap-3.5 py-2.5 text-sm text-ink hover:text-primary transition-colors">
                                <x-ui.icon :name="$x['icon']" class="w-5 h-5" /> {{ $x['label'] }}
                            </a>
                        </li>
                    @endforeach
                    <li>
                        <a href="#pack" class="flex items-center gap-3.5 py-2.5 text-sm text-ink hover:text-primary transition-colors">
                            <x-ui.icon name="package" class="w-5 h-5" /> Arma tu pack
                        </a>
                    </li>
                </ul>
                <a href="{{ url('/ps5/buscar') }}" class="mt-auto pt-4 inline-flex items-center gap-2 text-sm font-bold text-primary hover:text-primary-hover">
                    Ver todo el catálogo <x-ui.icon name="arrow-right" class="w-4 h-4" />
                </a>
            </aside>

            <div class="min-w-0 -mx-4 sm:mx-0">
                <div
                    x-data="{ i: 0, n: {{ count($slides) }}, go(k) { this.i = (k + this.n) % this.n } }"
                    class="grid sm:grid-cols-[minmax(0,5fr)_minmax(0,6fr)] bg-hero"
                    role="region"
                    aria-roledescription="carrusel"
                    aria-label="Destacados"
                >
                    <div class="flex flex-col justify-center px-6 py-10 sm:px-10 lg:px-12 min-h-[300px] lg:min-h-[400px]">
                        @foreach ($slides as $k => $s)
                            <div x-show="i === {{ $k }}" @if ($k > 0) x-cloak @endif aria-roledescription="diapositiva" aria-label="{{ $k + 1 }} de {{ count($slides) }}">
                                <p class="text-xs font-bold uppercase tracking-wider text-secondary">{{ $s['kicker'] }}</p>
                                <{{ $k === 0 ? 'h1' : 'h2' }} class="mt-3 text-white font-extrabold italic uppercase leading-[0.98] tracking-tight text-[2.25rem] lg:text-[2.9rem]">{{ $s['title'] }}</{{ $k === 0 ? 'h1' : 'h2' }}>
                                <p class="mt-4 text-sm text-white/80 max-w-[38ch]">{{ $s['text'] }}</p>
                                <a href="{{ $s['href'] }}" class="mt-6 inline-flex items-center gap-2 h-11 px-5 rounded-lg bg-primary text-on-primary text-sm font-bold hover:bg-primary-hover transition-colors">
                                    {{ $s['cta'] }} <x-ui.icon name="arrow-right" class="w-4 h-4" />
                                </a>
                            </div>
                        @endforeach

                        <div class="mt-8 flex items-center gap-3 text-white">
                            <button type="button" @click="go(i - 1)" aria-label="Anterior" class="w-10 h-10 rounded-lg border border-white/30 inline-flex items-center justify-center hover:border-white cursor-pointer">
                                <x-ui.icon name="chevron-left" class="w-5 h-5" />
                            </button>
                            <button type="button" @click="go(i + 1)" aria-label="Siguiente" class="w-10 h-10 rounded-lg border border-white/30 inline-flex items-center justify-center hover:border-white cursor-pointer">
                                <x-ui.icon name="chevron-right" class="w-5 h-5" />
                            </button>
                            <span class="ml-1 text-xs font-semibold tabular-nums text-white/80" aria-live="polite"><span x-text="i + 1">1</span> / {{ count($slides) }}</span>
                        </div>
                    </div>

                    <div class="relative bg-surface h-[220px] sm:h-auto">
                        @foreach ($slides as $k => $s)
                            <img
                                x-show="i === {{ $k }}"
                                @if ($k > 0) x-cloak @endif
                                src="{{ asset($s['image']) }}"
                                alt="{{ $s['alt'] }}"
                                width="1200"
                                height="896"
                                @if ($k === 0) fetchpriority="high" @else loading="lazy" @endif
                                class="absolute inset-0 w-full h-full object-cover"
                            >
                        @endforeach
                    </div>
                </div>

                <ul class="grid grid-cols-2 lg:grid-cols-4 border-b border-line/50 px-4 sm:px-0">
                    @foreach ($trust as $k => $t)
                        <li class="flex items-center gap-3.5 py-5 lg:px-6 {{ $k > 0 ? 'lg:border-l lg:border-line/50' : '' }}">
                            <x-ui.icon :name="$t['icon']" class="w-7 h-7 text-ink" />
                            <span class="leading-tight">
                                <span class="block text-sm font-bold text-ink">{{ $t['title'] }}</span>
                                <span class="block text-xs text-muted mt-1">{{ $t['text'] }}</span>
                            </span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </x-layout.container>
    </section>

    {{-- 2. Most wanted --}}
    <section class="bg-bg pt-12">
        <x-layout.container>
            <x-ui.section-heading title="Lo más buscado" subtitle="Consolas y accesorios que más se llevan." action-label="Ver todo" :action-href="url('/ps5/c/consolas')" />
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
                @foreach ($mostWanted as $product)
                    <x-ui.shop-card :product="$product" />
                @endforeach
            </div>
        </x-layout.container>
    </section>

    {{-- 3. Pack offer: one flat block --}}
    @if (count($packOffers))
        <section class="bg-bg pt-12">
            <x-layout.container>
                <div class="rounded-xl bg-primary text-white p-6 lg:p-8 grid lg:grid-cols-[minmax(0,320px)_1fr] gap-8 items-center">
                    <div>
                        <h2 class="text-white font-extrabold italic uppercase leading-none tracking-tight text-[2rem]">Arma tu pack</h2>
                        <p class="mt-5 text-[2.5rem] font-extrabold leading-none tabular-nums">−{{ $percent }} %</p>
                        <p class="mt-2 text-sm text-white">Desde {{ $minItems }} artículos con una consola. Se aplica solo en tu carrito.</p>
                        <a href="#pack" class="mt-6 inline-flex items-center gap-2 h-11 px-5 rounded-lg bg-white text-ink text-sm font-bold hover:bg-surface transition-colors">
                            Configurar pack <x-ui.icon name="arrow-right" class="w-4 h-4" />
                        </a>
                    </div>

                    <ul class="grid grid-cols-2 md:grid-cols-4 gap-x-5 gap-y-6">
                        @foreach ($packOffers as $o)
                            <li class="relative">
                                <div class="aspect-[4/3] rounded-lg overflow-hidden bg-surface">
                                    @if ($o['image'])
                                        <img src="{{ asset($o['image']) }}" alt="{{ $o['title'] }}" width="400" height="300" loading="lazy" class="w-full h-full object-cover">
                                    @endif
                                </div>
                                <a href="{{ $o['href'] }}" class="mt-3 block text-sm font-semibold text-white line-clamp-1 after:absolute after:inset-0 hover:underline">{{ $o['title'] }}</a>
                                <p class="mt-1 flex items-baseline gap-2 tabular-nums">
                                    <span class="text-base font-extrabold">{{ number_format($o['promo_price'], 2, ',', '.') }} €</span>
                                    <span class="text-xs line-through">{{ number_format($o['price'], 2, ',', '.') }} €</span>
                                </p>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </x-layout.container>
        </section>
    @endif

    {{-- 4. Top 10 (hidden while no game is ranked) --}}
    @if (count($topGames))
    <section id="top10" class="bg-bg pt-12 scroll-mt-40">
        <x-layout.container>
            <x-ui.section-heading title="Top 10 juegos en España" subtitle="Los lanzamientos que más se juegan ahora mismo." action-label="Ver todo" :action-href="url('/ps5/c/juegos')" />
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
                @foreach ($topGames as $product)
                    <x-ui.shop-card :product="$product" />
                @endforeach
            </div>
        </x-layout.container>
    </section>
    @endif

    {{-- 5. Categories --}}
    <section class="bg-bg pt-12">
        <x-layout.container>
            <x-ui.section-heading title="Compra por categoría" subtitle="Todo para tu PS5 en un solo sitio." action-label="Ver todo" :action-href="url('/ps5/buscar')" />
            <ul class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
                @foreach ($tiles as $tile)
                    <li>
                        <a href="{{ $tile['href'] }}" class="group block rounded-xl bg-surface p-3 border border-transparent hover:border-ink/30 transition-colors">
                            <div class="aspect-[4/3] rounded-lg overflow-hidden bg-bg">
                                <img src="{{ asset($tile['image']) }}" alt="" width="400" height="300" loading="lazy" class="w-full h-full object-cover">
                            </div>
                            <p class="mt-3 text-sm font-bold text-ink group-hover:text-primary transition-colors">{{ $tile['label'] }}</p>
                        </a>
                    </li>
                @endforeach
            </ul>
        </x-layout.container>
    </section>

    {{-- 6. Three flat banners --}}
    <section class="bg-bg pt-6">
        <x-layout.container>
            <ul class="grid md:grid-cols-3 gap-3">
                @foreach ($banners as $b)
                    <li>
                        <a href="{{ $b['href'] }}" class="grid grid-cols-[minmax(0,1.15fr)_minmax(0,1fr)] h-[160px] rounded-xl overflow-hidden {{ $b['panel'] }}">
                            <div class="flex flex-col justify-center p-5">
                                <p class="font-extrabold italic uppercase leading-[1.02] tracking-tight text-[1.3rem]">{{ $b['title'] }}</p>
                                <p class="mt-1.5 text-xs {{ $b['muted'] }}">{{ $b['text'] }}</p>
                                <span class="mt-4 self-start inline-flex items-center gap-1.5 h-9 px-3.5 rounded-lg text-xs font-bold transition-colors {{ $b['btn'] }}">
                                    {{ $b['cta'] }} <x-ui.icon name="arrow-right" class="w-3.5 h-3.5" />
                                </span>
                            </div>
                            <img src="{{ asset($b['image']) }}" alt="" width="1200" height="896" loading="lazy" class="w-full h-full object-cover">
                        </a>
                    </li>
                @endforeach
            </ul>
        </x-layout.container>
    </section>

    {{-- 7. Guides --}}
    <section class="bg-bg pt-12">
        <x-layout.container>
            <x-ui.section-heading title="Guías para elegir bien" subtitle="Resolvemos tus dudas antes de comprar." action-label="Ver todo" :action-href="url('/faq')" />
            <ul class="grid md:grid-cols-3 gap-3">
                @foreach ($guides as $g)
                    <li class="group relative grid grid-cols-[minmax(0,2fr)_minmax(0,3fr)] h-[140px] rounded-xl border border-line/50 overflow-hidden hover:border-ink/40 transition-colors">
                        <img src="{{ asset($g['image']) }}" alt="" width="400" height="300" loading="lazy" class="w-full h-full object-cover">
                        <div class="p-4 flex flex-col">
                            <h3 class="text-[15px] font-extrabold leading-snug text-ink">{{ $g['title'] }}</h3>
                            <p class="text-xs text-muted mt-1.5 line-clamp-2">{{ $g['text'] }}</p>
                            <a href="{{ $g['href'] }}" class="mt-auto inline-flex items-center gap-1.5 text-xs font-bold text-primary after:absolute after:inset-0">
                                {{ $g['cta'] }} <x-ui.icon name="arrow-right" class="w-3.5 h-3.5" />
                            </a>
                        </div>
                    </li>
                @endforeach
            </ul>
        </x-layout.container>
    </section>

    {{-- 8. Pack configurator --}}
    <x-sections.pack-builder
        bg="white"
        :consoles="$packConsoles"
        :games="$packGames"
        :controllers="$packControllers"
        :discount-percent="$packDiscountPercent ?? 10"
        :min-items="$packMinItems ?? 3"
    />
</x-layout.app>
