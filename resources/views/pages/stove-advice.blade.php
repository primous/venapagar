<x-layout.app title="Asesoramiento de estufas — VenaPagar" description="Te ayudamos a elegir la estufa o caldera ideal según tu vivienda y presupuesto.">
    <x-layout.section bg="white" spacing="compact" class="border-b border-line/50">
        <x-layout.container class="max-w-3xl space-y-2">
            <p class="text-xs font-semibold uppercase tracking-widest text-primary">Asesoramiento técnico cercano</p>
            <h1 class="heading-section text-ink">Te ayudamos a elegir tu estufa</h1>
            <p class="text-sm md:text-base text-muted">Dinos tu superficie, tipo de vivienda y presupuesto orientativo. Un especialista revisará tu caso y te propondrá los modelos más eficientes.</p>
        </x-layout.container>
    </x-layout.section>

    <x-layout.section bg="white">
        <x-layout.container class="max-w-2xl">
            <form action="{{ url('/asesoramiento-estufas') }}" method="POST" class="rounded-[var(--radius-card)] border border-line p-6 sm:p-8 space-y-5">
                @csrf
                <input type="text" name="_hp_website" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-ui.field name="name" label="Nombre" required />
                    <x-ui.field name="email" label="Correo electrónico" type="email" required />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <x-ui.field name="surface_m2" label="Superficie (m²)" type="number" min="15" max="1000" placeholder="120" required />
                    <x-ui.field name="housing_type" type="select" label="Tipo de vivienda" :options="['piso' => 'Piso', 'casa_unifamiliar' => 'Casa unifamiliar', 'chalet' => 'Chalet / Rural', 'restaurante' => 'Restaurante / Local']" required />
                    <x-ui.field name="budget_eur" label="Presupuesto aprox. (€)" type="number" min="300" max="20000" placeholder="1800" required />
                </div>

                <x-ui.field name="phone" label="Teléfono (opcional)" type="tel" />
                <x-ui.field name="notes" type="textarea" label="Cuéntanos más (combustible preferido, salida de humos...)" />

                <x-ui.button type="submit" variant="primary" size="lg" :full-width="true">Solicitar asesoramiento</x-ui.button>
            </form>
        </x-layout.container>
    </x-layout.section>
</x-layout.app>
