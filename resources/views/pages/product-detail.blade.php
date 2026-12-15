@php
    $optionsData = $product->options->map(fn ($o) => [
        'id' => $o->id,
        'label' => $o->label,
        'price' => (float) $o->price,
        'stock' => (int) $o->stock,
        'weight_kg' => $o->weight_kg ? (float) $o->weight_kg : null,
    ])->values();
    $defaultOption = $optionsData->first();
    $initialPrice = $defaultOption['price'] ?? (float) $product->base_price;
    $baseKg = ($defaultOption && $defaultOption['weight_kg']) ? $defaultOption['price'] / $defaultOption['weight_kg'] : null;

    $eur = fn ($v, $d = 2) => number_format((float) $v, $d, ',', '.');
    $isPs5 = $universe === 'ps5';
    $home = $isPs5 ? url('/ps5') : url('/');
    $c = \App\Support\ProductPageContent::for($product);
    $img = fn ($p) => ($resolved = \App\Support\MediaPath::resolve($p)) && file_exists(public_path($resolved)) ? $resolved : $primaryImage;
    $faqItems = collect($faqs ?? [])->concat($c['faq_extra'])->values();
    $descLower = mb_strtolower((string) $product->name.' '.(string) $product->description.' '.(string) $product->short_description);
    $hasPefc = str_contains($descLower, 'pefc');
    $hasUbisoft = str_contains($descLower, 'assassin') || str_contains($descLower, 'ubisoft');
    $totalReviews = (int) ($reviewSummary['count'] ?? $reviews->count());
    // No invented rating: a product without approved reviews shows no score.
    $avgScore = $totalReviews > 0 ? (float) ($reviewSummary['average'] ?? $reviews->avg('rating')) : 0.0;
    $breakdown = $reviewSummary['breakdown'] ?? [];

    $galleryPaths = collect([$primaryImage])
        ->merge($product->images->pluck('path'))
        ->merge(collect($c['cards'] ?? [])->pluck(0))
        ->merge(collect($c['uses'] ?? [])->pluck(0))
        ->map(fn ($p) => \App\Support\MediaPath::resolve($p))
        ->filter(fn ($p) => $p && file_exists(public_path($p)))
        ->unique()
        ->take(max(5, $product->images->count()))
        ->values();
@endphp

<x-layout.app
    :universe="$universe"
    :title="$product->name . ' — VenaPagar'"
    :description="$product->short_description ?: $product->name"
    :cart-count="$cartCount ?? 0"
    :categories="$navCategories ?? []"
    :json-ld="$jsonLd ?? null"
