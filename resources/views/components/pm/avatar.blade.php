@props([
    'member' => '',
    'size' => 'sm',
])
{{-- Avatar for a member (Alpine expression resolving to { name, avatar }). --}}
@php($sizeClass = [
    'xs' => 'h-7 w-7 text-[10px]',
    'sm' => 'h-9 w-9 text-xs',
    'md' => 'h-11 w-11 text-sm',
    'lg' => 'h-14 w-14 text-base',
    'xl' => 'h-16 w-16 text-lg',
][$size] ?? 'h-9 w-9 text-xs')
<span class="relative inline-flex shrink-0" x-data="{ m: {{ $member }} }">
    <template x-if="m && m.avatar">
        <img :src="m.avatar" :alt="m.name" class="rounded-full object-cover ring-2 ring-white dark:ring-gray-dark {{ $sizeClass }}" loading="lazy" />
    </template>
    <template x-if="!m || !m.avatar">
        <span class="flex items-center justify-center rounded-full bg-brand-500 font-bold text-white ring-2 ring-white dark:ring-gray-dark {{ $sizeClass }}"
            x-text="m && m.name ? m.name.split(' ').slice(0,2).map(w => (w[0]||'').toUpperCase()).join('') : '?'"></span>
    </template>
</span>
