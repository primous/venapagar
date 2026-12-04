@props([
    'bg' => 'surface',
    'label' => 'Marcas y certificaciones',
    'brands' => [],
])

<x-layout.section :bg="$bg" spacing="none" class="py-6 border-y border-line/40">
    <x-layout.container>
        @if ($label)
            <p class="text-[11px] font-bold uppercase tracking-widest text-muted text-center mb-4">
                {{ $label }}
            </p>
        @endif

        <div class="flex flex-wrap items-center justify-center gap-x-8 gap-y-4 sm:gap-x-12">
            @foreach ($brands as $brand)
                <div class="inline-flex items-center gap-2 opacity-80 hover:opacity-100 transition-opacity duration-200">
                    <img
                        src="{{ asset($brand['src']) }}"
                        alt="{{ $brand['name'] }}"
                        height="32"
                        loading="lazy"
                        class="h-7 sm:h-8 w-auto max-w-[130px] object-contain"
                    >
                    @if (! empty($brand['show_label']))
                        <span class="text-xs sm:text-sm font-extrabold tracking-tight text-ink">{{ $brand['name'] }}</span>
                    @endif
                </div>
            @endforeach
        </div>
    </x-layout.container>
</x-layout.section>
