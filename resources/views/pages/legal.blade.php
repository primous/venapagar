<x-layout.app :title="$page->title . ' — VenaPagar'" :description="$page->meta_description ?? $page->title">
    <x-layout.section bg="white" spacing="compact" class="border-b border-line/50">
        <x-layout.container>
            <h1 class="heading-section text-ink">{{ $page->title }}</h1>
        </x-layout.container>
    </x-layout.section>

    <x-layout.section bg="white">
        <x-layout.container class="max-w-3xl space-y-4 text-sm md:text-base text-ink leading-relaxed whitespace-pre-line">
            {{ $page->content }}
        </x-layout.container>
    </x-layout.section>
</x-layout.app>
