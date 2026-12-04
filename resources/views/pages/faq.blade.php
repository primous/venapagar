<x-layout.app title="Preguntas frecuentes — VenaPagar" description="Respuestas claras sobre entregas con cita, humedad de la leña, garantía PS5, packs y facturas.">
    <x-layout.section bg="white" spacing="compact" class="border-b border-line/50">
        <x-layout.container>
            <h1 class="heading-section text-ink">Preguntas frecuentes</h1>
            <p class="text-sm md:text-base text-muted mt-1">Todo lo que necesitas saber antes de confirmar tu pedido.</p>
        </x-layout.container>
    </x-layout.section>

    <x-layout.section bg="white">
        <x-layout.container class="max-w-4xl space-y-4">
            @foreach ($faqs as $faq)
                <x-ui.accordion :question="$faq->question">
                    {{ $faq->answer }}
                </x-ui.accordion>
            @endforeach
        </x-layout.container>
    </x-layout.section>
</x-layout.app>
