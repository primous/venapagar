<x-layout.app title="Contacto — VenaPagar" description="Contacta con VenaPagar para consultas sobre pedidos, entregas o asesoramiento.">
    <x-layout.section bg="white" spacing="compact" class="border-b border-line/50">
        <x-layout.container>
            <h1 class="heading-section text-ink">Contacto</h1>
            <p class="text-sm md:text-base text-muted mt-1">Respondemos rápido sobre entregas, disponibilidad o seguimiento de pedidos.</p>
        </x-layout.container>
    </x-layout.section>

    <x-layout.section bg="white">
        <x-layout.container class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-7">
                <form action="{{ url('/contacto') }}" method="POST" class="rounded-[var(--radius-card)] border border-line p-6 sm:p-8 space-y-4">
                    @csrf
                    <input type="text" name="_hp_website" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <x-ui.field name="name" label="Nombre" required />
                        <x-ui.field name="email" label="Correo electrónico" type="email" required />
                    </div>
                    <x-ui.field name="universe" type="select" label="Tema relacionado" :options="['lena' => 'Leña, Pellets o Estufas', 'ps5' => 'PlayStation 5', 'general' => 'Pedido o consulta general']" :value="\App\Support\CurrentUniverse::get()->value" required />
                    <x-ui.field name="message" type="textarea" label="Mensaje" required />
                    <x-ui.button type="submit" variant="primary" size="lg">Enviar mensaje</x-ui.button>
                </form>
            </div>

            <div class="lg:col-span-5 rounded-[var(--radius-card)] bg-surface border border-line/60 p-6 space-y-5">
                <h2 class="text-lg font-extrabold text-ink">Atención directa en España</h2>
                <ul class="space-y-4 text-sm text-ink">
                    <li class="flex items-start gap-3">
                        <x-ui.icon name="phone" class="w-5 h-5 text-primary mt-0.5" />
                        <span><strong class="block">Teléfono</strong><a href="tel:+34697774295" class="hover:text-primary">+34 697 77 42 95</a></span>
                    </li>
                    <li class="flex items-start gap-3">
                        <x-ui.icon name="message-circle" class="w-5 h-5 text-primary mt-0.5" />
                        <span><strong class="block">WhatsApp</strong><a href="https://wa.me/34697774295" target="_blank" rel="noopener" class="hover:text-primary">+34 697 77 42 95</a></span>
                    </li>
                    <li class="flex items-start gap-3">
                        <x-ui.icon name="mail" class="w-5 h-5 text-primary mt-0.5" />
                        <span><strong class="block">Correo</strong><a href="mailto:admin@venapagar.com" class="hover:text-primary">admin@venapagar.com</a></span>
                    </li>
                    <li class="flex items-start gap-3">
                        <x-ui.icon name="map-pin" class="w-5 h-5 text-primary mt-0.5" />
                        <span><strong class="block">Dirección postal</strong>Avenida de la Vega, 2, 28108 Alcobendas (Madrid)</span>
                    </li>
                </ul>
            </div>
        </x-layout.container>
    </x-layout.section>
</x-layout.app>
