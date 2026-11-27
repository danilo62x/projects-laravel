@props([
    'value' => '0',
    'color' => "'#465fff'",
    'size' => 'md',
    'showLabel' => false,
])
{{-- Thin rounded progress bar (0–100). $value / $color are Alpine expressions. --}}
@php($h = $size === 'sm' ? 'h-1.5' : 'h-2')
<div class="flex items-center gap-2">
    <div class="w-full overflow-hidden rounded-full bg-gray-100 dark:bg-gray-800 {{ $h }}">
        <div class="{{ $h }} rounded-full transition-all"
            :style="`width: ${Math.max(0, Math.min(100, {{ $value }}))}%; background-color: ${{{ $color }}}`"></div>
    </div>
    @if ($showLabel)
        <span class="shrink-0 text-xs font-medium text-muted" x-text="`${Math.round({{ $value }})}%`"></span>
    @endif
</div>
