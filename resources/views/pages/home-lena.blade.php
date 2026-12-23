@php
    $catIcons = ['lena' => 'tree', 'pellets' => 'zap', 'estufas' => 'flame', 'briquetas' => 'package', 'troncos' => 'truck', 'accesorios' => 'sliders'];
    $catSlug = fn ($c) => basename(parse_url($c['href'], PHP_URL_PATH));

    $slides = [
        [
            'kicker' => 'Pellets DINplus / ENplus A1 · envío gratis',
            'title' => 'Menos ceniza, más calor',
            'text' => 'Marcas certificadas en sacos, BigBag y palets completos con entrega con cita en toda España.',
            'cta' => 'Ver pellets',
            'href' => url('/c/pellets'),
            'image' => 'images/products/pellets-woodstock-premium.jpg',
            'alt' => 'Sacos de pellets certificados',
        ],
        [
            'kicker' => 'Estufas de pellets y leña · asesoramiento gratuito',
            'title' => 'La estufa que tu casa necesita',
            'text' => 'Estufas de pellets, canalizables, hidroestufas y estufas de leña. Te ayudamos a elegir la potencia.',
            'cta' => 'Ver estufas',
            'href' => url('/c/estufas'),
            'image' => 'images/products/estufa-lacunza-ecodesign.jpg',
            'alt' => 'Estufa de leña encendida',
        ],
        [
            'kicker' => 'Leña seca · entrega con cita',
            'title' => 'Calor que dura todo el invierno',
            'text' => 'Encina, haya, roble y olivo en palets y BigBags. Tú eliges el día de entrega.',
            'cta' => 'Comprar leña',
            'href' => url('/c/lena'),
            'image' => 'images/products/lena-pallet.jpg',
            'alt' => 'Palet de leña seca apilada',
        ],
    ];

    $trust = [
        ['icon' => 'truck', 'title' => 'Entrega con cita', 'text' => 'Tú eliges el día y la franja'],
        ['icon' => 'badge-check', 'title' => 'Calidad certificada', 'text' => 'Pellets ENplus A1 y madera seca'],
        ['icon' => 'headset', 'title' => 'Consejo cercano', 'text' => 'WhatsApp o formulario'],
        ['icon' => 'calculator', 'title' => 'Precio claro', 'text' => 'Coste al kg y al kWh'],
    ];

    $banners = [
        ['title' => 'Pellets por palets', 'text' => 'ENplus A1 y DINplus con entrega gratis', 'cta' => 'Ver pellets', 'href' => url('/c/pellets'), 'image' => 'images/products/pellets-pack.jpg', 'panel' => 'bg-primary text-white', 'muted' => 'text-white', 'btn' => 'bg-hero text-white hover:bg-black'],
        ['title' => 'Estufas para tu hogar', 'text' => 'Estufas de pellets, leña e hidroestufas', 'cta' => 'Ver estufas', 'href' => url('/c/estufas'), 'image' => 'images/products/estufa-moderna.jpg', 'panel' => 'bg-hero text-white', 'muted' => 'text-white/80', 'btn' => 'bg-primary text-on-primary hover:bg-primary-hover'],
        ['title' => 'Leña lista para arder', 'text' => 'Encina, haya, roble y olivo en palet', 'cta' => 'Comprar leña', 'href' => url('/c/lena'), 'image' => 'images/products/lena-woodstock-hero.jpg', 'panel' => 'bg-surface text-ink', 'muted' => 'text-muted', 'btn' => 'bg-primary text-on-primary hover:bg-primary-hover'],
    ];

    $guides = [
        ['title' => '¿Qué estufa necesita tu casa?', 'text' => 'Cuéntanos tus metros y tu presupuesto y te recomendamos modelo y potencia.', 'cta' => 'Pedir consejo', 'href' => url('/asesoramiento-estufas'), 'image' => 'images/products/estufa-lacunza-hogares.jpg'],
        ['title' => 'Plan Invierno sin sorpresas', 'text' => 'Reparte tus entregas de pellets o leña durante toda la temporada.', 'cta' => 'Ver el plan', 'href' => url('/plan-invierno'), 'image' => 'images/products/troncos-lacunza-bosque.jpg'],
        ['title' => 'Pellets, estufas o leña', 'text' => 'Poder calorífico, almacenaje y coste por kWh comparados.', 'cta' => 'Leer las respuestas', 'href' => url('/faq'), 'image' => 'images/products/briquetas-pack.jpg'],
    ];
