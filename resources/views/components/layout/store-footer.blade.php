@props([
    'universe' => 'lena',
])

@php
    $isPs5 = $universe === 'ps5';
    $home = $isPs5 ? url('/ps5') : url('/');
    $bankBic = \App\Support\BankDetails::get()['bank_bic'] ?? '';

    // Brands actually sold in each store, with the logo files in public/images/brands.
    // [name, file, search query or null, white logo that must be darkened on a light background]
    $searchUrl = $isPs5 ? url('/ps5/buscar') : url('/buscar');
    $brands = collect($isPs5
        ? [
            ['PlayStation', 'playstation.svg', 'PlayStation', false],
            ['PS5', 'ps5-wordmark.svg', 'PS5', false],
            ['Sony', 'sony.svg', null, false],
            ['EA Sports', 'ea-sports.svg', 'EA Sports', false],
            ['Activision', 'activision.svg', null, false],
            ['Call of Duty', 'call-of-duty.svg', 'Call of Duty', false],
            ['Rockstar Games', 'rockstargames.svg', null, false],
            ['Square Enix', 'squareenix.svg', null, false],
            ['Konami', 'konami.svg', null, false],
            ['Ubisoft', 'ubisoft.svg', null, false],
            ['Marvel', 'marvel.svg', 'Marvel', false],
            ['Minecraft', 'minecraft.svg', 'Minecraft', false],
            ['Western Digital', 'western-digital.svg', 'Western Digital', false],
            ['Logitech G', 'logitech-g.svg', 'Logitech', false],
            ['Ubisoft', 'ubisoft.svg', 'Ubisoft', false],
        ]
        : [
            ['Edilkamin', 'edilkamin.png', 'Edilkamin', true],
            ['Lacunza', 'lacunza.svg', 'Lacunza', false],
            ['TotalEnergies', 'totalenergies.svg', 'TotalEnergies', false],
            ['Woodstock', 'woodstock.png', 'Woodstock', false],
            ['Piveteau', 'piveteau.png', 'Piveteau', false],
            ['RUF', 'ruf.png', 'RUF', true],
            ['Crépito', 'crepito.png', 'Crépito', false],
            ['PEFC', 'pefc.svg', null, false],
            ['PEFC', 'pefc.svg', 'PEFC', false],
        ]
    )->filter(fn ($b) => file_exists(public_path('images/brands/'.$b[1])))
     ->map(fn ($b) => [
        'name' => $b[0],
        'logo' => 'images/brands/'.$b[1],
        'href' => $b[2] ? $searchUrl.'?q='.urlencode($b[2]) : null,
        'invert' => $b[3],
    ])->values();

    // One loop "set" must be wider than the screen, so short lists are repeated before doubling.
    $repeat = max(1, (int) ceil(12 / max(1, $brands->count())));
    $brandSet = collect(range(1, $repeat))->flatMap(fn ($r) => $brands->map(fn ($b) => $b + ['copy' => $r > 1]))->values();

    $policyLinks = [
        ['Aviso legal (Impreso)', url('/paginas/aviso-legal')],
        ['Política de reembolso', url('/paginas/politica-de-reembolso')],
        ['Política de devoluciones', url('/paginas/devoluciones')],
        ['Términos y condiciones', url('/paginas/terminos-y-condiciones')],
        ['Envíos y entregas', url('/paginas/envios-y-entregas')],
        ['Política de desistimiento', url('/paginas/politica-de-desistimiento')],
        ['Condiciones de pago', url('/paginas/condiciones-de-pago')],
    ];

    $supportLinks = [
        ['Política de privacidad', url('/paginas/privacidad')],
        ['Seguimiento de pedidos', url('/paginas/seguimiento-de-pedidos')],
        ['Contacto', url('/contacto')],
        ['Mi cuenta', url('/cuenta')],
        ['Sobre nosotros', url('/paginas/sobre-nosotros')],
        ['Política de cookies', url('/paginas/politica-de-cookies')],
        ['Preguntas frecuentes', url('/faq')],
    ];

    $columns = [
        'Catálogo' => $isPs5
            ? [
                ['Consolas', url('/ps5/c/consolas')],
                ['Juegos', url('/ps5/c/juegos')],
                ['Accesorios', url('/ps5/c/accesorios-ps5')],
                ['Arma tu pack', url('/ps5#pack')],
                ['Tienda Leña & Calor', url('/')],
            ]
            : [
                ['Pellets', url('/c/pellets')],
                ['Estufas', url('/c/estufas')],
                ['Leña seca', url('/c/lena')],
                ['Briquetas', url('/c/briquetas')],
                ['Troncos', url('/c/troncos')],
                ['Plan Invierno', url('/plan-invierno')],
                ['Asesoramiento estufas', url('/asesoramiento-estufas')],
                ['Tienda PlayStation', url('/ps5')],
            ],
        'Condiciones y políticas' => $policyLinks,
        'Ayuda y soporte' => $supportLinks,
    ];
