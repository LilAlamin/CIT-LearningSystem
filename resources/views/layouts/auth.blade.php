@props([
    'title' => null,
    'maxWidth' => 'max-w-[430px]',
])

<x-layouts::auth.split :title="$title" :max-width="$maxWidth">
    {{ $slot }}
</x-layouts::auth.split>
