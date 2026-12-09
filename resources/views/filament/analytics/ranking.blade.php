<x-filament-widgets::widget>
    <x-filament::section :heading="$this->heading()" :description="$this->description()">
        @php($cols = $this->columns())
        @if (empty($rows))
            <p class="text-sm text-gray-500 dark:text-gray-400">{{ $this->emptyText() }}</p>
        @else
            <div class="flex items-center justify-between px-2 pb-2 text-xs font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">
                <span>{{ $cols[0] }}</span>
                <span class="flex gap-6">
                    @isset($cols[2])<span class="w-20 text-right">{{ $cols[2] }}</span>@endisset
                    <span class="w-16 text-right">{{ $cols[1] }}</span>
                </span>
            </div>
            <ul class="space-y-1">
                @foreach ($rows as $row)
                    <li class="relative overflow-hidden rounded-md">
                        <span class="absolute inset-y-0 left-0 bg-primary-500/10 dark:bg-primary-400/15" style="width: {{ max(2, round($row['value'] / $max * 100)) }}%"></span>
                        <div class="relative flex items-center justify-between gap-3 px-2 py-1.5 text-sm">
                            <span class="min-w-0 truncate">
                                @if (! empty($row['url']))
                                    <a href="{{ $row['url'] }}" target="_blank" rel="noopener" class="font-medium text-gray-950 hover:underline dark:text-white">{{ $row['label'] }}</a>
                                @else
                                    <span class="font-medium text-gray-950 dark:text-white">{{ $row['label'] }}</span>
                                @endif
                                @if (! empty($row['sub']))
                                    <span class="ml-1 text-xs text-gray-500 dark:text-gray-400">{{ $row['sub'] }}</span>
                                @endif
                            </span>
                            <span class="flex shrink-0 gap-6 tabular-nums">
                                @isset($cols[2])<span class="w-20 text-right text-gray-500 dark:text-gray-400">{{ $row['second'] ?? '' }}</span>@endisset
                                <span class="w-16 text-right font-semibold text-gray-950 dark:text-white">
                                    {{ number_format($row['value'], 0, ',', '.') }}
                                    @if ($total > 0)<span class="block text-[11px] font-normal text-gray-500 dark:text-gray-400">{{ round($row['value'] / $total * 100) }} %</span>@endif
                                </span>
                            </span>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </x-filament::section>
</x-filament-widgets::widget>