@endphp

<footer>
    {{-- Newsletter band + brand strip --}}
    <div class="bg-bg pb-10">
        <x-layout.container>
            <div class="rounded-xl bg-hero text-white px-6 py-7 md:px-10 md:py-8 flex flex-col lg:flex-row lg:items-center gap-6 lg:gap-12">
                <div class="lg:flex-1">
                    <h2 class="text-xl md:text-2xl font-extrabold text-white">Únete a la comunidad VenaPagar</h2>
                    <p class="text-sm text-white/80 mt-1.5">{{ $isPs5 ? 'Lanzamientos, reposiciones de stock y packs exclusivos, directamente en tu correo.' : 'Ofertas de temporada, recordatorios de entrega y consejos para tu estufa, directamente en tu correo.' }}</p>
                </div>

                <form action="{{ url('/newsletter') }}" method="POST" class="flex w-full lg:w-[460px] h-12 rounded-lg bg-white overflow-hidden">
                    @csrf
                    <input type="text" name="_hp_website" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">
                    <input type="hidden" name="universe" value="{{ $universe }}">
                    <label for="store-newsletter" class="sr-only">Tu correo electrónico</label>
                    <input id="store-newsletter" type="email" name="email" required placeholder="Introduce tu correo electrónico" class="flex-1 min-w-0 px-4 text-base sm:text-sm text-ink placeholder:text-muted focus:outline-none">
                    <button type="submit" class="px-5 sm:px-6 bg-primary text-on-primary hover:bg-primary-hover text-sm font-bold inline-flex items-center gap-2 transition-colors cursor-pointer">
                        Suscribirme <x-ui.icon name="arrow-right" class="w-4 h-4" />
                    </button>
                </form>

            </div>

            <div class="mt-10">
                <p class="text-xs font-bold uppercase tracking-wider text-muted mb-4">Nuestras marcas</p>
                {{-- Auto-scrolling row: the list is rendered twice so the loop is seamless; pauses on hover, static if reduced motion. --}}
                <div class="brand-marquee overflow-hidden border-y border-line/50" aria-label="Nuestras marcas" role="region">
                    <div class="brand-marquee__track flex w-max">
                        @foreach ([false, true] as $isClone)
                            <ul class="flex shrink-0" @if ($isClone) aria-hidden="true" @endif>
                                @foreach ($brandSet as $brand)
                                    @php $hidden = $isClone || $brand['copy']; @endphp
                                    <li class="shrink-0 w-[150px] sm:w-[180px] border-r border-line/50">
                                        <{{ $brand['href'] ? 'a' : 'span' }}
                                            @if ($brand['href']) href="{{ $brand['href'] }}" title="Ver productos {{ $brand['name'] }}" @endif
                                            @if ($hidden) tabindex="-1" aria-hidden="true" @endif
                                            class="group flex items-center justify-center h-20 px-6"
                                        >
                                            <img
                                                src="{{ asset($brand['logo']) }}"
                                                alt="{{ $hidden ? '' : $brand['name'] }}"
                                                loading="lazy"
                                                class="max-h-9 max-w-full w-auto object-contain transition duration-200 {{ $brand['invert'] ? 'invert grayscale opacity-70 group-hover:opacity-100' : 'grayscale opacity-70 group-hover:grayscale-0 group-hover:opacity-100' }}"
                                            >
                                        </{{ $brand['href'] ? 'a' : 'span' }}>
                                    </li>
                                @endforeach
                            </ul>
                        @endforeach
                    </div>
                </div>
            </div>
        </x-layout.container>
    </div>

    {{-- Dark footer --}}
    <div class="bg-hero text-white">
        <x-layout.container class="pt-12 pb-8">
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-12 gap-x-8 gap-y-10">
                <div class="col-span-2 md:col-span-4 lg:col-span-3 space-y-5">
                    <a href="{{ $home }}" class="inline-flex" aria-label="VenaPagar — inicio">
                        <x-ui.logo tone="light" :tagline="$isPs5 ? 'PlayStation 5' : 'Pellets · Estufas · Leña'" />
                    </a>
                    <p class="text-sm text-white/70 max-w-xs">{{ $isPs5 ? 'Consolas PS5, los juegos más vendidos en España y accesorios oficiales. Envío 24/48 h.' : 'Pellets certificados, estufas de alto rendimiento y leña seca para hogares y restaurantes de toda España. Entrega gratuita con cita.' }}</p>
                    <div class="flex items-center gap-3">
                        <a href="#instagram" aria-label="Instagram" class="w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 inline-flex items-center justify-center transition-colors"><x-ui.icon name="instagram" class="w-[18px] h-[18px]" /></a>
                        <a href="#facebook" aria-label="Facebook" class="w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 inline-flex items-center justify-center transition-colors"><x-ui.icon name="facebook" class="w-[18px] h-[18px]" /></a>
                        <a href="https://wa.me/34697774295" target="_blank" rel="noopener" aria-label="WhatsApp" class="w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 inline-flex items-center justify-center transition-colors"><x-ui.icon name="message-circle" class="w-[18px] h-[18px]" /></a>
                    </div>
                    <div class="text-xs text-white/60 space-y-1 leading-relaxed">
                        <p class="font-semibold text-white/80">VENAPAGAR S.Coop. · NIF: ESF45999809</p>
                        <p>Avenida de la Vega, 2, 28108 Alcobendas (Madrid)</p>
                        <p><a href="tel:+34697774295" class="hover:text-white">+34 697 77 42 95</a> · <a href="mailto:admin@venapagar.com" class="hover:text-white">admin@venapagar.com</a></p>
                    </div>
                </div>

                @foreach ($columns as $heading => $links)
                    <div class="lg:col-span-2">
                        <h3 class="text-sm font-bold text-white mb-4">{{ $heading }}</h3>
                        <ul class="space-y-2.5 text-sm text-white/70">
                            @foreach ($links as [$label, $href])
                                <li><a href="{{ $href }}" class="hover:text-white transition-colors">{{ $label }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach

                <div class="col-span-2 md:col-span-1 lg:col-span-3">
                    <x-ui.payment-methods />
                    @if (filled($bankBic))
                        <p class="mt-3 text-xs text-white/70">BIC / SWIFT: <span class="font-semibold text-white">{{ $bankBic }}</span></p>
                    @endif
                </div>
            </div>

            <div class="mt-12 pt-6 border-t border-white/10 flex flex-col md:flex-row md:items-center justify-between gap-4 text-xs text-white/60">
                <p>© {{ date('Y') }} VENAPAGAR S.Coop. · NIF: ESF45999809 · Todos los derechos reservados. Envío gratuito.</p>
                <nav aria-label="Enlaces legales" class="flex flex-wrap gap-x-5 gap-y-2">
                    <a href="{{ url('/paginas/aviso-legal') }}" class="hover:text-white transition-colors">Aviso legal</a>
                    <a href="{{ url('/paginas/terminos-y-condiciones') }}" class="hover:text-white transition-colors">Términos y condiciones</a>
                    <a href="{{ url('/paginas/privacidad') }}" class="hover:text-white transition-colors">Privacidad</a>
                    <a href="{{ url('/paginas/politica-de-cookies') }}" class="hover:text-white transition-colors">Cookies</a>
                    <a href="{{ url('/paginas/politica-de-desistimiento') }}" class="hover:text-white transition-colors">Desistimiento</a>
                    <a href="{{ url('/paginas/envios-y-entregas') }}" class="hover:text-white transition-colors">Envíos</a>
                    <a href="{{ url('/paginas/devoluciones') }}" class="hover:text-white transition-colors">Devoluciones</a>
                </nav>
            </div>
        </x-layout.container>
    </div>
</footer>