>
    {{-- Breadcrumb --}}
    <div class="bg-bg border-b border-line/50">
        <x-layout.container>
            <nav aria-label="Migas de pan" class="flex items-center gap-2 h-11 text-xs text-muted min-w-0">
                <a href="{{ $home }}" class="hover:text-primary shrink-0">Inicio</a>
                <x-ui.icon name="chevron-right" class="w-3.5 h-3.5" />
                <a href="{{ $categoryUrl }}" class="hover:text-primary shrink-0">{{ $product->category->name }}</a>
                <x-ui.icon name="chevron-right" class="w-3.5 h-3.5" />
                <span class="font-semibold text-ink truncate" aria-current="page">{{ $product->name }}</span>
            </nav>
        </x-layout.container>
    </div>

    {{-- 1. Product hero: gallery + buy box --}}
    <section class="bg-bg pt-8 pb-12">
        <x-layout.container>
            <div
                x-data="{
                    options: @js($optionsData),
                    selectedId: {{ $defaultOption['id'] ?? 'null' }},
                    qty: 1,
                    activeImg: '{{ $primaryImage ? asset($primaryImage) : '' }}',
                    get current() { return this.options.find(o => o.id === this.selectedId) || null },
                    get activePrice() { return this.current ? Number(this.current.price) : {{ (float) $product->base_price }} },
                    get activeStock() { return this.current ? Number(this.current.stock) : {{ (int) $product->stock }} },
                    get activeLabel() { return this.current ? this.current.label : '' },
                    formatPrice(v) { const [i, d] = Number(v).toFixed(2).split('.'); return i.replace(/\B(?=(\d{3})+(?!\d))/g, '.') + ',' + d + ' €' }
                }"
                class="grid lg:grid-cols-2 gap-8 lg:gap-14 items-start"
            >
                {{-- Gallery --}}
                <div class="lg:sticky lg:top-44 space-y-3">
                    <div class="aspect-square rounded-xl bg-surface overflow-hidden border border-line/40">
                        @if ($primaryImage)
                            <img :src="activeImg" src="{{ asset($primaryImage) }}" alt="{{ $product->name }}" width="1200" height="1200" fetchpriority="high" class="w-full h-full object-cover transition-opacity duration-200">
                        @endif
                    </div>
                    @if ($galleryPaths->count() > 1)
                        <div class="grid grid-cols-5 gap-2.5">
                            @foreach ($galleryPaths as $gPath)
                                @php $gUrl = asset($gPath); @endphp
                                <button
                                    type="button"
                                    @click="activeImg = '{{ $gUrl }}'"
                                    :class="activeImg === '{{ $gUrl }}' ? 'ring-2 ring-primary border-primary' : 'border-line/50 hover:border-ink/40'"
                                    aria-label="Ver imagen del producto"
                                    class="aspect-square rounded-lg bg-surface overflow-hidden border cursor-pointer transition-all"
                                >
                                    <img src="{{ $gUrl }}" alt="{{ $product->name }}" width="240" height="240" loading="lazy" class="w-full h-full object-cover">
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Buy box --}}
                <div>
                    {{-- Stars & social proof summary --}}
                    <div class="flex flex-wrap items-center gap-2.5 mb-2">
                        @if ($totalReviews > 0)
                        <a href="#opiniones" class="inline-flex items-center gap-2 group">
                            <span class="inline-flex items-center gap-0.5 text-primary" aria-label="Valoración {{ $eur($avgScore, 1) }} sobre 5">
                                @for ($s = 1; $s <= 5; $s++)
                                    <x-ui.icon name="{{ $s <= round($avgScore) ? 'star-filled' : 'star' }}" class="w-4 h-4" />
                                @endfor
                            </span>
                            <span class="text-xs font-extrabold text-ink tabular-nums">{{ $eur($avgScore, 1) }}/5</span>
                            <span class="text-xs text-muted group-hover:text-primary underline-offset-2 group-hover:underline">({{ $totalReviews }} {{ $totalReviews === 1 ? 'opinión verificada' : 'opiniones verificadas' }})</span>
                        </a>
                        @else
                        <a href="#opiniones" class="text-xs text-muted hover:text-primary underline-offset-2 hover:underline">Sin opiniones todavía · Sé el primero en opinar</a>
                        @endif
                        @if ($hasPefc)
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-line/60 bg-surface px-2.5 py-0.5 text-[11px] font-bold text-ink">
                                <img src="{{ asset('images/brands/pefc.svg') }}" alt="PEFC" class="h-3.5 w-auto"> Certificado PEFC
                            </span>
                        @elseif ($hasUbisoft)
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-line/60 bg-surface px-2.5 py-0.5 text-[11px] font-bold text-ink">
                                <img src="{{ asset('images/brands/ubisoft.svg') }}" alt="Ubisoft" class="h-3.5 w-auto"> Oficial Ubisoft
                            </span>
                        @endif
                    </div>

                    <p class="text-xs font-bold uppercase tracking-wider text-muted">{{ $product->category->name }}</p>
                    <h1 class="mt-1.5 text-[1.75rem] sm:text-[2.125rem] font-extrabold leading-tight tracking-tight text-ink">{{ $product->name }}</h1>
                    @if ($product->short_description)
                        <p class="mt-2 text-sm text-muted">{{ $product->short_description }}</p>
                    @endif

                    {{-- 4 circular feature badges (matching reference) --}}
                    @if (! empty($c['feature_badges']))
                        <ul class="mt-5 grid grid-cols-4 gap-2 text-center">
                            @foreach ($c['feature_badges'] as [$fIcon, $fLabel])
                                <li class="flex flex-col items-center gap-1.5">
                                    <span class="w-11 h-11 rounded-full bg-surface border border-line/60 flex items-center justify-center text-primary">
                                        <x-ui.icon :name="$fIcon" class="w-5 h-5" />
                                    </span>
                                    <span class="text-[11px] font-semibold leading-tight text-ink">{{ $fLabel }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    <ul class="mt-5 space-y-2.5">
                        @foreach ($c['bullets'] as $b)
                            <li class="flex items-start gap-2.5 text-sm text-ink">
                                <x-ui.icon name="check" class="w-5 h-5 mt-px text-primary" /> <span>{{ $b }}</span>
                            </li>
                        @endforeach
                    </ul>

                    {{-- Formats --}}
                    @if ($optionsData->count())
                        <fieldset class="mt-7">
                            <legend class="text-sm font-extrabold text-ink mb-3">Elige tu formato</legend>
                            <div class="space-y-2.5">
                                @foreach ($optionsData as $opt)
                                    @php
                                        $perKg = $opt['weight_kg'] ? $opt['price'] / $opt['weight_kg'] : null;
                                        $saving = ($perKg && $baseKg && $perKg < $baseKg) ? (int) round((1 - $perKg / $baseKg) * 100) : 0;
                                    @endphp
                                    <label
                                        :class="selectedId === {{ $opt['id'] }} ? 'border-primary' : 'border-line/60 hover:border-ink/40'"
                                        class="flex items-center gap-4 rounded-xl border bg-bg px-4 py-3.5 cursor-pointer transition-colors"
                                    >
                                        <input type="radio" name="format" value="{{ $opt['id'] }}" x-model.number="selectedId" class="accent-primary w-4 h-4">
                                        <span class="flex-1 min-w-0">
                                            <span class="block text-sm font-bold text-ink">{{ $opt['label'] }}</span>
                                            @if ($perKg)
                                                <span class="block text-xs text-muted mt-0.5 tabular-nums">{{ $eur($perKg, 3) }} €/kg</span>
                                            @endif
                                        </span>
                                        @if ($saving > 0)
                                            <span class="text-xs font-bold text-primary whitespace-nowrap">Ahorras {{ $saving }} %</span>
                                        @endif
                                        <span class="text-base font-extrabold text-ink tabular-nums whitespace-nowrap">{{ $eur($opt['price']) }} €</span>
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>
                    @endif

                    {{-- Price + CTA --}}
                    <div class="mt-7 flex items-end justify-between gap-4">
                        <div>
                            <p class="text-[2rem] font-extrabold leading-none text-ink tabular-nums" x-text="formatPrice(activePrice)">{{ $eur($initialPrice) }} €</p>
                            <p class="mt-1.5 text-xs text-muted">Envío gratis</p>
                        </div>
                        <p class="text-sm font-semibold" :class="activeStock > 0 ? 'text-ink' : 'text-danger'" x-text="activeStock > 5 ? 'En stock' : (activeStock > 0 ? 'Últimas unidades' : 'Agotado')">En stock</p>
                    </div>

                    <template x-if="activeStock > 0">
                        <form action="{{ url('/carrito/agregar') }}" method="POST" class="mt-4 space-y-3">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="option_id" :value="selectedId">
                            <div class="flex gap-3">
                                <div class="inline-flex items-center rounded-lg border border-line/70 h-14">
                                    <button type="button" @click="qty = Math.max(1, qty - 1)" aria-label="Reducir cantidad" class="w-11 h-full flex items-center justify-center text-ink cursor-pointer"><x-ui.icon name="minus" class="w-4 h-4" /></button>
                                    <input type="number" name="quantity" x-model.number="qty" min="1" :max="activeStock" aria-label="Cantidad" class="w-12 text-center text-base sm:text-sm font-bold text-ink tabular-nums bg-transparent focus:outline-none">
                                    <button type="button" @click="qty = Math.min(activeStock, qty + 1)" aria-label="Aumentar cantidad" class="w-11 h-full flex items-center justify-center text-ink cursor-pointer"><x-ui.icon name="plus" class="w-4 h-4" /></button>
                                </div>
                                {{-- Option 1: keep shopping --}}
                                <button type="submit" class="flex-1 h-14 rounded-lg border-2 border-ink bg-bg text-ink text-base font-extrabold hover:bg-ink hover:text-white transition-colors inline-flex items-center justify-center gap-2 cursor-pointer">
                                    <x-ui.icon name="shopping-cart" class="w-5 h-5" />
                                    <span>Añadir al carrito</span>
                                </button>
                            </div>

                            {{-- Option 2: buy now, straight to the order form --}}
                            <button type="submit" name="buy_now" value="1" class="btn-blink w-full h-14 rounded-lg bg-primary text-on-primary text-base font-extrabold hover:bg-primary-hover transition-colors inline-flex items-center justify-center gap-2 cursor-pointer">
                                <x-ui.icon name="zap" class="w-5 h-5" />
                                <span>Comprar ahora · <span x-text="formatPrice(activePrice * qty)"></span></span>
                            </button>
                            <p class="text-xs text-muted text-center">
                                <span class="font-semibold text-ink">Añadir al carrito</span> te deja seguir comprando ·
                                <span class="font-semibold text-ink">Comprar ahora</span> te lleva directamente al formulario de pedido.
                            </p>

                            {{-- Compact inline payment marks strip --}}
                            <x-ui.payment-methods compact class="pt-1" />
                        </form>
                    </template>

                    <template x-if="activeStock <= 0">
                        <form action="{{ url('/alertas-stock') }}" method="POST" class="mt-4 rounded-xl border border-line/50 p-5 space-y-3">
                            @csrf
                            <input type="text" name="_hp_website" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="product_option_id" :value="selectedId">
                            <p class="flex items-center gap-2 text-sm font-extrabold text-ink"><x-ui.icon name="bell" class="w-4 h-4" /> Temporalmente agotado. Te avisamos cuando vuelva.</p>
                            <div class="flex flex-col sm:flex-row gap-2.5">
                                <label for="stock-alert-email" class="sr-only">Tu correo</label>
                                <input id="stock-alert-email" type="email" name="email" required placeholder="tu@correo.es" class="flex-1 h-11 rounded-lg border border-line/70 px-3.5 text-base sm:text-sm text-ink">
                                <x-ui.button type="submit" variant="primary">Avísame</x-ui.button>
                            </div>
                        </form>
                    </template>

                    {{-- Mini trust row --}}
                    <ul class="mt-6 grid grid-cols-3 gap-3 text-center">
                        @foreach ($c['mini_trust'] as [$icon, $label])
                            <li class="flex flex-col items-center gap-1.5 text-xs text-ink"><x-ui.icon :name="$icon" class="w-6 h-6" /> {{ $label }}</li>
                        @endforeach
                    </ul>

                    {{-- Details accordions --}}
                    <div class="mt-7 border-t border-line/50">
                        <x-ui.accordion question="Descripción" :open="true">
                            {{ $product->description ?: $product->short_description }}
                        </x-ui.accordion>
                        <x-ui.accordion question="Características">
                            <dl class="divide-y divide-line/50">
                                @if ($optionsData->count())
                                    <div class="flex justify-between py-2"><dt>Formatos disponibles</dt><dd class="font-semibold text-ink">{{ $optionsData->pluck('label')->implode(' · ') }}</dd></div>
                                @endif
                                @if ($product->price_per_kg)
                                    <div class="flex justify-between py-2"><dt>Precio por kg</dt><dd class="font-semibold text-ink tabular-nums">{{ $eur($product->price_per_kg) }} €</dd></div>
                                @endif
                                @if ($product->cost_per_kwh)
                                    <div class="flex justify-between py-2"><dt>Coste por kWh</dt><dd class="font-semibold text-ink tabular-nums">{{ $eur($product->cost_per_kwh, 3) }} €</dd></div>
                                @endif
                                <div class="flex justify-between py-2"><dt>Categoría</dt><dd class="font-semibold text-ink">{{ $product->category->name }}</dd></div>
                            </dl>
                        </x-ui.accordion>
                        <x-ui.accordion :question="$c['delivery_title']">{{ $c['delivery_text'] }}</x-ui.accordion>
                        <x-ui.accordion question="Pago y factura">{{ $c['payment_text'] }}</x-ui.accordion>
                    </div>

                    {{-- Dispatch & availability notice box --}}
                    @if (! empty($c['dispatch_notice']))
                        <div class="mt-5 rounded-xl border border-primary/25 bg-surface px-4 py-3.5">
                            <div class="flex items-start gap-3">
                                <x-ui.icon name="truck" class="w-5 h-5 text-primary mt-0.5 shrink-0" />
                                <div class="text-xs leading-relaxed">
                                    <p class="font-extrabold text-ink">{{ $c['dispatch_notice']['title'] }}</p>
                                    <p class="text-muted mt-0.5">{{ $c['dispatch_notice']['text'] }}</p>
                                </div>
                            </div>
                            <ul class="mt-3 pt-3 border-t border-line/40 grid grid-cols-3 gap-2 text-[11px] font-semibold text-muted text-center">
                                <li class="inline-flex items-center justify-center gap-1"><x-ui.icon name="check" class="w-3.5 h-3.5 text-primary" /> En stock hoy</li>
                                <li class="inline-flex items-center justify-center gap-1"><x-ui.icon name="check" class="w-3.5 h-3.5 text-primary" /> Pago seguro</li>
                                <li class="inline-flex items-center justify-center gap-1"><x-ui.icon name="check" class="w-3.5 h-3.5 text-primary" /> Factura IVA</li>
                            </ul>
                        </div>
                    @endif
                </div>
            </div>
        </x-layout.container>
    </section>

    {{-- 2. Benefit strip --}}
    <div class="bg-hero text-white">
        <x-layout.container>
            <ul class="flex items-center gap-8 h-12 overflow-x-auto [scrollbar-width:none] lg:justify-between text-sm font-semibold whitespace-nowrap">
                @foreach ($c['strip'] as $item)
                    <li class="inline-flex items-center gap-2 shrink-0"><x-ui.icon name="check" class="w-4 h-4 text-secondary" /> {{ $item }}</li>
                @endforeach
            </ul>
        </x-layout.container>
    </div>

    {{-- 3. Why this product --}}
    @if (! empty($c['cards']))
        <section class="bg-bg py-16">
            <x-layout.container>
                <div class="text-center max-w-2xl mx-auto">
                    <h2 class="text-[1.75rem] sm:text-[2rem] font-extrabold leading-tight tracking-tight text-ink">{{ $c['why_title'] }}</h2>
                    <p class="mt-2 text-sm text-muted">{{ $c['why_subtitle'] }}</p>
                </div>
                <ul class="mt-10 grid md:grid-cols-3 gap-6">
                    @foreach ($c['cards'] as $cardIdx => [$cardImg, $cardTitle, $cardText])
                        <li class="{{ $cardIdx === 2 ? 'rounded-2xl bg-hero text-white p-4' : 'rounded-2xl bg-surface/60 border border-line/40 p-4' }}">
                            <div class="aspect-[4/5] rounded-xl overflow-hidden {{ $cardIdx === 2 ? 'bg-black/20' : 'bg-surface' }}">
                                <img src="{{ asset($img($cardImg)) }}" alt="" width="800" height="1000" loading="lazy" class="w-full h-full object-cover">
                            </div>
                            <h3 class="mt-4 text-base font-extrabold {{ $cardIdx === 2 ? 'text-white' : 'text-ink' }}">{{ $cardTitle }}</h3>
                            <p class="mt-1 text-sm {{ $cardIdx === 2 ? 'text-white/80' : 'text-muted' }}">{{ $cardText }}</p>
                        </li>
                    @endforeach
                </ul>
                @if (! empty($c['note']))
                    @php [$noteStrong, $noteText, $noteCta, $noteHref] = $c['note']; @endphp
                    <div class="mt-10 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-y border-line/50 py-5">
                        <p class="text-sm text-ink"><span class="font-extrabold">{{ $noteStrong }}</span> {{ $noteText }}</p>
                        <a href="{{ url($noteHref) }}" class="shrink-0 inline-flex items-center gap-1.5 text-sm font-bold text-primary hover:text-primary-hover">{{ $noteCta }} <x-ui.icon name="arrow-right" class="w-4 h-4" /></a>
                    </div>
                @endif
            </x-layout.container>
        </section>
    @endif

    {{-- 4. Split: product story --}}
    <section class="bg-bg pb-16">
        <x-layout.container class="grid lg:grid-cols-2 gap-8 lg:gap-14 items-center">
            <div class="aspect-[4/3] rounded-xl overflow-hidden bg-surface">
                @if ($primaryImage)
                    <img src="{{ asset($primaryImage) }}" alt="" width="1200" height="900" loading="lazy" class="w-full h-full object-cover">
                @endif
            </div>
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-muted">{{ $product->category->name }}</p>
                <h2 class="mt-2 text-[1.75rem] sm:text-[2rem] font-extrabold leading-tight tracking-tight text-ink">{{ $product->name }}, {{ $c['story_suffix'] ?? 'para ti' }}</h2>
                <p class="mt-4 text-sm leading-relaxed text-muted max-w-[60ch]">{{ $product->description ?: $product->short_description }}</p>
                @if ($product->price_per_kg || $product->cost_per_kwh)
                    <dl class="mt-6 grid grid-cols-2 gap-6 max-w-sm">
                        @if ($product->price_per_kg)
                            <div><dt class="text-xs text-muted">Precio por kg</dt><dd class="mt-1 text-2xl font-extrabold text-ink tabular-nums">{{ $eur($product->price_per_kg) }} €</dd></div>
                        @endif
                        @if ($product->cost_per_kwh)
                            <div><dt class="text-xs text-muted">Coste por kWh</dt><dd class="mt-1 text-2xl font-extrabold text-ink tabular-nums">{{ $eur($product->cost_per_kwh, 3) }} €</dd></div>
                        @endif
                    </dl>
                @endif
            </div>
        </x-layout.container>
    </section>

    {{-- 5. Split reversed: how delivery works --}}
    <section class="bg-surface py-16">
        <x-layout.container class="grid lg:grid-cols-2 gap-8 lg:gap-14 items-center">
            <div class="lg:order-2 aspect-[4/3] rounded-xl overflow-hidden bg-bg">
                <img src="{{ asset($img($c['steps_image'])) }}" alt="" width="1200" height="900" loading="lazy" class="w-full h-full object-cover">
            </div>
            <div class="lg:order-1">
                <h2 class="text-[1.75rem] sm:text-[2rem] font-extrabold leading-tight tracking-tight text-ink">{{ $c['steps_title'] }}</h2>
                <p class="mt-2 text-sm text-muted">{{ $c['steps_subtitle'] }}</p>
                <ol class="mt-7 space-y-5">
                    @foreach ($c['steps'] as $i => [$title, $text])
                        <li class="flex gap-4">
                            <span class="shrink-0 w-9 h-9 rounded-lg bg-ink text-white text-sm font-extrabold inline-flex items-center justify-center tabular-nums">{{ $i + 1 }}</span>
                            <span>
                                <span class="block text-base font-extrabold text-ink">{{ $title }}</span>
                                <span class="block mt-0.5 text-sm text-muted">{{ $text }}</span>
                            </span>
                        </li>
                    @endforeach
                </ol>
            </div>
        </x-layout.container>
    </section>

    {{-- 6. Uses --}}
    @if (! empty($c['uses']))
        <section class="bg-bg py-16">
            <x-layout.container>
                <h2 class="text-center text-[1.75rem] sm:text-[2rem] font-extrabold leading-tight tracking-tight text-ink">{{ $c['uses_title'] }}</h2>
                <ul class="mt-10 grid md:grid-cols-2 gap-6">
                    @foreach ($c['uses'] as [$useImg, $useTitle, $useText])
                        <li>
                            <div class="aspect-[16/10] rounded-xl overflow-hidden bg-surface"><img src="{{ asset($img($useImg)) }}" alt="" width="1200" height="750" loading="lazy" class="w-full h-full object-cover"></div>
                            <h3 class="mt-4 text-base font-extrabold text-ink">{{ $useTitle }}</h3>
                            <p class="mt-1 text-sm text-muted">{{ $useText }}</p>
                        </li>
                    @endforeach
                </ul>
            </x-layout.container>
        </section>
    @endif

    {{-- 6.5. Verified customer stories --}}
    @if (! empty($c['testimonials']))
        <section class="bg-bg pb-16">
            <x-layout.container>
                <div class="text-center max-w-2xl mx-auto">
                    <h2 class="text-[1.75rem] sm:text-[2rem] font-extrabold leading-tight tracking-tight text-ink">{{ $c['testimonials_title'] }}</h2>
                    <p class="mt-2 text-sm text-muted">{{ $c['testimonials_subtitle'] }}</p>
                </div>
                <ul class="mt-10 grid md:grid-cols-3 gap-6">
                    @foreach ($c['testimonials'] as [$tImg, $tAuthor, $tQuote])
                        <li class="rounded-xl border border-line/50 bg-surface/60 overflow-hidden flex flex-col">
                            <div class="aspect-[4/3] bg-surface overflow-hidden relative">
                                <img src="{{ asset($img($tImg)) }}" alt="{{ $tAuthor }}" width="800" height="600" loading="lazy" class="w-full h-full object-cover">
                                <span class="absolute bottom-3 left-3 inline-flex items-center gap-1 rounded-full bg-hero/85 text-white px-2.5 py-1 text-[11px] font-bold">
                                    <x-ui.icon name="badge-check" class="w-3.5 h-3.5 text-secondary" /> Compra verificada
                                </span>
                            </div>
                            <div class="p-5 flex-1 flex flex-col justify-between gap-3">
                                <div>
                                    <div class="inline-flex items-center gap-0.5 text-primary" aria-label="5 sobre 5 estrellas">
                                        @for ($s = 1; $s <= 5; $s++)
                                            <x-ui.icon name="star-filled" class="w-3.5 h-3.5" />
                                        @endfor
                                    </div>
                                    <p class="mt-2.5 text-sm leading-relaxed text-ink">{{ $tQuote }}</p>
                                </div>
                                <p class="text-xs font-extrabold text-muted">{{ $tAuthor }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </x-layout.container>
        </section>
    @endif

    {{-- 7. Comparison with neighbours of the same category --}}
    @if (count($compare) > 1)
        <section class="bg-bg pb-16">
            <x-layout.container>
                <div class="text-center max-w-2xl mx-auto">
                    <h2 class="text-[1.75rem] sm:text-[2rem] font-extrabold leading-tight tracking-tight text-ink">¿Cuál te conviene?</h2>
                    <p class="mt-2 text-sm text-muted">Compara este producto con otros de {{ strtolower($product->category->name) }}.</p>
                </div>
                <div class="mt-10 overflow-x-auto [scrollbar-width:none]">
                    <table class="w-full min-w-[640px] table-fixed text-sm">
                        <thead>
                            <tr>
                                <th class="w-1/4"></th>
                                @foreach ($compare as $cmp)
                                    <th class="px-3 pb-5 align-bottom text-left font-normal">
                                        <a href="{{ $cmp['href'] }}" class="group block">
                                            <div class="aspect-[4/3] rounded-lg overflow-hidden bg-surface">
                                                @if ($cmp['image'])<img src="{{ asset($cmp['image']) }}" alt="" width="400" height="300" loading="lazy" class="w-full h-full object-cover">@endif
                                            </div>
                                            <span class="mt-3 block text-sm font-extrabold text-ink group-hover:text-primary">{{ $cmp['name'] }}</span>
                                            @if ($cmp['current'])<span class="block text-xs font-bold text-primary mt-0.5">Estás viendo este</span>@endif
                                        </a>
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line/50 border-y border-line/50">
                            <tr>
                                <th class="py-3.5 pr-3 text-left font-semibold text-muted">Precio</th>
                                @foreach ($compare as $cmp)<td class="px-3 py-3.5 font-extrabold text-ink tabular-nums">{{ $cmp['from'] ? 'desde ' : '' }}{{ $eur($cmp['price']) }} €</td>@endforeach
                            </tr>
                            @if (collect($compare)->pluck('price_per_kg')->filter()->isNotEmpty())
                            <tr>
                                <th class="py-3.5 pr-3 text-left font-semibold text-muted">Precio por kg</th>
                                @foreach ($compare as $cmp)<td class="px-3 py-3.5 text-ink tabular-nums">{{ $cmp['price_per_kg'] ? $eur($cmp['price_per_kg']).' €' : '—' }}</td>@endforeach
                            </tr>
                            @endif
                            @if (collect($compare)->pluck('cost_per_kwh')->filter()->isNotEmpty())
                            <tr>
                                <th class="py-3.5 pr-3 text-left font-semibold text-muted">Coste por kWh</th>
                                @foreach ($compare as $cmp)<td class="px-3 py-3.5 text-ink tabular-nums">{{ $cmp['cost_per_kwh'] ? $eur($cmp['cost_per_kwh'], 3).' €' : '—' }}</td>@endforeach
                            </tr>
                            @endif
                            @if (collect($compare)->pluck('weight')->filter()->isNotEmpty())
                            <tr>
                                <th class="py-3.5 pr-3 text-left font-semibold text-muted">Peso mínimo</th>
                                @foreach ($compare as $cmp)<td class="px-3 py-3.5 text-ink tabular-nums">{{ $cmp['weight'] ? $eur($cmp['weight'], 0).' kg' : '—' }}</td>@endforeach
                            </tr>
                            @endif
                            <tr>
                                <th class="py-3.5 pr-3 text-left font-semibold text-muted">Formatos</th>
                                @foreach ($compare as $cmp)<td class="px-3 py-3.5 text-ink tabular-nums">{{ max(1, $cmp['formats']) }}</td>@endforeach
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td></td>
                                @foreach ($compare as $cmp)
                                    <td class="px-3 pt-5">
                                        @unless ($cmp['current'])
                                            <a href="{{ $cmp['href'] }}" class="inline-flex items-center justify-center h-10 px-4 rounded-lg border border-line/70 text-sm font-bold text-ink hover:border-ink transition-colors">Ver producto</a>
                                        @endunless
                                    </td>
                                @endforeach
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </x-layout.container>
        </section>
    @endif

    {{-- 8. Split: advice --}}
    @php $adv = $c['advice']; @endphp
    <section class="bg-surface py-16">
        <x-layout.container class="grid lg:grid-cols-2 gap-8 lg:gap-14 items-center">
            <div class="aspect-[4/3] rounded-xl overflow-hidden bg-bg">
                <img src="{{ asset($img($adv['image'])) }}" alt="" width="1200" height="900" loading="lazy" class="w-full h-full object-cover">
            </div>
            <div>
                <h2 class="text-[1.75rem] sm:text-[2rem] font-extrabold leading-tight tracking-tight text-ink">{{ $adv['title'] }}</h2>
                <p class="mt-3 text-sm text-muted max-w-[56ch]">{{ $adv['text'] }}</p>
                <ul class="mt-6 space-y-2.5">
                    @foreach ($adv['items'] as $li)
                        <li class="flex items-start gap-2.5 text-sm text-ink"><x-ui.icon name="check" class="w-5 h-5 mt-px text-primary" /> {{ $li }}</li>
                    @endforeach
                </ul>
                <a href="{{ url($adv['href']) }}" class="mt-7 inline-flex items-center gap-2 h-12 px-6 rounded-lg bg-primary text-on-primary text-sm font-bold hover:bg-primary-hover transition-colors">
                    {{ $adv['cta'] }} <x-ui.icon name="arrow-right" class="w-4 h-4" />
                </a>
            </div>
        </x-layout.container>
    </section>

    {{-- 9. FAQ --}}
    <section class="bg-bg py-16">
        <x-layout.container>
            <div class="max-w-3xl mx-auto">
                <h2 class="text-center text-[1.75rem] sm:text-[2rem] font-extrabold leading-tight tracking-tight text-ink">Todo lo que necesitas saber antes de comprar</h2>
                <div class="mt-8 border-t border-line/50">
                    @foreach ($faqItems as $i => $f)
                        <x-ui.accordion :question="$f['question']" :id="'faq-'.$i">{{ $f['answer'] }}</x-ui.accordion>
                    @endforeach
                </div>
            </div>
        </x-layout.container>
    </section>

    {{-- 10. Promise / Satisfaction guarantee --}}
    @php [$pIcon, $pTitle, $pText, $pCta, $pHref] = $c['promise']; @endphp
    <section class="bg-bg pb-16">
        <x-layout.container>
            <div class="max-w-4xl mx-auto rounded-2xl bg-surface border border-line/50 px-6 py-12 text-center">
                <div class="mx-auto w-20 h-20 rounded-full bg-hero text-white flex items-center justify-center">
                    <x-ui.icon :name="$pIcon" class="w-8 h-8" />
                </div>
                <h2 class="mt-5 text-[1.5rem] sm:text-[1.75rem] font-extrabold leading-tight tracking-tight text-ink">{{ $pTitle }}</h2>
                <p class="mt-2 text-sm text-muted max-w-xl mx-auto">{{ $pText }}</p>
                <a href="{{ url($pHref) }}" class="mt-5 inline-flex items-center gap-1.5 text-sm font-bold text-primary hover:text-primary-hover">{{ $pCta }} <x-ui.icon name="arrow-right" class="w-4 h-4" /></a>
            </div>
        </x-layout.container>
    </section>

    {{-- 11. Customer reviews & star breakdown --}}
    <section
        id="opiniones"
        x-data="{
            starFilter: 0,
            showForm: {{ $errors->any() ? 'true' : 'false' }},
            formRating: {{ (int) old('rating', 5) }},
            showAll: false
        }"
        class="bg-bg pb-16 scroll-mt-24"
    >
        <x-layout.container>
            <div class="max-w-4xl mx-auto">
                <div class="text-center">
                    <h2 class="text-[1.75rem] sm:text-[2rem] font-extrabold leading-tight tracking-tight text-ink">Opiniones de clientes</h2>
                    <p class="mt-1.5 text-sm text-muted">Valoraciones reales sobre {{ $product->name }}</p>
                </div>

                @if (session('review_status'))
                    <div class="mt-6">
                        <x-ui.alert variant="success">{{ session('review_status') }}</x-ui.alert>
                    </div>
                @endif

                {{-- Summary bar: average score · 5★–1★ breakdown · write CTA --}}
                <div class="mt-8 grid md:grid-cols-[auto_1fr_auto] gap-6 md:gap-10 items-center rounded-2xl border border-line/50 bg-surface/50 p-6">
                    <div class="text-center md:text-left">
                        <div class="flex items-baseline justify-center md:justify-start gap-2">
                            <span class="text-[2.5rem] font-extrabold leading-none text-ink tabular-nums">{{ $totalReviews > 0 ? $eur($avgScore, 1) : '–' }}</span>
                            <span class="text-sm font-semibold text-muted">/ 5</span>
                        </div>
                        <div class="mt-2 inline-flex items-center gap-0.5 text-primary" aria-label="{{ $eur($avgScore, 1) }} sobre 5 estrellas">
                            @for ($s = 1; $s <= 5; $s++)
                                <x-ui.icon name="{{ $s <= round($avgScore) ? 'star-filled' : 'star' }}" class="w-4 h-4" />
                            @endfor
                        </div>
                        <p class="mt-1.5 text-xs text-muted">{{ $totalReviews > 0 ? 'Basado en '.$totalReviews.' '.($totalReviews === 1 ? 'opinión' : 'opiniones') : 'Aún no hay opiniones' }}</p>
                    </div>

                    <div class="space-y-1.5">
                        @foreach ([5, 4, 3, 2, 1] as $star)
                            @php
                                $row = $breakdown[$star] ?? ['count' => 0, 'percent' => 0];
                            @endphp
                            <button
                                type="button"
                                @click="starFilter = (starFilter === {{ $star }} ? 0 : {{ $star }})"
                                :class="starFilter === {{ $star }} ? 'opacity-100 font-bold' : 'opacity-90 hover:opacity-100'"
                                class="w-full flex items-center gap-3 text-xs cursor-pointer group"
                            >
                                <span class="w-10 text-left text-ink font-semibold inline-flex items-center gap-1 tabular-nums">
                                    {{ $star }} <x-ui.icon name="star-filled" class="w-3 h-3 text-primary" />
                                </span>
                                <span class="flex-1 h-2.5 rounded-full bg-line/40 overflow-hidden">
                                    <span class="block h-full rounded-full bg-primary transition-all" style="width: {{ $row['percent'] }}%"></span>
                                </span>
                                <span class="w-10 text-right text-muted tabular-nums">{{ $row['count'] }}</span>
                            </button>
                        @endforeach
                    </div>

                    <div class="flex justify-center md:justify-end">
                        <button
                            type="button"
                            @click="showForm = !showForm"
                            class="inline-flex items-center justify-center h-11 px-5 rounded-lg bg-hero text-white text-sm font-bold hover:bg-primary transition-colors cursor-pointer whitespace-nowrap"
                        >
                            Escribir una opinión
                        </button>
                    </div>
                </div>

                {{-- Inline review submission form --}}
                <form
                    x-show="showForm"
                    x-cloak
                    action="{{ route('products.reviews.store', $product) }}"
                    method="POST"
                    class="mt-6 rounded-2xl border border-line/60 bg-bg p-6 space-y-4"
                >
                    @csrf
                    <input type="text" name="_hp_website" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">
                    <div class="flex items-center justify-between gap-4">
                        <h3 class="text-base font-extrabold text-ink">Comparte tu experiencia</h3>
                        <button type="button" @click="showForm = false" class="text-xs font-semibold text-muted hover:text-ink cursor-pointer">Cerrar</button>
                    </div>

                    <div>
                        <span class="block text-xs font-bold text-ink mb-1.5">Tu puntuación</span>
                        <input type="hidden" name="rating" :value="formRating">
                        <div class="inline-flex items-center gap-1">
                            @for ($s = 1; $s <= 5; $s++)
                                <button
                                    type="button"
                                    @click="formRating = {{ $s }}"
                                    aria-label="{{ $s }} estrellas"
                                    class="p-1 cursor-pointer text-primary"
                                >
                                    <x-ui.icon x-show="formRating >= {{ $s }}" name="star-filled" class="w-6 h-6" />
                                    <x-ui.icon x-show="formRating < {{ $s }}" name="star" class="w-6 h-6 text-line" />
                                </button>
                            @endfor
                        </div>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label for="rev-author" class="block text-xs font-bold text-ink mb-1">Nombre *</label>
                            <input id="rev-author" type="text" name="author_name" value="{{ old('author_name') }}" required class="w-full h-11 rounded-lg border border-line/70 px-3.5 text-base sm:text-sm text-ink bg-bg">
                            @error('author_name')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="rev-city" class="block text-xs font-bold text-ink mb-1">Ciudad (opcional)</label>
                            <input id="rev-city" type="text" name="author_city" value="{{ old('author_city') }}" placeholder="Ej. Madrid" class="w-full h-11 rounded-lg border border-line/70 px-3.5 text-base sm:text-sm text-ink bg-bg">
                        </div>
                    </div>

                    <div>
                        <label for="rev-title" class="block text-xs font-bold text-ink mb-1">Título de tu opinión *</label>
                        <input id="rev-title" type="text" name="title" value="{{ old('title') }}" required placeholder="Resumen breve de tu compra" class="w-full h-11 rounded-lg border border-line/70 px-3.5 text-base sm:text-sm text-ink bg-bg">
                        @error('title')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="rev-body" class="block text-xs font-bold text-ink mb-1">Tu comentario *</label>
                        <textarea id="rev-body" name="body" rows="3" required placeholder="Cuéntanos qué te ha parecido la calidad, entrega o funcionamiento." class="w-full rounded-lg border border-line/70 p-3.5 text-base sm:text-sm text-ink bg-bg">{{ old('body') }}</textarea>
                        @error('body')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex justify-end">
                        <x-ui.button type="submit" variant="primary">Publicar opinión</x-ui.button>
                    </div>
                </form>

                {{-- Star filter indicator --}}
                <div x-show="starFilter > 0" x-cloak class="mt-5 flex items-center justify-between text-xs text-muted">
                    <span>Filtrando por <strong class="text-ink" x-text="starFilter + ' estrellas'"></strong></span>
                    <button type="button" @click="starFilter = 0" class="font-bold text-primary hover:underline cursor-pointer">Ver todas</button>
                </div>

                {{-- Review list --}}
                <div class="mt-6 divide-y divide-line/50 border-t border-b border-line/50">
                    @forelse ($reviews as $rIdx => $rev)
                        <article
                            x-show="(starFilter === 0 || starFilter === {{ $rev->rating }}) && (showAll || starFilter > 0 || {{ $rIdx }} < 4)"
                            class="py-6"
                        >
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="inline-flex items-center gap-0.5 text-primary" aria-label="{{ $rev->rating }} sobre 5 estrellas">
                                    @for ($s = 1; $s <= 5; $s++)
                                        <x-ui.icon name="{{ $s <= $rev->rating ? 'star-filled' : 'star' }}" class="w-4 h-4 {{ $s > $rev->rating ? 'text-line' : '' }}" />
                                    @endfor
                                </div>
                                <span class="text-xs text-muted tabular-nums">{{ ($rev->reviewed_at ?? $rev->created_at)?->format('d/m/Y') }}</span>
                            </div>
                            <h3 class="mt-2.5 text-sm font-extrabold text-ink">{{ $rev->title }}</h3>
                            <p class="mt-1.5 text-sm leading-relaxed text-muted">{{ $rev->body }}</p>
                            <div class="mt-3 flex flex-wrap items-center gap-2 text-xs">
                                <span class="font-bold text-ink">{{ $rev->author_name }}</span>
                                @if ($rev->author_city)
                                    <span class="text-muted">· {{ $rev->author_city }}</span>
                                @endif
                                @if ($rev->is_verified)
                                    <span class="inline-flex items-center gap-1 text-primary font-semibold">
                                        <x-ui.icon name="badge-check" class="w-3.5 h-3.5" /> Compra verificada
                                    </span>
                                @endif
                            </div>
                        </article>
                    @empty
                        <p class="py-8 text-center text-sm text-muted">Aún no hay opiniones publicadas para este producto. Sé el primero en dejar la tuya.</p>
                    @endforelse
                </div>

                @if ($reviews->count() > 4)
                    <div x-show="!showAll && starFilter === 0" class="mt-6 text-center">
                        <button
                            type="button"
                            @click="showAll = true"
                            class="inline-flex items-center justify-center h-10 px-5 rounded-lg border border-line/70 text-sm font-bold text-ink hover:border-ink transition-colors cursor-pointer"
                        >
                            Ver todas las opiniones ({{ $reviews->count() }})
                        </button>
                    </div>
                @endif
            </div>
        </x-layout.container>
    </section>

    {{-- 12. Related --}}
    @if (count($related ?? []))
        <section class="bg-bg pb-16">
            <x-layout.container>
                <x-ui.section-heading title="También te puede interesar" :subtitle="'Más productos de '.$product->category->name.'.'" action-label="Ver todo" :action-href="$categoryUrl" />
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
                    @foreach ($related as $item)
                        <x-ui.shop-card :product="$item" />
                    @endforeach
                </div>
            </x-layout.container>
        </section>
    @endif

    {{-- 12. Trust row --}}
    <section class="bg-bg pb-14">
        <x-layout.container>
            <ul class="grid grid-cols-2 lg:grid-cols-4 border-y border-line/50">
                @foreach ($c['trust'] as $k => [$icon, $title, $text])
                    <li class="flex items-center gap-3.5 py-6 px-2 lg:px-6 {{ $k > 0 ? 'lg:border-l lg:border-line/50' : '' }}">
                        <x-ui.icon :name="$icon" class="w-7 h-7 text-ink" />
                        <span class="leading-tight">
                            <span class="block text-sm font-bold text-ink">{{ $title }}</span>
                            <span class="block text-xs text-muted mt-1">{{ $text }}</span>
                        </span>
                    </li>
                @endforeach
            </ul>
        </x-layout.container>
    </section>
</x-layout.app>
