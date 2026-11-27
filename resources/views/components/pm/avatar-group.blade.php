@props([
    'members' => '[]',
    'max' => 4,
    'size' => 'xs',
])
{{-- Overlapping avatar stack. $members is an Alpine array expression. --}}
@php($sizeClass = [
    'xs' => 'h-7 w-7 text-[10px]',
    'sm' => 'h-9 w-9 text-xs',
    'md' => 'h-11 w-11 text-sm',
][$size] ?? 'h-7 w-7 text-[10px]')
<div class="flex -space-x-2" x-data="{ list: {{ $members }}, max: {{ $max }} }">
    <template x-for="m in list.slice(0, max)" :key="m.id">
        <span class="relative inline-flex shrink-0">
            <img :src="m.avatar" :alt="m.name" :title="m.name" class="rounded-full object-cover ring-2 ring-white dark:ring-gray-dark {{ $sizeClass }}" loading="lazy" />
        </span>
    </template>
    <template x-if="list.length > max">
        <span class="flex items-center justify-center rounded-full bg-gray-100 font-medium text-muted ring-2 ring-white dark:bg-gray-800 dark:ring-gray-dark {{ $sizeClass }}"
            x-text="`+${list.length - max}`"></span>
    </template>
</div>
