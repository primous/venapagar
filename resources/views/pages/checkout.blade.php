@php
    $eur = fn ($v) => number_format((float) $v, 2, ',', '.').' €';
    $step1Fields = ['customer_name', 'customer_phone', 'customer_email', 'address_line', 'postal_code', 'city', 'province', 'shipping_zone_id', 'delivery_slot_id'];
    $startStep = $errors->hasAny($step1Fields) ? 1 : ($errors->hasAny(['promo_code', 'cart']) ? 2 : ($errors->any() ? 4 : 1));
    $user = auth()->user();
    $steps = ['Tus datos', 'Resumen', 'Pago', 'Confirmación'];
    $input = 'w-full h-12 rounded-lg border border-line/70 bg-bg px-3.5 text-sm text-ink placeholder:text-muted focus:outline-none focus:border-ink';
@endphp

<x-layout.app
    title="Finalizar pedido — VenaPagar"
    description="Completa tu pedido en cuatro pasos: datos, resumen, pago por transferencia y confirmación."
    :cart-count="$cartCount ?? 0"
>
    <section class="bg-bg py-10">
        <x-layout.container>
            <form
                action="{{ url('/checkout') }}"
                method="POST"
                enctype="multipart/form-data"
                class="max-w-2xl mx-auto"
                x-data="{
                    step: {{ $startStep }},
                    f: {
                        customer_name: @js(old('customer_name', $user?->name ?? '')),
                        customer_phone: @js(old('customer_phone', '')),
                        customer_email: @js(old('customer_email', $user?->email ?? '')),
                        address_line: @js(old('address_line', '')),
                        postal_code: @js(old('postal_code', '')),
                        city: @js(old('city', '')),
                        province: @js(old('province', '')),
                        shipping_zone_id: @js((string) old('shipping_zone_id', array_key_first($shippingZones) ?? '')),
                        promo_code: @js(old('promo_code', '')),
                        bonus_code: @js(old('bonus_code', '')),
                        instant_code: @js(old('instant_code', '')),
                    },
                    missing: [],
                    totals: { subtotal: {{ (float) $subtotal }}, pack_discount: {{ (float) $packDiscount }}, promo_discount: 0, promo_error: null, bonus_discount: 0, bonus_error: null, instant_discount: 0, shipping: 0, total: {{ (float) $total }} },
                    loading: false,
                    confirmed: {{ old('payment_confirmed') ? 'true' : 'false' }},
                    proofName: '',
                    proofPreview: null,
                    copied: null,
                    eur(v) { const [i, d] = Number(v).toFixed(2).split('.'); return i.replace(/\B(?=(\d{3})+(?!\d))/g, '.') + ',' + d + ' €' },
                    next() {
                        if (this.step === 1) {
                            this.missing = ['customer_name', 'customer_phone', 'customer_email', 'address_line', 'postal_code', 'city', 'province'].filter(k => ! String(this.f[k] || '').trim());
                            if (this.f.customer_email && ! /^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(this.f.customer_email)) this.missing.push('customer_email');
                            if (this.missing.length) return;
                            this.refresh();
                        }
                        this.step = Math.min(4, this.step + 1);
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                    },
                    back() { this.step = Math.max(1, this.step - 1); window.scrollTo({ top: 0, behavior: 'smooth' }); },
                    async refresh() {
                        this.loading = true;
                        try {
                            const q = new URLSearchParams({ promo: this.f.promo_code || '', bonus: this.f.bonus_code || '', instant: this.f.instant_code || '' });
                            const r = await fetch('{{ url('/checkout/totales') }}?' + q, { headers: { Accept: 'application/json' } });
                            if (r.ok) this.totals = await r.json();
                        } finally { this.loading = false }
                    },
                    copy(key, value) {
                        navigator.clipboard?.writeText(value);
                        this.copied = key;
                        setTimeout(() => this.copied = null, 1800);
                    },
                    // Payment step: the discount box always comes first; bank details appear only after the customer applies the code there.
                    revealed: false,
                    async applyInstant(code) { this.f.instant_code = code; await this.refresh(); this.revealed = true; window.scrollTo({ top: 0, behavior: 'instant' }) },
                    pick(e) {
                        const file = e.target.files[0];
                        this.proofName = file ? file.name : '';
                        this.proofPreview = file && file.type.startsWith('image/') ? URL.createObjectURL(file) : null;
                    },
                }"
                x-init="if (step > 1) refresh();
                    const track = (v, a = 'view') => (window.__vpq = window.__vpq || []).push(['checkout', v, a]);
                    @if ($errors->any()) track(step, 'error'); @endif
                    track(step);
                    $watch('step', v => track(v))"
                @submit="(window.__vpq = window.__vpq || []).push(['checkout', 4, 'submit'])"
            >
                @csrf
                <input type="text" name="_hp_website" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">
                <input type="hidden" name="payment_method" value="transfer">
                <input type="hidden" name="bonus_code" :value="f.bonus_code">
                <input type="hidden" name="instant_code" :value="f.instant_code">

                <h1 class="text-[1.75rem] sm:text-[2rem] font-extrabold tracking-tight text-ink">Finalizar pedido</h1>

                {{-- Stepper --}}
                <ol class="mt-6 grid grid-cols-4 gap-2" aria-label="Pasos del pedido">
                    @foreach ($steps as $i => $label)
                        <li class="flex flex-col gap-2">
                            <span class="h-1.5 rounded-full transition-colors" :class="step >= {{ $i + 1 }} ? 'bg-primary' : 'bg-line/50'"></span>
                            <span class="text-xs font-bold" :class="step === {{ $i + 1 }} ? 'text-ink' : 'text-muted'">
                                <span class="tabular-nums">{{ $i + 1 }}.</span> {{ $label }}
                            </span>
                        </li>
                    @endforeach
                </ol>

                @if ($errors->any())
                    <div class="mt-6 rounded-lg bg-surface p-4 text-sm text-danger" role="alert">
                        <p class="font-bold">Revisa estos datos:</p>
                        <ul class="mt-1 list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- STEP 1 · Customer details --}}
                <div x-show="step === 1" class="mt-8">
                    <h2 class="text-xl font-extrabold text-ink">¿A quién enviamos el pedido?</h2>
                    <p class="mt-1 text-sm text-muted">Solo lo necesario para preparar y entregar tu pedido. La entrega es gratuita.</p>

                    <div class="mt-6 grid sm:grid-cols-2 gap-4">
                        <label class="sm:col-span-2 block">
                            <span class="block text-sm font-semibold text-ink mb-1.5">Nombre y apellidos *</span>
                            <input name="customer_name" x-model="f.customer_name" autocomplete="name" class="{{ $input }}" :class="missing.includes('customer_name') && 'border-danger'">
                        </label>
                        <label class="block">
                            <span class="block text-sm font-semibold text-ink mb-1.5">Teléfono *</span>
                            <input name="customer_phone" type="tel" x-model="f.customer_phone" autocomplete="tel" placeholder="+34 600 000 000" class="{{ $input }}" :class="missing.includes('customer_phone') && 'border-danger'">
                        </label>
                        <label class="block">
                            <span class="block text-sm font-semibold text-ink mb-1.5">Correo electrónico *</span>
                            <input name="customer_email" type="email" x-model="f.customer_email" autocomplete="email" placeholder="Te enviamos aquí la confirmación" class="{{ $input }}" :class="missing.includes('customer_email') && 'border-danger'">
                        </label>
                        <label class="sm:col-span-2 block">
                            <span class="block text-sm font-semibold text-ink mb-1.5">Dirección de entrega *</span>
                            <input name="address_line" x-model="f.address_line" autocomplete="street-address" placeholder="Calle, número, piso" class="{{ $input }}" :class="missing.includes('address_line') && 'border-danger'">
                        </label>
                        <label class="block">
                            <span class="block text-sm font-semibold text-ink mb-1.5">Código postal *</span>
                            <input name="postal_code" x-model="f.postal_code" autocomplete="postal-code" class="{{ $input }}" :class="missing.includes('postal_code') && 'border-danger'">
                        </label>
                        <label class="block">
                            <span class="block text-sm font-semibold text-ink mb-1.5">Localidad *</span>
                            <input name="city" x-model="f.city" autocomplete="address-level2" class="{{ $input }}" :class="missing.includes('city') && 'border-danger'">
                        </label>
                        <label class="block">
                            <span class="block text-sm font-semibold text-ink mb-1.5">Provincia *</span>
                            <input name="province" x-model="f.province" autocomplete="address-level1" class="{{ $input }}" :class="missing.includes('province') && 'border-danger'">
                        </label>
                        @if (count($deliverySlots))
                            <label class="sm:col-span-2 block">
                                <span class="block text-sm font-semibold text-ink mb-1.5">Franja de entrega <span class="font-normal text-muted">(opcional)</span></span>
                                <select name="delivery_slot_id" class="{{ $input }}">
                                    <option value="">Sin preferencia, te llamamos para acordarla</option>
                                    @foreach ($deliverySlots as $id => $label)
                                        <option value="{{ $id }}" @selected((string) old('delivery_slot_id') === (string) $id)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </label>
                        @endif
                    </div>
                    <p x-show="missing.length" x-cloak class="mt-4 text-sm font-semibold text-danger">Completa los campos marcados para continuar.</p>
                </div>

                {{-- STEP 2 · Summary --}}
                <div x-show="step === 2" x-cloak class="mt-8">
                    <h2 class="text-xl font-extrabold text-ink">Revisa tu pedido</h2>
                    <p class="mt-1 text-sm text-muted">Comprueba los productos y el importe exacto antes de pagar.</p>

                    <ul class="mt-6 border-y border-line/50 divide-y divide-line/50">
                        @foreach ($items as $item)
                            <li class="py-4 flex items-start justify-between gap-4">
                                <span>
                                    <span class="block text-sm font-bold text-ink">{{ $item['name'] }}</span>
                                    <span class="block text-xs text-muted mt-0.5">
                                        Cantidad: <span class="font-semibold text-ink tabular-nums">{{ $item['quantity'] }}</span>
                                        @if (! empty($item['option_label'])) · {{ $item['option_label'] }} @endif
                                        · {{ $eur($item['unit_price']) }} / ud.
                                    </span>
                                </span>
                                <span class="text-sm font-extrabold text-ink tabular-nums whitespace-nowrap">{{ $eur($item['line_total']) }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <a href="{{ url('/carrito') }}" class="mt-3 inline-flex items-center gap-1.5 text-sm font-bold text-primary hover:text-primary-hover">Cambiar cantidades en el carrito <x-ui.icon name="arrow-right" class="w-4 h-4" /></a>

                    @if ($bonus)
                        <div class="mt-6 rounded-xl bg-surface p-5">
                            <p class="text-sm font-extrabold text-ink">Tu código de descuento del {{ rtrim(rtrim(number_format($bonus['percent'], 2, ',', ''), '0'), ',') }} %</p>
                            <p class="mt-1 text-sm text-muted">Cópialo y pégalo en el campo de abajo para aplicarlo.</p>
                            <div class="mt-3 flex items-center gap-3">
                                <span class="inline-flex items-center h-11 px-4 rounded-lg border-2 border-dashed border-ink text-base font-extrabold tracking-wider text-ink select-all">{{ $bonus['code'] }}</span>
                                <button type="button" @click="copy('bonus', @js($bonus['code']))" class="h-11 px-4 rounded-lg border border-line/70 bg-bg text-sm font-bold text-ink hover:border-ink cursor-pointer inline-flex items-center gap-2">
                                    <x-ui.icon name="check" class="w-4 h-4" x-show="copied === 'bonus'" />
                                    <span x-text="copied === 'bonus' ? 'Copiado' : 'Copiar código'">Copiar código</span>
                                </button>
                            </div>
                        </div>
                    @endif

                    <div class="mt-6 flex gap-2">
                        <label for="promo_code" class="sr-only">Código de descuento</label>
                        <input id="promo_code" name="promo_code" x-model="f.promo_code" placeholder="Pega aquí tu código de descuento" class="{{ $input }} uppercase">
                        <button type="button" @click="refresh()" class="shrink-0 h-12 px-5 rounded-lg border border-line/70 text-sm font-bold text-ink hover:border-ink cursor-pointer">Aplicar</button>
                    </div>
                    <p x-show="totals.promo_error" x-text="totals.promo_error" x-cloak class="mt-2 text-sm text-danger"></p>

                    <dl class="mt-6 space-y-2.5 text-sm" :class="loading && 'opacity-50'">
                        <div class="flex justify-between"><dt class="text-muted">Subtotal</dt><dd class="font-semibold text-ink tabular-nums" x-text="eur(totals.subtotal)"></dd></div>
                        <div class="flex justify-between" x-show="totals.pack_discount > 0"><dt class="text-muted">Descuento pack</dt><dd class="font-semibold text-ink tabular-nums" x-text="'−' + eur(totals.pack_discount)"></dd></div>
                        <div class="flex justify-between" x-show="totals.promo_discount > 0"><dt class="text-muted">Código promocional</dt><dd class="font-semibold text-ink tabular-nums" x-text="'−' + eur(totals.promo_discount)"></dd></div>
                        <div class="flex justify-between" x-show="totals.bonus_discount > 0"><dt class="text-muted">Código de descuento</dt><dd class="font-semibold text-ink tabular-nums" x-text="'−' + eur(totals.bonus_discount)"></dd></div>
                        <div class="flex justify-between" x-show="totals.instant_discount > 0"><dt class="text-muted">Descuento por pago inmediato</dt><dd class="font-semibold text-ink tabular-nums" x-text="'−' + eur(totals.instant_discount)"></dd></div>
                        <div class="flex justify-between"><dt class="text-muted">Envío</dt><dd class="font-semibold text-ink">Gratis</dd></div>
                        <div class="flex justify-between items-baseline pt-4 mt-2 border-t border-line/50">
                            <dt class="text-base font-extrabold text-ink">Total a pagar</dt>
                            <dd class="text-[1.75rem] font-extrabold text-ink tabular-nums" x-text="eur(totals.total)"></dd>
                        </div>
                    </dl>
                </div>

                {{-- STEP 3 · Manual payment --}}
                <div x-show="step === 3" x-cloak class="mt-8">
                    <h2 class="text-xl font-extrabold text-ink">Realiza el pago</h2>

                    <div class="mt-5 rounded-xl border-2 border-danger p-5" role="alert">
                        <p class="flex items-center gap-2 text-base font-extrabold text-danger"><x-ui.icon name="alert-circle" class="w-5 h-5" /> Solo pago por transferencia manual</p>
                        <p class="mt-2 text-sm text-danger">Por un problema técnico, de momento <strong>solo está disponible el pago por transferencia bancaria manual</strong>. Copia los datos bancarios de abajo y realiza el pago desde tu banco con total seguridad <strong>antes de continuar</strong>.</p>
                    </div>

                    <div x-show="! revealed" class="mt-4 rounded-xl bg-surface p-5">
                        <p class="text-base font-extrabold text-ink">Además, tienes un {{ $instantPercent }} % de descuento si pagas ahora</p>
                        <p class="mt-1 text-sm text-muted">Aplica el código y el importe a transferir se actualiza al instante.</p>
                        <div class="mt-4 flex flex-wrap items-center gap-3">
                            <span class="inline-flex items-center h-11 px-4 rounded-lg border-2 border-dashed border-ink text-base font-extrabold tracking-wider text-ink">{{ $instantCode }}</span>
                            <button type="button" @click="applyInstant(@js($instantCode))" :disabled="loading" class="h-11 px-5 rounded-lg bg-primary text-on-primary text-sm font-extrabold hover:bg-primary-hover cursor-pointer disabled:opacity-60">Aplicar el código de descuento</button>
                        </div>
                    </div>

                    <div x-show="revealed" x-cloak>
                        <div class="mt-6">
                            <p x-show="totals.instant_discount > 0" class="inline-flex items-center gap-1.5 text-sm font-bold text-ink"><x-ui.icon name="check" class="w-5 h-5 text-primary" /> Descuento por pago inmediato aplicado: <span x-text="'−' + eur(totals.instant_discount)"></span></p>
                            <p class="mt-2 text-base text-ink">Tu coste final es de <span class="text-[1.75rem] font-extrabold tabular-nums align-middle" x-text="eur(totals.total)"></span></p>
                            <p class="mt-1 text-sm text-ink">Paga ahora con los siguientes datos bancarios:</p>
                        </div>

                    @if ($bankReady)
                        @php
                            $rows = array_filter([
                                ['bank', 'Banco', $bank['bank_name']],
                                ['beneficiary', 'Nombre del beneficiario', $bank['bank_beneficiary']],
                                ['account', 'Número de cuenta (IBAN)', $bank['bank_account']],
                                filled($bank['bank_bic']) ? ['bic', 'BIC / SWIFT', $bank['bank_bic']] : null,
                            ]);
                        @endphp
                        <dl class="mt-3 rounded-xl border border-line/50 divide-y divide-line/50">
                            @foreach ($rows as [$key, $label, $value])
                                <div class="flex items-center justify-between gap-4 px-5 py-4">
                                    <div class="min-w-0">
                                        <dt class="text-xs text-muted">{{ $label }}</dt>
                                        <dd class="mt-0.5 text-base font-bold text-ink break-all">{{ $value }}</dd>
                                    </div>
                                    <button type="button" @click="copy('{{ $key }}', @js($value))" class="shrink-0 h-9 px-3 rounded-lg border border-line/70 text-xs font-bold text-ink hover:border-ink cursor-pointer" x-text="copied === '{{ $key }}' ? 'Copiado' : 'Copiar'">Copiar</button>
                                </div>
                            @endforeach
                            <div class="flex items-center justify-between gap-4 px-5 py-4">
                                <div>
                                    <dt class="text-xs text-muted">Referencia (concepto de la transferencia)</dt>
                                    <dd class="mt-0.5 text-base font-extrabold text-primary tabular-nums">{{ $reference }}</dd>
                                </div>
                                <button type="button" @click="copy('ref', @js($reference))" class="shrink-0 h-9 px-3 rounded-lg border border-line/70 text-xs font-bold text-ink hover:border-ink cursor-pointer" x-text="copied === 'ref' ? 'Copiado' : 'Copiar'">Copiar</button>
                            </div>
                        </dl>
                        <p class="mt-4 text-sm text-ink"><span class="font-bold">Importante:</span> indica la referencia <span class="font-bold">{{ $reference }}</span> en el concepto para que identifiquemos tu pago.</p>
                        @if (filled($bank['bank_instructions']))
                            <p class="mt-2 text-sm text-muted">{{ $bank['bank_instructions'] }}</p>
                        @endif
                    @else
                        <div class="mt-6 rounded-lg bg-surface p-4 text-sm text-ink" role="alert">
                            Los datos bancarios aún no están disponibles. Contáctanos y te los enviamos.
                        </div>
                    @endif
                    </div>
                </div>

                {{-- STEP 4 · Payment confirmation --}}
                <div x-show="step === 4" x-cloak class="mt-8">
                    <h2 class="text-xl font-extrabold text-ink">Confirma tu pago</h2>
                    <p class="mt-1 text-sm text-muted">Indícanos que has hecho la transferencia y, si puedes, adjunta una foto del justificante.</p>

                    <label class="mt-6 flex items-start gap-3 rounded-xl border px-4 py-4 cursor-pointer" :class="confirmed ? 'border-primary' : 'border-line/60'">
                        <input type="checkbox" name="payment_confirmed" value="1" x-model="confirmed" class="mt-0.5 w-5 h-5 accent-primary">
                        <span class="text-sm text-ink">He realizado la transferencia de <span class="font-extrabold tabular-nums" x-text="eur(totals.total)"></span> con la referencia <span class="font-extrabold">{{ $reference }}</span>.</span>
                    </label>

                    <div class="mt-5">
                        <p class="text-sm font-semibold text-ink mb-2">Justificante de pago <span class="font-normal text-muted">(foto o PDF, máx. 6 MB)</span></p>
                        <label class="flex flex-col items-center justify-center gap-2 rounded-xl border-2 border-dashed border-line/70 px-4 py-8 text-center cursor-pointer hover:border-ink transition-colors">
                            <template x-if="proofPreview">
                                <img :src="proofPreview" alt="Vista previa del justificante" class="max-h-48 rounded-lg">
                            </template>
                            <x-ui.icon name="download" class="w-7 h-7 text-ink rotate-180" x-show="! proofPreview" />
                            <span class="text-sm font-bold text-ink" x-text="proofName || 'Seleccionar foto del justificante'"></span>
                            <span class="text-xs text-muted" x-show="! proofName">JPG, PNG, WEBP, HEIC o PDF</span>
                            <input type="file" name="payment_proof" accept="image/*,application/pdf" class="sr-only" @change="pick($event)">
                        </label>
                    </div>
                </div>

                {{-- Navigation --}}
                <div class="mt-8 pt-6 border-t border-line/50 flex items-center justify-between gap-3">
                    <button type="button" x-show="step > 1" x-cloak @click="back()" class="h-12 px-5 rounded-lg border border-line/70 text-sm font-bold text-ink hover:border-ink inline-flex items-center gap-2 cursor-pointer">
                        <x-ui.icon name="chevron-left" class="w-4 h-4" /> Atrás
                    </button>
                    <span x-show="step === 1"></span>

                    <button type="button" x-show="step < 3" @click="next()" class="h-12 px-6 rounded-lg bg-primary text-on-primary text-sm font-extrabold hover:bg-primary-hover inline-flex items-center gap-2 cursor-pointer">
                        Continuar <x-ui.icon name="arrow-right" class="w-4 h-4" />
                    </button>
                    <button type="button" x-show="step === 3 && revealed" x-cloak @click="next()" @if (! $bankReady) disabled @endif class="h-12 px-6 rounded-lg bg-primary text-on-primary text-sm font-extrabold hover:bg-primary-hover inline-flex items-center gap-2 cursor-pointer disabled:opacity-50">
                        Ya he pagado <x-ui.icon name="arrow-right" class="w-4 h-4" />
                    </button>
                    <button type="submit" x-show="step === 4" x-cloak :disabled="! confirmed" class="h-12 px-6 rounded-lg bg-primary text-on-primary text-sm font-extrabold hover:bg-primary-hover inline-flex items-center gap-2 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                        <x-ui.icon name="check" class="w-4 h-4" /> Validar mi pedido
                    </button>
                </div>
            </form>
        </x-layout.container>
    </section>
</x-layout.app>
