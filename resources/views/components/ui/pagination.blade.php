@props([
    'paginator',
])

@php
    $p = $paginator;
    $current = $p->currentPage();
    $last = $p->lastPage();
    // Compact window: first, last, current ±1, with gaps.
    $pages = collect(range(1, $last))->filter(fn ($n) => $n === 1 || $n === $last || abs($n - $current) <= 1)->values();
@endphp

@if ($p->hasPages())
    <nav aria-label="Paginación" class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-6 border-t border-line/50">
        <p class="text-sm text-muted">
            Mostrando <span class="font-bold text-ink tabular-nums">{{ $p->firstItem() }}–{{ $p->lastItem() }}</span> de <span class="font-bold text-ink tabular-nums">{{ $p->total() }}</span> productos
        </p>

        <ul class="flex items-center gap-1.5">
            <li>
                @if ($p->onFirstPage())
                    <span class="inline-flex items-center gap-1.5 h-10 px-3 rounded-lg border border-line/50 text-sm font-semibold text-muted" aria-disabled="true">
                        <x-ui.icon name="chevron-left" class="w-4 h-4" /> Anterior
                    </span>
                @else
                    <a href="{{ $p->previousPageUrl() }}" rel="prev" class="inline-flex items-center gap-1.5 h-10 px-3 rounded-lg border border-line/70 text-sm font-semibold text-ink hover:border-ink transition-colors">
                        <x-ui.icon name="chevron-left" class="w-4 h-4" /> Anterior
                    </a>
                @endif
            </li>

            @foreach ($pages as $i => $n)
                @if ($i > 0 && $n - $pages[$i - 1] > 1)
                    <li class="hidden sm:block px-1 text-sm text-muted" aria-hidden="true">…</li>
                @endif
                <li class="hidden sm:block">
                    @if ($n === $current)
                        <span aria-current="page" class="inline-flex items-center justify-center min-w-10 h-10 px-2 rounded-lg bg-ink text-white text-sm font-bold tabular-nums">{{ $n }}</span>
                    @else
                        <a href="{{ $p->url($n) }}" aria-label="Página {{ $n }}" class="inline-flex items-center justify-center min-w-10 h-10 px-2 rounded-lg border border-line/70 text-sm font-semibold text-ink tabular-nums hover:border-ink transition-colors">{{ $n }}</a>
                    @endif
                </li>
            @endforeach

            <li>
                @if ($p->hasMorePages())
                    <a href="{{ $p->nextPageUrl() }}" rel="next" class="inline-flex items-center gap-1.5 h-10 px-3 rounded-lg border border-line/70 text-sm font-semibold text-ink hover:border-ink transition-colors">
                        Siguiente <x-ui.icon name="chevron-right" class="w-4 h-4" />
                    </a>
                @else
                    <span class="inline-flex items-center gap-1.5 h-10 px-3 rounded-lg border border-line/50 text-sm font-semibold text-muted" aria-disabled="true">
                        Siguiente <x-ui.icon name="chevron-right" class="w-4 h-4" />
                    </span>
                @endif
            </li>
        </ul>
    </nav>
@endif