@endphp

<x-layout.app
    universe="lena"
    title="VenaPagar — Pellets certificados, Estufas y Leña seca en España"
    description="Compra pellets ENplus A1, estufas de pellets y leña, briquetas y leña seca con entrega gratuita programada con cita en España."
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
                            <a href="{{ $cat['href'] }}" class="group flex items-center gap-3.5 py-2.5 text-sm text-ink hover:text-primary transition-colors">
                                <x-ui.icon :name="$catIcons[$catSlug($cat)] ?? 'flame'" class="w-5 h-5" />
                                <span class="flex-1">{{ $cat['name'] }}</span>
                                <span class="text-xs text-muted tabular-nums">{{ $cat['count'] }}</span>
                            </a>
                        </li>
                    @endforeach
                    <li class="mt-2 pt-2 border-t border-line/50">
                        <a href="{{ url('/plan-invierno') }}" class="flex items-center gap-3.5 py-2.5 text-sm text-ink hover:text-primary transition-colors">
                            <x-ui.icon name="calendar" class="w-5 h-5" /> Plan Invierno
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('/asesoramiento-estufas') }}" class="flex items-center gap-3.5 py-2.5 text-sm text-ink hover:text-primary transition-colors">
                            <x-ui.icon name="message-circle" class="w-5 h-5" /> Asesoramiento
                        </a>
                    </li>
                </ul>
                <a href="{{ url('/buscar') }}" class="mt-auto pt-4 inline-flex items-center gap-2 text-sm font-bold text-primary hover:text-primary-hover">
                    Ver todo el catálogo <x-ui.icon name="arrow-right" class="w-4 h-4" />
                </a>
            </aside>

            <div class="min-w-0 -mx-4 sm:mx-0">
                {{-- Hero: changes only when the visitor asks (no autoplay) --}}
                <div
                    x-data="{ i: 0, n: {{ count($slides) }}, go(k) { this.i = (k + this.n) % this.n } }"
                    class="grid sm:grid-cols-[minmax(0,5fr)_minmax(0,6fr)] bg-hero"
                    role="region"
                    aria-roledescription="carrusel"
                    aria-label="Destacados"
                >
                    <div class="relative flex flex-col justify-center px-6 py-10 sm:px-10 lg:px-12 min-h-[300px] lg:min-h-[400px]">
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

    {{-- 2. Best sellers --}}
    <section class="bg-bg pt-12">
        <x-layout.container>
            <div class="flex items-end justify-between gap-4 mb-5">
                <div>
                    <h2 class="text-[22px] font-extrabold text-ink">Lo más pedido</h2>
                    <p class="text-sm text-muted mt-1">Lo que más llevamos a casa esta temporada.</p>
                </div>
                <a href="{{ url('/buscar') }}" class="shrink-0 inline-flex items-center gap-1.5 text-sm font-bold text-primary hover:text-primary-hover">Ver todo <x-ui.icon name="arrow-right" class="w-4 h-4" /></a>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
                @foreach ($newArrivals as $product)
                    <x-ui.shop-card :product="$product" />
                @endforeach
            </div>
        </x-layout.container>
    </section>

    {{-- 3. Winter offer: one flat block, products sit directly on it --}}
    @if ($promo && count($offerProducts))
        <section class="bg-bg pt-12">
            <x-layout.container>
                <div class="rounded-xl bg-primary text-white p-6 lg:p-8 grid lg:grid-cols-[minmax(0,320px)_1fr] gap-8 items-center">
                    <div>
                        <h2 class="text-white font-extrabold italic uppercase leading-none tracking-tight text-[2rem]">Oferta de invierno</h2>
                        <p class="mt-5 text-[2.5rem] font-extrabold leading-none tabular-nums">−{{ $promo['percent'] }} %</p>
                        <p class="mt-2 text-sm text-white">En pedidos desde {{ number_format($promo['min'], 0, ',', '.') }} € con el código <span class="font-bold">{{ $promo['code'] }}</span></p>
                        <a href="{{ url('/buscar') }}" class="mt-6 inline-flex items-center gap-2 h-11 px-5 rounded-lg bg-white text-ink text-sm font-bold hover:bg-surface transition-colors">
                            Ver el catálogo <x-ui.icon name="arrow-right" class="w-4 h-4" />
                        </a>
                    </div>

                    <ul class="grid grid-cols-2 md:grid-cols-4 gap-x-5 gap-y-6">
                        @foreach ($offerProducts as $o)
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

    {{-- 4. Categories --}}
    <section class="bg-bg pt-12">
        <x-layout.container>
            <div class="flex items-end justify-between gap-4 mb-5">
                <div>
                    <h2 class="text-[22px] font-extrabold text-ink">Compra por categoría</h2>
                    <p class="text-sm text-muted mt-1">Todo lo necesario para calentar tu hogar.</p>
                </div>
                <a href="{{ url('/buscar') }}" class="shrink-0 inline-flex items-center gap-1.5 text-sm font-bold text-primary hover:text-primary-hover">Ver todo <x-ui.icon name="arrow-right" class="w-4 h-4" /></a>
            </div>
            <ul class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
                @foreach ($categories as $cat)
                    <li>
                        <a href="{{ $cat['href'] }}" class="group block rounded-xl bg-surface p-3 border border-transparent hover:border-ink/30 transition-colors">
                            <div class="aspect-[4/3] rounded-lg overflow-hidden bg-bg">
                                @if (! empty($cat['image']))
                                    <img src="{{ asset($cat['image']) }}" alt="" width="400" height="300" loading="lazy" class="w-full h-full object-cover">
                                @endif
                            </div>
                            <p class="mt-3 flex items-baseline justify-between gap-2">
                                <span class="text-sm font-bold text-ink group-hover:text-primary transition-colors">{{ $cat['name'] }}</span>
                                <span class="text-xs text-muted tabular-nums">{{ $cat['count'] }}</span>
                            </p>
                        </a>
                    </li>
                @endforeach
            </ul>
        </x-layout.container>
    </section>

    {{-- 5. Three flat banners --}}
    <section class="bg-bg pt-6">
        <x-layout.container>
            <ul class="grid md:grid-cols-3 gap-3">
                @foreach ($banners as $b)
                    <li>
                        <a href="{{ $b['href'] }}" class="group grid grid-cols-[minmax(0,1.15fr)_minmax(0,1fr)] h-[160px] rounded-xl overflow-hidden {{ $b['panel'] }}">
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

    {{-- 6. Guides --}}
    <section class="bg-bg pt-12 pb-12">
        <x-layout.container>
            <div class="flex items-end justify-between gap-4 mb-5">
                <div>
                    <h2 class="text-[22px] font-extrabold text-ink">Guías y consejos</h2>
                    <p class="text-sm text-muted mt-1">Elige bien, almacena mejor y ahorra cada invierno.</p>
                </div>
                <a href="{{ url('/faq') }}" class="shrink-0 inline-flex items-center gap-1.5 text-sm font-bold text-primary hover:text-primary-hover">Ver todo <x-ui.icon name="arrow-right" class="w-4 h-4" /></a>
            </div>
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
</x-layout.app>
