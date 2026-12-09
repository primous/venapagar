<x-filament-widgets::widget>
    <x-filament::section
        heading="Formulaire de commande : parcours étape par étape"
        description="Nombre de visites arrivées à chaque étape du formulaire en 4 étapes, et part de celles qui abandonnent en route."
    >
        @if ($started === 0 && $orders === 0)
            <p class="text-sm text-gray-500 dark:text-gray-400">Personne n’a encore ouvert le formulaire de commande sur cette période.</p>
        @else
            <div class="grid gap-2">
                @foreach ($rows as $i => $row)
                    <div class="grid grid-cols-[minmax(0,15rem)_1fr_auto] items-center gap-4">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-medium text-gray-950 dark:text-white">{{ $row['label'] }}</p>
                            @if ($row['hint'])<p class="truncate text-xs text-gray-500 dark:text-gray-400">{{ $row['hint'] }}</p>@endif
                        </div>
                        <div class="h-7 rounded-md bg-gray-100 dark:bg-white/5">
                            <div class="flex h-7 items-center rounded-md px-2 text-xs font-semibold text-white {{ $i === 0 ? 'bg-gray-400 dark:bg-gray-600' : ($i >= count($rows) - 2 ? 'bg-success-600' : 'bg-primary-600') }}"
                                 style="width: {{ max(3, round($row['n'] / $max * 100)) }}%">
                                {{ number_format($row['n'], 0, ',', '.') }}
                            </div>
                        </div>
                        <div class="w-36 text-right text-xs tabular-nums">
                            @if ($row['pct'] !== null)
                                <span class="font-semibold text-gray-950 dark:text-white">{{ $row['pct'] }} %</span>
                                <span class="text-gray-500 dark:text-gray-400">du départ</span>
                            @endif
                            @if ($row['drop'] !== null && $row['drop'] > 0)
                                <span class="block {{ $i === $worst ? 'font-semibold text-danger-600 dark:text-danger-400' : 'text-gray-500 dark:text-gray-400' }}">−{{ $row['drop'] }} % à cette étape</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-4 flex flex-wrap gap-x-6 gap-y-1 text-xs text-gray-500 dark:text-gray-400">
                @if ($worst !== null)
                    <span>Plus gros abandon : <strong class="text-danger-600 dark:text-danger-400">{{ $rows[$worst]['label'] }}</strong> (−{{ $rows[$worst]['drop'] }} %)</span>
                @endif
                <span>Erreurs de saisie renvoyées par le serveur : <strong class="text-gray-950 dark:text-white">{{ $errors }}</strong></span>
            </div>
        @endif
    </x-filament::section>
</x-filament-widgets::widget>
