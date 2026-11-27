@props([
    'id' => '',
    'size' => 'md',
])
{{-- Colored pill for a card label. $id is an Alpine expression resolving to a label id. --}}
@php($pad = $size === 'sm' ? 'px-2 py-0.5 text-[10px]' : 'px-2.5 py-1 text-xs')
<template x-if="window.pmHelpers.getLabel({{ $id }})">
    <span class="inline-flex items-center gap-1.5 rounded-full font-medium {{ $pad }}"
        :style="`background-color: ${window.pmHelpers.getLabel({{ $id }}).color}1f; color: ${window.pmHelpers.getLabel({{ $id }}).color}`">
        <span class="h-1.5 w-1.5 rounded-full" :style="`background-color: ${window.pmHelpers.getLabel({{ $id }}).color}`"></span>
        <span x-text="$t('labels.' + window.pmHelpers.getLabel({{ $id }}).nameKey)"></span>
    </span>
</template>
