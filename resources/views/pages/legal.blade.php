<x-layout.app :title="$page->title . ' — VenaPagar'" :description="$page->meta_description ?? $page->title">
    <x-layout.section bg="white" spacing="compact" class="border-b border-line/50">
        <x-layout.container>
            <p class="text-xs font-bold uppercase tracking-wider text-muted mb-2">Información legal y atención al cliente · VENAPAGAR S.Coop.</p>
            <h1 class="heading-section text-ink">{{ $page->title }}</h1>
        </x-layout.container>
    </x-layout.section>

    <x-layout.section bg="white">
        <x-layout.container class="max-w-3xl space-y-6 text-sm md:text-base text-ink leading-relaxed">
            @php
                $blocks = preg_split("/\R{2,}/", trim((string) $page->content)) ?: [];
            @endphp

            @foreach ($blocks as $block)
                @php
                    $lines = preg_split("/\R/", trim($block)) ?: [];
                    $first = $lines[0] ?? '';
                    $isNumberedSection = preg_match('/^\d+\.\s+/', $first) === 1;
                    $isSubheading = count($lines) > 1 && mb_strlen($first) <= 80 && ! str_ends_with($first, '.') && ! str_starts_with($first, '- ');
                    $hasBullets = collect($lines)->contains(fn ($line) => str_starts_with(trim($line), '- '));
                @endphp

                <div class="space-y-2.5">
                    @if ($isNumberedSection || $isSubheading)
                        <h2 class="text-base md:text-lg font-extrabold text-ink pt-2">{{ $first }}</h2>
                        @php array_shift($lines); @endphp
                    @endif

                    @if ($hasBullets)
                        @php $openList = false; @endphp
                        @foreach ($lines as $line)
                            @php $trimmed = trim($line); @endphp
                            @if (str_starts_with($trimmed, '- '))
                                @if (! $openList)
                                    <ul class="list-disc pl-5 space-y-1.5 text-ink/90">
                                    @php $openList = true; @endphp
                                @endif
                                <li>{{ ltrim(substr($trimmed, 2)) }}</li>
                            @else
                                @if ($openList)
                                    </ul>
                                    @php $openList = false; @endphp
                                @endif
                                @if ($trimmed !== '')
                                    <p>{{ $trimmed }}</p>
                                @endif
                            @endif
                        @endforeach
                        @if ($openList)
                            </ul>
                        @endif
                    @elseif (count($lines) > 0)
                        <p class="whitespace-pre-line text-ink/90">{{ implode("\n", $lines) }}</p>
                    @endif
                </div>
            @endforeach

            <div class="mt-10 pt-6 border-t border-line/60 flex flex-col sm:flex-row sm:items-center justify-between gap-4 text-sm text-muted">
                <div>
                    <strong class="text-ink">VENAPAGAR S.Coop.</strong> · NIF: ESF45999809 · Avenida de la Vega, 2, 28108 Alcobendas (Madrid)
                </div>
                <div class="flex items-center gap-4 shrink-0">
                    <a href="{{ url('/contacto') }}" class="font-bold text-primary hover:underline">Contacto directo</a>
                    <a href="{{ url('/cuenta') }}" class="font-bold text-ink hover:text-primary">Mi cuenta</a>
                </div>
            </div>
        </x-layout.container>
    </x-layout.section>
</x-layout.app>
