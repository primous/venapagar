@props([
    'bg' => 'white',
    'consoles' => [],
    'games' => [],
    'controllers' => [],
    'discountPercent' => 10,
    'minItems' => 3,
])

<x-layout.section id="pack" :bg="$bg">
    <x-layout.container>
        <x-ui.section-heading
            eyebrow="Configurador PS5"
            title="Arma tu pack con descuento automático"
            subtitle="Combina tu consola con juegos y un mando adicional. Al reunir {{ $minItems }} o más productos se aplica un {{ $discountPercent }} % de descuento automático."
        />

        <form
            action="{{ url('/ps5/pack/agregar') }}"
            method="POST"
            x-data="{
                consolePrice: {{ (float) ($consoles[0]['price'] ?? 549.99) }},
                controllerPrice: {{ (float) ($controllers[0]['price'] ?? 74.99) }},
                includeController: true,
                selectedGames: [],
                gamePrices: @js(collect($games)->pluck('price', 'id')),
                get itemCount() {
                    return 1 + (this.includeController ? 1 : 0) + this.selectedGames.length;
                },
                get subtotal() {
                    const gamesSum = this.selectedGames.reduce((sum, id) => sum + Number(this.gamePrices[id] || 0), 0);
                    return Number(this.consolePrice) + (this.includeController ? Number(this.controllerPrice) : 0) + gamesSum;
                },
                get hasDiscount() {
                    return this.itemCount >= {{ (int) $minItems }};
                },
                get total() {
                    return this.hasDiscount ? this.subtotal * (1 - {{ (float) $discountPercent }} / 100) : this.subtotal;
                },
                formatEur(val) {
                    return val.toFixed(2).replace('.', ',') + ' €';
                }
            }"
            class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start"
        >
            @csrf

            <div class="lg:col-span-8 divide-y divide-line/50">
                {{-- Step 1: Console --}}
                <div class="py-6 first:pt-0 space-y-3">
                    <p class="text-sm font-extrabold text-ink">1. Elige tu consola</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach ($consoles as $idx => $console)
                            <label class="flex items-center justify-between gap-3 rounded-lg border border-line/60 bg-bg p-3.5 cursor-pointer hover:border-ink/40 has-[:checked]:border-primary">
                                <span class="flex items-center gap-2.5">
                                    <input
                                        type="radio"
                                        name="console_id"
                                        value="{{ $console['id'] }}"
                                        @checked($idx === 0)
                                        @change="consolePrice = {{ (float) $console['price'] }}"
                                        class="accent-primary"
                                    >
                                    <span class="text-sm font-semibold text-ink">{{ $console['title'] }}</span>
                                </span>
                                <span class="text-sm font-bold text-ink tabular-nums">{{ number_format((float) $console['price'], 2, ',', '.') }} €</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- Step 2: Games --}}
                <div class="py-6 first:pt-0 space-y-3">
                    <p class="text-sm font-extrabold text-ink">2. Añade tus juegos</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach ($games as $game)
                            <label class="flex items-center justify-between gap-3 rounded-lg border border-line/60 bg-bg p-3.5 cursor-pointer hover:border-ink/40 has-[:checked]:border-primary">
                                <span class="flex items-center gap-2.5">
                                    <input
                                        type="checkbox"
                                        name="game_ids[]"
                                        value="{{ $game['id'] }}"
                                        x-model="selectedGames"
                                        class="accent-primary"
                                    >
                                    <span class="text-sm font-semibold text-ink">{{ $game['title'] }}</span>
                                </span>
                                <span class="text-sm font-bold text-ink tabular-nums">{{ number_format((float) $game['price'], 2, ',', '.') }} €</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- Step 3: Extra Controller --}}
                @if (count($controllers))
                    <div class="py-6 first:pt-0 space-y-3">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-extrabold text-ink">3. Mando adicional DualSense</p>
                            <label class="inline-flex items-center gap-2 text-xs font-semibold text-ink cursor-pointer">
                                <input type="checkbox" name="include_controller" value="1" x-model="includeController" class="accent-primary">
                                <span>Incluir mando</span>
                            </label>
                        </div>
                        <div x-show="includeController" class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach ($controllers as $idx => $controller)
                                <label class="flex items-center justify-between gap-3 rounded-lg border border-line/60 bg-bg p-3.5 cursor-pointer hover:border-ink/40 has-[:checked]:border-primary">
                                    <span class="flex items-center gap-2.5">
                                        <input
                                            type="radio"
                                            name="controller_id"
                                            value="{{ $controller['id'] }}"
                                            @checked($idx === 0)
                                            @change="controllerPrice = {{ (float) $controller['price'] }}"
                                            class="accent-primary"
                                        >
                                        <span class="text-sm font-semibold text-ink">{{ $controller['title'] }}</span>
                                    </span>
                                    <span class="text-sm font-bold text-ink tabular-nums">{{ number_format((float) $controller['price'], 2, ',', '.') }} €</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            {{-- Summary Box --}}
            <div class="lg:col-span-4 rounded-xl border border-line/50 bg-bg p-6 space-y-5 lg:sticky lg:top-44">
                <h3 class="text-lg font-extrabold text-ink">Resumen del pack</h3>

                <dl class="space-y-2.5 text-sm border-y border-line/50 py-4">
                    <div class="flex justify-between">
                        <dt class="text-muted">Artículos incluidos</dt>
                        <dd class="font-bold text-ink tabular-nums" x-text="itemCount">2</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-muted">Subtotal</dt>
                        <dd class="font-bold text-ink tabular-nums" x-text="formatEur(subtotal)">0,00 €</dd>
                    </div>
                    <div class="flex justify-between" x-show="hasDiscount">
                        <dt class="text-ink font-semibold">Descuento pack ({{ $discountPercent }} %)</dt>
                        <dd class="font-bold text-ink tabular-nums" x-text="'-' + formatEur(subtotal - total)">-0,00 €</dd>
                    </div>
                    <div class="flex justify-between pt-2 border-t border-line/40">
                        <dt class="font-extrabold text-ink">Total estimado</dt>
                        <dd class="text-xl font-extrabold text-ink tabular-nums" x-text="formatEur(total)">0,00 €</dd>
                    </div>
                </dl>

                <p class="text-xs text-muted" x-show="!hasDiscount">
                    Añade al menos {{ $minItems }} artículos para activar el {{ $discountPercent }} % de descuento automático (validado en servidor).
                </p>

                <x-ui.button type="submit" variant="primary" size="lg" :full-width="true" icon="shopping-cart">
                    Añadir pack al carrito
                </x-ui.button>
            </div>
        </form>
    </x-layout.container>
</x-layout.section>
