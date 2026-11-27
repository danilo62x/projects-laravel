@props([
    'priority' => '',
    'size' => 'md',
    'iconOnly' => false,
])
{{-- Pill showing a task priority with an arrow/flag glyph. $priority is an Alpine expression. --}}
@php($pad = $size === 'sm' ? 'px-2 py-0.5 text-[10px]' : 'px-2.5 py-1 text-xs')
@php($iconSize = $size === 'sm' ? 11 : 13)
@php($onlySize = $size === 'sm' ? 14 : 16)

<template x-if="window.pmHelpers.getPriority({{ $priority }})">
    @if ($iconOnly)
        <span class="inline-flex" :style="`color: ${window.pmHelpers.getPriority({{ $priority }}).color}`"
            :title="$t('priorities.' + window.pmHelpers.getPriority({{ $priority }}).nameKey)">
            <template x-if="{{ $priority }} === 'low'"><x-icon name="arrow-down" :size="$onlySize" :strokeWidth="2.4" /></template>
            <template x-if="{{ $priority }} === 'medium'"><x-icon name="minus" :size="$onlySize" :strokeWidth="2.4" /></template>
            <template x-if="{{ $priority }} === 'high'"><x-icon name="arrow-up" :size="$onlySize" :strokeWidth="2.4" /></template>
            <template x-if="{{ $priority }} === 'urgent'"><x-icon name="flag" :size="$onlySize" :strokeWidth="2.4" /></template>
        </span>
    @else
        <span class="inline-flex items-center gap-1 rounded-full font-medium {{ $pad }}"
            :style="`background-color: ${window.pmHelpers.getPriority({{ $priority }}).color}1f; color: ${window.pmHelpers.getPriority({{ $priority }}).color}`">
            <template x-if="{{ $priority }} === 'low'"><x-icon name="arrow-down" :size="$iconSize" :strokeWidth="2.4" /></template>
            <template x-if="{{ $priority }} === 'medium'"><x-icon name="minus" :size="$iconSize" :strokeWidth="2.4" /></template>
            <template x-if="{{ $priority }} === 'high'"><x-icon name="arrow-up" :size="$iconSize" :strokeWidth="2.4" /></template>
            <template x-if="{{ $priority }} === 'urgent'"><x-icon name="flag" :size="$iconSize" :strokeWidth="2.4" /></template>
            <span x-text="$t('priorities.' + window.pmHelpers.getPriority({{ $priority }}).nameKey)"></span>
        </span>
    @endif
</template>
