<x-layout.app title="Plan Invierno — VenaPagar" description="Programa tus entregas de leña o pellets de octubre a marzo con recordatorio por correo.">
    <x-layout.section bg="hero" spacing="compact">
        <x-layout.container class="max-w-3xl space-y-3">
            <x-ui.badge variant="secondary" icon="calendar">Entregas programadas</x-ui.badge>
            <h1 class="heading-section text-white">Plan Invierno: calor asegurado de octubre a marzo</h1>
            <p class="text-sm md:text-base text-white/85">Elige el combustible, la cantidad por entrega y los meses en los que quieres recibirlo. Te avisamos por correo antes de cada envío.</p>
        </x-layout.container>
    </x-layout.section>

    <x-layout.section bg="white">
        <x-layout.container class="max-w-2xl">
            <form action="{{ url('/plan-invierno') }}" method="POST" class="rounded-[var(--radius-card)] border border-line p-6 sm:p-8 space-y-5">
                @csrf
                <input type="text" name="_hp_website" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-ui.field name="name" label="Nombre completo" :value="auth()->user()?->name" required />
                    <x-ui.field name="email" label="Correo electrónico" type="email" :value="auth()->user()?->email" required />
                </div>

                <x-ui.field name="phone" label="Teléfono de contacto" type="tel" required />

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-ui.field name="product_id" type="select" label="Producto habitual" :options="$fuelProducts ?? []" required />
                    <x-ui.field name="quantity" label="Cantidad por entrega" type="number" value="1" min="1" max="20" required />
                </div>

                <div class="space-y-2">
                    <p class="text-sm font-semibold text-ink">Meses de entrega deseados *</p>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                        @foreach (['octubre' => 'Octubre', 'noviembre' => 'Noviembre', 'diciembre' => 'Diciembre', 'enero' => 'Enero', 'febrero' => 'Febrero', 'marzo' => 'Marzo'] as $val => $label)
                            <label class="flex items-center gap-2 rounded-[var(--radius-control)] border border-line px-3 py-2.5 text-sm font-semibold text-ink cursor-pointer hover:border-primary">
                                <input type="checkbox" name="delivery_months[]" value="{{ $val }}" class="accent-primary">
                                <span>{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <x-ui.field name="notes" type="textarea" label="Notas de acceso o horario preferido" placeholder="Ej.: Entregar por la mañana, camino rural apto para camión con trampilla..." />

                <x-ui.button type="submit" variant="primary" size="lg" :full-width="true">Solicitar Plan Invierno</x-ui.button>
            </form>
        </x-layout.container>
    </x-layout.section>
</x-layout.app>
