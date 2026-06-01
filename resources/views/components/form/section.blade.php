@props(['title', 'number' => null, 'description' => null])

<x-ui.card :title="$title" :subtitle="$description" collapsible :id="'section-'.$number">
    {{ $slot }}
</x-ui.card>
