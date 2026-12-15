@php
    $isPs5 = $universe === 'ps5';
    $home = $isPs5 ? url('/ps5') : url('/');
    $catIcons = [
        'lena' => 'tree', 'pellets' => 'zap', 'estufas' => 'flame', 'briquetas' => 'package', 'troncos' => 'truck', 'accesorios' => 'sliders',
        'consolas' => 'gamepad', 'juegos' => 'star', 'accesorios-ps5' => 'sliders', 'mandos' => 'gamepad',
    ];
    $sort = request('orden', 'featured');
    $sortOptions = ['featured' => 'Destacados', 'price_asc' => 'Precio: menor a mayor', 'price_desc' => 'Precio: mayor a menor'];

    $trust = $isPs5
        ? [['truck', 'Envío 24/48 h'], ['badge-check', 'Producto oficial'], ['rotate-ccw', '14 días de devolución']]
        : [['truck', 'Entrega con cita'], ['badge-check', 'Madera seca'], ['calculator', 'Precio al kg y kWh']];
@endphp

<x-layout.app
    :universe="$universe"
    :title="$pageTitle"
    :description="$pageDescription"
    :cart-count="$cartCount ?? 0"
    :categories="$navCategories ?? []"
>
    {{-- Breadcrumb --}}
    <div class="bg-bg border-b border-line/50">
        <x-layout.container>
            <nav aria-label="Migas de pan" class="flex items-center gap-2 h-11 text-xs text-muted">
                <a href="{{ $home }}" class="hover:text-primary">Inicio</a>
                <x-ui.icon name="chevron-right" class="w-3.5 h-3.5" />
                <span class="font-semibold text-ink" aria-current="page">{{ $categoryName }}</span>
            </nav>
        </x-layout.container>
    </div>

    <section class="bg-bg pt-6 pb-10">
        <x-layout.container class="grid lg:grid-cols-[248px_1fr] gap-6 lg:gap-8">
            {{-- Sidebar --}}
            <aside class="hidden lg:block self-start lg:sticky lg:top-44 space-y-8" aria-label="Categorías">
                <div>
                    <h2 class="text-sm font-extrabold text-ink pb-3 border-b border-line/50">Categorías</h2>
                    <ul class="pt-2 space-y-0.5">
                        @foreach ($filterCategories as $cat)
                            <li>
                                <a
                                    href="{{ $cat['href'] }}"
                                    @if ($cat['active']) aria-current="page" @endif
                                    class="group flex items-center gap-3.5 py-2.5 text-sm transition-colors {{ $cat['active'] ? 'text-primary font-bold' : 'text-ink hover:text-primary' }}"
                                >
                                    <x-ui.icon :name="$catIcons[$cat['slug']] ?? 'package'" class="w-5 h-5 {{ $cat['active'] ? 'text-primary' : 'text-ink/80 group-hover:text-primary' }}" />
                                    <span class="flex-1">{{ $cat['name'] }}</span>
                                    <span class="text-xs text-muted tabular-nums">{{ $cat['count'] }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="rounded-xl bg-hero text-white p-5">
                    <x-ui.icon :name="$isPs5 ? 'package' : 'message-circle'" class="w-7 h-7" />
                    <p class="mt-3 text-base font-extrabold leading-snug text-white">{{ $isPs5 ? 'Arma tu pack y ahorra un 10 %' : '¿Dudas con tu estufa o tu consumo?' }}</p>
                    <p class="mt-1 text-xs text-white/75">{{ $isPs5 ? '3 artículos o más con una consola: descuento automático.' : 'Te asesoramos gratis y sin compromiso.' }}</p>
                    <a href="{{ $isPs5 ? url('/ps5#pack') : url('/asesoramiento-estufas') }}" class="mt-4 inline-flex items-center gap-1.5 h-9 px-3.5 rounded-lg bg-primary text-on-primary text-xs font-bold hover:bg-primary-hover transition-colors">
                        {{ $isPs5 ? 'Configurar pack' : 'Pedir consejo' }} <x-ui.icon name="arrow-right" class="w-3.5 h-3.5" />
                    </a>
                </div>
            </aside>

            <div class="min-w-0">
                {{-- Page header: title > description > service facts --}}
                <header class="pb-5 border-b border-line/50">
                    <h1 class="text-[1.75rem] sm:text-[2rem] font-extrabold leading-tight tracking-tight text-ink">{{ $categoryName }}</h1>
                    @if (! empty($categoryDescription))
                        <p class="mt-1.5 text-sm text-muted max-w-[65ch]">{{ $categoryDescription }}</p>
                    @endif
                    <ul class="mt-4 flex flex-wrap gap-x-6 gap-y-2 text-sm text-ink">
                        @foreach ($trust as [$icon, $label])
                            <li class="inline-flex items-center gap-2"><x-ui.icon :name="$icon" class="w-5 h-5" /> {{ $label }}</li>
                        @endforeach
                    </ul>
                </header>

                {{-- Mobile category chips --}}
                <div class="lg:hidden mt-5 -mx-4 px-4 flex gap-2 overflow-x-auto [scrollbar-width:none]">
                    @foreach ($filterCategories as $cat)
                        <a href="{{ $cat['href'] }}" class="shrink-0 inline-flex items-center h-9 px-3.5 rounded-lg border text-xs font-semibold {{ $cat['active'] ? 'bg-primary text-on-primary border-primary' : 'bg-bg text-ink border-line/70' }}">{{ $cat['name'] }}</a>
                    @endforeach
                </div>

                {{-- Toolbar --}}
                <div class="mt-5 mb-4 flex items-center justify-between gap-4">
                    <p class="text-sm text-muted"><span class="font-bold text-ink tabular-nums">{{ $products->total() }}</span> productos</p>
                    <form method="GET" class="flex items-center gap-2">
                        @if (request('q'))
                            <input type="hidden" name="q" value="{{ request('q') }}">
                        @endif
                        <label for="sort-select" class="hidden sm:block text-sm text-muted">Ordenar por</label>
                        <select id="sort-select" name="orden" onchange="this.form.submit()" class="h-10 rounded-lg border border-line/70 bg-bg pl-3 pr-8 text-base sm:text-sm font-semibold text-ink hover:border-ink focus:outline-none focus:border-ink">
                            @foreach ($sortOptions as $value => $label)
                                <option value="{{ $value }}" @selected($sort === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>

                @if ($products->count())
                    <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-3">
                        @foreach ($products as $product)
                            <x-ui.shop-card :product="$product" />
                        @endforeach
                    </div>

                    <div class="mt-8">
                        <x-ui.pagination :paginator="$products->withQueryString()" />
                    </div>
                @else
                    <x-ui.empty-state
                        icon="search"
                        title="No encontramos productos con esa búsqueda"
                        description="Prueba con otro término o explora todas las categorías."
                        action-label="Ver catálogo completo"
                        :action-href="$home"
                    />
                @endif
            </div>
        </x-layout.container>
    </section>
</x-layout.app>
